# 📘 Sistem CRUD Mahasiswa dengan PHP & MySQL

## 🎓 Tentang Proyek
Proyek ini merupakan **tugas lanjutan** dari mata kuliah **Basis Data** yang dikerjakan untuk memenuhi persyaratan akademik. Tujuan dari proyek ini adalah untuk menerapkan konsep dasar hingga lanjutan dalam manipulasi database menggunakan bahasa pemrograman **PHP Native** dan sistem manajemen database **MySQL**.

Aplikasi ini memungkinkan pengguna untuk melakukan operasi **CRUD** (Create, Read, Update, Delete) terhadap data mahasiswa dalam sebuah antarmuka web sederhana.

---

## 📌 Fitur Utama
- ✅ Tambah data mahasiswa
- ✅ Tampilkan seluruh data mahasiswa
- ✅ Edit data mahasiswa
- ✅ Hapus data mahasiswa
---

## 💡 Teknologi yang Digunakan
- PHP (Native)
- MySQL
- HTML (Form & Tabel)
---

## 📂 Struktur Folder

```
crud-mahasiswa/
├── config/
│ └── db.php # File koneksi database
├── index.php # Tampilkan data mahasiswa
├── tambah.php # Form tambah data
├── proses_tambah.php # Proses simpan tambah data
├── edit.php # Form edit data
├── proses_edit.php # Proses simpan edit data
├── hapus.php # Hapus data mahasiswa
├── mahasiswa.sql # Backup database MySQL
└── README.md # Penjelasan proyek (file ini)

```

---

## 🚀 Cara Menjalankan Proyek

1. **Clone atau Download** repositori ini:
    ```bash
    git clone https://github.com/username/crud-mahasiswa.git
    ```

2. **Import database**:
    - Buka `phpMyAdmin`
    - Buat database dengan nama: `db_mahasiswa`
    - Import file `mahasiswa.sql` ke database tersebut

3. **Sesuaikan konfigurasi koneksi** di `config/db.php` jika diperlukan:
    ```php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_mahasiswa";
    ```

4. **Jalankan di browser**:
    ```
    http://localhost/crud-mahasiswa/index.php
    ```

---

## 🧑‍🏫 Informasi Akademik

- **Mata Kuliah:** Basis Data 
- **Topik Tugas:** Implementasi CRUD Mahasiswa  
- **Bahasa:** PHP Native + MySQL   
- **Nama Mahasiswa:** Dwi Rahman Noor Haqi  
- **NIM:** A11.2018.10921

---

## 📬 Catatan
- Proyek ini dikembangkan untuk tujuan pembelajaran dan latihan keterampilan pengelolaan database.
- Tidak menggunakan framework agar sesuai dengan silabus dasar-dasar basis data dan pemrograman web.

---

## 📃 Lisensi
Proyek ini bersifat bebas untuk dipelajari, digunakan, atau dimodifikasi untuk keperluan edukasi.

---
