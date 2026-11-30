..  _configuration-entry-points:

============
Entry points
============

The entry points decide where the tree starts. Without one, the tree renders
every top-level category (``parent = 0``).

Set :confval:`extconf-entryPoints` to a comma-separated list of
``sys_category`` UIDs, or override it for a single module (see
:ref:`configuration-module-settings`):

..  code-block:: text

    entryPoints = 12,48

Each UID becomes a root of the tree, in the configured order, and may sit at
any depth of the real category hierarchy. UIDs that do not resolve to an
existing category are dropped, so a deleted category cannot blank out the
navigation.

To derive entry points from anything else, such as the backend user's group,
a site setting or the state of another record, decorate the
:ref:`entry point resolver <developer-entry-point-resolver>`.

..  _configuration-exclude:

Leaving categories out
======================

:confval:`extconf-excludeCategories` is the counterpart: a comma-separated
list of UIDs that never appear in the tree, together with everything below
them.

..  code-block:: text

    excludeCategories = 51

An excluded category is dropped before the hierarchy is built, so the whole
branch disappears from the tree, from a search and from the rootline. A
category inside an excluded branch cannot serve as an entry point either, even
when a hidden, scheduled or deleted category sits in between. The records
themselves are untouched, and a module can exclude a different set.

Excluding categories is not an access restriction: the records stay reachable
through other backend modules. :ref:`Category mounts
<configuration-permissions>` restrict what a user sees in the tree and its
endpoints; access elsewhere is governed by the user's record permissions.

..  _configuration-root-node:

The root node
=============

With :confval:`extconf-showRootNode` enabled (the default) a synthetic node is
rendered above the entry points. Its identifier is ``0``, and selecting it
removes the ``category`` parameter from the module URL, which is the module's
cue that no category is selected. :confval:`extconf-rootNodeLabel` changes its
label.

Without the root node, the entry points are the top level of the tree and
there is no way to clear the selection from the tree.
