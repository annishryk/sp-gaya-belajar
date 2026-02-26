# 🎓 Sistem Pakar Diagnosa Gaya Belajar VARK

Sistem pakar berbasis web untuk mendiagnosa gaya belajar seseorang menggunakan **Model VARK** (Visual, Auditory, Read/Write, Kinesthetic) dengan metode **Certainty Factor**.

---

## Tentang Project

Project ini merupakan tugas akhir / skripsi yang membangun sistem pakar untuk membantu seseorang mengetahui gaya belajar dominan mereka. Sistem ini menggunakan metode **Certainty Factor** sebagai pengukur tingkat keyakinan terhadap hipotesis berdasarkan bukti yang diberikan pengguna.

### Model VARK
| Tipe | Deskripsi |
|------|-----------|
| **Visual** | Lebih suka belajar dengan melihat gambar, diagram, atau video |
| **Auditory** | Lebih suka belajar dengan mendengarkan penjelasan atau diskusi |
| **Read/Write** | Lebih suka belajar dengan membaca dan menulis |
| **Kinesthetic** | Lebih suka belajar dengan praktek atau pengalaman langsung |

---

## Teknologi yang Digunakan

- **Framework**: [Laravel](https://laravel.com) (PHP)
- **Database**: MySQL
- **Frontend**: Blade Template, Bootstrap, CSS
- **Server Lokal**: Laragon
- **Metode**: Certainty Factor

---

## Cara Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/annishryk/sp-gaya-belajar.git
cd sp-gaya-belajar
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:
```
DB_DATABASE=sp_gayabelajar
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi & Seed Database
```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Aplikasi
```bash
php artisan serve
```
Atau akses melalui Laragon: `http://project-laravel.test`

---

## Fitur Utama

- **Autentikasi** — Login & Register pengguna
- **Diagnosa Gaya Belajar** — Kuis 16 pertanyaan dengan progress bar
- **Hasil Diagnosa** — Menampilkan gaya belajar dominan beserta nilai CF
- **Riwayat Diagnosa** — Melihat hasil diagnosa sebelumnya
- **Blog & Artikel** — Konten seputar gaya belajar
- **Panel Admin**:
  - Kelola pertanyaan & jawaban
  - Kelola kategori & postingan
  - Kelola data pengguna

---

## Metode Certainty Factor

Nilai CF berkisar antara **-1.0 hingga 1.0**:

| Nilai CF | Interpretasi |
|----------|-------------|
| -1.0 | Tentu saja tidak (Definitely not) |
| -0.8 | Hampir pasti tidak |
| -0.6 | Mungkin tidak |
| 0.4 | Mungkin (Maybe) |
| 0.6 | Kemungkinan besar |
| 0.8 | Hampir pasti |
| 1.0 | Pasti (Definitely) |

---

## Struktur Folder

```
sp-gaya-belajar/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── dashboard/
│       ├── layouts/
│       └── auth/
└── routes/
```

---

## Developer

Dibuat oleh **Annisa Haryoko** sebagai project skripsi 2024.

- GitHub: [@annishryk](https://github.com/annishryk)

---

## Lisensi

Project ini dibuat untuk keperluan akademis.  
© 2026 Annisa Haryoko — All Rights Reserved.
