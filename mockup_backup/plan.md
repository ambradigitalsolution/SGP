# PROJECT PLAN
# Aplikasi Affiliate Penjualan Buku Tulis
Tech Stack: Laravel + MySQL + PWA + cPanel

---

# 1. OBJECTIVE

Membangun aplikasi affiliate penjualan buku tulis dengan fitur:

- Admin sebagai pemilik usaha
- Mitra affiliate memiliki kode referral
- Tracking penjualan affiliate
- Perhitungan komisi otomatis
- Dashboard admin dan mitra
- Mobile friendly menggunakan PWA

---

# 2. TECH STACK

## Backend
- Laravel 12
- PHP 8.2+
- MySQL
- Laravel Sanctum
- Spatie Laravel Permission

## Frontend
- Blade Template
- Tailwind CSS
- Alpine.js

## Mobile
- PWA (Progressive Web App)

## Hosting
- cPanel Hosting
- SSL HTTPS
- Cron Job

---

# 3. USER ROLE

## Admin
Hak akses:
- Login admin
- Kelola produk
- Kelola mitra
- Kelola pesanan
- Kelola komisi
- Approve withdraw
- Dashboard laporan

## Mitra Affiliate
Hak akses:
- Register akun
- Login
- Mendapat kode affiliate
- Share link affiliate
- Melihat penjualan
- Melihat komisi
- Request withdraw

---

# 4. FITUR UTAMA

## Authentication
- Register
- Login
- Logout
- Reset password

## Affiliate System
- Generate kode affiliate otomatis
- Tracking referral
- Tracking penjualan
- Hitung komisi otomatis

## Product Management
- CRUD produk
- Upload gambar
- Atur harga
- Atur stok

## Order Management
- Checkout
- Simpan affiliate referral
- Status order
- Riwayat order

## Commission System
- Perhitungan komisi otomatis
- Status pending/paid
- Withdraw request

## Dashboard Admin
- Total penjualan
- Total komisi
- Total mitra
- Statistik order

## Dashboard Mitra
- Link affiliate
- Total komisi
- Riwayat penjualan
- Status withdraw

## PWA Features
- Install to home screen
- Responsive mobile
- Offline cache basic
- Splash screen
- Push notification (optional)

---

# 5. DATABASE STRUCTURE

## users
- id
- name
- email
- password
- role
- created_at

## affiliate_profiles
- id
- user_id
- affiliate_code
- total_commission
- created_at

## products
- id
- name
- slug
- description
- price
- stock
- image
- created_at

## orders
- id
- customer_name
- customer_phone
- total_price
- affiliate_user_id
- status
- created_at

## order_items
- id
- order_id
- product_id
- qty
- price

## commissions
- id
- order_id
- affiliate_user_id
- commission_amount
- status
- created_at

## withdraws
- id
- user_id
- amount
- bank_name
- account_number
- status
- created_at

---

# 6. AFFILIATE FLOW

## Alur Sistem

1. Mitra register
2. Sistem generate affiliate code
3. Mitra share link affiliate

Contoh:
https://domain.com/?ref=BUDI001

4. Customer membuka link
5. Customer checkout
6. Sistem menyimpan referral
7. Komisi dihitung otomatis
8. Admin approve pencairan

---

# 7. KOMISI

## Sistem Komisi
- Persentase default: 10%
- Komisi masuk saat order selesai
- Status:
  - pending
  - approved
  - paid

---

# 8. STRUKTUR FOLDER

```txt
app/
├── Models
├── Http
│   ├── Controllers
│   ├── Middleware
├── Services
├── Repositories

resources/
├── views
│   ├── admin
│   ├── affiliate
│   ├── auth

routes/
├── web.php
├── api.php
```

---

# 9. DEVELOPMENT PHASE

## PHASE 1 — Setup Project
- Install Laravel
- Setup authentication
- Setup role permission
- Setup database

## PHASE 2 — Affiliate System
- Generate affiliate code
- Tracking referral
- Tracking order

## PHASE 3 — Product & Order
- CRUD produk
- Checkout system
- Order management

## PHASE 4 — Commission System
- Auto commission
- Withdraw request
- Commission report

## PHASE 5 — Dashboard
- Dashboard admin
- Dashboard mitra
- Statistik

## PHASE 6 — PWA
- Install PWA package
- Manifest
- Service worker
- Mobile optimization

## PHASE 7 — Deployment
- Upload ke cPanel
- Setup SSL
- Setup cronjob
- Optimization

---

# 10. PACKAGE LARAVEL

## Authentication
composer require laravel/breeze

## Permission
composer require spatie/laravel-permission

## PWA
composer require silviolleite/laravel-pwa

---

# 11. SECURITY

- CSRF Protection
- Rate Limit Login
- Password Hashing
- Role Middleware
- Input Validation

---

# 12. FUTURE FEATURE

- WhatsApp notification
- Payment gateway
- Ongkir otomatis
- Multi level affiliate
- Mobile app Android
- Export laporan Excel/PDF

---

# 13. TARGET MVP

## MVP Version
Fitur minimal:
- Login/register
- Affiliate code
- Produk
- Checkout
- Tracking penjualan
- Komisi
- Dashboard admin
- Dashboard mitra
- PWA mobile

Estimasi development:
- 2–4 minggu

---

# 14. DEPLOYMENT

## cPanel Requirement
- PHP 8.2+
- MySQL
- SSL aktif
- Cronjob aktif

## Laravel Optimization
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

---

# 15. STATUS PROJECT

Current Status:
- [x] Frontend Mockup (Blade + Tailwind + Alpine.js) Completed & Simulated!
- Planning Backend

Next Step:
- Setup Laravel 12 Environment
- Configure Database Migrations
- Integrate Backend Controllers with Blade Views
- Setup Spatie Permission & Breeze Auth