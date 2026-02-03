# SMK Nurul Jadid - Dokumentasi Struktur PHP

## 📋 Ringkasan
Website SMK Nurul Jadid telah dikonversi dari HTML murni menjadi aplikasi PHP dengan struktur yang rapi dan mudah dimaintain.

## 📁 Struktur Folder

```
smknuruljadidjbr/
├── index.php                    ← Entry point utama
├── .htaccess                    ← URL rewriting rules
│
├── app/
│   ├── config/
│   │   └── config.php          ← Konfigurasi aplikasi
│   │
│   ├── helpers/
│   │   └── Helper.php          ← Fungsi-fungsi helper
│   │
│   ├── views/
│   │   └── layouts/
│   │       ├── layout.php       ← Template utama (header + content + footer)
│   │       ├── header.php       ← Navbar component
│   │       └── footer.php       ← Footer component
│   │
│   └── pages/
│       ├── home.php            ← Halaman beranda
│       ├── about.php           ← Halaman profil
│       ├── courses.php         ← Halaman fasilitas
│       ├── team.php            ← Halaman guru & pegawai
│       ├── testimonial.php     ← Halaman alumni
│       ├── blog.php            ← Halaman pengumuman
│       ├── contact.php         ← Halaman kontak
│       └── 404.php             ← Halaman error 404
│
├── css/                         ← Stylesheet
│   ├── bootstrap.min.css
│   └── style.css
│
├── js/                          ← JavaScript files
│   ├── main.js
│   └── layout-loader.js
│
├── img/                         ← Images
│   ├── carousel-1.jpg
│   ├── carousel-2.jpg
│   ├── about.jpg
│   ├── course-1.jpg
│   ├── cat-1.jpg, cat-2.jpg, cat-3.jpg, cat-4.jpg
│   ├── team-1.jpg, team-2.jpg, team-3.jpg, team-4.jpg
│   ├── testimonial-1.jpg, testimonial-2.jpg, testimonial-3.jpg, testimonial-4.jpg
│   └── icon/
│       ├── LOGO MI NJ.png
│       └── favicon.ico
│
├── lib/                         ← External libraries
│   ├── animate/
│   ├── easing/
│   ├── owlcarousel/
│   └── waypoints/
│
└── includes/                    ← File lama (untuk referensi)
    ├── layout.html
    ├── head.html
    ├── header.html
    ├── footer.html
    └── README.md
```

## 🔧 Bagaimana Cara Kerjanya

### 1. Entry Point (index.php)
File utama yang di-load setiap kali user membuka website.
```php
// Load configuration
require_once './app/config/config.php';

// Load helpers
require_once './app/helpers/Helper.php';

// Include main layout
include './app/views/layouts/layout.php';
```

### 2. Configuration (app/config/config.php)
Berisi:
- URL dan path settings
- Menu items
- School information
- Page validation

### 3. Helper Functions (app/helpers/Helper.php)
Menyediakan helper functions:
- `url()` - Generate URL
- `asset()` - Load asset file
- `isActive()` - Check active page
- `getPageTitle()` - Get page title
- `renderHeader()` - Render navbar
- `renderFooter()` - Render footer
- `renderPage()` - Render page content

### 4. Main Layout (app/views/layouts/layout.php)
Template utama yang berisi:
- HTML skeleton (head, body)
- Render header
- Render main content
- Render footer
- Load semua CSS dan JS

### 5. Page Components
Setiap halaman adalah file PHP terpisah di folder `app/pages/`:
- `home.php` - Carousel, services, about, courses, testimonials
- `about.php` - Profil sekolah
- `courses.php` - Fasilitas
- `team.php` - Daftar guru & pegawai
- `testimonial.php` - Testimoni alumni
- `blog.php` - Pengumuman & berita
- `contact.php` - Formulir kontak
- `404.php` - Halaman error

## 🔗 URL Routing

Routing dilakukan melalui parameter `?page=`:

