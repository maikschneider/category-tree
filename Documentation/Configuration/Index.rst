..  _configuration:

=============
Configuration
=============

The tree works without any configuration: it shows every top-level category,
two levels deep, below an :guilabel:`All categories` root node.

Settings are resolved in three layers, each overriding the one before it:

..  code-block:: text

    extension configuration    installation-wide default
            ↓
    module registry            the default a module ships in its own code
            ↓
    User TSconfig              what an integrator sets per user or group

..  toctree::
    :maxdepth: 1
    :titlesonly:

    ExtensionConfiguration
    ModuleSettings
    EntryPoints
    Permissions
