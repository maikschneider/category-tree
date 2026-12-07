# Changelog

All notable changes to this project are documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2026-12-01

First release in the TER. Versions 0.1.0 to 0.4.0 were published on Packagist only; their
changes are included below.

### Added

- Category tree navigation component for backend modules
  (`@maikschneider/category-tree/category-tree-element`), with drag-create, in-place
  rename, move/copy, delete and search.
- Configurable entry points: the tree can start at any set of `sys_category` UIDs
  instead of the top level, resolved through the decoratable `EntryPointResolver`.
- Optional **Web > Categories** backend module that hands the selected category to the
  regular TYPO3 record form. Can be switched off in the extension configuration.
- `AfterCategoryTreeItemsPreparedEvent` for decorating tree nodes.
- `ajax_category_tree_rootline` endpoint for revealing a node selected elsewhere.
- Per-module settings: entry points, excluded categories, root node, depth and
  hidden-category handling can be overridden for a single module through the module registry
  and User TSconfig, on top of the extension configuration.
- `excludeCategories`: categories that never appear in the tree, together with everything
  below them.
- Category mounts (`category_perms` of backend users and groups) restrict the tree, its
  search, rootline and descendants endpoints and the Categories module to the mounted
  branches, like TYPO3's own category selector.

### Changed

- Documentation moved to docs.typo3.org (RST).
- New extension icon.

### Fixed

- A request the tree replaced with a newer one no longer reports itself as an error. Only
  requests that actually failed are shown to the editor.
- Modules using the category tree no longer fail with "You don't have access to this page":
  the `id` parameter the backend prepends from the module state is removed before the module
  is validated, and the tree stops carrying one into the following selections.
- Clearing the tree search keeps the category selected in the filtered tree in view: its
  ancestors are expanded and it stays selected, as in TYPO3's page tree.
- `excludeCategories` covers the whole branch: a category below an excluded one can no longer
  be used as an entry point or a category mount, or be read by uid or rootline, also when a
  hidden, scheduled or deleted category sits in between.
- Deleting a branch from the tree also deletes the categories below it that are before their
  start time or after their end time, or sit below a deleted category, together with their own
  branches. They used to stay in the database below a deleted parent.
- The Categories module follows its own settings: a category passed as `category=<uid>` that
  its tree hides through `excludeCategories` or `showHiddenCategories` no longer opens in the
  record form.
