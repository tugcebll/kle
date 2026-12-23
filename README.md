# KLE - Ürün Yönetim Sistemi

KLE, Laravel kullanılarak geliştirilmiş bir ürün yönetim sistemidir. Proje kapsamında kullanıcı kayıt ve giriş işlemleri ile ürün ekleme, listeleme, görüntüleme, düzenleme ve silme işlemleri gerçekleştirilebilmektedir.

## Kullanılan Teknolojiler

- PHP 8.4
- Laravel 12
- MySQL 8.4
- Docker
- Composer
- HTML
- CSS

## Proje Özellikleri

- Kullanıcı kayıt olma (Sign Up)
- Kullanıcı giriş yapma (Login)
- Kullanıcı çıkış yapma (Logout)
- Ürün ekleme
- Ürün listeleme
- Ürün detaylarını görüntüleme
- Ürün düzenleme
- Ürün silme
- Responsive tasarım

## Kurulum ve Çalıştırma

Projeyi bilgisayarınıza indirdikten sonra proje klasöründe terminali açın.

**1. Ortam dosyasını oluşturun:**

```bash
copy .env.example .env
```

**2. Docker konteynerlerini oluşturup başlatın:**

```bash
docker compose up -d --build
```

**3. Composer paketlerini yükleyin:**

```bash
docker compose exec app composer install
```

**4. Laravel uygulama anahtarını oluşturun:**

```bash
docker compose exec app php artisan key:generate
```

**5. Veritabanı tablolarını oluşturun:**

```bash
docker compose exec app php artisan migrate
```

Proje çalıştıktan sonra tarayıcıdan aşağıdaki adrese ulaşabilirsiniz:

http://localhost:8000

## Veritabanı

Projenin veritabanı olarak MySQL kullanılmıştır. Veritabanı bağlantısı Docker üzerinden sağlanmaktadır.

## Geliştirici

KLE - Ürün Yönetim Sistemi