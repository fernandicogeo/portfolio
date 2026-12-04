# Fernandico Geovardo — Portfolio

Website portfolio pribadi yang dibangun menggunakan **Laravel 10**, menampilkan latar belakang profesional, kemampuan teknis, daftar proyek unggulan lengkap dengan modal detail & slider multi-screenshot interaktif, serta CV ATS yang dapat dipreview maupun diunduh langsung.

- **Repository:** https://github.com/fernandicogeo/portfolio
- **Website Live (GitHub Pages `/docs`):** https://fernandicogeo.github.io/portfolio/
- **LinkedIn:** https://www.linkedin.com/in/fernandicogeo
- **GitHub:** https://github.com/fernandicogeo
- **Instagram:** https://www.instagram.com/fernandicogeo_

## Fitur Utama
- **Hero Section:** Perkenalan singkat, posisi di PT Propan Raya ICC, ringkasan pengalaman, tombol aksi cepat (`View Projects`, `Download CV`, `Preview CV`), dan tautan media sosial.
- **About Me:** Profil singkat, Pendidikan (`S. Kom., Sriwijaya University`), timeline Pengalaman Kerja (dengan tombol *Show All / Show Less*), dan Career Interests.
- **Technical Skills:** Bahasa pemrograman (`PHP`, `JavaScript`, `Kotlin`, `C++`, `SQL`), framework (`Laravel`, `CodeIgniter`, `PHPRunner`, `.NET`, `ReactJS`), database (`MySQL`, `SQL Server`), kemampuan integrasi & API, soft skills, serta pencapaian/sertifikasi.
- **Featured Projects:** Card proyek yang dapat diklik dengan filter kategori (`All`, `Manufacturing`, `Web`, `Mobile`), badge dampak (*impact*), serta modal detail berisi slider/carousel multi-screenshot.
- **Contact:** Tautan langsung ke Email (dengan tombol salin), LinkedIn, GitHub, Instagram, serta kontak cepat via WhatsApp dan telepon.
- **Tema & UX:** Mendukung toggle Dark / Light Mode, progress bar scroll, tombol *Back to Top*, Open Graph metadata, serta tampilan responsif di layar HP maupun desktop.

## Menjalankan Secara Lokal (Laragon / PHP 8.1+)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Kustomisasi Data & Aset
- Ubah konten portfolio dan daftar screenshot proyek di `config/portfolio.php`.
- Ganti file `public/files/CV ATS - FERNANDICO GEOVARDO.pdf` dengan file CV PDF terbaru Anda.
- Ganti file `public/files/FOTO - FERNANDICO GEOVARDO.png` dengan foto profil Anda.
- Tambahkan atau perbarui screenshot proyek di folder `public/images/projects/`.

## Deployment ke GitHub Pages (`docs/`)
Karena GitHub Pages hanya menyajikan file statis (HTML/CSS/JS) dan tidak menjalankan PHP/Laravel, jalankan perintah export berikut setiap kali Anda memperbarui `config/portfolio.php`, screenshot, CV PDF, foto, atau tampilan Blade:

```bash
php artisan portfolio:export
```

Fungsi yang dijalankan oleh `php artisan portfolio:export`:
1. Memvalidasi seluruh screenshot proyek, foto profil, dan file CV PDF yang terdaftar di `config/portfolio.php` terhadap folder `public/` (menampilkan peringatan jika ada file yang belum tersedia).
2. Merender ulang `index.html` dan `cv.html` dari Blade template serta data terbaru Laravel.
3. Mengubah seluruh URL internal menjadi relative path (`./css/`, `./js/`, `./images/`, `./files/`, `./cv.html`) agar kompatibel dengan subpath `https://fernandicogeo.github.io/portfolio/`.
4. Menyalin hanya asset publik yang dibutuhkan (`css/`, `js/`, `images/`, `files/`, `favicon.svg`) ke folder `docs/` tanpa menyalin `.env`, kredensial, database, ataupun file PHP.

Opsi tambahan:
- `--output=docs` — Menentukan folder tujuan relatif dari root project (default: `docs`).
- `--site-url=https://fernandicogeo.github.io/portfolio/` — URL publik yang digunakan pada metadata Open Graph.

Setelah proses export selesai, commit dan push ke GitHub:
```bash
git add docs config public resources
git commit -m "Update portfolio static export"
git push
```
