# Contributing

## Branch
- `main` stabil; ubah hanya lewat pull request + CI hijau.
- Branch dari `main`, awalan `feature/`, `test/`, `ci/`, `fix/`, `cd/`, `docs/`. Hapus setelah merge.

## Commit (Conventional Commits)
`tipe: deskripsi singkat bahasa Inggris, kalimat perintah, huruf kecil`. Tipe: `feat fix test ci cd docs chore`. Satu commit satu tujuan utuh. `Fixes #n` untuk tutup issue. Lihat rencana C1–C9 pada PRD Bagian 11.

## Pull request
- Judul format conventional commit + tautkan issue (`Closes #n`).
- Minimal satu review; status check `build-test` hijau; tes ditambah/diupdate; dokumen diperbarui.
