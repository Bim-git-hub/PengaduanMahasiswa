# SuaraUntad

Aplikasi web pengaduan mahasiswa Universitas Tadulako. Mahasiswa mengirim pengaduan (kategori, judul, uraian, opsi anonim), mendapat nomor tiket `PGD-0001`, dan memantau status. Admin unit mengelola tiket: filter, cari, ubah status, balas, hapus (soft delete). Lihat PRD: `PRD SuaraUntad Aplikasi Web Pengaduan Mahasiswa (Proyek UAS).md`; rancangan UI: `Laporan_Perancangan_UI_SuaraUntad.docx`; prototipe: `Prototype Website Pengaduan Mahasiswa.html`.

## Teknologi

- **Backend:** PHP 8.3 + CodeIgniter 4.7
- **Database:** SQLite (bawaan `pdo_sqlite`)
- **Frontend:** HTML, CSS, JavaScript murni (token desain SuaraUntad, font DM Sans)
- **Test:** PHPUnit + CI4 feature/database tests
- **Lint:** PHP-CS-Fixer (PSR-12)
- **CI/CD:** GitHub Actions (`.github/workflows/ci.yml`, `deploy.yml`)
- **Hosting:** Render (`render.yaml`)

## Kebutuhan

- PHP >= 8.2 dengan ekstensi `pdo_sqlite`, `sqlite3`, `intl`, `mbstring`
- Composer

## Jalankan lokal

```bash
composer install
cp env .env            # Windows: copy env .env
php spark migrate
php spark db:seed SuaraUntadSeeder
php spark serve        # http://localhost:8080
```

Satu perintah setelah install: `php spark migrate && php spark db:seed SuaraUntadSeeder && php spark serve`.

- Beranda: `http://localhost:8080/index.html`
- Buat pengaduan: `/buat.html`
- Lacak tiket: `/lacak.html`
- Admin login: `/admin/login.html`
- Health check: `GET /health` -> `{"status":"ok"}`

## Konfigurasi (`.env`)

Lihat `.env.example`. Penting:

- `database.default.DBDriver=SQLite3`, `database.default.database=database.db`
- `app.baseURL`
- `ADMIN_USERNAME`, `ADMIN_PASSWORD` (dipakai seed; sandi disimpan hash bcrypt)
- Rahasia tidak pernah dikomit; `.env` di `.gitignore`.

## Test & lint

```bash
composer test    # phpunit --no-coverage (26 test, TC-01..TC-16 + regresi)
composer lint    # php-cs-fixer dry-run
```

Coverage butuh driver (Xdebug/PCOV); CI memakai `--no-coverage`. Target cakupan minimal 60%.

## API

| Metode & path | Fungsi | Akses |
| --- | --- | --- |
| `GET /health` | Cek kesehatan | Publik |
| `POST /api/complaints` | Buat pengaduan | Publik |
| `GET /api/complaints/:code` | Lacak tiket | Publik |
| `POST /api/admin/login` | Login admin | Publik |
| `POST /api/admin/logout` | Logout | Admin |
| `GET /api/admin/complaints` | Daftar (filter `status`, `q`, `page`, `per=6`) | Admin |
| `PATCH /api/admin/complaints/:id/status` | Ubah status | Admin |
| `POST /api/admin/complaints/:id/responses` | Tambah tanggapan | Admin |
| `DELETE /api/admin/complaints/:id` | Hapus (soft delete) | Admin |

Kategori: `Akademik`, `Fasilitas`, `Layanan`, `Lainnya`. Status: `Menunggu`, `Diverifikasi`, `Diproses`, `Selesai`. Validasi: judul min 5, uraian min 20, spasi-only ditolak, duplikasi identik dalam 24 jam ditolak (409). Anonim: nama pelapor tidak disimpan.

## Struktur

```
app/                 CI4 aplikasi (Controllers, Models, Filters, Database, Config)
app/Database/        migrations + seeds
public/              dokumen web + halaman statis + assets
tests/               PHPUnit feature/unit
.github/workflows/   CI + CD
render.yaml          konfigurasi deploy
.env.example
```

## Deploy

Push ke `main` -> CI -> `deploy.yml` memicu Render deploy hook lalu `curl $APP_URL/health`. Secrets GitHub: `RENDER_DEPLOY_HOOK_URL`, `APP_URL`. Env hosting: `CI_ENVIRONMENT=production`, `app.baseURL`, `ADMIN_USERNAME`, `ADMIN_PASSWORD`. Catatan RK-11: SQLite pada disk ephemeral hosting bisa hilang; pakai DB terkelola + `php spark db:seed` untuk data awal, atau seed saat build.