| URL | Halaman |
|-----|---------|
| `/smknuruljadidjbr/` atau `/?page=home` | Home |
| `/?page=about` | Profil |
| `/?page=courses` | Fasilitas |
| `/?page=team` | Guru & Pegawai |
| `/?page=testimonial` | Alumni |
| `/?page=blog` | Pengumuman |
| `/?page=contact` | Kontak |

## 💡 Keuntungan Struktur PHP

### ✅ DRY Principle (Don't Repeat Yourself)
- Header & footer hanya didefinisikan 1 kali
- Configuration terpusat di satu file
- Perubahan di satu tempat, otomatis update di semua halaman

### ✅ Maintainability
- Struktur folder yang jelas dan terorganisir
- File-file terpisah sesuai fungsinya
- Mudah untuk menambah halaman baru

### ✅ Scalability
- Siap untuk menambah fitur seperti database
- Siap untuk menambah admin panel
- Mudah untuk integrasi dengan backend

### ✅ Security
- Input validation
- URL validation (tidak bisa directory traversal)
- Server-side page rendering

### ✅ Performance
- Server-side rendering (tidak perlu JavaScript untuk loading)
- Optimized asset loading
- Proper HTTP caching headers

## 🚀 Cara Menambah Halaman Baru

### Langkah 1: Buat file page
Buat file baru di `app/pages/nama-halaman.php` dengan konten halaman:
```php
<!-- Konten halaman di sini -->
<div class="container">
    <h1>Halaman Baru</h1>
</div>
```

### Langkah 2: Update config
Edit `app/config/config.php` dan tambahkan:
```php
'nama-halaman' => [
    'label' => 'Label Menu',
    'url' => '?page=nama-halaman'
]
```

### Langkah 3: Update menu di header.php
Edit `app/views/layouts/header.php` dan tambahkan link:
```php
<a href="<?= url('?page=nama-halaman') ?>" class="nav-item nav-link">Label Menu</a>
```

### Langkah 4: Update allowed pages
Edit `app/config/config.php` dan tambahkan ke array:
```php
$allowedPages = ['home', 'about', ..., 'nama-halaman'];
```

## 🔒 Security Features

1. **URL Validation** - Hanya halaman yang ada di `$allowedPages` yang bisa diakses
2. **Directory Traversal Prevention** - Tidak bisa mengakses file di luar folder pages
3. **Proper Headers** - Caching headers yang tepat
4. **Input Sanitization** - Form inputs di-validate

## 📱 Responsive Design
Website fully responsive dan mobile-friendly dengan Bootstrap 5.

## 🎨 Custom Styling
File `css/style.css` berisi custom styling untuk:
- Navbar styling
- Color scheme (biru putih)
- Typography (Poppins font)
- Animations dan transitions

## 🔍 SEO Friendly
- Dynamic page titles
- Proper HTML semantics
- Meta tags di setiap halaman
- Clean URLs

## 📝 Catatan Penting

1. **Apache mod_rewrite** harus diaktifkan untuk URL rewriting
2. **PHP 7.0+** minimum requirement
3. **Folder permissions** - Pastikan folder `app/` bisa di-read oleh web server
4. **Asset paths** - Semua asset path relatif dari root folder

## 🐛 Troubleshooting

### Halaman tidak ditemukan (404)
- Pastikan file page ada di `app/pages/`
- Pastikan nama halaman ada di `$allowedPages` di config.php
- Check browser console untuk JavaScript errors

### URL tidak berfungsi
- Pastikan .htaccess sudah di-upload
- Check Apache mod_rewrite sudah enabled
- Test dengan parameter ?page= jika URL rewriting tidak bekerja

### Asset tidak ter-load
- Pastikan folder `css/`, `js/`, `img/`, `lib/` ada
- Check file permissions
- Buka browser DevTools (F12) untuk melihat error

## 📞 Support

Untuk pertanyaan atau bantuan, silakan:
1. Check console browser (F12)
2. Check network tab untuk debug loading
3. Verify file permissions
4. Check .htaccess configuration

---
**Created for SMK Nurul Jadid - 2026**
