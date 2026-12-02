# Product Requirements Document (PRD): SuaraUntad

Aplikasi Web Pengaduan Mahasiswa dengan Implementasi DevOps, Manajemen Risiko, CI/CD (GitHub), dan Analisis Bug. Proyek UAS · Versi 1.0 (Draft) · 2 Desember 2026 · Disusun oleh: \[Nama Tim\]

## 1. Informasi Dokumen dan Ringkasan

| Item | Keterangan |
| --- | --- |
| Nama produk | SuaraUntad |
| Aplikasi pilihan UAS | Pengaduan Mahasiswa (satu dari enam pilihan pada ketentuan UAS) |
| Jenis | Aplikasi sederhana berbasis web |
| Tim / anggota | \[Nama Tim\]: \[Anggota 1\], \[Anggota 2\], \[Anggota 3\], \[Anggota 4\] |
| Repository GitHub | \[URL repository\] |
| Prototipe UI | https://claude.ai/artifact/BuQP5fpw6mHQFCUp5gTno8 |
| Status dokumen | Draft untuk disepakati tim |

**Ringkasan.** SuaraUntad adalah aplikasi web tempat mahasiswa menyampaikan pengaduan (akademik, fasilitas, layanan, dan lainnya), memperoleh nomor tiket, dan memantau penanganannya. Admin unit melihat daftar pengaduan, mengubah status, membalas, dan menghapus pengaduan yang tidak layak. Proyek ini sekaligus menjadi wahana menerapkan empat materi UAS: DevOps, manajemen risiko, CI/CD dengan GitHub, dan analisis bug.

**Ringkasan rencana commit (detail pada Bagian 11).** Rencana memuat 9 commit, melampaui syarat minimal 5 commit. Setiap commit memiliki tujuan, daftar file, dan bukti verifikasi yang jelas.

| No. | Pesan commit | Isi singkat |
| --- | --- | --- |
| C1 | `chore: initialize repository and project structure` | Repo, struktur folder, README, aturan kontribusi, draft dokumen risiko |
| C2 | `feat: add database schema and Express server` | Server, skema database, health check, data awal |
| C3 | `feat: add complaint submission and ticket tracking` | Form pengaduan, nomor tiket, halaman lacak |
| C4 | `feat: add admin login and ticket management dashboard` | Login admin, dashboard, ubah status, balas, hapus |
| C5 | `test: add unit and integration tests` | Jest dan Supertest, rencana uji, hasil uji pertama |
| C6 | `ci: add GitHub Actions workflow for build and test` | Workflow CI otomatis, lencana status, proteksi branch |
| C7 | `fix: resolve validation, delete, and duplicate bugs` | Perbaikan bug hasil pengujian, tes regresi, analisis bug |
| C8 | `cd: add automated deployment workflow` | Deploy otomatis, health check pasca-deploy, panduan environment |
| C9 | `docs: add risk management, DevOps, and final report` | Dokumen akhir, tangkapan layar, rilis v1.0.0 |

## 2. Latar Belakang dan Tujuan

### 2.1 Masalah yang diselesaikan

Pengaduan mahasiswa yang disampaikan lewat kotak saran, datang langsung, atau pesan berantai sulit dilacak, tidak jelas penanganannya, dan membuat pelapor khawatir identitasnya diketahui. Pengelola juga kesulitan merekap dan memprioritaskan laporan.

### 2.2 Tujuan produk

1. Mahasiswa dapat mengirim pengaduan dalam beberapa langkah, dengan opsi identitas dirahasiakan.
2. Setiap pengaduan memiliki nomor tiket dan status yang dapat dipantau.
3. Admin dapat menindaklanjuti pengaduan secara terstruktur melalui satu dashboard.

### 2.3 Tujuan akademik (sesuai ketentuan UAS)

Tujuan project: mengembangkan aplikasi sederhana berbasis web dengan menerapkan praktik DevOps, manajemen risiko, otomatisasi CI/CD menggunakan GitHub, serta melakukan analisis dan perbaikan bug.

| Materi UAS | Penerapan pada proyek ini | Bukti yang dihasilkan |
| --- | --- | --- |
| 1. DevOps (Plan, Code, Build, Test, Release, Deploy, Operate, Monitor) | Delapan tahap dipetakan ke aktivitas nyata (Bagian 9) | `docs/devops.md`, riwayat commit, Actions run |
| 2. Manajemen risiko (identifikasi, analisis, mitigasi) | Register 12 risiko dengan skor dan mitigasi (Bagian 12) | `docs/risk-management.md` |
| 3. CI/CD dan GitHub (Coding dan Commit, Push, GitHub Actions, Deployment) | Dua workflow: `ci.yml` dan `deploy.yml` (Bagian 10) | Tab Actions, lencana status |
| 4. Bug analysis (pengujian, identifikasi, analisis penyebab, perbaikan) | 16 test case dan log bug dengan analisis penyebab (Bagian 13) | `docs/test-plan.md`, `docs/bug-analysis.md` |

### 2.4 Pemetaan output UAS ke artefak

