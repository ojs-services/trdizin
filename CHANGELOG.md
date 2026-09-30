# Changelog

Bu dosya, TRDizin JSON Export eklentisinin OJS 3.5 hattındaki (`ojs-3.5` dalı) sürüm geçmişini tutar.
OJS 3.3 hattı için `ojs-3.3` dalındaki `CHANGELOG.md`'ye bakın.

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
