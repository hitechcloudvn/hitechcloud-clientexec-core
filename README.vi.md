# Plugin đại lý HiTechCloud cho ClientExec — lõi

[English](README.md)

Mã dùng chung của các plugin HiTechCloud cho [ClientExec](https://www.clientexec.com): mỗi nhóm dịch vụ một server plugin và một registrar plugin, bán lại dịch vụ [my.hitechcloud.vn](https://my.hitechcloud.vn) qua User API công khai. Nằm sẵn trong zip phát hành của từng plugin.

| Repo | Nhóm |
|---|---|
| [hitechcloud-clientexec-cloudserver](https://github.com/hitechcloudvn/hitechcloud-clientexec-cloudserver) | Cloud Server |
| [hitechcloud-clientexec-gpu](https://github.com/hitechcloudvn/hitechcloud-clientexec-gpu) | Cloud GPU |
| [hitechcloud-clientexec-dedicated](https://github.com/hitechcloudvn/hitechcloud-clientexec-dedicated) | Máy chủ riêng & Colocation |
| [hitechcloud-clientexec-storage](https://github.com/hitechcloudvn/hitechcloud-clientexec-storage) | Lưu trữ & Sao lưu |
| [hitechcloud-clientexec-hostingemail](https://github.com/hitechcloudvn/hitechcloud-clientexec-hostingemail) | Hosting & Email |
| [hitechcloud-clientexec-ssl](https://github.com/hitechcloudvn/hitechcloud-clientexec-ssl) | Chứng chỉ SSL |
| [hitechcloud-clientexec-dns](https://github.com/hitechcloudvn/hitechcloud-clientexec-dns) | DNS Hosting |
| [hitechcloud-clientexec-licenses](https://github.com/hitechcloudvn/hitechcloud-clientexec-licenses) | Bản quyền phần mềm |
| [hitechcloud-clientexec-services](https://github.com/hitechcloudvn/hitechcloud-clientexec-services) | Dịch vụ quản lý & Mạng |
| [hitechcloud-clientexec-domains](https://github.com/hitechcloudvn/hitechcloud-clientexec-domains) | Tên miền |

| Đường dẫn | Việc |
|---|---|
| `src/BaseServerPlugin.php` | Lớp gốc server plugin: biến cấu hình, Create, Suspend, UnSuspend, Delete, nâng cấp, RenewUpstream, PayUpstreamInvoice |
| `src/BaseRegistrarPlugin.php` | Lớp gốc registrar: checkDomain, đăng ký, chuyển, gia hạn, nameserver, khoá, liên hệ, EPP, nhập tên miền |
| `templates/`, `bin/generate-plugin` | Khung plugin |
| `src/Testing/` | Stub ClientExec, API HTTP giả lập, bộ kiểm thử dùng chung |

**Chưa chạy trên ClientExec thật** (thương mại, không có giấy phép): lời gọi HiTechCloud đã chạy trên OTE, phần nối ClientExec kiểm thử đơn vị với stub. ClientExec không có hook gia hạn cho server plugin (gia hạn bằng thao tác RenewUpstream) và không có cách tài liệu hoá để plugin tạo sản phẩm (không có nhập sản phẩm).

## Phát triển

```bash
git clone --depth 1 -b v2.0.0 https://github.com/hitechcloudvn/hitechcloud-sdk vendor-src/hitechcloud-sdk
composer update && vendor/bin/phpunit && vendor/bin/phpstan analyse && vendor/bin/phpcs
```

## Giấy phép

MIT
