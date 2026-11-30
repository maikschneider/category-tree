<?php

declare(strict_types=1);

namespace MaikSchneider\CategoryTree\Domain\Repository;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;

/**
 * Reads sys_category records and nests them into a tree.
 *
 * All queries operate on the default language; localised categories are resolved by
 * FormEngine, not by the navigation tree.
 */
class CategoryTreeRepository
{
    public const TABLE = 'sys_category';

    /**
     * Keyed by visibility and exclusions, because a single request reads the unfiltered
     * hierarchy for permission checks next to the filtered one the tree renders.
     *
     * @var array<string, array<int, array<string, mixed>>>
     */
    private array $categoryCache = [];

    /**
     * @var array<int, array<string, mixed>>|null
     */
    private ?array $allCategories = null;

    /**
     * @var array<int, array{parent: int, deleted: bool}>|null
     */
    private ?array $hierarchy = null;

    public function __construct(private readonly ConnectionPool $connectionPool)
    {
    }

    /**
     * Builds the nested tree below the given entry points.
     *
     * @param int[] $entryPoints Category UIDs acting as tree roots. Empty means all top-level categories.
     * @param int[] $excluded Category UIDs to leave out, together with everything below them
     * @return array<int, array<string, mixed>> Nested category rows, each with a "children" key
     */
    public function findTree(array $entryPoints = [], bool $includeHidden = true, array $excluded = []): array
    {
        $nested = $this->buildNestedMap($includeHidden, $excluded);

        if ($entryPoints === []) {
            return array_values(array_filter(
                $nested,
                static fn (array $category): bool => (int)$category['parent'] === 0
            ));
        }

        $roots = [];
        foreach ($entryPoints as $entryPoint) {
            if (isset($nested[$entryPoint])) {
                $roots[] = $nested[$entryPoint];
            }
        }

        return $roots;
    }

    /**
     * Direct children of a single category, each with its own nested subtree.
     *
     * @param int[] $excluded
     * @return array<int, array<string, mixed>>
     */
    public function findChildren(int $parent, bool $includeHidden = true, array $excluded = []): array
    {
        $nested = $this->buildNestedMap($includeHidden, $excluded);

        return $nested[$parent]['children'] ?? [];
    }

    /**
     * Category UIDs from the topmost ancestor down to (and including) the given category.
     *
     * @param int[] $excluded
     * @return int[]
     */
    public function findRootline(int $categoryUid, bool $includeHidden = true, array $excluded = []): array
    {
        $categories = $this->loadCategories($includeHidden, $excluded);

        $rootline = [];
        $current = $categoryUid;
        // Guard against cyclic parent references in broken data
        $seen = [];
        while ($current > 0 && isset($categories[$current]) && !isset($seen[$current])) {
            $seen[$current] = true;
            array_unshift($rootline, $current);
            $current = (int)$categories[$current]['parent'];
        }

        return $rootline;
    }

    /**
     * UIDs of every category below the given one, deepest first, so a caller may delete
     * them in order without ever orphaning a record. Hidden, scheduled and expired
     * categories are part of the branch, deleted ones are not, but a category below a
     * deleted one still is.
     *
     * @return int[]
     */
    public function findDescendantUids(int $categoryUid): array
    {
        $hierarchy = $this->fetchHierarchy();
        $childrenByParent = [];
        foreach ($hierarchy as $uid => $category) {
            $childrenByParent[$category['parent']][] = $uid;
        }

        $descendants = [];
        $queue = $childrenByParent[$categoryUid] ?? [];
        // Breadth first, so reversing the result yields the deepest level first. A cyclic
        // parent reference in broken data would otherwise loop forever.
        while ($queue !== []) {
            $uid = array_shift($queue);
            if (isset($descendants[$uid]) || $uid === $categoryUid) {
                continue;
            }
            $descendants[$uid] = true;
            $queue = array_merge($queue, $childrenByParent[$uid] ?? []);
        }

        return array_values(array_filter(
            array_reverse(array_keys($descendants)),
            static fn (int $uid): bool => !$hierarchy[$uid]['deleted']
        ));
    }

    /**
     * @param int[] $excluded
     * @return array<string, mixed>|null
     */
    public function findByUid(int $categoryUid, bool $includeHidden = true, array $excluded = []): ?array
    {
        return $this->loadCategories($includeHidden, $excluded)[$categoryUid] ?? null;
    }

    /**
     * Filters a nested tree down to the branches whose title matches the search term.
     * Ancestors of a match are kept so the match stays reachable.
     *
     * @param array<int, array<string, mixed>> $categories
     * @return array<int, array<string, mixed>>
     */
    public function filterTree(array $categories, string $searchTerm): array
    {
        $searchTerm = mb_strtolower(trim($searchTerm));
        if ($searchTerm === '') {
            return [];
        }

        $matched = [];
        foreach ($categories as $category) {
            $branch = $this->filterBranch($category, $searchTerm);
            if ($branch !== null) {
                $matched[] = $branch;
            }
        }

        return $matched;
    }

