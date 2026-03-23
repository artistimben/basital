# X-GEAR TR (Gaming E-Ticaret Platformu) - Kurulum Talimatları

Bu proje Laravel kullanılarak geliştirilmiş modern bir oyuncu e-ticaret platformudur.
Proje, Türkçe arayüz, gelişmiş PC toplama (PC Builder) modülü, Admin paneli ve Sepet sistemlerini içerir.

## Kurulum Önkoşulları
- XAMPP (PHP 8.1+ ve MySQL)
- Composer

---

### Adım Adım XAMPP Kurulumu

**1. Veritabanı Oluşturma**
XAMPP Kontrol Panelini açın, Apache ve MySQL hizmetlerini başlatın. Tarayıcınızda `http://localhost/phpmyadmin` adresine gidin ve `basitalalisveris` adında yeni bir veritabanı oluşturun. Karakter seti olarak `utf8mb4_general_ci` seçebilirsiniz.

**2. Proje Dosyalarını Çıkarma**
Proje dosyalarının `C:\xampp\htdocs\basitalalisveris` dizininde olduğundan emin olun.

**3. .ENV Ayarları**
Proje dizininde bulunan `.env` dosyasını açarak veritabanı ayarlarını şu şekilde kontrol edin:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=basitalalisveris
DB_USERNAME=root
DB_PASSWORD=
```

**4. Bağımlılıkların Yüklenmesi (Composer)**
XAMPP Shell veya Windows Command Prompt / PowerShell üzerinden proje dizinine girin:
```bash
cd C:\xampp\htdocs\basitalalisveris
composer install
```

**5. Veritabanı Tablolarının ve Demo Verilerin Yüklenmesi (Migration & Seeder)**
Bu adımda hem veritabanı tabloları oluşturulacak, hem de demo PC toplama parçaları, kategoriler ve admin kullanıcı eklenecektir.
```bash
php artisan migrate:fresh --seed
```
*Not: Bu işlem sonucunda "Admin Kullanıcısı" (admin@eticaret.com) şifresi "password" olarak atanacaktır.*

**6. Projenin Çalıştırılması**
Son olarak, yerel geliştirme sunucusunu başlatmak için şu komutu çalıştırın:
```bash
php artisan serve
```

Tarayıcınızda [http://localhost:8000](http://localhost:8000) adresine giderek platformu inceleyebilirsiniz.

**Admin Panel Girişi:**
- E-Posta: `admin@eticaret.com`
- Şifre: `password`
- Admin paneli rotası: `http://localhost:8000/admin`

> **Not:** Sistem TailwindCSS CDN kullanacak şekilde yapılandırıldığından ek bir Node.js veya `npm run dev` komutuna gerek yoktur.
