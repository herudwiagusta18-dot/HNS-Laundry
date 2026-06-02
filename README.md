# HNS Laundry

## 1. Deskripsi Singkat Aplikasi

HNS Laundry adalah Sistem Informasi Laundry berbasis web yang digunakan untuk mengelola data pelanggan dan transaksi laundry. Sistem ini dikembangkan sebagai Tugas Besar Mata Kuliah Cloud Computing dengan menerapkan arsitektur 3 Virtual Machine (VM).

Fitur utama:
- Login Admin
- Dashboard
- CRUD Data Pelanggan
- CRUD Data Transaksi
- Logout

---

# 2. Arsitektur Sistem Berbasis 3 VM

Sistem menggunakan arsitektur Cloud Computing dengan 3 Virtual Machine:

Frontend VM
↓
Backend VM
↓
Database VM

Alur kerja sistem:

1. User mengakses aplikasi melalui browser pada Frontend VM.
2. Request dikirim ke Backend VM.
3. Backend VM memproses data menggunakan PHP dan Apache2.
4. Backend VM mengambil atau menyimpan data ke Database VM.
5. Hasil dikirim kembali ke Frontend VM.

---

# 3. Pembagian Fungsi VM

## Frontend VM

Fungsi:
- Menjalankan browser
- Menampilkan antarmuka aplikasi
- Digunakan pengguna untuk mengakses sistem

Software:
- Ubuntu Linux
- Firefox Browser

---

## Backend VM

Fungsi:
- Menjalankan aplikasi web
- Menyimpan source code PHP
- Memproses request pengguna
- Menghubungkan aplikasi dengan database

Software:
- Ubuntu Linux
- Apache2
- PHP

File aplikasi:

- login.php
- index.php
- pelanggan.php
- transaksi.php
- edit_pelanggan.php
- edit_transaksi.php
- hapus_pelanggan.php
- hapus_transaksi.php
- logout.php
- koneksi.php

---

## Database VM

Fungsi:
- Menyimpan data aplikasi
- Menjalankan layanan database MySQL

Database:

laundry_db

Tabel:
- pelanggan
- transaksi

Backup database tersedia pada file:

laundry.sql

---

# 4. Tools dan Teknologi yang Digunakan

Sistem dibangun menggunakan:

- Ubuntu Linux
- VirtualBox
- Apache2
- PHP
- MySQL
- Bootstrap 5
- HTML
- CSS
- GitHub

---

# 5. Cara Instalasi dan Menjalankan Sistem

## Menjalankan Database VM

Menjalankan MySQL:

```bash
sudo systemctl start mysql
```

Memastikan MySQL aktif:

```bash
sudo systemctl status mysql
```

---

## Menjalankan Backend VM

Menjalankan Apache2:

```bash
sudo systemctl start apache2
```

Memastikan Apache2 aktif:

```bash
sudo systemctl status apache2
```

---

## Menjalankan Frontend VM

1. Nyalakan Frontend VM
2. Buka Firefox Browser
3. Akses alamat Backend VM

Contoh:

```text
http://192.168.1.10/login.php
```

---

# 6. Struktur Folder Proyek

```text
HNS-Laundry/
│
├── login.php
├── index.php
├── koneksi.php
├── pelanggan.php
├── transaksi.php
├── edit_pelanggan.php
├── edit_transaksi.php
├── hapus_pelanggan.php
├── hapus_transaksi.php
├── logout.php
├── laundry.sql
└── README.md
```

---

# 7. Repository GitHub

Repository digunakan untuk menyimpan:

- Source Code Aplikasi
- Backup Database
- Dokumentasi Sistem

---

# Pengembang

Tugas Besar Cloud Computing

Program Studi Teknik Komputer

Telkom University
