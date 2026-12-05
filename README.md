# KolaySMS for OpenCart 4.x

[KolaySMS](https://kolaysms.com.tr) üzerinden sipariş durumu ve isteğe bağlı yönetici yeni sipariş SMS’i gönderen bir OpenCart 4 eklentisi.

An OpenCart 4 extension that sends customer order-status SMS and an optional admin new-order SMS through [KolaySMS](https://kolaysms.com.tr).

**Bir KolaySMS hesabı ve API anahtarı gerekir.** Bu eklenti OpenCart Ltd ile bağlı değildir.

A **KolaySMS account and API token are required**. This extension is not affiliated with OpenCart Ltd.

**OpenCart 3.x bu pakette yoktur.** 3.x için farklı arşiv yapısı (`upload/` + `install.xml`, isim alanı yok) gerekir; eksik bir 3.x zip’i uydurulmadı.

---

## Türkçe

### Nedir?

Sipariş geçmişi güncellenince müşteriye, ilk kayıtta (açıksa) yöneticiye SMS gönderir. Müşteri kaydında OTP **1.0.0’da yoktur** (v2 için planlanmıştır).

### Özellikler

- Yönetim: Eklentiler → Eklentiler → Modüller → KolaySMS
- API anahtarı (kaydedildikten sonra yeniden gösterilmez)
- Durum başına düzenlenebilir müşteri şablonları ve yönetici yeni sipariş şablonu
- Test SMS’i ve gönderim günlüğü
- **ASCII kipi varsayılan olarak açık.** KolaySMS UTF-8 kabul eder; teslimat operatöre bağlı olabilir
- Birlikte verilen `kolaysms-php` istemcisi (`905XXXXXXXXX`, `ID:` başarı ayrıştırması)
- Yönetim arayüzü İngilizce ve Türkçe

### Gereksinimler

- OpenCart 4.x (duman testi OpenCart 4.1.0.4 ile yapıldı)
- PHP, OpenCart’ın gerektirdiği sürüm (4.x için genelde 8.1+)
- https://kolaysms.com.tr hesabı, API anahtarı ve kredi

### Kurulum

1. GitHub Sürümler sayfasındaki `kolaysms.ocmod.zip` dosyasını **Eklentiler → Yükleyici** ile yükleyin (dosya adını değiştirmeyin; OpenCart bunu klasör adı olarak kullanır).
2. Paketi kurun, sonra **Eklentiler → Eklentiler → Modüller** altında **KolaySMS** eklentisini kurup etkinleştirin.
3. API anahtarını girip şablonları kaydedin.

Arşivin kökünde `install.json`, `admin/`, `catalog/` ve `system/` olmalıdır (sarmalayıcı klasör olmamalıdır).

### Yapılandırma

Token, ASCII kipi, durum şablonları, yönetici yeni sipariş SMS’i ve test gönderimi formdadır.

### Kullanım ve yer tutucular

`{order_id}`, `{firstname}`, `{lastname}`, `{telephone}`, `{email}`, `{status}`, `{total}`, `{currency}`, `{store_name}`, `{comment}`, `{date}`

Olay: `catalog/model/checkout/order.addHistory/after`. API `https://kolaysms.com.tr/api/send` adresine gider. Başarı: HTTP 2xx **ve** `ID:<ileti kimliği>`.

### Durum / Status

Sürüm **1.0.0**. Bu ortamda `php -l` temizdir; birim testleri 38 test / 71 iddiadır. OpenCart **4.1.0.4** komut satırı kurulumu üzerine eklenti kopyalanıp, taklit HTTP ile `handleHistory()` çağrılarak duman testi **geçti** (müşteri + yönetici SMS, numara normelleştirme, ASCII, günlük, anahtar günlükte yok). Yönetim arayüzünden tıklayarak yükleme yolu denenmedi. OpenCart 3 çalıştırılmadı. Kayıt OTP’si yoktur. **Gerçek SMS gönderimi test edilmedi.**

### Lisans

GPL-3.0-or-later. `LICENSE` dosyasına bakın.

---

## English

### What it is

An OpenCart 4 module for customer order-status SMS and an optional admin new-order SMS. Registration OTP is **not in 1.0.0** (planned for v2). **OpenCart 3.x is not included.**

### Features

- Settings under Extensions → Extensions → Modules → KolaySMS
- API token is not re-displayed after save
- Editable per-status customer templates and an admin new-order template
- Test SMS and a sent-message log
- **ASCII mode on by default.** KolaySMS accepts UTF-8, but delivery can depend on the operator
- Bundled `kolaysms-php` client
- English and Turkish admin language files

### Requirements

- OpenCart 4.x (smoke-tested on 4.1.0.4)
- PHP as required by that OpenCart version (typically 8.1+)
- A KolaySMS account, API token and credits at https://kolaysms.com.tr

### Installation

Upload `kolaysms.ocmod.zip` from GitHub Releases in **Extensions → Installer** (do not rename the file), install the package, then install and enable **KolaySMS** under Modules. The zip root must contain `install.json`, `admin/`, `catalog/` and `system/` (no wrapper folder).

### Configuration and placeholders

Same placeholders as above. The event is `catalog/model/checkout/order.addHistory/after`. Success is HTTP 2xx **and** `ID:<message id>`.

### Durum / Status

Version **1.0.0**. In this workspace, `php -l` was clean and unit tests were 38 tests / 71 assertions. A hook smoke test on a CLI-installed OpenCart **4.1.0.4** shop, with HTTP mocked, **passed** (customer + admin SMS, number normalisation, ASCII, log rows, token not stored). The admin installer click-path was not exercised. OpenCart 3 was not run. Registration OTP is absent. **Real SMS sending was not tested.**

### License

GPL-3.0-or-later. See `LICENSE`.

---

## 💝 Destekle / Support

Eğer bu proje sana yararlı olduysa, lütfen destekle:

- **Bağış**: [nowpayments.io/donation/tapsin](https://nowpayments.io/donation/tapsin)
- **GitHub Sponsor**: [Sponsor olmak için tıkla](https://github.com/sponsors/tapsin)
- **Ko-fi**: [Ko-fi.com/tapsin](https://ko-fi.com/tapsin)
- ⭐ **GitHub'da yıldız ver** — Gratis ve yardımcı! 
