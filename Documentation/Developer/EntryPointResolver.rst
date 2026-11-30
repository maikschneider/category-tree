..  _developer-entry-point-resolver:

========================
The entry point resolver
========================

:php:`MaikSchneider\CategoryTree\Service\EntryPointResolver` is a public DI
service and the single place where entry points are decided. It receives the
:php:`MaikSchneider\CategoryTree\Configuration\CategoryTreeSettings` resolved
for the request, which carry the merged entry points of the three
configuration layers and the identifier of the module they were resolved for
(``$settings->module``, ``null`` outside a module).

Static entry points need no PHP at all, see
:ref:`configuration-module-settings`. Decorate the resolver when static
configuration is not enough, for example to derive the entry points from the
backend user's group, a site setting or the state of another record:

..  code-block:: yaml
    :caption: EXT:my_ext/Configuration/Services.yaml

    services:
      MyVendor\MyExt\CategoryTree\GroupAwareEntryPointResolver:
        decorates: MaikSchneider\CategoryTree\Service\EntryPointResolver
        arguments:
          $inner: '@.inner'

..  code-block:: php
    :caption: EXT:my_ext/Classes/CategoryTree/GroupAwareEntryPointResolver.php

    <?php

    namespace MyVendor\MyExt\CategoryTree;

    use MaikSchneider\CategoryTree\Configuration\CategoryTreeSettings;
    use MaikSchneider\CategoryTree\Service\EntryPointResolver;

    final class GroupAwareEntryPointResolver extends EntryPointResolver
    {
        public function __construct(private readonly EntryPointResolver $inner) {}

        public function resolve(CategoryTreeSettings $settings): array
        {
            if ($settings->module === 'myext_reports' && !$GLOBALS['BE_USER']->isAdmin()) {
                return [12];
            }

            return $this->inner->resolve($settings);
        }
    }

The resolver is consulted whenever the tree loads its roots and on every
search, so the tree follows whatever the decorator returns without any
client-side state. Expanding a node only loads its children and does not
consult it: changed entry points show up after a reload of the tree.

..  _developer-entry-point-resolver-return:

What the resolver must return
=============================

An array of integer category UIDs, in the order they should appear. An empty
array means "all top-level categories". Whatever comes back is re-parented to
the synthetic root node (or to no parent at all), so an entry point may sit at
any depth of the real category hierarchy.

The result is narrowed to the user's :ref:`category mounts
<configuration-permissions>` afterwards, so a decorator cannot widen what a
user sees. :confval:`Excluded categories <extconf-excludeCategories>` are left
out as well.
