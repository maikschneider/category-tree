..  _configuration-module-settings:

===================
Per-module settings
===================

The extension configuration applies to every module that renders the tree. A
module that needs a different tree, with its own entry points, no root node or
another depth, overrides those settings for itself.

A setting that no layer touches keeps the value of the layer below, so a
module overriding ``entryPoints`` still follows the extension configuration for
everything else.

Overridable settings: :confval:`extconf-entryPoints`,
:confval:`extconf-excludeCategories`, :confval:`extconf-showRootNode`,
:confval:`extconf-rootNodeLabel`, :confval:`extconf-levelsToFetch` and
:confval:`extconf-showHiddenCategories`.
:confval:`extconf-enableCategoryModule` is not among them: it decides whether
the :guilabel:`Categories` module is registered at all, long before any module
runs.

..  _configuration-module-registry:

The module registry
===================

Register the defaults of your module in your own :file:`ext_localconf.php`,
keyed by the module identifier you used in
:file:`Configuration/Backend/Modules.php`:

..  code-block:: php
    :caption: EXT:my_ext/ext_localconf.php

    $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['category_tree']['modules']['myext_reports'] = [
        'entryPoints' => [12, 48],
        'excludeCategories' => [51],
        'showRootNode' => false,
        'rootNodeLabel' => 'LLL:EXT:my_ext/Resources/Private/Language/locallang_mod.xlf:tree.root',
        'levelsToFetch' => 3,
        'showHiddenCategories' => false,
    ];

``entryPoints`` and ``excludeCategories`` accept an array of UIDs here, or the
comma-separated string the extension configuration uses.

..  _configuration-user-tsconfig:

User TSconfig
=============

The same settings, addressed as ``mod.<module identifier>.categoryTree``:

..  code-block:: typoscript
    :caption: User TSconfig

    mod.myext_reports.categoryTree {
      entryPoints = 12,48
      excludeCategories = 51
      showRootNode = 0
      rootNodeLabel = LLL:EXT:my_ext/Resources/Private/Language/locallang_mod.xlf:tree.root
      levelsToFetch = 3
      showHiddenCategories = 0
    }

This is the layer that wins, so an integrator can adapt a module to a
customer, a user or a group without touching the module's code. Ship your
defaults through
:php:`\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addUserTSConfig()`
if you want them overridable this way from the start.

The :guilabel:`Categories` module itself has the identifier ``category_tree``:

..  code-block:: typoscript
    :caption: User TSconfig

    mod.category_tree.categoryTree {
      entryPoints = 5
      levelsToFetch = 5
    }

..  _configuration-module-recognition:

How the module is recognised
============================

The tree endpoints are routes of their own and know nothing about the module
that rendered the navigation. The component therefore sends its module
identifier once, when it fetches its configuration, and receives the other
endpoint URLs with the module baked in.

Because that identifier arrives from the client, it is only accepted for a
module that exists and that the backend user may enter. Anything else is
ignored and the tree falls back to the extension configuration.
