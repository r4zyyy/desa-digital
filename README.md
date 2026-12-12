# Administrasi Desa Digital (Simulasi)

Aplikasi web simulasi administrasi desa: warga mengajukan permohonan surat, petugas desa memverifikasi berkas. **Seluruh data fiktif. Surat yang dihasilkan adalah simulasi dan bukan dokumen resmi.**

## Fitur

- Login dan logout dengan dua peran: **petugas desa** dan **warga**
- CRUD jenis layanan dan persyaratan (petugas)
- CRUD permohonan surat (warga)
- Unggah berkas persyaratan (PDF/JPG/PNG, maks. 2 MB), disimpan privat
- Verifikasi berkas, status permohonan, dan catatan revisi
- Surat PDF simulasi (watermark "SIMULASI")
- Dashboard ringkasan, pencarian, dan filter
- Tampilan responsif

## Aturan bisnis

- Tidak memakai NIK asli, hanya kode warga fiktif (`SIM-000001`).
- Warga hanya bisa melihat permohonan miliknya sendiri.
- Petugas hanya dapat memverifikasi permohonan yang sudah diajukan.
- PDF hanya bisa diunduh pemilik setelah permohonan disetujui.

## Teknologi

Laravel 13 (PHP 8.4), Blade + Tailwind, MariaDB 11.4, Docker Compose.

## Struktur tabel

`users`, `jenis_layanan`, `persyaratan`, `permohonan`, `berkas`, `riwayat_status`.

## Akun demo

| Peran | Email |
|---|---|
| Petugas | petugas@example.test |
| Warga | warga1@example.test, warga2@example.test |

Password akun demo diatur lewat variabel `SEED_PASSWORD` di `.env` (tidak disimpan di repositori).

## Menjalankan dengan Docker

```bash
git clone https://github.com/r4zyyy/desa-digital.git
cd desa-digital
cp .env.example .env
# isi APP_KEY, DB_PASSWORD, DB_ROOT_PASSWORD, SEED_PASSWORD di .env
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan db:seed --force
```

Buka `http://localhost:8081`.

Membuat `APP_KEY`: `cd src && php artisan key:generate --show`.

## Menjalankan tes

```bash
cd src
php artisan test
```

## Keamanan

CSRF, hash password, rate limit login, validasi unggahan, penyimpanan berkas privat, kontrol akses berbasis peran dan policy, `.env` tidak masuk repositori, database tidak diekspos ke internet.

## Dokumentasi lain

- [docs/deployment.md](docs/deployment.md)
- [docs/testing.md](docs/testing.md)

## Deployment

- URL: `GANTI`
- Penulis: Ubes (pengerjaan individu)