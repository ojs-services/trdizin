# Changelog

Bu dosya, TRDizin JSON Export eklentisinin OJS 3.3 hattındaki (`ojs-3.3` dalı) sürüm geçmişini tutar.
OJS 3.5 hattı için `ojs-3.5` dalındaki `CHANGELOG.md`'ye bakın.

## 3.3.0.2 — 2026-11-28 — ojs3.3

- Dil yedeği: eklentinin çevirisi olmayan arayüz dillerinde metinler ham anahtar yerine İngilizce görünür.
- Güncellemeden sonra yeni metinlerin hemen görünmesi için eklenti kendi derlenmiş dil kopyasını yeniler.
- Yanlış paket koruması: bu paket OJS 3.4 ve sonrasında açılırsa hata vermez, listede "yanlış paket" uyarısı gösterir.
- Dışa aktarma yalnız önizleme formundan (POST + CSRF) ve yalnız yayımlanmış sayılar için yapılır; sayfalar dergi yöneticisi ve site yöneticisiyle sınırlıdır.
- Komut satırı dışa aktarması ayarlardaki varsayılan konu alanlarını da yazar.
- `<compatibility>` 3.3.0.x; README_TR.md adı, LICENSE dosyası, README'de konu sayısı 197.

## 3.3.0.1 — 2026-10-13 — ojs3.3

Dışa aktarılan her makaleye yayın tarihi (`publishDate`) eklendi; TRDizin'in sürekli yayın
modeli bu alanı zorunlu tutuyor. Önizlemede tarih gösterilir, eksikse uyarı verilir.

## 3.3.0.0 — 2026-09-02 — ojs3.3

Sürüm numaralandırması, eklentinin hedeflediği OJS sürümünü birebir takip edecek şekilde
değiştirildi (önceki 1.1.1 → 3.3.0.0). Fonksiyonel değişiklik yok — v1.1.1 ile aynı özellikler.

## 1.1.1 — 2026-09-02

Referans numaralandırma temizliği: yazarların elle yapıştırdığı kaynakça listelerinde kalan
numaralandırma kalıntılarını ("1)", "1.", "1-") ve tek başına kalan "References:"/"Kaynakça"
başlık satırlarını otomatik temizler. Uyarı kırılımı (eksik veri türüne göre sayım rozetleri).
Makale sayfası linki. CSS/JS cache-busting.

## 1.1.0 — 2026-06-16

Seçmeli makale export'u — önizleme sayfasında checkbox'larla makale seçip sadece seçilenleri
indirme.

## 1.0.0 — 2026-03-03

İlk sürüm.
