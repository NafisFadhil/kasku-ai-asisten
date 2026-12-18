# Kasku — Aplikasi Chatbot Asisten Keuangan UMKM (Laravel 11)

Implementasi demo lengkap aplikasi **Kasku** berbasis **PHP 8.3 & Laravel 11** sesuai dokumen **SKPL-01**, **DPPL-01**, dan **Dokumen Perencanaan Kelompok 01**, serta rancangan antarmuka Desktop & Mobile.

## Fitur Utama
- **Dashboard Monitoring Web** (`F-09`): Kartu metrik Total Income, Total Expense, Current Balance, grafik tren arus kas 6 bulan (Chart.js), dan tabel transaksi terbaru.
- **Pencatatan Transaksi via Chat & Web** (`F-02`, `F-03`): Parser berbasis regex (`PesanChat`) mendukung `Masuk <nominal> <ket>` dan `Keluar <nominal> <ket>`.
- **Cek Saldo, Riwayat & Pembatalan Transaksi** (`F-04`, `F-05`): Pembatalan transaksi terakhir (`Batal`) khusus Pemilik UMKM secara atomik.
- **Kelola Kategori** (`DPPL UC-02`): CRUD kategori Pemasukan & Pengeluaran dengan proteksi relasi transaksi.
- **Laporan Laba Rugi & Neraca Sederhana** (`F-07`, `F-08`): Persamaan akuntansi mikro `Aset = Kewajiban + Ekuitas`.
- **Ekspor Laporan Nyata** (`F-10`): Unduh **PDF** (DomPDF), **Excel `.xlsx`** (Maatwebsite Excel / PhpSpreadsheet), dan **CSV**.
- **Hak Akses 3 Peran (RBAC)**: `Pemilik UMKM`, `Staf Keuangan`, dan `Konsultan UMKM`.

## Menjalankan Aplikasi Demo Secara Lokal
```bash
cd kasku-app
php artisan migrate:fresh --seed
npm run build
php artisan serve --port=8000
```
Buka `http://localhost:8000` di browser.

### Akun Demo (Password: `password123`)
- **Pemilik UMKM** (akses penuh): `pemilik@tokosejahtera.id`
- **Staf Keuangan** (catat transaksi & lihat laporan): `staf@tokosejahtera.id`
- **Konsultan UMKM** (baca laporan & ekspor): `konsultan@tokosejahtera.id`

## Konfigurasi Bot Telegram (Nanti)
1. Buat bot baru melalui **@BotFather** di Telegram dan salin token API.
2. Tambahkan token ke `.env`:
   ```env
   TELEGRAM_BOT_TOKEN=123456:ABC-DEF...
   TELEGRAM_BOT_USERNAME=nama_bot_anda
   ```
3. **Mode Demo Lokal (tanpa ngrok/HTTPS)**:
   ```bash
   php artisan telegram:poll
   ```
4. **Mode Produksi (Webhook HTTPS)**:
   ```bash
   php artisan telegram:set-webhook https://domain-anda.com/api/webhook/telegram
   ```
5. Di Telegram, kirim `/hubungkan pemilik@tokosejahtera.id` untuk menautkan `chat_id` Anda.

## Menjalankan Pengujian Otomatis
```bash
php artisan test
```
