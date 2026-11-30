..  _developer-ajax-routes:

===========
AJAX routes
===========

The navigation component talks to five backend AJAX routes. They are built
for the component and answer with JSON; you rarely need them directly. All of
them require a backend login and honour the user's
:ref:`category mounts <configuration-permissions>`.

Routes that take ``module`` resolve the :ref:`per-module settings
<configuration-module-settings>` for it, as long as the user may enter that
module (see :ref:`configuration-module-recognition`). The configuration route
hands the other URLs out with ``module`` already set.

..  list-table::
    :header-rows: 1
    :widths: 30 25 45

    *   - Route
        - Parameters
        - Returns
    *   - ``ajax_category_tree_configuration``
        - ``module``
        - Settings of the component: write permissions, the record types for
          the toolbar, and the URLs of the other four routes.
    *   - ``ajax_category_tree_data``
        - ``module``, ``parent``, ``depth``
        - Without ``parent``: the root node and the entry points,
          :confval:`levelsToFetch <extconf-levelsToFetch>` levels deep.
          With ``parent``: the children of that category, starting at
          ``depth`` + 1.
    *   - ``ajax_category_tree_filter``
        - ``module``, ``q``
        - The branches whose titles contain ``q``, fully expanded.
    *   - ``ajax_category_tree_rootline``
        - ``module``, ``identifier``
        - ``{"rootline": [...]}``: the UIDs from the topmost visible ancestor
          down to ``identifier``, starting with ``0`` when the root node is
          shown. Used to reveal a category that was selected elsewhere.
    *   - ``ajax_category_tree_descendants``
        - ``identifier``
        - ``{"descendants": [...]}``: the UIDs of every category below
          ``identifier``, hidden, scheduled and expired ones included, deepest
          first. Used to delete a whole branch.

The data and filter routes return the items described in
:ref:`developer-events-item-keys`, after
:ref:`AfterCategoryTreeItemsPreparedEvent <developer-events-items-prepared>`.

Build their URLs with the backend :php:`UriBuilder`:

..  code-block:: php

    $url = (string)$uriBuilder->buildUriFromRoute('ajax_category_tree_rootline', [
        'module' => 'myext_reports',
        'identifier' => 12,
    ]);
