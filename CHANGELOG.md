# Changelog

Bu dosya, TRDizin JSON Export eklentisinin OJS 3.5 hattındaki (`ojs-3.5` dalı) sürüm geçmişini tutar.
OJS 3.3 hattı için `ojs-3.3` dalındaki `CHANGELOG.md`'ye bakın.

## 3.5.0.2 — 2026-11-28 — ojs3.5

- Dil yedeği: eklentinin çevirisi olmayan arayüz dillerinde metinler ham anahtar yerine İngilizce görünür.
- Yanlış paket koruması: bu paket OJS 3.3'e yüklenirse hata vermez, listede "yanlış paket" uyarısı gösterir ve sürüm kaydını onarır; OJS 3.3 paketi ardından sorunsuz kurulur.
- Dışa aktarma yalnız önizleme formundan (POST + CSRF) ve yalnız yayımlanmış sayılar için yapılır; sayfalar dergi yöneticisi ve site yöneticisiyle sınırlıdır.
- Komut satırı dışa aktarması ayarlardaki varsayılan konu alanlarını da yazar.
- `<compatibility>` 3.5.0.x; README_TR.md adı, LICENSE dosyası, README'de konu sayısı 197.

## 3.5.0.1 — 2026-10-13 — ojs3.5

Dışa aktarılan her makaleye yayın tarihi (`publishDate`) eklendi; TRDizin'in sürekli yayın
modeli bu alanı zorunlu tutuyor. Önizlemede tarih gösterilir, eksikse uyarı verilir.

## 3.5.0.0 — 2026-09-02 — ojs3.5

İlk OJS 3.5 portu. Namespace'li sınıflar, PSR-4 dosya düzeni, yeni repository tabanlı veri API'leri
(`Repo::issue()`, `Repo::submission()`, `Repo::section()`, `Repo::author()`) — OJS 3.3'teki
Services/DAO çağrılarının yerini aldı. Anahtar kelimeler artık doğrudan Publication verisinden
okunuyor, yazar kurum bilgisi yeni çoklu-kurum erişimcisini kullanıyor. Locale dizinleri BCP-47
koduna taşındı (`en`, `tr`). Hiçbir yerden çağrılmayan ve dayandığı temel sınıfı 3.5'te kalkmış
olan `filter/` sınıfları kaldırıldı.

Aynı özellik setiyle, OJS 3.3 hattıyla (3.3.0.0) eş zamanlı yayınlandı. Gerçek bir OJS 3.5.0.3
kurulumunda çok makaleli bir sayı üzerinden (önizleme, ayarlar formu, web ve CLI export) uçtan
uca doğrulandı.
