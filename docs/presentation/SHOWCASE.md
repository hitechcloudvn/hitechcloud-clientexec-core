<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Reseller Core for ClientExec"></p>

# HiTechCloud Reseller Core for ClientExec: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Shared PHP code of the HiTechCloud server and registrar plugins for ClientExec.

Download: [PowerPoint](hitechcloud-clientexec-core-en.pptx) · [PDF](hitechcloud-clientexec-core-en.pdf)

## Two base classes for ten plugins

| Before | With this project |
| --- | --- |
| Every plugin would repeat order, payment and error code | A plugin is one short class on BaseServerPlugin |
| A failed payment leaves the package without a service ID | The ID is saved before payment, a second action pays later |
| ClientExec has no renewal hook for server plugins | RenewUpstream gives staff one action to renew and pay |

## What the library provides

<img src="images/features-en.png" alt="Server plugin base; Admin actions; Registrar base; Plugin generator; Shared tests; On Packagist">

## How a plugin action reaches HiTechCloud

<img src="images/flow-en.png" alt="ClientExec → BaseServerPlugin → Reseller engine → User API">

## What is in the repository

| Part | What it does |
| --- | --- |
| src/BaseServerPlugin.php | Base of the nine server plugins |
| src/BaseRegistrarPlugin.php | Base of the domain registrar plugin |
| templates/ + bin/generate-plugin | Plugin skeletons and the generator |
| src/Testing/ | Stubs, mock API and shared test cases |

## Work on the library

1. Clone the repository and run composer update
2. Run PHPUnit, PHPStan and PHP_CodeSniffer
3. Generate a plugin skeleton with bin/generate-plugin

```bash
git clone \
  https://github.com/hitechcloudvn/hitechcloud-clientexec-core
cd hitechcloud-clientexec-core
composer update
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/phpcs

# generate the skeleton of one plugin
bin/generate-plugin cloudserver /tmp/out
```

## Status and platform limits

- **Not run in a real ClientExec yet.** No licence was available. API calls ran on OTE, the ClientExec side is unit tested with stubs
- **No product import.** ClientExec documents no way for a plugin to create products
- **Renewal by hand.** Run RenewUpstream when the customer renews, or automate it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-clientexec-core-en.pdf)
