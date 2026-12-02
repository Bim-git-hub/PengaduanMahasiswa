# Manajemen Risiko — SuaraUntad (draft)

Metode: Skor = Probabilitas (1–5) × Dampak (1–5). Level Rendah 1–6, Sedang 7–14, Tinggi 15–25.
Register final (12 risiko RK-01..RK-12 + PIC + status akhir) disusun pada C9. Sumber awal: PRD Bagian 12.

| ID | Risiko | Kat | P | D | Skor | Mitigasi | Kontingensi | PIC | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| RK-01 | Kehilangan kode | Teknis | 2 | 5 | 10 | GitHub push tiap commit; proteksi `main` | Clone ulang | — | draft |
| RK-02 | Bug | Teknis | 4 | 3 | 12 | PHPUnit, review, CI hijau | hotfix + regresi | — | draft |
| RK-03 | Keterlambatan | Jadwal | 3 | 4 | 12 | jadwal + issue; cek progres | potong C/S | — | draft |
| RK-04 | Kebocoran secret | Keamanan | 2 | 5 | 10 | `.env` gitignore; Secrets | rotasi + bersih riwayat | — | draft |
| RK-05 | Identitas anonim terungkap | Privasi | 2 | 5 | 10 | nama tidak disimpan anonim; admin terbatas | hapus + tambal | — | draft |
| RK-06 | CI/CD gagal | Operasional | 3 | 3 | 9 | workflow sederhana; cache | manual sementara | — | draft |
| RK-07 | Deploy gagal/hosting | Operasional | 3 | 4 | 12 | health check; tag rollback | demo lokal + rekaman | — | draft |
| RK-08 | Anggota berhalangan | SDM | 2 | 3 | 6 | README; dua orang per area | redistribusi | — | draft |
| RK-09 | Scope creep | Lingkup | 3 | 3 | 9 | MoSCoW; C ditunda; PRD acuan | freeze 3 hari | — | draft |
| RK-10 | Konflik merge | Teknis | 3 | 2 | 6 | branch kecil; rebase; PR sering | selesai bersama | — | draft |
| RK-11 | Data hilang hosting (disk sementara) | Teknis | 4 | 3 | 12 | seed; ekspor; DB terkelola | seed ulang | — | draft |
| RK-12 | Dependensi rentan | Teknis | 2 | 3 | 6 | lockfile; `composer audit` CI | kunci versi | — | draft |
