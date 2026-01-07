# Smart Diet AI (Desktop Edition)

Aplikasi desktop berbasis web untuk manajemen diet cerdas, menghitung kalori harian, dan memberikan rekomendasi makanan sehat menggunakan AI (OpenRouter).

## 🚀 Fitur Utama

- **Personalisasi Profil**: Menghitung kebutuhan kalori harian (TDEE/BMR) berdasarkan usia, berat, tinggi, dan aktivitas.
- **Log Makanan Cerdas**: Mencatat makanan harian.
- **Analisis AI**: Menggunakan AI (OpenRouter) untuk menganalisis kandungan nutrisi (kalori, protein, lemak, karbo) dari deskripsi makanan yang Anda masukkan dan memberikan saran kesehatan.
- **Dashboard**: Melihat ringkasan nutrisi harian.
- **Privasi**: Database SQLite lokal, data Anda (selain query ke AI) tersimpan di komputer Anda.

## 🛠️ Persyaratan Sistem

- Windows (Rekomendasi)
- [XAMPP](https://www.apachefriends.org/) (untuk PHP 8.x)
- PHP 8.0 ke atas
- Koneksi Internet (untuk fitur AI)

## 📦 Instalasi & Cara Menjalankan

1.  **Pastikan XAMPP Terinstall**
    Pastikan `php` bisa dijalankan dari command prompt atau ketahui lokasi `php.exe` Anda (default: `C:\xampp\php\php.exe`).

2.  **Setup Database**
    Aplikasi menggunakan SQLite. Database akan otomatis dibuat saat Anda pertama kali menjalankan file setup atau server.
    
    *Optional (Manual Setup):*
    ```bash
    C:\xampp\php\php.exe database/setup_db.php
    ```

3.  **Jalankan Aplikasi**
    Double-click file **`start.bat`** di folder ini.
    
    *Atau jalankan via terminal:*
    ```bash
    C:\xampp\php\php.exe -S localhost:8000 -t public
    ```

4.  **Buka di Browser**
    Akses [http://localhost:8000](http://localhost:8000)

## 🔑 Konfigurasi API Key (PENTING)

Agar fitur **Analisis AI** berjalan, Anda perlu API Key dari OpenRouter:

1.  Dapatkan Key dari [openrouter.ai](https://openrouter.ai/).
2.  Buka aplikasi di browser.
3.  Masuk ke menu **Profile**.
4.  Masukkan Key di kolom **OpenRouter API Key** dan simpan.

## 📁 Struktur Folder

- `app/` - Logika backend (Models, Services, Database)
- `database/` - File database SQLite (`database.sqlite`) dan script setup
- `public/` - Public facing files (index.php, CSS, JS)
- `views/` - Tampilan HTML (Frontend)

## 📝 Catatan Pengembang

- Project ini dikembangkan menggunakan **PHP Native** tanpa framework besar untuk kemudahan instalasi portabel.
- Frontend menggunakan **CSS Native** untuk tampilan modern dan ringan.
