# HiTechCloud reseller plugins for ClientExec — core

[Tiếng Việt](README.vi.md)

Shared code of the HiTechCloud plugins for [ClientExec](https://www.clientexec.com): one server plugin per service group and one registrar plugin, reselling [my.hitechcloud.vn](https://my.hitechcloud.vn) services through the public User API. Bundled in each plugin's release zip.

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

| Path | Purpose |
|---|---|
| `src/BaseServerPlugin.php` | Server plugin base: variables, Create, Suspend, UnSuspend, Delete, upgrade, RenewUpstream, PayUpstreamInvoice |
| `src/BaseRegistrarPlugin.php` | Registrar base: checkDomain, register, transfer, renew, nameservers, lock, contacts, EPP, import |
| `templates/`, `bin/generate-plugin` | Plugin skeletons |
| `src/Testing/` | ClientExec stubs, mock HTTP API, shared test-suites |

**Not run on a real ClientExec** (commercial, no licence available): HiTechCloud calls were run on OTE, the ClientExec glue is unit-tested against stubs. ClientExec has no renewal hook for server plugins (renew with the RenewUpstream action) and no documented way for a plugin to create products (no product import).

## Development

```bash
git clone --depth 1 -b v2.0.0 https://github.com/hitechcloudvn/hitechcloud-sdk vendor-src/hitechcloud-sdk
composer update && vendor/bin/phpunit && vendor/bin/phpstan analyse && vendor/bin/phpcs
```

## License

MIT