| Output yang diminta UAS | Artefak pada proyek |
| --- | --- |
| Aplikasi sederhana yang dapat dijalankan | Aplikasi SuaraUntad (lokal dan URL deployment) |
| Repository GitHub (riwayat commit, branch, workflow CI/CD) | Repository dengan 9 commit, 8 branch fitur, `ci.yml`, `deploy.yml` |
| Dokumen manajemen risiko | `docs/risk-management.md` |
| Laporan analisis dan perbaikan bug | `docs/bug-analysis.md` |
| Dokumentasi penerapan DevOps | `docs/devops.md` |
| Presentasi dan demonstrasi aplikasi | Slide presentasi dan `docs/demo-script.md` |

## 3. Ruang Lingkup

### 3.1 Dalam lingkup (MVP)

- Beranda, form pengaduan, nomor tiket, dan pelacakan tiket.
- Opsi pengaduan anonim.
- Login admin, dashboard tiket, ubah status, tanggapan, dan hapus (soft delete).
- Validasi input dan pengecekan duplikasi.
- Endpoint `/health`, tes otomatis, pipeline CI/CD, dan deployment.

### 3.2 Di luar lingkup (versi ini)

- Akun mahasiswa dan halaman Profil, notifikasi email, dan SSO kampus (ada pada prototipe UI, ditunda).
- Pengelolaan unit dan pengguna, halaman laporan, serta pengaturan lanjutan.
- Aplikasi mobile native.

### 3.3 Prinsip

Aplikasi dibuat sederhana agar fokus UAS tetap pada praktik DevOps, risiko, CI/CD, dan bug, bukan pada banyaknya fitur.

## 4. Pengguna

| Peran | Deskripsi | Kebutuhan utama |
| --- | --- | --- |
| Mahasiswa (pelapor) | Mahasiswa Universitas Tadulako yang ingin melapor | Melapor cepat, boleh anonim, mendapat nomor tiket, melacak status |
| Admin unit | Petugas yang menindaklanjuti laporan | Melihat daftar, menyaring, mengubah status, membalas, menghapus laporan tidak layak |

## 5. Kebutuhan Fungsional

Prioritas memakai MoSCoW: **M** (Must), **S** (Should), **C** (Could).

| ID | Kebutuhan | Prioritas | Kriteria penerimaan |
| --- | --- | --- | --- |
| FR-01 | Sebagai pengunjung, saya melihat Beranda dengan tombol Buat Pengaduan dan Lacak Tiket | M | Kedua tombol berfungsi dan mengarah ke halaman yang benar |
| FR-02 | Sebagai mahasiswa, saya mengirim pengaduan dengan kategori, judul, uraian, dan opsi anonim | M | Kategori wajib; judul minimal 5 karakter; uraian minimal 20 karakter; isian hanya spasi ditolak; pesan galat spesifik muncul di dekat kolom |
| FR-03 | Sistem membuat nomor tiket otomatis | M | Format `PGD-0001` dan seterusnya, unik, ditampilkan setelah kirim |
| FR-04 | Sebagai mahasiswa, saya melacak tiket dengan nomor tiket | M | Menampilkan status, linimasa, dan tanggapan; nomor tidak ada menampilkan pesan Tiket tidak ditemukan |
| FR-05 | Sistem menolak pengaduan ganda | M | Judul dan uraian identik (tanpa memperhatikan huruf besar-kecil dan spasi tepi) dalam 24 jam ditolak dengan pesan jelas; tombol kirim dinonaktifkan saat proses |
| FR-06 | Sebagai admin, saya login | M | Kredensial benar menghasilkan sesi; salah menghasilkan galat 401; sandi disimpan sebagai hash |
| FR-07 | Sebagai admin, saya melihat daftar tiket | M | Tabel dengan ID, judul, kategori, status, tanggal; filter status; pencarian; hanya tiket tidak terhapus |
| FR-08 | Sebagai admin, saya mengubah status tiket | M | Urutan Menunggu, Diverifikasi, Diproses, Selesai; nilai tidak valid ditolak; perubahan tampil di halaman Lacak |
| FR-09 | Sebagai admin, saya menulis tanggapan | M | Tanggapan tersimpan dan tampil pada halaman Lacak |
| FR-10 | Sebagai admin, saya menghapus pengaduan | M | Ada dialog konfirmasi; tiket ditandai terhapus (soft delete) dan hilang dari daftar |
| FR-11 | Sistem menyediakan health check | M | `GET /health` menghasilkan 200 dan `{"status":"ok"}` |
| FR-12 | Pagination daftar admin | S | Maksimal 6 tiket per halaman dengan tombol Sebelumnya dan Berikutnya |
| FR-13 | Halaman 404 | S | Tautan salah menampilkan halaman 404 dengan tautan ke Beranda |
| FR-14 | Unggah lampiran (maks. 5 MB) | C | Format gambar atau PDF; ukuran berlebih ditolak |
| FR-15 | Akun mahasiswa dan Profil | C | Ditunda ke versi berikutnya |

## 6. Kebutuhan Nonfungsional

| Aspek | Kebutuhan |
| --- | --- |
| Keamanan | Sandi di-hash (bcrypt); rahasia hanya di variabel lingkungan; input disanitasi; query berparameter; endpoint admin dilindungi |
| Privasi | Pada pengaduan anonim nama pelapor tidak disimpan dan tidak ditampilkan |
| Kinerja | Halaman utama termuat di bawah 3 detik pada koneksi biasa; respons API di bawah 500 ms untuk data contoh |
| Ketersediaan | Aplikasi dapat dijalankan lokal dengan satu perintah dan dapat diakses melalui URL deployment saat demonstrasi |
| Kegunaan | Kontras warna minimal 4,5 : 1; formulir berlabel; tampilan responsif hingga 390 px |
| Keterpeliharaan | Kode terstruktur, tes otomatis, dan lint pada pipeline; dokumentasi pada README |
| Portabilitas | Konfigurasi lewat `.env`; skrip seed untuk menyiapkan data awal |

