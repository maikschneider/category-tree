<div align="center">

![Extension icon](Resources/Public/Icons/Extension.svg)

# TYPO3 extension `category_tree`

[![Latest version](https://typo3-badges.dev/badge/category_tree/version/shields.svg)](https://extensions.typo3.org/extension/category_tree)
[![Supported TYPO3 versions](https://typo3-badges.dev/badge/category_tree/typo3/shields.svg)](https://extensions.typo3.org/extension/category_tree)
[![Supported PHP versions](https://img.shields.io/packagist/dependency-v/maikschneider/category-tree/php?logo=php)](https://packagist.org/packages/maikschneider/category-tree)
[![Coverage](https://codecov.io/gh/maikschneider/category-tree/graph/badge.svg)](https://codecov.io/gh/maikschneider/category-tree)
[![Tests](https://img.shields.io/github/actions/workflow/status/maikschneider/category-tree/tests.yml?label=tests&logo=github)](https://github.com/maikschneider/category-tree/actions/workflows/tests.yml)
[![CGL](https://img.shields.io/github/actions/workflow/status/maikschneider/category-tree/sca.yml?label=cgl&logo=github)](https://github.com/maikschneider/category-tree/actions/workflows/sca.yml)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE.md)

</div>

A reusable **category tree navigation component** for TYPO3 backend modules, plus an optional **Categories** module for managing `sys_category` records. Declare the tree as the navigation component of your module, and selecting a node reloads the module with a `category=<uid>` query parameter. Creating, renaming, moving, copying, deleting and searching categories is handled by the tree.

```php
<?php
// EXT:my_ext/Configuration/Backend/Modules.php

use MyVendor\MyExt\Controller\ReportController;

return [
    'myext_reports' => [
        'parent' => 'web',
        'access' => 'user',
        'labels' => 'LLL:EXT:my_ext/Resources/Private/Language/locallang_mod.xlf',
        'inheritNavigationComponentFromMainModule' => false,
        'navigationComponent' => '@maikschneider/category-tree/category-tree-element',
        'routes' => [
            '_default' => ['target' => ReportController::class . '::handleRequest'],
        ],
    ],
];
```

Your controller reads `$request->getQueryParams()['category'] ?? 0`. That is the entire contract.

![The category tree next to the Categories module, with a selected category open in the regular TYPO3 record form](Documentation/Images/category-tree.png)

## ✨ Features

* **[Navigation component](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Developer/OwnModule.html)** for any backend module, modelled on TYPO3's page tree
* **[Editing in the tree](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Usage/Index.html)**: drag-create, rename in place, move or copy by drag and drop, delete whole branches, search
* **[Entry points and exclusions](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Configuration/EntryPoints.html)**: start the tree anywhere, leave branches out
* **[Per-module settings](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Configuration/ModuleSettings.html)** through the module registry and User TSconfig
* **[Category mounts](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Configuration/Permissions.html)** of backend users and groups are respected
* **[Categories module](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Usage/Index.html#usage-module)** that opens the selected category in the record form, can be switched off
* **[PSR-14 event](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Developer/Events.html)** for badges and labels, and a **[decoratable entry point resolver](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/Developer/EntryPointResolver.html)**

## 🔥 Installation

```bash
composer require maikschneider/category-tree
```

The navigation component is available right away, and the **Categories** module appears in the **Content** section (**Web** on TYPO3 13.4). Nothing has to be added to a site set or TypoScript.

| Dependency | Version |
|---|---|
| PHP | `^8.2` |
| TYPO3 | `^13.4 \|\| ^14.3` |

## 📙 Documentation

Configuration, usage and the developer API: [docs.typo3.org](https://docs.typo3.org/p/maikschneider/category-tree/main/en-us/).

## 🧑‍💻 Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## 🔒 Security Policy

Please read our [security policy](SECURITY.md) if you discover a security vulnerability in this extension.

## ⭐ License

This project is licensed under [GNU General Public License 2.0 (or later)](LICENSE.md).
