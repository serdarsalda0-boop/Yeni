# 🚀 HIZLI KURULUM

## Windows
```bash
install.bat
```

## Linux/Mac
```bash
chmod +x install.sh
./install.sh
```

## Manual Kurulum (3 adım)

### 1️⃣ Bağımlılıkları Yükle
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 2️⃣ Veritabanı Ayarla
```bash
# MySQL'i aç
mysql -u root -p
CREATE DATABASE soru_cevap_platformu CHARACTER SET utf8mb4;
exit;

# Şemayı yükle
mysql -u root -p soru_cevap_platformu < database/schema.sql
```

### 3️⃣ Admin Oluştur & Sunucuyu Başlat
```bash
php artisan tinker
```

**Kopyala-Yapıştır:**
```php
$admin = new App\Models\User(['username' => 'admin', 'email' => 'admin@example.com', 'password' => bcrypt('admin123'), 'badge' => 'Expert', 'points' => 1000]);
$admin->save();
exit;
```

**Sunucuyu Başlat:**
```bash
php artisan serve
```

---

## 🔐 ADMIN GİRİŞİ

**URL:** http://localhost:8000/admin/dashboard

📧 **Email:** admin@example.com
🔑 **Şifre:** admin123

---

## 📊 ADMIN PANEL ÖZELLİKLERİ

✅ Dashboard - İstatistikler
✅ Kullanıcı Yönetimi - Listele/Sil
✅ Soru Yönetimi - Listele/Sil
✅ Cevap Yönetimi - Listele/Sil
✅ Arama Fonksiyonu

---

## 🎯 HERHANGİ SORUN?

Kurulum sırasında sorun olursa:
1. `.env` dosyasını kontrol et (DB ayarları)
2. MySQL'in çalıştığından emin ol
3. PHP sürümünü kontrol et (8.0+)
4. Composer güncel mi kontrol et

**Hata mesajını paylaş, çözerim!** 🆘
