<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Reseller Core cho ClientExec: Mã PHP dùng chung của server plugin và registrar plugin HiTechCloud cho ClientExec"></p>

# HiTechCloud Reseller Core cho ClientExec

[English](README.md) · **Tiếng Việt**

Thư viện cho các plugin HiTechCloud dành cho [ClientExec](https://www.clientexec.com): chín server plugin và một registrar plugin dựa trên cùng hai lớp gốc. Thư viện bán dịch vụ [my.hitechcloud.vn](https://my.hitechcloud.vn) qua User API công khai với engine [hitechcloud-reseller-php](https://github.com/hitechcloudvn/hitechcloud-reseller-php). Zip của từng plugin đã có sẵn thư viện, chủ cửa hàng chỉ cần cài plugin.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-clientexec-core-vi.pptx), [PDF](docs/presentation/hitechcloud-clientexec-core-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Thư viện cung cấp những gì: Lớp gốc server plugin; Thao tác quản trị; Lớp gốc registrar; Sinh plugin; Bộ test dùng chung; Có trên Packagist"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="ClientExec → BaseServerPlugin → Engine đại lý → User API"></p>

## Plugin theo nhóm dịch vụ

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

## Trong repo có gì

| Đường dẫn | Việc |
|---|---|
| `src/BaseServerPlugin.php` | Lớp gốc server plugin: biến cấu hình, Create, Suspend, UnSuspend, Delete, nâng cấp, RenewUpstream, PayUpstreamInvoice |
| `src/BaseRegistrarPlugin.php` | Lớp gốc registrar: checkDomain, đăng ký, chuyển, gia hạn, nameserver, khoá, liên hệ, EPP, nhập tên miền |
| `templates/`, `bin/generate-plugin` | Khung plugin |
| `src/Testing/` | Stub ClientExec, API HTTP giả lập, bộ kiểm thử dùng chung |

## Tình trạng kiểm thử

**Chưa chạy trên ClientExec thật** (thương mại, không có giấy phép): lời gọi HiTechCloud đã chạy trên OTE, phần nối ClientExec kiểm thử đơn vị với stub. ClientExec không có hook gia hạn cho server plugin (gia hạn bằng thao tác RenewUpstream) và không có cách tài liệu hoá để plugin tạo sản phẩm (không có nhập sản phẩm).

## Phát triển

```bash
composer update && vendor/bin/phpunit && vendor/bin/phpstan analyse && vendor/bin/phpcs
```

## Giấy phép

MIT

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.vi.md)
