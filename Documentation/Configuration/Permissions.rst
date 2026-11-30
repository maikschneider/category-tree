..  _configuration-permissions:

======================
Permissions and mounts
======================

..  _configuration-permissions-read:

Category mounts
===============

Reading the tree follows the category mounts of the backend user, the same
way TYPO3's own category selector does. When a user or one of their groups
sets :guilabel:`Category mounts` (``category_perms``), only the mounted
categories and everything below them appear: they become the roots of the
tree, and the search, the rootline, the descendants endpoint and the
:guilabel:`Categories` module stay inside them. Admins, and users without any
category mount, see the whole tree.

Mounts narrow the configured :ref:`entry points <configuration-entry-points>`
rather than replace them:

*   An entry point inside a mount stays.
*   An entry point above a mount is replaced by the mounts below it.
*   An entry point outside every mount disappears.

Mounts apply after the :ref:`entry point resolver
<developer-entry-point-resolver>`, so a decorated resolver cannot widen what a
user sees. A mount inside an :confval:`excluded branch
<extconf-excludeCategories>` stays empty.

..  _configuration-permissions-write:

Changing categories
===================

Writing is gated twice:

*   The toolbar's create affordances, renaming, drag and drop and deleting are
    only offered when the user has ``tables_modify`` access to
    ``sys_category``.
*   Every write goes through ``DataHandler``, which enforces record level
    access regardless of what the tree offers.

Like core, ``DataHandler`` does not evaluate category mounts. They limit what
the tree offers, not which records a user may write elsewhere.

..  _configuration-permissions-modules:

Module access
=============

The :guilabel:`Categories` module is registered with ``access => user``, so
editors need it in their backend group's module list. The same goes for your
own modules. The AJAX routes of the tree only accept settings for a module the
user may enter, see :ref:`configuration-module-recognition`.
