..  _installation:

============
Installation
============

Install the extension via Composer:

..  code-block:: bash

    composer require maikschneider/category-tree

Classic mode installations can download it from the
`TYPO3 Extension Repository <https://extensions.typo3.org/extension/category_tree>`__
and activate it in the Extension Manager.

That is all the navigation component needs. Nothing has to be included in a
site set or in TypoScript.

..  _installation-registered:

What is registered
==================

*   The navigation component
    ``@maikschneider/category-tree/category-tree-element``, ready to be used by
    any module (see :ref:`developer-own-module`).
*   The :guilabel:`Categories` module in the :guilabel:`Content` section
    (:guilabel:`Web` on TYPO3 13.4). It can be switched off with
    :confval:`extconf-enableCategoryModule`.
*   Five AJAX routes the component talks to (see :ref:`developer-ajax-routes`).
*   A backend middleware that removes the ``id`` parameter from modules that
    use the tree (see :ref:`developer-id-parameter`).

Editors need access to the :guilabel:`Categories` module (or to your own
module) in their backend group, and ``tables_modify`` access to
``sys_category`` to change categories in the tree. See
:ref:`configuration-permissions`.

..  _installation-requirements:

Requirements
============

*   PHP 8.2 or later
*   TYPO3 13.4 LTS or 14.3 LTS
