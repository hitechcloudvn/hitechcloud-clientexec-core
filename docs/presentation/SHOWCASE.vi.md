<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Reseller Core cho ClientExec"></p>

# Showcase: HiTechCloud Reseller Core cho ClientExec

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Mã PHP dùng chung của server plugin và registrar plugin HiTechCloud cho ClientExec.

Tải về: [PowerPoint](hitechcloud-clientexec-core-vi.pptx) · [PDF](hitechcloud-clientexec-core-vi.pdf)

## Hai lớp gốc cho mười plugin

| Trước đây | Với dự án này |
| --- | --- |
| Plugin nào cũng phải lặp lại mã đặt đơn, trả tiền, báo lỗi | Mỗi plugin chỉ là một lớp ngắn trên BaseServerPlugin |
| Trả tiền lỗi khiến gói không còn mã dịch vụ | Lưu mã trước khi trả tiền, sau đó có thao tác trả tiếp |
| ClientExec không có hook gia hạn cho server plugin | RenewUpstream là một thao tác vừa gia hạn vừa trả tiền |

## Thư viện cung cấp những gì

<img src="images/features-vi.png" alt="Lớp gốc server plugin; Thao tác quản trị; Lớp gốc registrar; Sinh plugin; Bộ test dùng chung; Có trên Packagist">

## Thao tác plugin tới HiTechCloud thế nào

<img src="images/flow-vi.png" alt="ClientExec → BaseServerPlugin → Engine đại lý → User API">

## Trong repo có gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| src/BaseServerPlugin.php | Lớp gốc của chín server plugin |
| src/BaseRegistrarPlugin.php | Lớp gốc của registrar plugin |
| templates/ + bin/generate-plugin | Khung plugin và bộ sinh |
| src/Testing/ | Stub, API giả lập và test dùng chung |

## Làm việc với thư viện

1. Clone repo rồi chạy composer update
2. Chạy PHPUnit, PHPStan và PHP_CodeSniffer
3. Sinh khung plugin bằng bin/generate-plugin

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

## Tình trạng và giới hạn của nền tảng

- **Chưa chạy trên ClientExec thật.** Chưa có giấy phép. Lời gọi API đã chạy trên OTE, phần nối ClientExec kiểm bằng stub
- **Không nhập sản phẩm tự động.** ClientExec không có cách tài liệu hoá để plugin tạo sản phẩm
- **Gia hạn bằng tay.** Chạy RenewUpstream khi khách gia hạn, hoặc tự động hoá thao tác này

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-clientexec-core-vi.pdf)
