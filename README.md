# Mid Semester Project - Admin Panel Minimarket Kelompok 8

Project ini merupakan tugas **Mid Semester Project** untuk mata kuliah **Pemrograman Web Lanjut**.  

**Dosen Pengampu:**  
**Finsa Nurpandi, S.T., M.T.**
--

## Identitas Project

- **Nama Project:** Admin Panel Minimarket
- **Jenis Project:** Mid Semester Project (components)
- **Mata Kuliah:** Pemrograman Web Lanjut
- **Kelompok:** Kelompok 8

---

## Anggota Kelompok 8

1. **Santy Rahmawati** — **5520123143**  
   Ketua Kelompok

2. **Wildan Dwi Sutresno** — **5520123146**

3. **Hadi Abdurrosid** — **5520123133**

---

## Deskripsi Singkat

Project ini dikembangkan sebagai simulasi antarmuka admin untuk pengelolaan data minimarket.  
Tampilan disusun menggunakan **Laravel Blade** dengan dukungan **Tailwind CSS**.

Admin panel ini memuat komponen utama yang menjadi syarat tugas, yaitu:
- Header
- Sidebar / Menu Navigasi
- Content
- Footer
Selain itu, beberapa halaman tambahan juga dikembangkan sebagai bagian dari penyempurnaan antarmuka admin panel.

---

## Redesign Interface

Project ini mengalami redesign untuk merapikan layout, meningkatkan konsistensi komponen, dan membuat tampilan admin panel lebih terstruktur.

## Teknologi yang Digunakan

- **Laravel**
- **Tailwind CSS**
- **Blade Template Engine**
- **MySQL**
- **Laragon**
- **phpMyAdmin**
- **Vite**
- **Git & GitHub**

---

## Fitur Utama
- Dashboard Admin
- Header
- Sidebar Navigation
- Footer
- Halaman Produk
- Halaman Stok Barang
- Halaman Transaksi
- Halaman Laporan
- Halaman Pegawai
- Halaman Logout
- Struktur Blade modular

---

## Branch dan Pembagian Tugas

### Branch Utama
- `main`

### Core & Setup
- `feat/setup-core` → **Santy Rahmawati**

### Layout
- `feat/layout-header` → **Hadi Abdurrosid**
- `feat/layout-sidebar` → **Wildan Dwi Sutresno**

### Pages
- `feat/pages-transaksi` → **Santy Rahmawati**
- `feat/pages-laporan` → **Santy Rahmawati**

- `feat/pages-produk` → **Hadi Abdurrosid**
- `feat/pages-stok-barang` → **Hadi Abdurrosid**
- `feat/pages-logout` → **Hadi Abdurrosid**

- `feat/pages-dashboard` → **Wildan Dwi Sutresno**
- `feat/pages-pegawai` → **Wildan Dwi Sutresno**

---

## Struktur Folder yang Dikerjakan

```text
project-midpanel-kelompok8/

app/
└── Http/
    └── Controllers/
        └── DashboardController.php
            --> Santy Rahmawati (5520123143)
            --> Branch: feat/setup-core

routes/
└── web.php
    --> Santy Rahmawati (5520123143)
    --> Branch: feat/setup-core

resources/
├── css/
│   └── app.css
│       --> Santy Rahmawati (5520123143)
│       --> Branch: feat/setup-core
│
├── js/
│   └── app.js
│       --> Santy Rahmawati (5520123143)
│       --> Branch: feat/setup-core
│
└── views/
    ├── layouts/
    │   └── app.blade.php
    │       --> Hadi Abdurrosid (5520123133)
    │       --> Branch: feat/layout-header
    │
    ├── components/
    │   ├── header.blade.php
    │   │   --> Hadi Abdurrosid (5520123133)
    │   │   --> Branch: feat/layout-header
    │   │
    │   ├── sidebar.blade.php
    │   │   --> Wildan Dwi Sutresno (5520123146)
    │   │   --> Branch: feat/layout-sidebar
    │   │
    │   └── footer.blade.php
    │       --> Wildan Dwi Sutresno (5520123146)
    │       --> Branch: feat/layout-sidebar
    │
    └── pages/
        ├── dashboard.blade.php
        │   --> Wildan Dwi Sutresno (5520123146)
        │   --> Branch: feat/pages-dashboard
        │
        ├── produk.blade.php
        │   --> Hadi Abdurrosid (5520123133)
        │   --> Branch: feat/pages-produk
        │
        ├── stok-barang.blade.php
        │   --> Hadi Abdurrosid (5520123133)
        │   --> Branch: feat/pages-stok-barang
        │
        ├── transaksi.blade.php
        │   --> Santy Rahmawati (5520123143)
        │   --> Branch: feat/pages-transaksi
        │
        ├── laporan.blade.php
        │   --> Santy Rahmawati (5520123143)
        │   --> Branch: feat/pages-laporan
        │
        ├── pegawai.blade.php
        │   --> Wildan Dwi Sutresno (5520123146)
        │   --> Branch: feat/pages-pegawai
        │
        └── logout.blade.php
            --> Hadi Abdurrosid (5520123133)
            --> Branch: feat/pages-logout
