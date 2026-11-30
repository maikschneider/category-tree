..  _developer-own-module:

=============================
Using the tree in your module
=============================

Declare the tree as the ``navigationComponent`` of your module:

..  code-block:: php
    :caption: EXT:my_ext/Configuration/Backend/Modules.php

    return [
        'myext_reports' => [
            'parent' => 'web',
            'access' => 'user',
            'labels' => 'LLL:EXT:my_ext/Resources/Private/Language/locallang_mod.xlf',
            'inheritNavigationComponentFromMainModule' => false,
            'navigationComponent' => '@maikschneider/category-tree/category-tree-element',
            'routes' => [
                '_default' => [
                    'target' => \MyVendor\MyExt\Controller\ReportController::class . '::handleRequest',
                ],
            ],
        ],
    ];

..  attention::

    ``inheritNavigationComponentFromMainModule => false`` is required below
    :guilabel:`Web` / :guilabel:`Content`: the parent module ships the page
    tree, and submodules inherit it unless inheritance is switched off.

Then read the selected category in your controller:

..  code-block:: php
    :caption: EXT:my_ext/Classes/Controller/ReportController.php

    public function handleRequest(ServerRequestInterface $request): ResponseInterface
    {
        // 0 means "no category selected": the tree's root node clears the parameter.
        $categoryUid = (int)($request->getQueryParams()['category'] ?? 0);

        // ...
    }

That is the entire contract. When the content area shows the module's
registered route, a click in the tree keeps its other query parameters, so
paging, filters and sorting survive. Parameters already part of the
registered module link take precedence, and on any other route of the module
the selection loads the registered link with nothing but ``category`` set.

To give your module its own entry points, depth or root node, see
:ref:`configuration-module-settings`.

..  _developer-extbase:

Extbase modules
===============

Extbase modules work the same way; read the parameter from the request:

..  code-block:: php

    $categoryUid = (int)($this->request->getQueryParams()['category'] ?? 0);

..  _developer-filter-records:

Filtering a record list by the selected category
================================================

Categories are attached to records through the ``sys_category_record_mm``
table. A minimal constraint for a list query:

..  code-block:: php

    $queryBuilder = $connectionPool->getQueryBuilderForTable('sys_category_record_mm');
    $recordUids = $queryBuilder
        ->select('uid_foreign')
        ->from('sys_category_record_mm')
        ->where(
            $queryBuilder->expr()->eq('uid_local', $queryBuilder->createNamedParameter($categoryUid, Connection::PARAM_INT)),
            $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter('tx_myext_domain_model_report')),
            $queryBuilder->expr()->eq('fieldname', $queryBuilder->createNamedParameter('categories')),
        )
        ->executeQuery()
        ->fetchFirstColumn();

..  _developer-id-parameter:

The "id" parameter
==================

The backend treats ``id`` as a page uid, and its module menu prepends one to
every module that has a navigation component. A module navigated by
categories has no page uid to put there, so any ``id`` reaching such a module
is wrong and would be refused with "You don't have access to this page".

The extension therefore removes ``id`` from every module whose navigation
component is the category tree, redirecting once so the address bar is clean
too. Do not use ``id`` for a purpose of your own in such a module: read your
state from ``category`` and from parameters of your own naming, which the tree
keeps intact.