    /**
     * @param array<string, mixed> $category
     * @return array<string, mixed>|null
     */
    private function filterBranch(array $category, string $searchTerm): ?array
    {
        $matchedChildren = [];
        foreach ($category['children'] as $child) {
            $branch = $this->filterBranch($child, $searchTerm);
            if ($branch !== null) {
                $matchedChildren[] = $branch;
            }
        }

        $selfMatches = str_contains(mb_strtolower((string)($category['title'] ?? '')), $searchTerm);
        if (!$selfMatches && $matchedChildren === []) {
            return null;
        }

        $category['children'] = $matchedChildren;

        return $category;
    }

    /**
     * Category rows keyed by uid, each carrying its nested children.
     *
     * @param int[] $excluded
     * @return array<int, array<string, mixed>>
     */
    private function buildNestedMap(bool $includeHidden, array $excluded = []): array
    {
        $categories = $this->loadCategories($includeHidden, $excluded);

        $map = [];
        foreach ($categories as $uid => $category) {
            $category['children'] = [];
            $map[$uid] = $category;
        }

        foreach ($map as &$category) {
            $parent = (int)$category['parent'];
            if ($parent !== 0 && isset($map[$parent])) {
                $map[$parent]['children'][] = &$category;
            }
        }
        unset($category);

        return $map;
    }

    /**
     * UIDs of the excluded categories and of everything below them.
     *
     * @param int[] $excluded
     * @return int[]
     */
    private function collectExcludedBranches(array $excluded): array
    {
        $parents = array_map(static fn (array $category): int => $category['parent'], $this->fetchHierarchy());
        $isExcluded = array_fill_keys($excluded, true);
        foreach (array_keys($parents) as $uid) {
            $chain = [];
            $current = $uid;
            // Stops at a known answer, the top level, or a cyclic parent reference.
            while ($current > 0 && isset($parents[$current]) && !isset($isExcluded[$current]) && !isset($chain[$current])) {
                $chain[$current] = true;
                $current = $parents[$current];
            }
            $verdict = $isExcluded[$current] ?? false;
            foreach (array_keys($chain) as $member) {
                $isExcluded[$member] = $verdict;
            }
        }

        return array_keys(array_filter($isExcluded));
    }

    /**
     * Flat category rows keyed by uid, ordered by parent and sorting.
     *
     * An excluded category is dropped from this map together with everything below it, so
     * no part of the branch can be reached by uid either, e.g. as an entry point. Branches are
     * resolved on the whole hierarchy, so a hidden, scheduled or deleted category in between
     * does not cut a descendant off its excluded ancestor.
     *
     * @param int[] $excluded
     * @return array<int, array<string, mixed>>
     */
    private function loadCategories(bool $includeHidden, array $excluded = []): array
    {
        $cacheKey = ($includeHidden ? '1' : '0') . ':' . implode(',', $excluded);
        if (isset($this->categoryCache[$cacheKey])) {
            return $this->categoryCache[$cacheKey];
        }

        $categories = $this->fetchAllCategories();
        if ($excluded !== []) {
            $categories = array_diff_key($categories, array_flip($this->collectExcludedBranches($excluded)));
        }
        $hiddenField = (string)($GLOBALS['TCA'][self::TABLE]['ctrl']['enablecolumns']['disabled'] ?? '');
        if (!$includeHidden && $hiddenField !== '') {
            $categories = array_filter(
                $categories,
                static fn (array $category): bool => !(bool)($category[$hiddenField] ?? false)
            );
        }

        $this->categoryCache[$cacheKey] = $categories;

        return $categories;
    }

    /**
     * Parent uid and deletion state of every category of the default language, regardless of
     * visibility or schedule. Deleted categories are kept: deleting a category leaves its
     * children in place.
     *
     * @return array<int, array{parent: int, deleted: bool}>
     */
    private function fetchHierarchy(): array
    {
        if ($this->hierarchy !== null) {
            return $this->hierarchy;
        }

        $deletedField = (string)($GLOBALS['TCA'][self::TABLE]['ctrl']['delete'] ?? '');
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::TABLE);
        $queryBuilder->getRestrictions()->removeAll();
        $queryBuilder->select('uid', 'parent');
        if ($deletedField !== '') {
            $queryBuilder->addSelect($deletedField);
        }

        $rows = $queryBuilder
            ->from(self::TABLE)
            ->where(
                $queryBuilder->expr()->eq(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter(0, Connection::PARAM_INT)
                )
            )
            ->orderBy('parent', 'ASC')
            ->addOrderBy('sorting', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $hierarchy = [];
        foreach ($rows as $row) {
            $hierarchy[(int)$row['uid']] = [
                'parent' => (int)$row['parent'],
                'deleted' => $deletedField !== '' && (bool)$row[$deletedField],
            ];
        }

        return $this->hierarchy = $hierarchy;
    }

    /**
     * Every category row of the default language, hidden ones included, keyed by uid.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchAllCategories(): array
    {
        if ($this->allCategories !== null) {
            return $this->allCategories;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::TABLE);
        $queryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);

        $rows = $queryBuilder
            ->select('*')
            ->from(self::TABLE)
            ->where(
                $queryBuilder->expr()->eq(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter(0, Connection::PARAM_INT)
                )
            )
            ->orderBy('parent', 'ASC')
            ->addOrderBy('sorting', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $categories = [];
        foreach ($rows as $row) {
            $categories[(int)$row['uid']] = $row;
        }

        return $this->allCategories = $categories;
    }
}
