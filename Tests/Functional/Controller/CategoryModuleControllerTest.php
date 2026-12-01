<?php

declare(strict_types=1);

namespace MaikSchneider\CategoryTree\Tests\Functional\Controller;

use MaikSchneider\CategoryTree\Controller\CategoryModuleController;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Module\ModuleProvider;
use TYPO3\CMS\Backend\Routing\Router;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class CategoryModuleControllerTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'maikschneider/category-tree',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/be_users.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/be_users_category_perms.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/sys_category.csv');
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
        parent::tearDown();
    }

    /**
     * The extension configuration shows hidden categories, so only the module settings hide one.
     *
     * @param array<string, mixed> $moduleSettings
     */
    private function openCategory(int $categoryUid, array $moduleSettings = [], int $backendUserUid = 1): ResponseInterface
    {
        $backendUser = $this->setUpBackendUser($backendUserUid);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['category_tree'] = [
            'showHiddenCategories' => 1,
            'modules' => [CategoryModuleController::MODULE_IDENTIFIER => $moduleSettings],
        ];

        $request = (new ServerRequest('https://example.com/typo3/module/web/categories'))
            ->withQueryParams(['category' => (string)$categoryUid])
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE)
            ->withAttribute('normalizedParams', NormalizedParams::createFromServerParams([
                'HTTP_HOST' => 'example.com',
                'HTTPS' => 'on',
                'SCRIPT_NAME' => '/typo3/index.php',
            ]))
            ->withAttribute('route', $this->get(Router::class)->getRoute(CategoryModuleController::MODULE_IDENTIFIER))
            ->withAttribute('module', $this->get(ModuleProvider::class)->getModule(
                CategoryModuleController::MODULE_IDENTIFIER,
                $backendUser
            ));
        $GLOBALS['TYPO3_REQUEST'] = $request;

        return $this->get(CategoryModuleController::class)->handleRequest($request);
    }

    private static function assertOpensTheRecordForm(ResponseInterface $response, int $categoryUid): void
    {
        self::assertSame(302, $response->getStatusCode());
        self::assertStringContainsString(
            rawurlencode('edit[sys_category][' . $categoryUid . ']') . '=edit',
            $response->getHeaderLine('Location')
        );
    }

    private static function assertShowsTheUnknownCategoryHint(ResponseInterface $response): void
    {
        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('callout-warning', (string)$response->getBody());
    }

    #[Test]
    public function aCategoryTheModuleShowsOpensInTheRecordForm(): void
    {
        self::assertOpensTheRecordForm($this->openCategory(5, ['excludeCategories' => [1]]), 5);
    }

    /**
     * @return array<string, array{int, array<string, mixed>}>
     */
    public static function categoriesTheModuleHidesDataProvider(): array
    {
        return [
            'excluded category' => [1, ['excludeCategories' => [1]]],
            'child of an excluded category' => [2, ['excludeCategories' => [1]]],
            'grandchild of an excluded category' => [4, ['excludeCategories' => [1]]],
            'hidden category' => [6, ['showHiddenCategories' => false]],
        ];
    }

    /**
     * @param array<string, mixed> $moduleSettings
     */
    #[Test]
    #[DataProvider('categoriesTheModuleHidesDataProvider')]
    public function aCategoryTheModuleHidesIsNotOpened(int $categoryUid, array $moduleSettings): void
    {
        self::assertShowsTheUnknownCategoryHint($this->openCategory($categoryUid, $moduleSettings));
    }

    #[Test]
    public function aHiddenCategoryOpensWhenTheModuleShowsHiddenCategories(): void
    {
        self::assertOpensTheRecordForm($this->openCategory(6), 6);
    }

    #[Test]
    public function aCategoryOutsideTheMountsOfTheUserIsNotOpened(): void
    {
        self::assertShowsTheUnknownCategoryHint($this->openCategory(3, [], 3));
        self::assertOpensTheRecordForm($this->openCategory(4, [], 3), 4);
    }
}
