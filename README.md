# SPK Evaluasi Menu Kafe dengan Metode SAW

Aplikasi pendukung keputusan untuk menilai dan meranking menu **Kafe Senja** memakai metode Simple Additive Weighting (SAW). Kafe ini fiktif dan seluruh datanya adalah simulasi, dibuat untuk project akhir mata kuliah Sistem Pendukung Keputusan.

Stack: Laravel 13, Blade, Tailwind CSS 4, MySQL, GSAP (termasuk plugin Flip) lewat Vite. Tanpa React atau Vue.

## Cara menjalankan

Prasyarat: PHP 8.3+, Composer, Node.js, dan MySQL yang aktif di `127.0.0.1:3306`.

```bash
composer install
npm install
php artisan key:generate        # lewati jika .env sudah punya APP_KEY
```

Buat database kosong lewat phpMyAdmin (tab SQL) bila belum ada:

```sql
CREATE DATABASE spk_menu_kafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Koneksi di `.env`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=spk_menu_kafe`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong).

```bash
php artisan migrate:fresh --seed   # hanya menyentuh database spk_menu_kafe
npm run build
php artisan serve                  # buka http://127.0.0.1:8000
```

Untuk pengembangan, jalankan `npm run dev` di terminal terpisah sebagai pengganti `npm run build`.

## Akun login

| Email | Kata sandi |
| --- | --- |
| `admin@kafesenja.test` | `password` |

Hanya ada satu peran (admin), dibuat oleh seeder. Di server (misalnya Railway), atur akun lewat variabel lingkungan `ADMIN_EMAIL`, `ADMIN_PASSWORD`, dan `ADMIN_NAME` sebelum menjalankan seeder. Bila tidak diisi, dipakai nilai bawaan di atas, yang hanya layak untuk lokal.

## Deploy ke Railway

File pendukung: `railway.json` (migrasi, seeder, dan cek kesehatan `/up` dijalankan sebelum tiap deploy) dan `.env.railway.example` (daftar variabel). Seeder aman dijalankan berulang: menu dan kriteria yang sudah ada tidak digandakan atau ditimpa.

1. Push project ke GitHub (`.env` tidak ikut).
2. Di Railway: New Project, Deploy from GitHub repo. Tambahkan layanan MySQL di project yang sama.
3. Isi variabel layanan aplikasi seperti `.env.railway.example` (termasuk `APP_KEY`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`).
4. Settings, Networking, Generate Domain, lalu isi `APP_URL` dengan alamat itu.
5. Pastikan build menjalankan `npm run build` (folder `public/build` tidak disimpan di git).

## Fitur

1. Login dan logout.
2. Ringkasan: jumlah menu, jumlah kriteria, dan lima menu teratas.
3. CRUD menu (kopi / non-kopi / makanan).
4. CRUD kriteria (kode unik, benefit/cost, bobot dalam persen). Bila total bobot bukan 100%, muncul peringatan dan peringkat tidak dihitung.
5. Input nilai tiap menu per kriteria. Nilai harus lebih dari 0. Menu yang nilainya belum lengkap diberi tanda dan tidak ikut dihitung.
6. Halaman perhitungan: skor dan peringkat, matriks keputusan, matriks normalisasi.
7. Filter peringkat per kategori. Normalisasi dihitung ulang hanya dari menu dalam kategori itu.
8. Laporan peringkat dengan tampilan cetak (`/laporan`, tombol Cetak).

## Metode SAW

- Benefit: `r = x / max(x)`
- Cost: `r = min(x) / x`
- Skor: `V = Σ (bobot × r)`, dengan bobot dalam bentuk pecahan (30% = 0,30).

Logikanya ada di `app/Services/SawService.php`. Normalisasi dan peringkat dihitung setiap kali halaman dibuka dan tidak disimpan di database.

## Pengujian

```bash
php artisan test
```

Test memakai SQLite in-memory (diatur di `phpunit.xml`), jadi data MySQL tidak terhapus. Test validasi memastikan, dengan seluruh kategori digabung: 1 Americano 0,861; 2 Kopi Pagi (Kopag) 0,805; 3 Butterscotch 0,717; 4 Cafe Latte 0,712; 5 Cappuccino 0,651; terakhir Kwetiau 0,495.

## Animasi

GSAP dipakai untuk fade dan stagger saat halaman dimuat, angka ringkasan menghitung naik, bar skor memanjang, dan baris peringkat berpindah (Flip) saat filter kategori diganti. Semua animasi di bawah 0,8 detik, dimatikan bila `prefers-reduced-motion` aktif, dan konten tetap tampil tanpa JavaScript (filter jatuh kembali ke tautan biasa).
