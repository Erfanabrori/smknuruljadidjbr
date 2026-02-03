# Admin Panel Terpisah

Admin panel untuk SMK Nurul Jadid telah **dipisahkan dari web utama** ke folder terpisah.

## 📍 Lokasi Admin Panel

**Folder:** `smknuruljadidjbr_admin/`
**URL:** `http://localhost/smknuruljadidjbr_admin/public/`

## ✨ Keuntungan Pemisahan

1. **Struktur yang Lebih Rapi**
   - Admin dan web terpisah dalam folder berbeda
   - Lebih mudah untuk maintenance
   - Scalability yang lebih baik

2. **Security**
   - Admin logic terpisah dari public web
   - Lebih mudah untuk menerapkan security measures
   - Dapat dikonfigurasi dengan rules terpisah

3. **Performance**
   - Web utama tidak perlu load admin modules
   - Admin panel dapat dioptimasi secara independen

4. **Maintenance**
   - Tim dapat bekerja pada admin dan web secara paralel
   - Deployment lebih mudah dan controlled

## 🔐 Login Admin Panel

**Username:** `admin`  
**Password:** `admin123`

> ⚠️ **PENTING:** Ubah kredensial default pada production!

## 📂 Struktur

```
smknuruljadidjbr/           # Web Publik
├── app/
├── public/
├── css/
├── img/
└── js/

smknuruljadidjbr_admin/     # Admin Panel Terpisah
├── public/
│   ├── index.php           # Entry point
│   └── assets/
├── app/
│   ├── config/
│   ├── helpers/
│   ├── pages/
│   └── views/
└── README.md
```

## 🔗 Link dari Web Utama

Untuk menambahkan link ke admin panel di web utama, gunakan:

```php
<?= ADMIN_PANEL_URL ?>
```

## 📋 File-file yang Dipindahkan

Berikut adalah file-file admin yang dulunya tercampur dengan web:

- `admin_login.php` → `smknuruljadidjbr_admin/app/pages/admin_login.php`
- `admin_dashboard.php` → `smknuruljadidjbr_admin/app/pages/admin_dashboard.php`
- Admin helper functions → `smknuruljadidjbr_admin/app/helpers/Helper.php`

## 🚀 Next Steps

1. Lihat dokumentasi lengkap di `smknuruljadidjbr_admin/README.md`
2. Implementasikan fitur manajemen konten
3. Integrasikan dengan database
4. Terapkan security measures yang lebih ketat
5. Setup environment variables untuk production

## 📝 Catatan

- Web publik (`smknuruljadidjbr/`) berjalan normal tanpa admin features
- Admin panel (`smknuruljadidjbr_admin/`) adalah aplikasi standalone
- Kedua aplikasi dapat di-develop dan deploy secara independen
- Database dapat dishare jika diperlukan integrasi data
