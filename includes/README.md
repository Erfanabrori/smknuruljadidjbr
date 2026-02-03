# Struktur Layout SMK Nurul Jadid

## 📁 Organisasi File

```
smknuruljadidjbr/
├── includes/
│   ├── layout.html          ← Layout utama (header + footer)
│   ├── head.html            ← (masih ada untuk referensi)
│   ├── header.html          ← (masih ada untuk referensi)
│   └── footer.html          ← (masih ada untuk referensi)
├── js/
│   ├── main.js              ← Script utama
│   └── layout-loader.js     ← Helper untuk loading halaman dinamis
├── css/
│   └── style.css            ← Style sheet
├── index.html               ← Halaman utama (konten only)
├── about.html               ← Halaman profil (konten only)
├── courses.html             ← Halaman fasilitas (konten only)
├── team.html                ← Halaman guru (konten only)
├── testimonial.html         ← Halaman alumni (konten only)
└── contact.html             ← Halaman kontak (konten only)
```

## 🎯 Cara Menggunakan

### Opsi 1: Single Page Application (SPA)
Gunakan `layout.html` sebagai halaman utama dan muat konten secara dinamis.

**Langkah:**
1. Buka `includes/layout.html` di browser
2. Link navigasi otomatis memuat halaman dinamis ke dalam `#mainContent`

**Kelebihan:**
- Tidak perlu reload halaman
- Transisi yang smooth
- Header & Footer tidak perlu di-load ulang

### Opsi 2: Traditional Multi-Page
Tetap gunakan structure lama dengan memisahkan konten.

**Langkah:**
1. Edit setiap halaman (index.html, about.html, dll)
2. Hapus header dan footer dari file HTML
3. Hanya simpan bagian konten utama

## 📝 Format File Halaman (Konten Only)

Setiap file halaman sekarang hanya berisi konten tanpa HTML skeleton:

**Contoh: index.html**
```html
<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
        <!-- Konten carousel -->
    </div>
</div>
<!-- Carousel End -->

<!-- Service Start -->
<div class="container-xxl py-5">
    <!-- Konten service -->
</div>
<!-- Service End -->
```

## 🔧 Helper Functions

### LayoutHelper.loadPage(path, title)
Muat halaman baru dengan layout yang sudah ada.

```javascript
// Contoh penggunaan
LayoutHelper.loadPage('about.html', 'Profil - SMK Nurul Jadid');
LayoutHelper.loadPage('courses.html', 'Fasilitas - SMK Nurul Jadid');
```

### LayoutHelper.setupNavigation()
Setup otomatis untuk semua link navigasi.

```javascript
// Dijalankan otomatis saat DOMContentLoaded
// Tidak perlu dipanggil manual
```

## ✨ Keuntungan Struktur Baru

✅ **DRY (Don't Repeat Yourself)**
- Header & Footer hanya didefinisikan sekali
- Tidak perlu copy-paste di setiap halaman

✅ **Mudah Maintenance**
- Ubah header/footer sekali, semua halaman otomatis update
- Centralized CSS dan JavaScript

✅ **Lebih Cepat**
- SPA mode = tidak perlu reload halaman
- Lebih responsif dan smooth

✅ **Scalable**
- Siap untuk menambah halaman baru
- Struktur yang jelas dan terorganisir

✅ **Backward Compatible**
- File lama masih ada untuk referensi
- Bisa migrasi secara bertahap

## 🚀 Implementasi Bertahap

### Fase 1: Verifikasi
Buka `includes/layout.html` dan verifikasi layout berfungsi

### Fase 2: Konten Only
Ubah setiap halaman menjadi "konten only" (hapus header/footer)

### Fase 3: SPA Mode (Optional)
Terapkan dynamic loading dengan LayoutHelper

### Fase 4: Cleanup
Hapus duplicate header/footer dari file HTML individual

## 💡 Tips

1. **Update navigation links** - Pastikan semua link sudah benar
2. **Test di berbagai browser** - Chrome, Firefox, Safari, Edge
3. **Mobile responsive** - Verifikasi hamburger menu berfungsi
4. **Performance** - Monitor loading time dengan DevTools

## 📞 Support

Jika ada pertanyaan atau masalah, cek:
- Console browser (F12 > Console)
- Network tab untuk debug loading halaman
- CSS tidak conflict di style.css
