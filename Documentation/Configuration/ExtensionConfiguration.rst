..  _configuration-extension:

=======================
Extension configuration
=======================

The installation-wide defaults live in the extension configuration:
:guilabel:`Admin Tools > Settings > Extension Configuration > category_tree`
(:guilabel:`System > Settings` on TYPO3 14).

Every setting except :confval:`extconf-enableCategoryModule` can be overridden
for a single module, see :ref:`configuration-module-settings`.

..  confval:: entryPoints
    :name: extconf-entryPoints
    :type: string
    :default: (empty)

    Comma-separated list of ``sys_category`` UIDs used as the roots of the
    tree. Empty means all top-level categories (``parent = 0``). UIDs that do
    not resolve to an existing category are skipped. See
    :ref:`configuration-entry-points`.

..  confval:: excludeCategories
    :name: extconf-excludeCategories
    :type: string
    :default: (empty)

    Comma-separated list of ``sys_category`` UIDs to leave out of the tree,
    together with everything below them. See :ref:`configuration-exclude`.

..  confval:: showRootNode
    :name: extconf-showRootNode
    :type: boolean
    :default: 1

    Render a synthetic root node above the entry points. Its identifier is
    ``0``, and selecting it removes the ``category`` parameter from the module
    URL.

..  confval:: rootNodeLabel
    :name: extconf-rootNodeLabel
    :type: string
    :default: (empty)

    Label of the synthetic root node. Accepts an ``LLL:`` reference. Empty
    means :guilabel:`All categories`.

..  confval:: levelsToFetch
    :name: extconf-levelsToFetch
    :type: int+
    :default: 2

    Number of tree levels resolved per request. Deeper levels are loaded when
    a node is expanded. Values below ``1`` count as ``1``.

..  confval:: showHiddenCategories
    :name: extconf-showHiddenCategories
    :type: boolean
    :default: 1

    Include disabled ``sys_category`` records in the tree. They are shown with
    the usual "hidden" overlay icon.

..  confval:: enableCategoryModule
    :name: extconf-enableCategoryModule
    :type: boolean
    :default: 1

    Register the :guilabel:`Categories` backend module (see
    :ref:`usage-module`). Switch it off if you only need the navigation
    component in your own modules.
