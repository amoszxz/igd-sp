# Cara Screenshot / Lampiran Kode Sumber Lengkap

## Opsi 1 — Semua file sekaligus (disarankan)

1. Pastikan **Apache XAMPP** aktif.
2. Buka di browser:

   **http://localhost/igd-sp/lampiran/cetak-kode.php**

3. Halaman menampilkan **13 file kode lengkap** dengan nomor baris.
4. Pilih salah satu:
   - **Cetak / Simpan PDF** → lampiran satu PDF untuk dokumentasi.
   - **Screenshot per file** → scroll ke setiap bagian, gunakan Snipping Tool (`Win + Shift + S`).

## Opsi 2 — Screenshot dari VS Code / Cursor

1. Buka folder `C:\xampp\htdocs\igd-sp` di editor.
2. Buka setiap file berikut, tampilkan **seluruh baris** (scroll), lalu screenshot:

| No | File | Keterangan |
|----|------|------------|
| B.1 | `index.php` | Router & layout |
| B.2 | `config/database.php` | Koneksi DB |
| B.3 | `database.sql` | Skema & data |
| B.4 | `views/diagnosa/index.php` | Form diagnosa |
| B.5 | `views/diagnosa/hasil.php` | Mesin inferensi |
| B.6 | `views/admin/login.php` | Login |
| B.7 | `views/admin/register.php` | Register |
| B.8 | `views/admin/dashboard.php` | Dashboard |
| B.9 | `views/admin/gejala.php` | CRUD gejala |
| B.10 | `views/admin/penyakit.php` | CRUD penyakit |
| B.11 | `views/admin/basis_pengetahuan.php` | Basis pengetahuan |
| B.12 | `views/admin/data_diagnosa.php` | Data diagnosa |
| B.13 | `views/admin/kelola_admin.php` | Kelola admin |

## Penamaan file screenshot (untuk lampiran skripsi)

```
Lampiran_B1_index_php.png
Lampiran_B2_database_php.png
Lampiran_B3_database_sql.png
...
Lampiran_B13_kelola_admin_php.png
```

## Sisipkan ke dokumentasi Word

1. Bab IV — Implementasi → subbab kode.
2. Setiap screenshot beri judul: *Gambar B.X Source Code [nama file]*.
3. Font kode di Word (jika copy-paste): **Courier New** atau **Consolas**, 9–10 pt.
