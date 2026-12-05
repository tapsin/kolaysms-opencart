Write an OpenCart 4 admin language file (PHP) for the KolaySMS module, Turkish (tr-tr).
Output ONLY the PHP file.

Rules:
- Start with <?php
- Use the $_['key'] = 'value'; format
- Single-quoted PHP strings; escape inner single quotes
- Natural Turkish, not word-for-word awkward calques
- No functions, no closing ?>

Translate these English keys into Turkish (keep the key names in English):

heading_title = KolaySMS
text_extension = Eklentiler
text_success = Başarılı: KolaySMS ayarları kaydedildi!
text_edit = KolaySMS ayarları
text_log = Gönderim günlüğü
text_token_saved = Kayıtlı (korumak için boş bırakın)
text_placeholders = Yer tutucular: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {comment}, {date}
text_test_sent = Test SMS’i başarıyla gönderildi.
text_test_failed = Test SMS’i gönderilemedi. Anahtarı, telefon numarasını ve günlüğü kontrol edin.
text_no_logs = Günlük kaydı bulunamadı.
text_confirm_clear = Tüm günlük temizlensin mi?
text_otp_v2 = Müşteri kaydında telefonla OTP doğrulaması sonraki bir sürümde planlanmıştır.
help_token = API anahtarınızı <a href="https://kolaysms.com.tr" target="_blank" rel="noopener">kolaysms.com.tr</a> adresinden alın. KolaySMS hesabı gerekir. Kayıtlı anahtarı korumak için alanı boş bırakın.
help_ascii_mode = KolaySMS UTF-8 kabul eder; ancak bazı operatörler Türkçe karakter içeren iletileri teslim etmeyebilir. Vurgu işaretli metnin ulaştığını doğrulamadıysanız bu seçeneği açık bırakın. UTF-8 olarak değiştirmeden göndermek için işaretini kaldırın. ASCII kipi önerilen varsayılandır.
entry_status = Durum
entry_token = API anahtarı
entry_ascii_mode = Türkçe karakterleri ASCII’ye dönüştür (önerilen varsayılan)
entry_admin_phone = Yönetici telefonu (yeni sipariş SMS’i)
entry_admin_new_order = Yeni siparişte yönetici telefonuna SMS gönder
entry_admin_template = Yönetici yeni sipariş şablonu
entry_status_templates = Sipariş durumuna göre müşteri SMS şablonları (atlamak için boş bırakın)
entry_log_enabled = Gönderilen iletilerin günlüğünü tut
entry_test_phone = Test telefon numarası
button_test = Test SMS’i gönder
button_clear_log = Günlüğü temizle
column_date = Tarih
column_phone = Telefon
column_status = Durum
column_context = Bağlam
column_message = İleti
column_message_id = İleti kimliği
column_error = Hata
error_permission = Uyarı: KolaySMS’i değiştirme izniniz yok!
error_phone = Geçersiz Türkiye cep numarası.
error_token = API anahtarı eksik.
error_message = İleti boş.

Use the provided Turkish texts (you may only polish grammar). Keep HTML in help_token unchanged except for surrounding sentence already given.
