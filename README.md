# WebGIS Pemetaan Coffee Shop Jakarta Barat (Shelby's Company)

[![PHP](https://img.shields.io/badge/PHP-%3E%3D%207.2-blue.svg)](https://www.php.net/)
[![Framework](https://img.shields.io/badge/Framework-CodeIgniter%203-red.svg)](https://codeigniter.com/)
[![GIS Engine](https://img.shields.io/badge/GIS%20Engine-Leaflet.js%201.x-brightgreen.svg)](https://leafletjs.com/)
[![Data Format](https://img.shields.io/badge/Data%20Format-GeoJSON-orange.svg)](https://geojson.org/)

Aplikasi **WebGIS (Sistem Informasi Geografis Berbasis Web)** interaktif untuk pemetaan dan visualisasi persebaran **Coffee Shop / Cafe di wilayah Jakarta Barat**. Aplikasi ini mengintegrasikan framework **CodeIgniter 3** dengan library pemetaan **Leaflet.js**, serta dilengkapi dengan antarmuka web company profile bertema **"Shelby's Company"**.

Proyek ini dikembangkan untuk memenuhi tugas mata kuliah **Aplikasi GIS (Semester 7)**.

---

## 👨‍💻 Informasi Pengembang

* **Nama**: Ikhsanul Ahnaf Fauzan
* **NIM**: 11210930000114
* **Mata Kuliah**: Aplikasi GIS / WebGIS (Semester 7)

---

## 🚀 Fitur Utama

### 1. Peta Interaktif WebGIS (Leaflet.js)
* **Pilihan Base Layer (Peta Dasar)**:
  * Google Satellite Hybrid
  * Esri World StreetMap
  * Google Maps Standard
  * Google Roads
* **Layer Data Spasial Tematik**:
  * **Titik Sebaran Cafe di Jakarta Barat**: Dilengkapi custom icon marker dan popup detail (Nama Cafe, Alamat Jalan, Kelurahan, Kecamatan, dan Foto Cafe).
  * **Poligon Batas Wilayah**: Batasan administratif Kota Jakarta Barat dan batas Kelurahan.
  * **Poligon Provinsi se-Indonesia**: Pembagian wilayah provinsi dengan styling tematik.
  * **Layer Fasilitas & Lingkungan Tambahan**: Jaringan sungai dan fasilitas kesehatan (Rumah Sakit Umum, Poliklinik, Puskesmas).
* **Alat Navigasi & Widget GIS**:
  * 🧭 **Arah Mata Angin (Compass)**
  * 📏 **Skala Peta (Map Scale)** dinamis (metrik)
  * 📍 **Koordinat Real-Time** (menampilkan posisi Latitude & Longitude kursor)
  * 🔍 **Pencarian Lokasi (Geocoder)**
  * 🛰️ **GPS Geolocation (Locate Control)** untuk menemukan posisi pengguna saat ini
  * 🗺️ **MiniMap / Overview Map** di pojok kanan bawah
  * ➕➖ **Custom ZoomBar** kontrol perbesaran peta

### 2. Antarmuka Web Company Profile ("Shelby's Company")
* **Home**: Halaman beranda dengan desain modern, informasi keunggulan, dan profil singkat.
* **Map**: Integrasi peta GIS secara fullscreen dan responsif.
* **CoffeeShop / Course**: Informasi katalog varietas kopi nusantara (Arabika Gayo, Kintamani, Mandailing, Toraja, Robusta) dan mitra mesin kopi (La Marzocco, Otten, Excelso, Nescafe).
* **About Us**: Profil pengembang dan latar belakang perusahaan/website.

---

## 🛠️ Tech Stack & Library

* **Backend**: PHP (Framework **CodeIgniter 3.1.11**)
* **Frontend Web**: HTML5, CSS3, JavaScript, Bootstrap 4, Font Awesome, Owl Carousel
* **GIS Engine & Plugins**:
  * [Leaflet.js](https://leafletjs.com/)
  * `Leaflet.Coordinates`
  * `Control.MiniMap`
  * `L.Control.ZoomBar`
  * `leaflet.groupedlayercontrol`
  * `leaflet-locatecontrol`
  * `leaflet-control-geocoder`
* **Data Spasial**: Format **GeoJSON** (`.geojson`) yang diproses melalui **QGIS**

---

## 📁 Struktur Direktori

```text
Project-GIS App/
├── application/
│   ├── config/              # Konfigurasi CodeIgniter (routes, config, autoload)
│   ├── controllers/
│   │   ├── Home.php         # Controller modul peta WebGIS
│   │   └── Web.php          # Controller utama web company profile
│   └── views/
│       ├── layout/          # Template modular (header, nav, content, footer)
│       ├── web/             # Halaman web (home, map, course, aboutus)
│       └── peta_leaflet.php # Script utama inisialisasi peta Leaflet & layer GeoJSON
├── assets/
│   ├── cafe_jakbar.geojson  # Data spasial titik lokasi coffee shop
│   ├── jakartabarat.geojson # Data batas administratif Jakarta Barat
│   ├── kelurahan.geojson    # Data batas kelurahan
│   ├── provinsi_poligon.geojson
│   ├── template/            # File JS/CSS plugin Leaflet
│   └── web/                 # Aset CSS, JS, dan gambar template web
├── system/                  # Core library framework CodeIgniter 3
├── index.php                # Entry point aplikasi
└── README.md                # Dokumentasi proyek
```

---

## ⚙️ Panduan Instalasi & Menjalankan Proyek

### Prasyarat:
* Web Server lokal (misal: **XAMPP**, **Laragon**, atau **WampServer**)
* **PHP** versi 7.2 s/d 8.0 (disarankan PHP 7.4 untuk kompatibilitas optimal CI3)
* Web Browser modern (Chrome, Edge, Firefox)

### Langkah-langkah:
1. **Clone atau Letakkan File Proyek**:
   Pindahkan folder project ini ke dalam direktori server web Anda:
   * **XAMPP**: `C:/xampp/htdocs/Project-GIS App`
   * **Laragon**: `C:/laragon/www/Project-GIS App`

2. **Pengaturan Konfigurasi (Opsional)**:
   Aplikasi ini telah dikonfigurasi dengan *auto-detect* URL di [application/config/config.php](application/config/config.php):
   ```php
   $config['base_url'] = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
   ```
   *Catatan: Project ini tidak memerlukan konfigurasi atau import database MySQL karena seluruh data spasial disimpan dalam format GeoJSON.*

3. **Jalankan Web Server**:
   Pastikan service **Apache** sudah berjalan di panel XAMPP / Laragon.

4. **Buka Aplikasi di Browser**:
   Akses URL berikut melalui browser:
   ```text
   http://localhost/Project-GIS%20App/
   ```
   * Untuk langsung menuju halaman peta: `http://localhost/Project-GIS%20App/web/map` atau `http://localhost/Project-GIS%20App/home`

---

## 📌 Catatan Tambahan
* Jika peta tidak muncul, pastikan koneksi internet aktif karena *Tile Layer* (Google Maps & Esri) serta beberapa CDN library JavaScript di-load secara online.
* Penambahan data cafe baru dapat dilakukan dengan memperbarui data titik pada file `assets/cafe_jakbar.geojson`.

---

© 2024 **Shelby's Company** — Dibuat untuk pemenuhan tugas Aplikasi GIS.
