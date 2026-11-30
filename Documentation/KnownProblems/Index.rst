..  _known-problems:

==============
Known problems
==============

Deleting from the context menu leaves the subcategories behind
    The context menu's :guilabel:`Delete` is core's and deletes only the
    category itself: ``DataHandler`` cascades a delete for pages, not for
    categories. Its subcategories stay in the database without a visible
    parent and drop out of the tree. Delete a branch from the tree instead
    (see :ref:`usage-edit`), which deletes the categories below it first.

Scheduled categories are left out
    A category before its start time or after its end time is not shown,
    together with the branch below it, even with
    :confval:`extconf-showHiddenCategories` enabled. Deleting a branch from
    the tree skips such a category and its branch as well, so they stay in
    the database below a deleted parent. Clear the start and end time before
    deleting a branch that contains one.

Default language only
    The tree shows the categories of the default language with their default
    titles. Translated category records do not appear in it.

No workspace support
    The tree does not overlay workspace versions of categories. Use it in the
    live workspace.

Category mounts do not restrict writes elsewhere
    Like in core, ``DataHandler`` does not evaluate category mounts. They
    limit what the tree offers, see :ref:`configuration-permissions`.

Reporting issues
================

Please report bugs and feature requests on the
`GitHub issue tracker <https://github.com/maikschneider/category-tree/issues>`__.
