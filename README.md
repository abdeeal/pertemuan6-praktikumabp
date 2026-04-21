# Laporan Praktikum: Implementasi Laravel AJAX (Data Mahasiswa Lokal)

## 1. Pendahuluan
Proyek ini merupakan aplikasi web sederhana berbasis framework **Laravel** yang bertujuan untuk menampilkan data mahasiswa tanpa melakukan muat ulang halaman (*page reload*). Hal ini dicapai dengan menggunakan teknologi **AJAX (Asynchronous JavaScript and XML)** melalui Fetch API bawaan JavaScript.

## 2. Struktur Proyek & Kodingan
Berikut adalah penjelasan mengenai komponen-komponen utama yang digunakan dalam tugas ini:

### A. Penyimpanan Data (`storage/app/mahasiswa.json`)
Data tidak disimpan dalam database SQL, melainkan dalam file format **JSON** lokal. Hal ini memudahkan pengelolaan data statis untuk keperluan praktikum tanpa perlu konfigurasi database yang kompleks.

### B. Controller (`app/Http/Controllers/MahasiswaController.php`)
Terdapat dua fungsi utama dalam controller:
1. `index()`: Berfungsi untuk mengarahkan pengguna ke halaman utama (view).
2. `getData()`: Fungsi inti yang membaca file JSON menggunakan facade `File`. Data yang dibaca kemudian dikonversi menjadi format JSON yang valid untuk dikirimkan kembali ke *Client-Side*.

### C. Routing (`routes/web.php`)
Kami mendefinisikan dua rute:
* `/`: Menuju tampilan utama.
* `/get-mahasiswa`: Endpoint API internal yang akan dipanggil oleh JavaScript secara asinkron.

### D. Frontend & AJAX (`resources/views/mahasiswa.blade.php`)
Tampilan dibuat menggunakan **Bootstrap 5** untuk estetika *Card*. Bagian paling krusial adalah script di bagian bawah file:
* **Event Listener**: Menunggu klik pada tombol "Tampilkan Data".
* **Fetch API**: Melakukan request ke `/get-mahasiswa`.
* **DOM Manipulation**: Setelah data diterima, script akan melakukan perulangan (*looping*) dan menyuntikkan elemen HTML baru ke dalam area yang telah disediakan secara dinamis.

## 3. Persyaratan Sistem
* PHP >= 8.1
* Composer
* Laravel 10.x atau 11.x

## 4. Cara Penggunaan (Instalasi)

Ikuti langkah-langkah berikut untuk menjalankan proyek di perangkat lokal:

1. **Clone atau Copy Project**
   Pastikan folder proyek sudah berada di lingkungan kerja Anda.

2. **Instalasi Dependency**
   Buka terminal di folder proyek dan jalankan:
   ```bash
   composer install 