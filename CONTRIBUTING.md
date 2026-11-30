# Contributing to category-tree

Thanks for taking the time.

## Getting set up

```bash
ddev start
ddev composer install
ddev init-typo3            # backend with demo categories, admin / Passw0rd!
npm install
```

`ddev init-typo3` drops all tables in the DDEV database before it reinstalls TYPO3. It
imports the functional test fixtures as demo content (a small tree with nested, hidden and
scheduled categories) and prints the backend URL. Override the admin credentials with
`TYPO3_SETUP_ADMIN_USERNAME` / `TYPO3_SETUP_ADMIN_PASSWORD`.

`npm run watch` rebuilds the JavaScript on change. After a rebuild, run
`ddev exec vendor/bin/typo3 cache:flush` and hard-reload the backend: the browser otherwise
keeps the previous bundle, which is served under an unchanged URL.

## Before opening a pull request

```bash
ddev composer sca          # php-cs-fixer, phpstan, editorconfig, xliff
ddev composer test:unit
ddev composer test:functional
ddev playwright test       # acceptance tests, see Tests/Playwright/README.md
npm run tsc                # type check
npm run build              # rebuild the committed JavaScript bundle
```

`ddev composer ci:sca` is the read-only variant of `sca` that CI runs. Its php-cs-fixer and
phpstan steps don't fail; they write checkstyle reports (`php-cs-fixer.xml`, `phpstan.xml`)
that CI turns into pull request annotations.

The compiled `Resources/Public/JavaScript/category-tree-element.js` is committed, because
TYPO3 serves it directly. CI fails if it is out of sync with the TypeScript source, so
run `npm run build` whenever you touch `Resources/Private/TypeScript`.

The documentation in `Documentation/` is rendered for docs.typo3.org. Check it locally with

```bash
docker run --rm -v "$(pwd)":/project ghcr.io/typo3-documentation/render-guides:latest --config=Documentation --no-progress --fail-on-log
```

## Conventions

- TYPO3 Coding Guidelines; `php-cs-fixer` is the arbiter.
- PHPStan level 7. Do not grow `phpstan-baseline.neon` — fix the finding instead.
- New user-facing strings go into both `locallang*.xlf` and their `de.` counterparts.
- Every behavioural change needs a test. Repository and controller logic is covered by
  functional tests; configuration and resolution logic by unit tests.

## Commits and Pull Requests

- [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) (`feat:`, `fix:`, `docs:`, …)
- One pull request per issue, body `Resolves #N.`
- Add an entry to the `[Unreleased]` section of `CHANGELOG.md` for user-visible changes

## License

By contributing, you agree that your contributions will be licensed under GPL-2.0-or-later.
