
# Content-Based Image Retrieval (CBIR)

Proyek praktikum Database Multimedia menggunakan Laravel dan Python untuk melakukan pengelolaan serta pencarian gambar berdasarkan karakteristik warna.

## Teknologi yang Digunakan

- Laravel 12
- PHP
- Python
- Flask
- OpenCV
- NumPy
- MySQL
- Git dan GitHub

## Fitur Aplikasi

1. CRUD gambar (Create, Read, Update, Delete).
2. Upload dan penyimpanan gambar.
3. Ekstraksi fitur warna gambar menggunakan histogram HSV.
4. Menghasilkan 512 nilai fitur untuk setiap gambar.
5. Menghubungkan Laravel dengan API Python Flask.
6. Menyimpan fitur gambar ke database MySQL.
7. Pencarian gambar berdasarkan kemiripan menggunakan Cosine Similarity.
8. Menampilkan hasil pencarian berdasarkan tingkat kemiripan.

## Struktur Proyek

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

## Persiapan

Pastikan perangkat sudah memiliki:

- PHP dan Composer
- MySQL
- Python
- Git

## Menjalankan Python Flask

Masuk ke folder Python:

```powershell
cd python-cbir
```

Buat virtual environment jika belum tersedia:

```powershell
python -m venv venv
```

Aktifkan virtual environment:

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

Server Python digunakan pada alamat:

`http://127.0.0.1:5001`

## Menjalankan Laravel

Buka terminal baru, kemudian masuk ke folder Laravel:

```powershell
cd laravel-cbir
```

Instal dependensi:

```powershell
composer install
```

Salin file konfigurasi:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```powershell
php artisan key:generate
```

Atur konfigurasi database MySQL pada file `.env`, termasuk nama database `db_cbir`, username, dan password sesuai konfigurasi lokal.

Atur alamat layanan Python:

```env
CBIR_SERVICE_URL=http://127.0.0.1:5001
```

Jalankan migrasi database:

```powershell
php artisan migrate
```

Jalankan server Laravel:

```powershell
php artisan serve --host=127.0.0.1 --port=8080 --no-reload
```

Aplikasi dapat diakses melalui:

`http://127.0.0.1:8080/images`

## Alur Kerja CBIR

1. Pengguna mengunggah gambar melalui aplikasi Laravel.
2. Laravel mengirim gambar ke API Python Flask.
3. Python memproses gambar menggunakan OpenCV.
4. Gambar diubah ke ruang warna HSV.
5. Sistem menghitung histogram warna dengan 512 fitur.
6. Laravel menyimpan fitur gambar ke database.
7. Saat pencarian, gambar query diekstraksi menjadi fitur.
8. Sistem membandingkan fitur menggunakan Cosine Similarity.
9. Hasil pencarian ditampilkan berdasarkan tingkat kemiripan.

## Catatan

- Server Python Flask harus berjalan ketika proses ekstraksi atau pencarian gambar membutuhkan layanan Python.
- Folder `venv` dan `vendor` tidak disertakan dalam repository.
- File `.env` tidak disertakan karena berisi konfigurasi lokal dan informasi sensitif.
- Database MySQL dibuat dan dikonfigurasi secara lokal.
