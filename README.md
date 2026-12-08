
# REST Client NewsAPI

Aplikasi REST Client sederhana berbasis PHP Native yang digunakan untuk mengambil dan menampilkan berita teknologi dari NewsAPI.

## Fitur
- Mengambil berita teknologi dari NewsAPI.
- Menampilkan judul dan deskripsi berita.
- Menampilkan gambar berita jika tersedia.
- Menyediakan tautan untuk membaca berita lengkap.
- Menangani kesalahan saat mengambil data API.

## Teknologi
- PHP Native
- cURL
- Bootstrap 5
- NewsAPI

## Persyaratan
- XAMPP
- PHP dengan ekstensi cURL aktif
- API Key dari NewsAPI

## Cara Instalasi

1. Clone repository ini ke folder `htdocs` XAMPP.
2. Salin file `config/config.example.php` menjadi `config/config.php`.
3. Buka `config/config.php`.
4. Masukkan API Key NewsAPI milik sendiri.
5. Jalankan Apache melalui XAMPP.
6. Buka browser dan akses:

   http://localhost/rest-client-newsapi/

## Konfigurasi API

Dapatkan API Key melalui:

https://newsapi.org/

Masukkan API Key pada bagian `API_KEY` di file `config/config.php`.

## Pengembang
Adinda Rahmayani Putri
