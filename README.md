<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Reseller Core for ClientExec: Shared PHP code of the HiTechCloud server and registrar plugins for ClientExec"></p>

# HiTechCloud Reseller Core for ClientExec

**English** · [Tiếng Việt](README.vi.md)

Library for the HiTechCloud plugins for [ClientExec](https://www.clientexec.com): nine server plugins and one registrar plugin built on the same two base classes. It sells [my.hitechcloud.vn](https://my.hitechcloud.vn) services through the public User API with the engine [hitechcloud-reseller-php](https://github.com/hitechcloudvn/hitechcloud-reseller-php). The plugin zips already contain it, so shop owners install only the plugins.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-clientexec-core-en.pptx), [PDF](docs/presentation/hitechcloud-clientexec-core-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the library provides: Server plugin base; Admin actions; Registrar base; Plugin generator; Shared tests; On Packagist"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="ClientExec → BaseServerPlugin → Reseller engine → User API"></p>

## Plugins by service group

| Repository | Group |
|---|---|
| [hitechcloud-clientexec-cloudserver](https://github.com/hitechcloudvn/hitechcloud-clientexec-cloudserver) | Cloud Server |
| [hitechcloud-clientexec-gpu](https://github.com/hitechcloudvn/hitechcloud-clientexec-gpu) | Cloud GPU |
| [hitechcloud-clientexec-dedicated](https://github.com/hitechcloudvn/hitechcloud-clientexec-dedicated) | Dedicated Server & Colocation |
| [hitechcloud-clientexec-storage](https://github.com/hitechcloudvn/hitechcloud-clientexec-storage) | Storage & Backup |
| [hitechcloud-clientexec-hostingemail](https://github.com/hitechcloudvn/hitechcloud-clientexec-hostingemail) | Hosting & Email |
| [hitechcloud-clientexec-ssl](https://github.com/hitechcloudvn/hitechcloud-clientexec-ssl) | SSL Certificates |
| [hitechcloud-clientexec-dns](https://github.com/hitechcloudvn/hitechcloud-clientexec-dns) | DNS Hosting |
| [hitechcloud-clientexec-licenses](https://github.com/hitechcloudvn/hitechcloud-clientexec-licenses) | Software Licenses |
| [hitechcloud-clientexec-services](https://github.com/hitechcloudvn/hitechcloud-clientexec-services) | Managed & Network Services |
| [hitechcloud-clientexec-domains](https://github.com/hitechcloudvn/hitechcloud-clientexec-domains) | Domains |

## What is in here

| Path | Purpose |
|---|---|
| `src/BaseServerPlugin.php` | Server plugin base: variables, Create, Suspend, UnSuspend, Delete, upgrade, RenewUpstream, PayUpstreamInvoice |
| `src/BaseRegistrarPlugin.php` | Registrar base: checkDomain, register, transfer, renew, nameservers, lock, contacts, EPP, import |
| `templates/`, `bin/generate-plugin` | Plugin skeletons |
| `src/Testing/` | ClientExec stubs, mock HTTP API, shared test-suites |

## Testing status

**Not run on a real ClientExec** (commercial, no licence available): HiTechCloud calls were run on OTE, the ClientExec glue is unit-tested against stubs. ClientExec has no renewal hook for server plugins (renew with the RenewUpstream action) and no documented way for a plugin to create products (no product import).

## Development

```bash
composer update && vendor/bin/phpunit && vendor/bin/phpstan analyse && vendor/bin/phpcs
```

## License

MIT

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
