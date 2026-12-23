# KLE - Ürün Yönetim Sistemi

KLE, Laravel kullanılarak geliştirilmiş bir ürün yönetim sistemidir. Proje kapsamında kullanıcı kayıt ve giriş işlemleri ile ürün ekleme, listeleme, görüntüleme, düzenleme ve silme işlemleri gerçekleştirilebilmektedir.

## Kullanılan Teknolojiler

- PHP 8.4
- Laravel 12
- MySQL 8.4
- Docker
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

Docker konteynerlerini başlatmak için:

```bash
docker compose up -d --build
```

Veritabanı tablolarını oluşturmak için:

```bash
docker compose exec app php artisan migrate
```

Proje çalıştıktan sonra tarayıcıdan aşağıdaki adrese ulaşabilirsiniz:

http://localhost:8000

## Veritabanı

Projenin veritabanı olarak MySQL kullanılmıştır. Veritabanı bağlantısı Docker üzerinden sağlanmaktadır.

## Geliştirici

KLE - Ürün Yönetim Sistemi