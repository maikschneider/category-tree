..  _introduction:

============
Introduction
============

..  _introduction-what-it-does:

What does it do?
================

TYPO3 ships a page tree and a file tree as navigation components, but nothing
for categories. Category Tree fills that gap: any backend module can declare
the tree as its navigation component, the same way the Page module uses the
page tree.

Selecting a node reloads the module with a ``category=<uid>`` query
parameter. What the module does with it is entirely up to the module. The tree
itself handles creating, renaming, moving, copying, deleting and searching
``sys_category`` records.

..  figure:: /Images/category-tree.png
    :alt: The category tree in the navigation area, with "Banana" selected and its record form open in the content area
    :class: with-shadow

    The category tree next to the :guilabel:`Categories` module, with the
    selected category open in the regular record form.

..  _introduction-features:

Features
========

*   **Navigation component** for any backend module, see
    :ref:`developer-own-module`. The module only reads ``category`` from the
    request.
*   **Editing in the tree**: drag new categories from the toolbar, rename them
    in place, move or copy them by drag and drop, delete whole branches. See
    :ref:`usage`.
*   **Search** that keeps the ancestors of every match, like the page tree.
*   **Entry points and exclusions**: start the tree at any set of categories
    and leave branches out, see :ref:`configuration-entry-points`.
*   **Per-module settings** through the module registry and User TSconfig, see
    :ref:`configuration-module-settings`.
*   **Category mounts** of backend users and groups are respected, see
    :ref:`configuration-permissions`.
*   **Optional Categories module** that hands the selected category to the
    regular TYPO3 record form, see :ref:`usage-module`.
*   **Extensible**: decorate tree nodes through a PSR-14 event, derive entry
    points in PHP through a decoratable service, see :ref:`developer`.

The tree is modelled on TYPO3's own page tree and reuses its components, so it
looks and behaves like the rest of the backend.
