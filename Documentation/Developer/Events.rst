..  _developer-events:

=============
PSR-14 events
=============

..  _developer-events-items-prepared:

AfterCategoryTreeItemsPreparedEvent
===================================

:php:`MaikSchneider\CategoryTree\Event\AfterCategoryTreeItemsPreparedEvent`
is dispatched right before the tree items are serialised to JSON, by both the
data and the filter endpoint. Listeners receive the flat item arrays and may
add, remove, reorder or decorate them.

..  list-table::
    :header-rows: 1
    :widths: 40 60

    *   - Method
        - Description
    *   - ``getRequest(): ServerRequestInterface``
        - The AJAX request of the tree. Its ``module`` query parameter names
          the module the tree is rendered in.
    *   - ``getItems(): array``
        - The flat list of item arrays, see :ref:`developer-events-item-keys`.
    *   - ``setItems(array $items): void``
        - Replaces the items.

..  code-block:: php
    :caption: EXT:my_ext/Classes/EventListener/MarkInternalCategories.php

    <?php

    namespace MyVendor\MyExt\EventListener;

    use MaikSchneider\CategoryTree\Event\AfterCategoryTreeItemsPreparedEvent;
    use TYPO3\CMS\Core\Attribute\AsEventListener;

    #[AsEventListener]
    final class MarkInternalCategories
    {
        private const INTERNAL_CATEGORIES = [12, 48];

        public function __invoke(AfterCategoryTreeItemsPreparedEvent $event): void
        {
            $items = $event->getItems();

            foreach ($items as &$item) {
                if (!in_array((int)$item['identifier'], self::INTERNAL_CATEGORIES, true)) {
                    continue;
                }
                $item['statusInformation'][] = [
                    'label' => 'Internal',
                    'icon' => 'actions-lock',
                    'severity' => 1,
                    'priority' => 1,
                ];
                $item['labels'][] = [
                    'label' => 'Internal',
                    'color' => '#c83c3c',
                ];
            }
            unset($item);

            $event->setItems($items);
        }
    }

..  _developer-events-item-keys:

Item keys
---------

..  list-table::
    :header-rows: 1
    :widths: 22 12 66

    *   - Key
        - Type
        - Notes
    *   - ``identifier``
        - ``string``
        - Category UID, or ``0`` for the synthetic root node.
    *   - ``parentIdentifier``
        - ``string``
        - Empty for nodes on the top level.
    *   - ``recordType``
        - ``string``
        - Always ``sys_category``.
    *   - ``name``
        - ``string``
        - Raw title. It is escaped when rendered, do not escape it here.
    *   - ``depth``
        - ``int``
        - Nesting level within the payload.
    *   - ``icon``, ``overlayIcon``
        - ``string``
        - Icon identifiers. ``overlayIcon`` may be empty.
    *   - ``editable``, ``deletable``
        - ``bool``
        - Reflect ``tables_modify`` access to ``sys_category``.
    *   - ``hasChildren``
        - ``bool``
        -
    *   - ``loaded``
        - ``bool``
        - Whether the children are part of this payload.
    *   - ``categoryType``
        - ``string``
        - Value of the TCA type field, empty when ``sys_category`` has none.
    *   - ``storagePid``
        - ``int``
        - The record's pid. New children are created there.
    *   - ``sorting``
        - ``int``
        -
    *   - ``note``, ``prefix``, ``suffix``, ``tooltip``
        - ``string``
        - Not set by the extension. Passed on to the tree like in core's
          tree items.
    *   - ``statusInformation``
        - ``array``
        - Badges. Each entry is an array with ``label``, ``severity``
          (``ContextualFeedbackSeverity`` or its integer value), ``priority``,
          ``icon`` and ``overlayIcon``, or a core ``StatusInformation``
          object.
    *   - ``labels``
        - ``array``
        - Coloured labels. Each entry is an array with ``label``, ``color``
          and ``priority``, or a core ``Label`` object.

Keys not listed here are dropped during serialisation, so arbitrary fields do
not reach the client. Extend ``statusInformation`` or ``labels`` instead.

..  note::

    Removing items from the payload hides them from the tree, but it does not
    restrict access: the records stay reachable through other backend modules.
    :ref:`Category mounts <configuration-permissions>` restrict the tree
    itself, including its search and endpoints; access elsewhere is governed
    by the user's record permissions.
