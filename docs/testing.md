# Pengujian

## 1. Tes otomatis

Dijalankan dengan:

```bash
cd src
php artisan test
```

File: `src/tests/Feature/AksesPermohonanTest.php`

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Warga membuka permohonan milik warga lain | Ditolak (403) |
| 2 | Petugas membuka permohonan yang sudah diajukan | Diizinkan |
| 3 | Warga membuka halaman petugas | Ditolak (403) |
| 4 | Warga mencoba memverifikasi permohonan | Ditolak (403) |
| 5 | Unduh PDF oleh non-pemilik, atau sebelum disetujui | Ditolak (403) |
| 6 | Unggah berkas dengan tipe atau ukuran tidak valid | Ditolak oleh validasi |

Hasil terakhir: `GANTI` (contoh: 6 passed)

## 2. Tes manual

| No | Skenario | Langkah singkat | Hasil | Status |
|---|---|---|---|---|
| 1 | Login benar | Masuk dengan akun demo | Masuk ke dashboard | GANTI |
| 2 | Login salah | Password salah | Pesan gagal, tidak masuk | GANTI |
| 3 | Rate limit login | 6 kali salah berturut-turut | Ditahan sementara | GANTI |
| 4 | CRUD jenis layanan | Petugas tambah, ubah, hapus | Data berubah | GANTI |
| 5 | CRUD persyaratan | Petugas kelola persyaratan | Data berubah | GANTI |
| 6 | Buat permohonan | Warga isi form | Status draft | GANTI |
| 7 | Unggah berkas | Warga unggah PDF dummy | Berkas tersimpan | GANTI |
| 8 | Ajukan permohonan | Warga klik Ajukan | Status diajukan | GANTI |
| 9 | Verifikasi tidak valid | Petugas tandai berkas tidak valid | Status perlu revisi, ada catatan | GANTI |
| 10 | Revisi dan ajukan ulang | Warga unggah ulang | Status diajukan lagi | GANTI |
| 11 | Persetujuan | Petugas setujui | Status disetujui | GANTI |
| 12 | Unduh PDF | Warga unduh surat | PDF berwatermark SIMULASI | GANTI |
| 13 | Akses antar warga | Warga 2 membuka URL permohonan warga 1 | 403 | GANTI |
| 14 | Pencarian dan filter | Cari dan filter status | Hasil sesuai | GANTI |
| 15 | Responsif | Buka di lebar layar HP | Tampilan menyesuaikan | GANTI |
| 16 | Data bertahan | `docker compose down` lalu `up -d` | Data masih ada | GANTI |

Isi kolom Status dengan **Lulus** atau **Gagal** setelah kamu mencobanya.

## 3. Pengujian keamanan dasar

- Berkas unggahan tidak bisa diakses lewat URL publik langsung.
- Tidak ada port database yang terbuka (`docker compose ps`).
- `.env` tidak ada di repositori (`git ls-files | grep .env`).