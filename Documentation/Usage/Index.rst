..  _usage:

=================
Usage for editors
=================

The tree looks and behaves like TYPO3's page tree. It appears in the
:guilabel:`Categories` module and in every module that uses it as its
navigation component.

..  _usage-module:

The Categories module
=====================

:guilabel:`Content > Categories` (:guilabel:`Web > Categories` on TYPO3 13.4)
exists purely to manage the tree. Selecting a category opens it in the regular
TYPO3 record form, where every field of the category can be edited.
:guilabel:`Close` returns to the module. The module follows its own
:ref:`settings <configuration-module-settings>`: an excluded category and
everything below it, a hidden category while the module hides hidden ones, and
a category outside the user's category mounts do not open.

Integrators can switch the module off with
:confval:`extconf-enableCategoryModule`.

..  _usage-select:

Selecting a category
====================

Click a category to select it. The module in the content area reloads with the
selected category; what it shows is up to the module. The root node at the top
(:guilabel:`All categories` by default) clears the selection.

..  _usage-search:

Searching
=========

..  figure:: /Images/tree-search.png
    :alt: The tree filtered by the search term "an", showing Fruits, Apple, Granny Smith and Banana with the matching letters highlighted
    :class: with-shadow
    :width: 300px

    Searching keeps the ancestors of every match.

Type into the search field above the tree to filter it. The search matches
category titles case-insensitively, anywhere in the title. Every match is
shown with its ancestors, fully expanded. Clear the field to get the full tree
back; the selected category stays selected and in view.

..  _usage-edit:

Changing categories
===================

These actions are only available to users who may modify ``sys_category``
records, see :ref:`configuration-permissions`.

Create
    Drag the category icon from the toolbar above the tree to the position
    where the new category belongs, then type its title and press
    :kbd:`Enter`. When ``sys_category`` defines record types, the toolbar
    offers one icon per type. The new category is stored next to its parent
    or sibling.

Rename
    Double-click a category title, type the new title and press :kbd:`Enter`.
    :kbd:`Escape` cancels.

Move or copy
    Drag a category onto another one (to make it a child) or between two
    categories (to place it there). A dialog asks whether to move or to copy
    it.

Delete
    Start dragging a category and drop it onto the delete icon that appears
    next to it. After a confirmation the category is deleted together with
    every category below it, hidden ones included. A subcategory before its
    start time or after its end time, and everything below it, is not part of
    that and stays in the database, see :ref:`known-problems`.

Edit, hide, ...
    Right-click a category for the regular TYPO3 context menu.

The menu at the right of the toolbar reloads the tree or collapses all
branches.
