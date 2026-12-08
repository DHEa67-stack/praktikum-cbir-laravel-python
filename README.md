# Content-Based Image Retrieval (CBIR)

Proyek Praktikum Database Multimedia Pertemuan 9–14 menggunakan Laravel dan Python Flask untuk pengelolaan gambar serta pencarian gambar berdasarkan karakteristik warna.

## 1. Teknologi yang Digunakan

- Laravel 12
- PHP
- Python
- Flask
- OpenCV
- NumPy
- MySQL
- Git dan GitHub

## 2. Fitur Aplikasi

1. CRUD gambar (Create, Read, Update, Delete).
2. Upload dan penyimpanan gambar.
3. Ekstraksi fitur warna gambar menggunakan histogram HSV.
4. Menghasilkan 512 nilai fitur untuk setiap gambar.
5. Menghubungkan Laravel dengan API Python Flask.
6. Menyimpan fitur gambar ke database MySQL.
7. Pencarian gambar berdasarkan kemiripan menggunakan Cosine Similarity.
8. Menampilkan hasil pencarian berdasarkan tingkat kemiripan.

## 3. Struktur Proyek

```text
praktikum-cbir/
├── laravel-cbir/
│   ├── app/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   └── ...
├── python-cbir/
│   ├── app.py
│   ├── test_fitur.py
│   ├── bandingkan.py
│   ├── requirements.txt
│   └── sample1.jpg - sample12.jpg
├── .gitignore
└── README.md
```

## 4. Persiapan

Pastikan perangkat sudah memiliki:

- PHP dan Composer
- Python
- MySQL (dapat menggunakan XAMPP)
- Git

Clone repository GitHub:

```powershell
git clone https://github.com/DHEa67-stack/praktikum-cbir-laravel-python.git
```

Masuk ke folder proyek:

```powershell
cd praktikum-cbir-laravel-python
```

## 5. Membuat Database MySQL

1. Buka XAMPP Control Panel.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
4. Buat database baru dengan nama:

```text
db_cbir
```

Database tersebut digunakan untuk menyimpan data gambar dan fitur hasil ekstraksi.

## 6. Menjalankan Python Flask

Buka terminal pertama dari folder utama proyek.

Masuk ke folder Python:

```powershell
cd python-cbir
```

Buat virtual environment:

```powershell
python -m venv venv
```

Aktifkan virtual environment:

```powershell
.\venv\Scripts\Activate.ps1
```

Jika PowerShell menolak menjalankan script aktivasi, jalankan:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy RemoteSigned
```

Kemudian aktifkan kembali:

```powershell
.\venv\Scripts\Activate.ps1
```

Instal library:

```powershell
pip install -r requirements.txt
```

Jalankan server Flask:

```powershell
python app.py
```

Server Python berjalan pada:

`http://127.0.0.1:5001`

Untuk memeriksa server, buka alamat tersebut di browser. Server akan memberikan respons JSON jika berjalan dengan benar.

**Penting:** Biarkan terminal Python tetap berjalan selama aplikasi Laravel membutuhkan ekstraksi atau pencarian fitur gambar.

## 7. Menjalankan Laravel

Buka terminal kedua dari folder utama proyek.

Masuk ke folder Laravel:

```powershell
cd laravel-cbir
```

Instal dependensi:

```powershell
composer install
```

Buat file konfigurasi lokal dari contoh:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```powershell
php artisan key:generate
```

### Konfigurasi database

Buka file `.env`:

```powershell
notepad .env
```

Pastikan konfigurasi database sesuai dengan MySQL lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_cbir
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password jika konfigurasi MySQL pada perangkat berbeda.

Tambahkan alamat API Python:

```env
CBIR_SERVICE_URL=http://127.0.0.1:5001
```

Simpan file `.env`, kemudian jalankan:

```powershell
php artisan config:clear
```

### Menjalankan migrasi database

Pastikan database `db_cbir` sudah dibuat dan MySQL sedang berjalan.

Jalankan:

```powershell
php artisan migrate
```

Perintah tersebut membuat tabel yang diperlukan oleh aplikasi Laravel.

### Membuat storage link

Jalankan:

```powershell
php artisan storage:link
```

Perintah ini menghubungkan penyimpanan gambar Laravel dengan folder `public/storage`.

Jika link sudah tersedia, Laravel dapat menampilkan pesan bahwa link tersebut sudah ada.

### Menjalankan server Laravel

Jalankan:

```powershell
php artisan serve --host=127.0.0.1 --port=8080 --no-reload
```

Aplikasi dapat diakses melalui:

`http://127.0.0.1:8080/images`

## 8. Pengujian Aplikasi

Pastikan tiga layanan berikut aktif:

1. MySQL melalui XAMPP.
2. Python Flask pada port 5001.
3. Laravel pada port 8080.

Lakukan pengujian berikut:

1. Buka halaman aplikasi Laravel.
2. Tambahkan gambar melalui fitur upload.
3. Periksa apakah gambar berhasil tersimpan.
4. Pastikan gambar menampilkan status 512 fitur.
5. Buka halaman pencarian gambar.
6. Unggah gambar query untuk melakukan pencarian.
7. Periksa hasil pencarian berdasarkan skor kemiripan.

**Catatan:** Database yang baru dibuat masih kosong. Pengguna perlu mengunggah gambar melalui aplikasi Laravel terlebih dahulu agar gambar dan fitur ekstraksinya tersimpan di database. File sample pada folder Python merupakan bahan pengujian dan tidak otomatis dimasukkan ke database.

## 9. Alur Kerja CBIR

1. Pengguna mengunggah gambar melalui aplikasi Laravel.
2. Laravel mengirim gambar ke API Python Flask.
3. Python memproses gambar menggunakan OpenCV.
4. Gambar diubah ke ruang warna HSV.
5. Sistem menghitung histogram warna dengan 512 fitur.
6. Laravel menyimpan fitur gambar ke database MySQL.
7. Saat pencarian, gambar query diekstraksi menjadi fitur.
8. Sistem membandingkan fitur menggunakan Cosine Similarity.
9. Hasil pencarian ditampilkan berdasarkan tingkat kemiripan.

## 10. Catatan Penting

- Server Python Flask harus berjalan ketika proses ekstraksi atau pencarian gambar membutuhkan layanan Python.
- MySQL harus aktif selama aplikasi menggunakan database.
- Laravel dan Python dijalankan melalui dua terminal terpisah.
- Folder `venv` dan `vendor` tidak disertakan dalam repository karena dapat dibuat kembali melalui proses instalasi.
- File `.env` tidak disertakan karena berisi konfigurasi lokal dan informasi sensitif.
- Database MySQL dibuat dan dikonfigurasi secara lokal.
- Jika menggunakan port yang berbeda, sesuaikan konfigurasi layanan dan perintah server.

## Repository GitHub

https://github.com/DHEa67-stack/praktikum-cbir-laravel-python