## 7. Desain Antarmuka

Antarmuka mengacu pada prototipe SuaraUntad yang telah dibuat (sistem desain: biru #2563EB, tinta #0B1220, font DM Sans, sudut membulat, tema langit). Untuk MVP hanya sebagian layar yang diimplementasikan.

| Layar MVP | Dari prototipe | Kebutuhan |
| --- | --- | --- |
| Beranda | Beranda | FR-01 |
| Buat Pengaduan (dan layar sukses) | Buat Pengaduan | FR-02, FR-03, FR-05 |
| Lacak Pengaduan | Lacak | FR-04 |
| Masuk Admin | Masuk | FR-06 |
| Dashboard Admin | Dashboard Admin | FR-07, FR-10, FR-12 |
| Detail Tiket | Detail Tiket | FR-08, FR-09 |
| 404 | 404 | FR-13 |

Status tiket memakai warna dan teks: Menunggu (abu), Diverifikasi (oranye), Diproses (biru), Selesai (hijau). Penjelasan lengkap alasan desain ada pada Laporan Perancangan UI.

## 8. Arsitektur dan Teknologi

Teknologi di bawah ini adalah **usulan** dan dapat disesuaikan dengan keahlian tim.

| Komponen | Usulan | Alasan |
| --- | --- | --- |
| Backend | Node.js 20 dan Express | Sederhana dan mudah diuji |
| Database | SQLite (better-sqlite3) | Tanpa server terpisah, mudah di-seed |
| Frontend | HTML, CSS, dan JavaScript murni (token desain SuaraUntad) | Ringan, sesuai prototipe |
| Pengujian | Jest dan Supertest | Mendukung uji unit dan API |
| Lint | ESLint | Dijalankan pada pipeline |
| CI/CD | GitHub Actions | Diwajibkan oleh materi UAS |
| Hosting | Render (alternatif Railway) | Deploy otomatis lewat hook dari GitHub Actions |
| Monitoring | `/health`, log hosting, UptimeRobot (opsional) | Tahap Monitor DevOps |

### 8.1 Model data

| Tabel | Kolom utama |
| --- | --- |
| `complaints` | id, ticket\_code (unik), category, title, description, is\_anonymous, reporter\_name, status, created\_at, deleted\_at |
| `responses` | id, complaint\_id, message, created\_at |
| `admins` | id, username (unik), password\_hash |

### 8.2 Endpoint API

| Metode dan path | Fungsi | Akses |
| --- | --- | --- |
| `GET /health` | Cek kesehatan layanan | Publik |
| `POST /api/complaints` | Membuat pengaduan | Publik |
| `GET /api/complaints/:code` | Melacak tiket | Publik |
| `POST /api/admin/login` | Login admin | Publik |
| `GET /api/admin/complaints` | Daftar tiket (filter, cari, halaman) | Admin |
| `PATCH /api/admin/complaints/:id/status` | Ubah status | Admin |
| `POST /api/admin/complaints/:id/responses` | Tambah tanggapan | Admin |
| `DELETE /api/admin/complaints/:id` | Hapus (soft delete) | Admin |

## 9. Penerapan DevOps

Siklus DevOps pada materi UAS terdiri atas delapan tahap: Plan, Code, Build, Test, Release, Deploy, Operate, dan Monitor. Berikut pemetaannya pada proyek ini.

| Tahap | Aktivitas pada proyek | Alat | Bukti |
| --- | --- | --- | --- |
| Plan | Menyusun PRD, memecah pekerjaan menjadi issue, menyusun jadwal | GitHub Issues dan Projects, dokumen ini | Papan proyek, `docs/PRD.md` |
| Code | Menulis kode di branch fitur, commit kecil dan bermakna, review lewat pull request | Git, VS Code, Conventional Commits | Riwayat commit, PR |
| Build | Instalasi dependensi bersih, lint, dan build otomatis | `npm ci`, ESLint, GitHub Actions | Job `build-test` |
| Test | Uji unit dan integrasi otomatis, laporan cakupan | Jest, Supertest | Hasil `npm test`, laporan coverage |
| Release | Penandaan versi dan catatan rilis | Git tag, GitHub Releases | Rilis `v1.0.0` |
| Deploy | Deploy otomatis ke hosting setelah CI hijau | GitHub Actions, Render | Workflow `deploy.yml`, URL aplikasi |
| Operate | Menjalankan aplikasi dengan variabel lingkungan dan data awal | `.env`, skrip seed | `README.md` |
| Monitor | Memantau `/health`, log, dan status pipeline; temuan menjadi issue baru | Log hosting, UptimeRobot (opsional), tab Actions | Catatan pemantauan pada `docs/devops.md` |

Siklus ini berulang: temuan pada tahap Monitor dicatat sebagai issue dan kembali ke tahap Plan.

## 10. GitHub, Branching, dan CI/CD

### 10.1 Alur CI/CD

Alur mengikuti materi UAS: **Coding dan Commit**, lalu **Push ke GitHub**, lalu **GitHub Actions (build dan test otomatis)**, lalu **Deployment aplikasi**.

### 10.2 Strategi branch

- `main`: selalu stabil dan menjadi sumber deployment. Perubahan hanya masuk lewat pull request dan setelah CI hijau.
- Branch fitur dibuat dari `main` dengan awalan sesuai jenis kerja: `feature/`, `test/`, `ci/`, `fix/`, `cd/`, dan `docs/`.
- Branch dihapus setelah di-merge.

### 10.3 Konvensi commit

Format `tipe: deskripsi singkat dalam bahasa Inggris, kalimat perintah, huruf kecil`. Tipe yang dipakai: `feat`, `fix`, `test`, `ci`, `cd`, `docs`, `chore`. Satu commit berisi satu tujuan yang utuh. Badan commit menjelaskan alasan perubahan bila perlu.

### 10.4 Aturan pull request

- Judul PR memakai format konvensi commit dan menautkan issue (misalnya `Closes #3`).
- Minimal satu anggota lain melakukan review sebelum merge.
- Status check `build-test` harus hijau.

### 10.5 Workflow GitHub Actions

| Workflow | Pemicu | Isi |
| --- | --- | --- |
| `ci.yml` | Push dan pull request ke `main` | Checkout, setup Node 20 dengan cache, `npm ci`, lint, test dengan coverage, unggah laporan coverage |
| `deploy.yml` | Push ke `main` (setelah CI hijau) | Memicu deploy ke hosting lewat hook, menunggu, lalu health check pada `/health` |

Rahasia yang disimpan di GitHub Secrets: `RENDER_DEPLOY_HOOK_URL`, `APP_URL`. Rahasia aplikasi (`SESSION_SECRET`, `ADMIN_USERNAME`, `ADMIN_PASSWORD`) diatur pada variabel lingkungan hosting dan tidak pernah dikomit. Contoh isi workflow ada pada Lampiran A dan B.

## 11. Rencana Commit

Bagian ini adalah rencana kerja commit demi commit. Syarat UAS minimal 5 commit; rencana ini memuat 9 commit agar setiap tahap alur project terwakili: Perencanaan dan Desain (C1), Implementasi (C2 sampai C4), Pengujian dan Analisis Bug (C5 dan C7), CI/CD (C6), Deployment (C8), serta Evaluasi dan Laporan (C9).

**Aturan pembagian.** Commit dibagi rata antaranggota agar riwayat commit menunjukkan kontribusi setiap orang. Kolom Pelaksana diisi tim.

| Commit | Branch | Alur project | Pelaksana |
| --- | --- | --- | --- |
| C1 | `main` | Perencanaan dan Desain | \[Anggota\] |
| C2 | `feature/db-server` | Implementasi | \[Anggota\] |
| C3 | `feature/complaint-flow` | Implementasi | \[Anggota\] |
| C4 | `feature/admin-panel` | Implementasi | \[Anggota\] |
| C5 | `test/api-tests` | Pengujian dan Analisis Bug | \[Anggota\] |
| C6 | `ci/github-actions` | CI/CD (GitHub) | \[Anggota\] |
| C7 | `fix/bug-analysis` | Pengujian dan Analisis Bug | \[Anggota\] |
| C8 | `cd/deployment` | Deployment Aplikasi | \[Anggota\] |
| C9 | `docs/final-report` | Evaluasi dan Laporan | \[Anggota\] |

### C1: Inisialisasi repository dan struktur proyek

**Pesan commit:** `chore: initialize repository and project structure`

**Tahap DevOps:** Plan (dan awal Code). **Branch:** `main`.

**Isi perubahan:**

- Membuat repository GitHub `suarauntad` dan mengaktifkan GitHub Projects untuk papan tugas.
- Membuat struktur folder: `src/`, `public/`, `tests/`, `db/`, `docs/`, `.github/`.
- `README.md`: deskripsi aplikasi, teknologi, cara menjalankan, dan struktur folder.
- `.gitignore` (mengecualikan `node_modules/`, `.env`, dan berkas `*.db`) serta `.env.example` berisi nama variabel tanpa nilai rahasia.
- `package.json` dengan skrip `start`, `dev`, `lint`, dan `test`.
- `CONTRIBUTING.md`: aturan branch, konvensi commit, dan aturan pull request.
- `.github/PULL_REQUEST_TEMPLATE.md` dan `.github/ISSUE_TEMPLATE/bug_report.md`.
- `docs/PRD.md` (dokumen ini) dan draft awal `docs/risk-management.md`.

**Bukti selesai:** repository tampil di GitHub dengan README terbaca; `git log` memuat commit pertama; papan proyek berisi issue untuk C2 sampai C9.

**Terkait:** risiko RK-01 (kehilangan kode, mitigasi backup di GitHub) dan RK-03 (keterlambatan, mitigasi jadwal). Output UAS: repository GitHub dan dokumen manajemen risiko.

### C2: Skema database dan server dasar

**Pesan commit:** `feat: add database schema and Express server`

**Tahap DevOps:** Code dan Build. **Branch:** `feature/db-server`.

**Isi perubahan:**

- `src/server.js`: server Express, middleware JSON, penyajian berkas statis `public/`, dan port dari variabel lingkungan.
- `src/db.js`: koneksi SQLite dan inisialisasi skema saat server dijalankan.
- `db/schema.sql`: tabel `complaints`, `responses`, dan `admins` sesuai Bagian 8.1, termasuk batasan `UNIQUE` pada `ticket_code` dan `username`.
- `scripts/seed.js`: membuat akun admin awal dari variabel lingkungan dan tiga pengaduan contoh.
- Endpoint `GET /health` (FR-11).
- Konfigurasi ESLint dan skrip `npm run lint`.

**Bukti selesai:** `npm start` berjalan; `curl http://localhost:3000/health` menghasilkan 200; berkas database terbentuk dan tabel tersedia setelah seed.

**Terkait:** FR-11; risiko RK-11 (data hilang) melalui skrip seed.

### C3: Pengajuan pengaduan dan pelacakan tiket

**Pesan commit:** `feat: add complaint submission and ticket tracking`

**Tahap DevOps:** Code. **Branch:** `feature/complaint-flow`.

**Isi perubahan:**

- `src/routes/complaints.js`: `POST /api/complaints` (validasi bidang wajib dan kategori) dan `GET /api/complaints/:code`.
- `src/services/ticket.js`: pembuat nomor tiket `PGD-0001` dan seterusnya.
- `public/index.html` (Beranda), `public/buat.html` (form dan layar sukses), `public/lacak.html` (linimasa status dan tanggapan), `public/404.html`.
- `public/css/style.css`: token desain SuaraUntad (warna, font DM Sans, radius) diambil dari prototipe UI.
- `public/js/buat.js` dan `public/js/lacak.js`: kirim form, tampilkan nomor tiket, cari tiket, keadaan Tiket tidak ditemukan.

**Bukti selesai:** mengisi form menghasilkan nomor tiket; memasukkan nomor tersebut di halaman Lacak menampilkan status Menunggu.

**Terkait:** FR-01 sampai FR-04 dan FR-13.

### C4: Login admin dan dashboard pengelolaan tiket

**Pesan commit:** `feat: add admin login and ticket management dashboard`

**Tahap DevOps:** Code dan Build. **Branch:** `feature/admin-panel`.

**Isi perubahan:**

- `src/routes/auth.js`: `POST /api/admin/login` dengan perbandingan hash bcrypt dan middleware `requireAdmin`.
- `src/routes/admin.js`: daftar tiket (filter status, pencarian, halaman), ubah status, tambah tanggapan, dan hapus (soft delete lewat `deleted_at`).
- `public/admin/login.html`, `dashboard.html`, dan `detail.html` beserta skrip pendukung.
- Dashboard: kartu ringkasan, tabel tiket, filter, pagination, tombol Majukan dan Hapus (dengan dialog konfirmasi).

**Bukti selesai:** login benar dan salah berperilaku sesuai; mengubah status di admin tampil di halaman Lacak; tiket yang dihapus hilang dari daftar.

**Terkait:** FR-06 sampai FR-10 dan FR-12.

### C5: Tes unit dan integrasi

**Pesan commit:** `test: add unit and integration tests`

**Tahap DevOps:** Test. **Branch:** `test/api-tests`.

**Isi perubahan:**

- Menambah `jest` dan `supertest` sebagai devDependencies serta `jest.config.js` dengan database SQLite in-memory untuk tes.
- `tests/unit/ticket.test.js`: format dan keunikan nomor tiket.
- `tests/api/complaints.test.js`: tes pembuatan dan pelacakan tiket (TC-01 sampai TC-08).
- `tests/api/admin.test.js`: tes login, otorisasi, ubah status, dan hapus (TC-09 sampai TC-14).
- `tests/api/health.test.js`: TC-15.
- `docs/test-plan.md`: daftar test case (Bagian 13) dan hasil eksekusi pertama.
- Skrip `npm test` dan `npm run test:coverage`.

**Bukti selesai:** `npm test` dijalankan dan hasil (lulus atau gagal) dicatat. Setiap tes yang gagal menjadi entri awal pada `docs/bug-analysis.md`.

**Terkait:** risiko RK-02 (kesalahan program, mitigasi testing); output UAS laporan analisis bug.

### C6: Pipeline CI dengan GitHub Actions

**Pesan commit:** `ci: add GitHub Actions workflow for build and test`

**Tahap DevOps:** Build dan Test. **Branch:** `ci/github-actions`.

**Isi perubahan:**

- `.github/workflows/ci.yml` dengan pemicu push dan pull request ke `main`, job `build-test` pada `ubuntu-latest`: checkout, setup Node 20 dengan cache npm, `npm ci`, `npm run lint`, `npm run test:coverage`, dan unggah laporan coverage sebagai artifact.
- Lencana status CI pada `README.md`.
- Mengaktifkan proteksi branch `main`: wajib pull request dan wajib status check `build-test` hijau.
- Menambahkan `npm audit --audit-level=high` sebagai langkah pemeriksaan dependensi.

**Bukti selesai:** tab Actions menampilkan run; pada pull request muncul status check. Bila tes dari C5 masih gagal, run merah ini disimpan sebagai tangkapan layar bukti CI mendeteksi bug.

**Terkait:** RK-06 (pipeline gagal) dan RK-12 (dependensi rentan). Output UAS: workflow CI.

### C7: Perbaikan bug hasil pengujian

**Pesan commit:** `fix: resolve validation, delete, and duplicate bugs`

**Tahap DevOps:** Test dan Code. **Branch:** `fix/bug-analysis`.

**Isi perubahan:**

- Memperbaiki setiap bug yang tercatat pada C5 dan C6. Tiga kandidat utama (sesuai contoh analisis bug UAS):
  - BUG-01, data kosong dapat disimpan: validasi sisi server dengan `trim()` dan batas panjang, serta pesan galat spesifik.
  - BUG-02, tombol hapus tidak berfungsi: memperbaiki rute dan fungsi hapus serta pemanggilan dari dashboard.
  - BUG-03, data ganda: pengecekan duplikasi dalam 24 jam dan penonaktifan tombol kirim saat proses.
- Menambah tes regresi untuk setiap bug yang diperbaiki.
- Melengkapi `docs/bug-analysis.md`: bug, penyebab, solusi, tes, commit, dan status.
- Pada pesan commit atau PR dicantumkan `Fixes #n` agar issue tertutup otomatis.

**Bukti selesai:** `npm test` hijau; run CI pada PR berubah dari merah menjadi hijau.

**Catatan kejujuran.** Ketiga bug di atas adalah skenario uji prioritas. Bila ternyata tidak muncul, laporan mencatat Tidak ditemukan beserta tesnya, dan bug lain yang benar-benar ditemukan dianalisis dengan format yang sama.

### C8: Deployment otomatis

**Pesan commit:** `cd: add automated deployment workflow`

**Tahap DevOps:** Release, Deploy, dan Operate. **Branch:** `cd/deployment`.

**Isi perubahan:**

- `.github/workflows/deploy.yml`: berjalan setelah CI hijau pada `main`, memicu deploy lewat `RENDER_DEPLOY_HOOK_URL`, menunggu layanan siap, lalu menjalankan `curl -f $APP_URL/health`.
- `render.yaml` (atau berkas konfigurasi hosting setara) berisi perintah build dan start.
- Memperbarui `.env.example` dan bagian Deployment pada `README.md` (daftar variabel, langkah seed, URL aplikasi).
- Membuat GitHub Environment `production` untuk menyimpan rahasia deployment.

**Bukti selesai:** push ke `main` memicu deploy; URL aplikasi dapat diakses; `/health` menghasilkan 200 pada log workflow.

**Terkait:** RK-04 (kebocoran secret) dan RK-07 (deployment gagal). Output UAS: aplikasi dapat dijalankan dan workflow CI/CD.

### C9: Dokumentasi akhir dan rilis

**Pesan commit:** `docs: add risk management, DevOps, and final report`

**Tahap DevOps:** Release dan Monitor. **Branch:** `docs/final-report`.

**Isi perubahan:**

- `docs/risk-management.md` final: register risiko (Bagian 12) dengan status akhir tiap risiko.
- `docs/devops.md`: pemetaan delapan tahap DevOps dengan tautan ke commit, PR, dan run Actions sebagai bukti.
- `docs/bug-analysis.md` final dan `docs/test-plan.md` dengan hasil akhir.
- `docs/img/`: tangkapan layar aplikasi, CI merah ke hijau, dan hasil deploy.
- `docs/demo-script.md`: skenario demonstrasi untuk presentasi.
- Pembaruan akhir `README.md`; pembuatan tag `v1.0.0` dan GitHub Release berisi catatan rilis.

**Bukti selesai:** semua dokumen output UAS tersedia di repository dan rilis `v1.0.0` terbit.

**Terkait:** seluruh output UAS (dokumen risiko, laporan bug, dokumentasi DevOps, presentasi).

## 12. Manajemen Risiko

### 12.1 Metode

Risiko diidentifikasi dari tahapan proyek, dianalisis dengan skor **Skor = Probabilitas (1 sampai 5) × Dampak (1 sampai 5)**, lalu dimitigasi. Level: Rendah (skor 1 sampai 6), Sedang (7 sampai 14), Tinggi (15 sampai 25). Register ditinjau setiap minggu dan diperbarui pada `docs/risk-management.md`.

### 12.2 Register risiko

| ID | Risiko | Kategori | P | D | Skor | Mitigasi | Kontingensi |
| --- | --- | --- | --- | --- | --- | --- | --- |
| RK-01 | Kehilangan kode program | Teknis | 2 | 5 | 10 (Sedang) | Backup di GitHub: push setiap commit, proteksi branch `main` | Clone ulang dari remote; salinan lokal anggota lain |
| RK-02 | Kesalahan program (bug) | Teknis | 4 | 3 | 12 (Sedang) | Melakukan testing otomatis, review PR, CI wajib hijau | Branch hotfix dan tes regresi |
| RK-03 | Keterlambatan pengerjaan | Jadwal | 3 | 4 | 12 (Sedang) | Menyusun jadwal project dan papan issue; cek progres rutin | Memotong fitur prioritas C atau S |
| RK-04 | Kebocoran kredensial (secret) | Keamanan | 2 | 5 | 10 (Sedang) | `.env` di `.gitignore`, GitHub Secrets, secret scanning | Merotasi kredensial dan membersihkan riwayat |
| RK-05 | Identitas pelapor anonim terungkap | Privasi | 2 | 5 | 10 (Sedang) | Nama tidak disimpan pada pengaduan anonim; akses admin dibatasi | Menghapus data terkait dan menambal celah |
| RK-06 | Pipeline CI/CD gagal atau salah konfigurasi | Operasional | 3 | 3 | 9 (Sedang) | Workflow sederhana, diuji di branch, dependensi di-cache | Menjalankan tes dan deploy manual sementara |
| RK-07 | Deployment gagal atau hosting gratis tidak tersedia | Operasional | 3 | 4 | 12 (Sedang) | Health check pasca-deploy, rilis bertag untuk rollback | Demo lokal dan rekaman layar cadangan |
| RK-08 | Anggota tim berhalangan | SDM | 2 | 3 | 6 (Rendah) | Dokumentasi README, tiap area dikuasai minimal dua orang | Redistribusi tugas |
| RK-09 | Perluasan lingkup (scope creep) | Lingkup | 3 | 3 | 9 (Sedang) | Prioritas MoSCoW; fitur C ditunda; PRD sebagai acuan | Membekukan fitur 3 hari sebelum tenggat |
| RK-10 | Konflik merge | Teknis | 3 | 2 | 6 (Rendah) | Branch kecil dan berumur pendek, rebase rutin, PR sering | Penyelesaian konflik bersama |
| RK-11 | Data hilang di hosting (disk sementara) | Teknis | 4 | 3 | 12 (Sedang) | Skrip seed, ekspor data, opsi database terkelola | Seed ulang sebelum demonstrasi |
| RK-12 | Dependensi rentan atau versi bentrok | Teknis | 2 | 3 | 6 (Rendah) | Lockfile, `npm audit` pada CI, pembaruan terjadwal | Mengunci versi aman |

Kolom PIC (penanggung jawab) dan status tiap risiko dilengkapi tim pada `docs/risk-management.md`.

## 13. Pengujian dan Analisis Bug

### 13.1 Strategi

- Uji unit untuk logika kecil (nomor tiket, validasi).
- Uji integrasi API dengan Supertest.
- Uji manual alur utama sebelum demonstrasi (daftar periksa pada `docs/test-plan.md`).
- Target cakupan kode minimal 60 persen.

### 13.2 Test case

| ID | Skenario | Hasil yang diharapkan | Terkait |
| --- | --- | --- | --- |
| TC-01 | Membuat pengaduan dengan data valid | Status 201 dan kode tiket `PGD-xxxx` | FR-02, FR-03 |
| TC-02 | Judul kosong | Status 400 dengan pesan galat | FR-02 |
| TC-03 | Judul atau uraian hanya berisi spasi | Status 400 | BUG-01 |
| TC-04 | Uraian kurang dari 20 karakter | Status 400 | FR-02 |
| TC-05 | Kategori tidak valid | Status 400 | FR-02 |
| TC-06 | Mengirim dua kali pengaduan identik dalam 24 jam | Status 409, hanya satu tersimpan | BUG-03, FR-05 |
| TC-07 | Melacak tiket yang ada | Status 200 dengan status dan tanggapan | FR-04 |
| TC-08 | Melacak tiket yang tidak ada | Status 404 | FR-04 |
| TC-09 | Login admin benar dan salah | 200 dan 401 | FR-06 |
| TC-10 | Mengakses endpoint admin tanpa login | Status 401 | FR-06 |
| TC-11 | Mengubah status tiket menjadi nilai valid | Status 200 dan tampil di Lacak | FR-08 |
| TC-12 | Mengubah status menjadi nilai tidak valid | Status 400 | FR-08 |
| TC-13 | Menghapus tiket sebagai admin | Status 200 dan tiket hilang dari daftar | BUG-02, FR-10 |
| TC-14 | Menghapus tiket yang tidak ada | Status 404 | FR-10 |
| TC-15 | `GET /health` | Status 200 dan `{"status":"ok"}` | FR-11 |
| TC-16 | Pengaduan anonim | Nama pelapor tidak tersimpan dan tidak tampil | RK-05 |

### 13.3 Metode analisis bug

Setiap bug dicatat pada issue GitHub memakai templat (Lampiran C) berisi langkah reproduksi, hasil yang diharapkan, hasil aktual, dan tingkat keparahan (Kritis, Tinggi, Sedang, Rendah). Analisis penyebab memakai teknik **5 Whys** hingga ditemukan akar masalah. Perbaikan disertai tes regresi dan ditautkan ke commit.

### 13.4 Kandidat bug awal

Tiga contoh pada materi UAS dipakai sebagai skenario uji prioritas untuk aplikasi ini. Kolom Status diperbarui setelah C5.

| ID | Bug | Penyebab yang diduga | Solusi | Tes | Commit | Status |
| --- | --- | --- | --- | --- | --- | --- |
| BUG-01 | Data kosong dapat disimpan | Tidak ada validasi sisi server (hanya cek bidang kosong tanpa `trim`) | Tambahkan validasi dan batas panjang | TC-02, TC-03, TC-04 | C7 | Menunggu pengujian |
| BUG-02 | Tombol hapus tidak berfungsi | Kesalahan fungsi atau rute hapus belum terhubung ke ID yang benar | Perbaiki fungsi hapus dan pemanggilannya | TC-13, TC-14 | C7 | Menunggu pengujian |
| BUG-03 | Data ganda | Tidak ada pengecekan duplikasi dan tombol kirim dapat ditekan berulang | Tambahkan validasi duplikasi dan nonaktifkan tombol saat proses | TC-06 | C7 | Menunggu pengujian |

## 14. Jadwal dan Peran Tim

### 14.1 Jadwal

Durasi dalam hari kerja dan perlu disesuaikan dengan tenggat UAS: \[tanggal tenggat\].

| Fase (alur project) | Aktivitas | Commit | Estimasi |
| --- | --- | --- | --- |
| Perencanaan dan Desain | PRD, repository, papan tugas, draf risiko | C1 | 2 hari |
| Implementasi (Coding) | Server, form, lacak, admin | C2, C3, C4 | 6 hari |
| Pengujian dan Analisis Bug | Tes otomatis, analisis, perbaikan | C5, C7 | 3 hari |
| CI/CD (GitHub) | Workflow CI dan proteksi branch | C6 | 1 hari |
| Deployment Aplikasi | Workflow deploy dan health check | C8 | 1 hari |
| Evaluasi dan Laporan | Dokumen akhir, rilis, latihan presentasi | C9 | 2 hari |

Urutan merge ke `main`: C1 sampai C4 lebih dulu; C5, C6, dan C7 digabung setelah CI hijau; lalu C8 dan C9.

### 14.2 Peran

| Peran | Tanggung jawab | Nama |
| --- | --- | --- |
| Koordinator proyek | Jadwal, papan tugas, memantau risiko | \[Anggota\] |
| Backend | Server, database, API | \[Anggota\] |
| Frontend | Halaman dan integrasi tampilan | \[Anggota\] |
| QA dan analis bug | Test case, log bug, analisis penyebab | \[Anggota\] |
| DevOps | Workflow CI/CD, deployment, monitoring | \[Anggota\] |

## 15. Kriteria Keberhasilan

### 15.1 Definition of Done

- Kode di-merge ke `main` lewat pull request yang direview.
- Kriteria penerimaan pada Bagian 5 terpenuhi.
- Tes terkait lulus dan CI hijau.
- Dokumentasi terkait diperbarui.

### 15.2 Ukuran keberhasilan

| Ukuran | Target |
| --- | --- |
| Jumlah commit | Minimal 5 (rencana: 9), masing-masing dengan pesan jelas |
| Kebutuhan Must (FR-01 sampai FR-11) | 100 persen lulus uji |
| Cakupan tes | Minimal 60 persen |
| Status CI pada `main` | Hijau |
| Bug kritis atau tinggi yang terbuka | 0 |
| Aplikasi pada URL deployment | `/health` menghasilkan 200 saat demonstrasi |
| Seluruh output UAS | Enam artefak pada Bagian 2.4 tersedia |

## 16. Asumsi dan Pertanyaan Terbuka

| No. | Pertanyaan | Dampak |
| --- | --- | --- |
| 1 | Apakah ada ketentuan bahasa pemrograman atau framework dari dosen? | Mengubah Bagian 8 |
| 2 | Berapa jumlah anggota dan tenggat akhir? | Pembagian commit dan jadwal |
| 3 | Apakah repository wajib publik dan apakah Docker wajib dipakai? | Konfigurasi C1 dan C8 |
| 4 | Hosting apa yang diperbolehkan? | Konfigurasi C8 |
| 5 | Apakah penilaian melihat kontribusi commit per anggota? | Pembagian pelaksana commit |

Asumsi: aplikasi dijalankan sebagai aplikasi sederhana tanpa akun mahasiswa; seluruh data pada tampilan contoh adalah data uji.

## Lampiran A. Contoh `ci.yml`

```yaml
name: CI
on:
  push:
    branches: [main]
  pull_request:
    branches: [main]
jobs:
  build-test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: 20
          cache: npm
      - run: npm ci
      - run: npm run lint
      - run: npm run test:coverage
      - uses: actions/upload-artifact@v4
        with:
          name: coverage
          path: coverage
```

## Lampiran B. Contoh `deploy.yml`

```yaml
name: Deploy
on:
  workflow_run:
    workflows: [CI]
    branches: [main]
    types: [completed]
jobs:
  deploy:
    if: ${{ github.event.workflow_run.conclusion == 'success' }}
    runs-on: ubuntu-latest
    environment: production
    steps:
      - name: Trigger deploy
        run: curl -fsS -X POST "${{ secrets.RENDER_DEPLOY_HOOK_URL }}"
      - name: Wait for service
        run: sleep 60
      - name: Health check
        run: curl -fsS "${{ secrets.APP_URL }}/health"
```

Catatan: dua contoh di atas adalah titik awal dan perlu disesuaikan dengan hosting dan versi yang dipakai tim.

## Lampiran C. Templat

**Laporan bug (issue):** Judul; Langkah reproduksi; Hasil yang diharapkan; Hasil aktual; Tingkat keparahan; Penyebab (5 Whys); Solusi; Commit perbaikan; Status.

**Checklist pull request:** Tujuan perubahan jelas; issue tertaut; tes ditambah atau diperbarui; CI hijau; dokumentasi diperbarui; ditinjau minimal satu anggota.

**Contoh pesan commit yang baik:** `fix: reject whitespace-only title and description` dengan badan: Menambahkan trim dan batas panjang pada validasi POST /api/complaints. Menambah tes TC-03. Fixes #4.
