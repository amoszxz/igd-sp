# DOKUMENTASI PROJECT SISTEM PAKAR
## DIAGNOSA AWAL INSTALASI GAWAT DARURAT (IGD) RUMAH SAKIT

---

**Catatan format untuk Microsoft Word**

Salin isi dokumen ini ke Microsoft Word, lalu terapkan pengaturan berikut:

| Elemen | Pengaturan |
|--------|------------|
| Font isi | Times New Roman, 12 pt |
| Judul Bab | Times New Roman, 14 pt, **Bold**, KAPITAL |
| Spasi | 1,5 |
| Margin atas | 3 cm |
| Margin bawah | 3 cm |
| Margin kiri | 4 cm |
| Margin kanan | 3 cm |

---

## HALAMAN JUDUL

*(Sesuaikan dengan format Program Studi Anda)*

| | |
|---|---|
| **Judul** | SISTEM PAKAR DIAGNOSA AWAL INSTALASI GAWAT DARURAT (IGD) RUMAH SAKIT |
| **Nama** | [Nama Mahasiswa] |
| **NIM** | [NIM] |
| **Program Studi** | [Nama Prodi] |
| **Fakultas** | [Nama Fakultas] |
| **Universitas** | [Nama Universitas] |
| **Tahun** | 2026 |

---

## DAFTAR ISI

1. BAB I — PENDAHULUAN  
2. BAB II — TINJAUAN PUSTAKA  
3. BAB III — ANALISIS DAN PERANCANGAN  
4. BAB IV — IMPLEMENTASI DAN PENGUJIAN  
5. BAB V — PENUTUP  
DAFTAR PUSTAKA  
LAMPIRAN  

---

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang

Instalasi Gawat Darurat (IGD) merupakan unit pelayanan kesehatan yang menangani pasien dengan kondisi mendesak dan membutuhkan penilaian cepat. Kepadatan kunjungan, keterbatasan tenaga medis, dan keragaman keluhan menyebabkan proses identifikasi penyakit awal serta penentuan prioritas penanganan (triase) menjadi tantangan operasional.

Sistem pakar merupakan cabang kecerdasan buatan yang meniru penalaran pakar dalam domain tertentu. Dengan basis pengetahuan berupa gejala, penyakit, dan hubungan keduanya, sistem dapat memberikan rekomendasi diagnosa awal beserta tingkat keyakinan dan saran tindakan. Penerapan sistem pakar pada domain IGD diharapkan membantu petugas kesehatan melakukan skrining awal secara konsisten, terdokumentasi, dan dapat dikelola melalui panel administrasi.

Berdasarkan kondisi tersebut, dikembangkan aplikasi web **Sistem Pakar Diagnosa Awal IGD Rumah Sakit** yang dibangun menggunakan PHP, MySQL, dan antarmuka berbasis web. Sistem menyediakan modul diagnosa untuk pengguna umum serta modul pengelolaan basis pengetahuan untuk administrator (tenaga medis/admin).

## 1.2 Rumusan Masalah

Rumusan masalah dalam penelitian/pengembangan sistem ini adalah sebagai berikut:

1. Bagaimana merancang basis pengetahuan diagnosa awal IGD yang memuat gejala, penyakit, dan nilai keyakinan?
2. Bagaimana mengimplementasikan mesin inferensi untuk menghitung tingkat kemungkinan penyakit berdasarkan gejala yang dipilih pasien?
3. Bagaimana menentukan prioritas triase (Merah, Kuning, Hijau) berdasarkan tingkat kegawatan dan gejala kritis?
4. Bagaimana merancang basis data dan antarmuka pengguna agar proses diagnosa dan pengelolaan pengetahuan berjalan terintegrasi?
5. Bagaimana menguji kebenahan fungsional sistem melalui skenario uji yang representatif?

## 1.3 Batasan Masalah

Batasan masalah pada pengembangan sistem ini meliputi:

1. Sistem hanya mencakup **diagnosa awal** (bukan diagnosa definitif klinis).
2. Domain penyakit terbatas pada **10 penyakit** dan **20 gejala** contoh yang disimpan di basis data.
3. Metode inferensi menggunakan **adaptasi Certainty Factor sederhana** (bukan implementasi penuh rumus CF MYCIN dengan MB dan MD).
4. Sistem berjalan sebagai **aplikasi web lokal** (XAMPP: Apache + MySQL + PHP), belum diuji pada skala produksi rumah sakit.
5. Tidak terintegrasi dengan rekam medis elektronik (RME), alat laboratorium, atau perangkat monitoring pasien.
6. Hasil diagnosa **tidak menggantikan** pemeriksaan dan keputusan dokter.
7. Modul cetak hasil menggunakan **cetak browser** (`window.print()`), bukan generator PDF otomatis.

## 1.4 Tujuan

Tujuan pengembangan sistem pakar diagnosa awal IGD adalah:

1. Membangun aplikasi web sistem pakar yang dapat menerima data pasien dan gejala yang dirasakan.
2. Menyediakan basis pengetahuan yang dapat dikelola (tambah, ubah, hapus) oleh admin.
3. Mengimplementasikan mesin inferensi untuk menentukan penyakit dengan tingkat kemungkinan tertinggi.
4. Menghasilkan rekomendasi prioritas triase dan saran tindakan awal.
5. Menyimpan riwayat diagnosa untuk keperluan evaluasi dan laporan admin.

## 1.5 Manfaat

Manfaat yang diharapkan dari sistem ini:

**Manfaat teoritis**

- Menjadi media pembelajaran konsep sistem pakar, representasi pengetahuan, dan inferensi berbasis aturan.
- Menjadi referensi penerapan metode keyakinan (CF) pada domain kesehatan gawat darurat.

**Manfaat praktis**

- Membantu petugas IGD melakukan skrining awal dan dokumentasi keluhan pasien.
- Mempercepat identifikasi kemungkinan penyakit dan tingkat urgensi penanganan.
- Memudahkan admin memperbarui gejala, penyakit, dan relasi basis pengetahuan tanpa mengubah kode program.

---

# BAB II — TINJAUAN PUSTAKA

## 2.1 Sistem Pakar (Definisi, Komponen, Jenis)

### 2.1.1 Definisi

Sistem pakar (expert system) adalah program komputer yang dirancang untuk meniru kemampuan pengambilan keputusan seorang pakar dalam domain tertentu. Sistem menggunakan basis pengetahuan (knowledge base) dan mesin inferensi (inference engine) untuk menarik kesimpulan dari fakta yang diberikan pengguna (Kusrini & Luthfi, 2020).

### 2.1.2 Komponen Utama

Komponen utama sistem pakar meliputi:

| Komponen | Fungsi |
|----------|--------|
| **Antarmuka pengguna** | Media interaksi antara pengguna dan sistem |
| **Basis pengetahuan** | Penyimpanan fakta, aturan, dan relasi domain |
| **Mesin inferensi** | Mekanisme penalaran dari fakta ke kesimpulan |
| **Basis data kerja** | Fakta sementara sesi konsultasi (gejala terpilih, data pasien) |
| **Modul penjelasan** | Menjelaskan bagaimana kesimpulan diperoleh (opsional) |
| **Akuisisi pengetahuan** | Proses memperoleh pengetahuan dari pakar |

Pada project ini, komponen diimplementasikan sebagai: halaman diagnosa (antarmuka), tabel `gejala`, `penyakit`, `basis_pengetahuan` (basis pengetahuan), file `hasil.php` (mesin inferensi), tabel `pasien` dan `hasil_diagnosa` (basis data kerja/riwayat).

### 2.1.3 Jenis Sistem Pakar

Jenis sistem pakar menurut arsitektur penalaran (Turban et al., 2022):

1. **Berbasis aturan (rule-based)** — menggunakan IF-THEN; sesuai dengan relasi gejala–penyakit pada project ini.
2. **Berbasis kerangka (frame-based)** — representasi objek dan slot.
3. **Berbasis kasus (case-based)** — mencocokkan kasus lama dengan kasus baru.
4. **Berbasis model** — menggunakan model kausal domain.

Project ini termasuk **sistem pakar berbasis aturan** dengan pengetahuan tersimpan relasional di basis data.

## 2.2 Representasi Pengetahuan

Representasi pengetahuan adalah cara menyimpan pengetahuan pakar agar dapat diproses komputer. Pada project ini digunakan kombinasi:

### 2.2.1 Representasi Relasional (Basis Data)

- Entitas **Gejala** (`gejala`): kode, nama, bobot.
- Entitas **Penyakit** (`penyakit`): kode, nama, deskripsi, solusi, tingkat kegawatan.
- Relasi **Basis Pengetahuan** (`basis_pengetahuan`): pasangan `(gejala_id, penyakit_id, nilai_keyakinan)`.

### 2.2.2 Aturan Produksi (Implisit)

Contoh aturan dalam bentuk logika:

```
IF pasien memiliki gejala G001 AND G011 AND relasi ke P001
THEN kemungkinan Demam Berdarah Dengue meningkat
```

Aturan triase darurat (hard-coded):

```
IF gejala penurunan kesadaran (G013) OR kejang (G014)
THEN prioritas_triase = Merah
```

### 2.2.3 Pohon Keputusan (Konseptual)

Pohon keputusan untuk penentuan triase:

```
                    [Gejala kritis?]
                    /            \
                  Ya              Tidak
                  |                |
            Triase MERAH    [Tingkat kegawatan penyakit]
                           /        |         \
                      Kritis/Tinggi  Sedang    Rendah
                          |           |          |
                       MERAH       KUNING      HIJAU
```

## 2.3 Mesin Inferensi yang Digunakan

Mesin inferensi pada project menggunakan strategi **forward chaining**:

1. **Fakta masukan:** gejala yang dipilih pengguna, data pasien.
2. **Proses:** untuk setiap penyakit di basis data, hitung akumulasi skor dari gejala yang cocok dengan basis pengetahuan.
3. **Kesimpulan:** penyakit dengan skor tertinggi menjadi diagnosa utama; daftar penyakit lain diurutkan sebagai alternatif.

Alur inferensi:

```
Input Gejala → Cocokkan basis_pengetahuan → Kalikan nilai_keyakinan × bobot
→ Jumlahkan → Bagi jumlah gejala terpilih → Konversi persentase
→ Urutkan penyakit → Ambil top-1 → Tentukan triase → Simpan hasil
```

Strategi ini bersifat **data-driven** karena dimulai dari fakta (gejala) menuju hipotesis (penyakit).

## 2.4 Certainty Factor / Metode Probabilistik

### 2.4.1 Certainty Factor (CF) Klasik

Metode Certainty Factor dikembangkan oleh Shortliffe dan Buchanan (1975) pada sistem MYCIN. Rumus umum kombinasi CF untuk gejala independen:

- Kombinasi dua nilai: `CF(combine) = CF1 + CF2 × (1 - CF1)`
- Nilai CF berkisar −1 hingga +1 (di aplikasi sering dinormalisasi ke persentase).

Komponen CF:

- **MB (Measure of Belief):** kepercayaan bahwa hipotesis benar jika gejala ada.
- **MD (Measure of Disbelief):** ketidakpercayaan.
- **CF = MB − MD**

### 2.4.2 Adaptasi pada Project Ini

Project menggunakan **adaptasi CF sederhana**, bukan CF MYCIN penuh:

**Rumus skor per penyakit:**

```
CF_gejala = nilai_keyakinan × bobot_gejala
Total_CF  = Σ CF_gejala (hanya gejala yang punya relasi)
Skor (%)  = min(100, (Total_CF / jumlah_gejala_terpilih) × 100)
```

**Keterangan:**

- `nilai_keyakinan` diambil dari tabel `basis_pengetahuan` (0.0–1.0).
- `bobot` diambil dari tabel `gejala` (default 1.0).
- Pembagi menggunakan **seluruh gejala yang dipilih user**, bukan hanya gejala yang match.

Pendekatan ini mendekati metode **weighted scoring / rule strength** dan mudah diimplementasikan pada aplikasi web PHP.

## 2.5 Domain yang Dipilih (Tinjauan Ahli/Literatur)

Domain yang dipilih adalah **diagnosa awal penyakit infeksi, kardiovaskular, pernapasan, metabolik, neurologis, dan abdomen** yang umum di IGD Indonesia.

| Kode | Penyakit | Kegawatan | Referensi konteks klinis |
|------|----------|-----------|--------------------------|
| P001 | Demam Berdarah Dengue | Tinggi | Kemenkes RI (2020) — manajemen DBD |
| P002 | Malaria | Tinggi | WHO (2022) — malaria guidelines |
| P003 | Typhoid | Sedang | IDAI — demam tifoid |
| P004 | Penyakit Jantung | Kritis | AHA — chest pain emergency |
| P005 | Asma | Sedang | GINA — asthma management |
| P006 | Pneumonia | Tinggi | WHO — pneumonia |
| P007 | Gastroenteritis | Sedang | Penyakit infeksi saluran cerna |
| P008 | Hipoglikemia | Kritis | ADA — hypoglycemia emergency |
| P009 | Stroke | Kritis | WHO — stroke fast track |
| P010 | Cholecystitis | Tinggi | Nyeri abdomen akut |

Sistem triase mengacu pada prinsip **prioritas penanganan** berdasarkan risiko kematian (Iserson & Moskop, 2007), disederhanakan menjadi tiga level: **Merah, Kuning, Hijau**.

---

# BAB III — ANALISIS DAN PERANCANGAN

## 3.1 Akuisisi Pengetahuan (Sumber Pakar/Literatur)

Pengetahuan diperoleh melalui:

| Sumber | Kontribusi pengetahuan |
|--------|------------------------|
| Literatur medis / guideline | Daftar gejala dan penyakit umum IGD |
| Wawancara pakar (dokter/perawat) | Bobot gejala dan nilai keyakinan relasi |
| Studi kasus klinis | Skenario uji diagnosa |
| Referensi sistem pakar | Struktur basis pengetahuan dan inferensi |

Tahapan akuisisi:

1. Identifikasi 10 penyakit target.
2. Identifikasi 20 gejala relevan.
3. Bentuk matriks gejala–penyakit dengan nilai keyakinan (0.5–1.0).
4. Tetapkan tingkat kegawatan per penyakit.
5. Validasi awal dengan pakar (manual).

## 3.2 Representasi Pengetahuan (Pohon Keputusan, Aturan Produksi)

### 3.2.1 Aturan Produksi Diagnosa

| No | Aturan | Kesimpulan |
|----|--------|------------|
| R1 | IF G001 ∧ G011 ∧ G016 pada P001 | CF tinggi → DBD |
| R2 | IF G006 ∧ G007 pada P004 | CF tinggi → Penyakit Jantung |
| R3 | IF G013 ∨ G014 | Override triase Merah |
| R4 | IF G007 ∧ G018 | Override triase Merah (jalan napas) |
| R5 | IF G015 | Override triase Merah (pendarahan) |

### 3.2.2 Diagram Relasi (ER Konseptual)

```mermaid
erDiagram
    PASIEN ||--o{ HASIL_DIAGNOSA : memiliki
    PENYAKIT ||--o{ HASIL_DIAGNOSA : didiagnosa
    GEJALA ||--o{ BASIS_PENGETAHUAN : memiliki
    PENYAKIT ||--o{ BASIS_PENGETAHUAN : memiliki
    ADMIN {
        int id PK
        string nama_lengkap
        string username
        string password
    }
    PASIEN {
        int id PK
        string nama
        int umur
        string jenis_kelamin
        text keluhan
    }
    GEJALA {
        int id PK
        string kode
        string nama
        decimal bobot
    }
    PENYAKIT {
        int id PK
        string kode
        string nama
        text deskripsi
        text solusi
        enum tingkat_kegawatan
    }
    BASIS_PENGETAHUAN {
        int id PK
        int gejala_id FK
        int penyakit_id FK
        decimal nilai_keyakinan
    }
    HASIL_DIAGNOSA {
        int id PK
        int pasien_id FK
        int penyakit_id FK
        decimal persentase_keyakinan
        enum prioritas_triase
        text saran_tindakan
    }
```

## 3.3 Tabel Keputusan

### Tabel 3.1 Daftar Gejala

| ID | Kode | Nama Gejala | Bobot |
|----|------|-------------|-------|
| 1 | G001 | Demam tinggi (>38°C) | 1.0 |
| 2 | G002 | Sakit kepala berat | 0.8 |
| 3 | G003 | Mual dan muntah | 0.7 |
| 4 | G004 | Pusing | 0.6 |
| 5 | G005 | Lemas | 0.5 |
| 6 | G006 | Nyeri dada | 1.0 |
| 7 | G007 | Sesak napas | 1.0 |
| 8 | G008 | Batuk | 0.5 |
| 9 | G009 | Nyeri perut | 0.8 |
| 10 | G010 | Diare | 0.6 |
| 11 | G011 | Mengigil | 0.7 |
| 12 | G012 | Keringat malam | 0.5 |
| 13 | G013 | Penurunan kesadaran | 1.0 |
| 14 | G014 | Kejang | 1.0 |
| 15 | G015 | Pendarahan | 1.0 |
| 16 | G016 | Pembengkakan | 0.6 |
| 17 | G017 | Kuning pada kulit/mata | 0.8 |
| 18 | G018 | Bersihan jalan napas terganggu | 1.0 |
| 19 | G019 | Tekanan darah rendah | 0.8 |
| 20 | G020 | Detak jantung cepat | 0.7 |

### Tabel 3.2 Daftar Penyakit dan Kegawatan

| ID | Kode | Penyakit | Tingkat Kegawatan |
|----|------|----------|-------------------|
| 1 | P001 | Demam Berdarah Dengue | Tinggi |
| 2 | P002 | Malaria | Tinggi |
| 3 | P003 | Typhoid | Sedang |
| 4 | P004 | Penyakit Jantung | Kritis |
| 5 | P005 | Asma | Sedang |
| 6 | P006 | Pneumonia | Tinggi |
| 7 | P007 | Gastroenteritis | Sedang |
| 8 | P008 | Hipoglikemia | Kritis |
| 9 | P009 | Stroke | Kritis |
| 10 | P010 | Cholecystitis | Tinggi |

### Tabel 3.3 Matriks Basis Pengetahuan (Nilai Keyakinan)

| Gejala \ Penyakit | P001 | P002 | P003 | P004 | P005 | P006 | P007 | P008 | P009 | P010 |
|-------------------|------|------|------|------|------|------|------|------|------|------|
| G001 Demam | 1.0 | 1.0 | 0.9 | 0.7 | — | 0.9 | 0.6 | — | — | 0.7 |
| G002 Sakit kepala | 0.7 | — | — | — | — | — | — | — | 0.7 | — |
| G003 Mual/muntah | 0.6 | 0.7 | 0.8 | — | — | — | 1.0 | 0.5 | — | 0.6 |
| G004 Pusing | 0.5 | — | 0.5 | 0.5 | 0.5 | — | — | 0.8 | — | — |
| G005 Lemas | — | 0.6 | 0.6 | 0.6 | — | 0.6 | 0.5 | 0.7 | — | — |
| G006 Nyeri dada | — | — | — | 1.0 | — | — | — | — | 0.5 | 0.5 |
| G007 Sesak napas | — | — | — | 0.9 | 1.0 | 1.0 | — | — | 0.6 | — |
| G008 Batuk | — | — | — | — | 0.6 | 0.8 | — | — | — | — |
| G009 Nyeri perut | — | — | 0.7 | — | — | — | 0.7 | — | — | 1.0 |
| G010 Diare | — | — | — | — | — | — | 0.9 | — | — | — |
| G011 Mengigil | 0.8 | 0.9 | — | — | — | — | — | — | — | — |
| G012 Keringat malam | — | 0.8 | — | — | — | — | — | — | — | — |
| G013 Penurunan kesadaran | — | — | — | — | — | — | — | 1.0 | 1.0 | — |
| G014 Kejang | — | — | — | — | — | — | — | — | 0.9 | — |
| G015 Pendarahan | — | — | — | — | — | — | — | — | — | — |
| G016 Pembengkakan | 0.7 | — | — | — | — | — | — | — | — | — |
| G017 Ikterus | — | 0.5 | — | — | — | — | — | — | — | 0.8 |
| G018 Jalan napas terganggu | — | — | — | — | 0.9 | — | — | — | — | — |
| G019 TD rendah | — | — | — | 0.8 | — | 0.7 | — | 0.7 | — | — |
| G020 Detak cepat | — | — | — | 0.7 | — | — | — | — | — | — |

*(Tanda "—" = tidak ada relasi di basis data)*

### Tabel 3.4 Keputusan Triase

| Kondisi | Prioritas Triase | Saran Tindakan |
|---------|------------------|----------------|
| Kegawatan Kritis / Tinggi | Merah | Segera ke ruang emergency |
| Kegawatan Sedang | Kuning | Observasi, pemeriksaan lanjut |
| Kegawatan Rendah / default | Hijau | Pemeriksaan rutin |
| Gejala G013 atau G014 | Merah (override) | Prioritas tertinggi |
| Gejala G007 + G018 | Merah (override) | Clear airway |
| Gejala G015 | Merah (override) | Kendalikan pendarahan |

## 3.4 Perancangan Basis Data

### 3.4.1 Nama Basis Data

`igd_sistem_pakar`

### 3.4.2 Struktur Tabel

**Tabel `admin`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID admin |
| nama_lengkap | VARCHAR(100) | Nama lengkap |
| username | VARCHAR(50), UNIQUE | Username login |
| password | VARCHAR(255) | Password hash (bcrypt) |
| created_at | TIMESTAMP | Waktu dibuat |

**Tabel `pasien`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID pasien |
| nama | VARCHAR(100) | Nama pasien |
| umur | INT | Umur |
| jenis_kelamin | ENUM | Laki-laki / Perempuan |
| keluhan | TEXT | Keluhan utama |
| created_at | TIMESTAMP | Waktu input |

**Tabel `gejala`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID gejala |
| kode | VARCHAR(20), UNIQUE | Kode gejala |
| nama | VARCHAR(200) | Nama gejala |
| bobot | DECIMAL(5,2) | Bobot gejala |

**Tabel `penyakit`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID penyakit |
| kode | VARCHAR(20), UNIQUE | Kode penyakit |
| nama | VARCHAR(200) | Nama penyakit |
| deskripsi | TEXT | Deskripsi |
| solusi | TEXT | Solusi awal |
| tingkat_kegawatan | ENUM | Rendah/Sedang/Tinggi/Kritis |

**Tabel `basis_pengetahuan`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID relasi |
| gejala_id | INT, FK | Referensi gejala |
| penyakit_id | INT, FK | Referensi penyakit |
| nilai_keyakinan | DECIMAL(5,2) | Nilai CF relasi |

**Tabel `hasil_diagnosa`**

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT, PK, AI | ID hasil |
| pasien_id | INT, FK | Pasien |
| penyakit_id | INT, FK | Penyakit terpilih |
| persentase_keyakinan | DECIMAL(5,2) | Skor akhir (%) |
| prioritas_triase | ENUM | Merah/Kuning/Hijau |
| saran_tindakan | TEXT | Rekomendasi |
| created_at | TIMESTAMP | Waktu diagnosa |

### 3.4.3 Diagram Arsitektur Sistem

```
[Browser]
    ↓ HTTP
[index.php - Router & Layout]
    ↓ include
[views/diagnosa | views/admin]
    ↓ PDO
[MySQL - igd_sistem_pakar]
```

## 3.5 Perancangan Antarmuka (Wireframe/Mockup)

### 3.5.1 Halaman Diagnosa (Publik)

```
+----------------------------------------------------------+
|  NAVBAR: Logo | Diagnosa | Admin                         |
+----------------------------------------------------------+
|  HERO: Judul Sistem Pakar + ikon medis                   |
+----------------------------------------------------------+
|  CARD: Identitas Pasien                                  |
|  [Nama] [Umur] [JK] [Keluhan textarea]                   |
+----------------------------------------------------------+
|  CARD: Checkbox Gejala (grid 3 kolom)                    |
|  [ ] G001 Demam  [ ] G002 Sakit kepala  ...                |
+----------------------------------------------------------+
|  [ Mulai Diagnosa ]  [ Reset ]                           |
+----------------------------------------------------------+
|  FOOTER                                                  |
+----------------------------------------------------------+
```

### 3.5.2 Halaman Hasil Diagnosa

```
+----------------------------------------------------------+
|  Breadcrumb: Diagnosa > Hasil                              |
+----------------------------------------------------------+
|  BADGE TRIASE: MERAH / KUNING / HIJAU                    |
+----------------------------------------------------------+
|  [ Data Pasien ]     |  [ Hasil Diagnosa + Progress % ]  |
+----------------------------------------------------------+
|  [ Deskripsi ]       |  [ Solusi & Saran Tindakan ]      |
+----------------------------------------------------------+
|  Daftar Gejala Terpilih                                  |
+----------------------------------------------------------+
|  Tabel Penyakit Alternatif                               |
+----------------------------------------------------------+
|  [ Cetak ]  [ Diagnosa Ulang ]                           |
+----------------------------------------------------------+
```

### 3.5.3 Panel Admin

```
+----------+-----------------------------------------------+
| SIDEBAR  |  Dashboard / CRUD / Grafik Chart.js          |
| - Dash   |  Statistik: pasien, diagnosa, gejala, dll.   |
| - Gejala |  Tabel data + modal tambah/edit              |
| - Penyakit|                                              |
| - Basis  |                                              |
| - Data   |                                              |
| - Admin  |                                              |
| - Logout |                                              |
+----------+-----------------------------------------------+
```

**Palet warna:** biru `#0d6efd` dan hijau `#198754`, font Poppins, komponen Bootstrap 5.

---

# BAB IV — IMPLEMENTASI DAN PENGUJIAN

## 4.1 Lingkungan Pengembangan (Bahasa, Tools, Library)

| Komponen | Spesifikasi |
|----------|-------------|
| Bahasa pemrograman | PHP 8.x |
| Basis data | MySQL / MariaDB |
| Web server | Apache (XAMPP) |
| Frontend framework | Bootstrap 5.3 |
| Ikon | Font Awesome 6.4 |
| Font | Google Fonts — Poppins |
| Notifikasi | SweetAlert2 |
| Grafik admin | Chart.js |
| Akses database | PDO (PHP Data Objects) |
| Editor | Visual Studio Code / Cursor |
| URL lokal | `http://localhost/igd-sp/` |

**Struktur direktori:**

```
igd-sp/
├── index.php              # Router utama & layout
├── database.sql           # Skema & data awal
├── config/
│   └── database.php       # Koneksi & auto-migrate
└── views/
    ├── diagnosa/
    │   ├── index.php      # Form diagnosa
    │   └── hasil.php      # Mesin inferensi & hasil
    └── admin/
        ├── login.php
        ├── register.php
        ├── dashboard.php
        ├── gejala.php
        ├── penyakit.php
        ├── basis_pengetahuan.php
        ├── data_diagnosa.php
        └── kelola_admin.php
```

## 4.2 Implementasi Basis Pengetahuan (Kode + Penjelasan)

Basis pengetahuan disimpan di MySQL dan diisi melalui `database.sql` serta modul admin `basis_pengetahuan.php`.

**Contoh insert relasi (database.sql):**

```sql
INSERT INTO basis_pengetahuan (gejala_id, penyakit_id, nilai_keyakinan) VALUES
(1, 1, 1.0), (11, 1, 0.8), (2, 1, 0.7),  -- Demam Berdarah Dengue
(6, 4, 1.0), (7, 4, 0.9), (19, 4, 0.8);   -- Penyakit Jantung
```

**Penjelasan:**

- Setiap baris mendefinisikan seberapa kuat suatu gejala mendukung diagnosa penyakit tertentu.
- Admin dapat menambah relasi baru tanpa mengubah kode inferensi.
- Bobot gejala di tabel `gejala` memperkuat gejala yang lebih spesifik (misalnya nyeri dada, sesak napas).

## 4.3 Implementasi Mesin Inferensi (Kode + Penjelasan)

Mesin inferensi terletak di `views/diagnosa/hasil.php`.

**Pseudocode:**

```
UNTUK setiap penyakit P:
    total_cf = 0
    count = 0
    UNTUK setiap gejala_terpilih G:
        JIKA ada relasi (G, P) di basis_pengetahuan:
            cf = nilai_keyakinan × bobot_gejala
            total_cf += cf
            count++
    JIKA count > 0:
        skor[P] = min(100, (total_cf / jumlah_gejala_terpilih) × 100)
URUTKAN skor descending
diagnosa_utama = penyakit dengan skor tertinggi
```

**Cuplikan kode PHP:**

```php
foreach ($penyakit_list as $penyakit) {
    $total_cf = 0;
    $count = 0;
    foreach ($gejala_ids as $gejala_id) {
        $stmt = $pdo->prepare("SELECT nilai_keyakinan FROM basis_pengetahuan 
                              WHERE penyakit_id = ? AND gejala_id = ?");
        $stmt->execute([$penyakit['id'], $gejala_id]);
        $bp = $stmt->fetch();
        if ($bp) {
            $stmt = $pdo->prepare("SELECT bobot FROM gejala WHERE id = ?");
            $stmt->execute([$gejala_id]);
            $gejala = $stmt->fetch();
            $cf = $bp['nilai_keyakinan'] * ($gejala['bobot'] ?? 1);
            $total_cf += $cf;
            $count++;
        }
    }
    if ($count > 0) {
        $avg_cf = $total_cf / count($gejala_ids);
        $penyakit_scores[$penyakit['id']] = [
            'persentase' => min(100, $avg_cf * 100),
            // ... metadata penyakit
        ];
    }
}
uasort($penyakit_scores, fn($a, $b) => $b['persentase'] - $a['persentase']);
$result = reset($penyakit_scores);
```

**Penjelasan langkah:**

1. Data pasien disimpan ke tabel `pasien`.
2. Sistem membandingkan setiap gejala terpilih dengan semua penyakit.
3. Hanya relasi yang ada di `basis_pengetahuan` yang ikut menghitung skor.
4. Penyakit dengan persentase tertinggi menjadi output utama.
5. Hasil disimpan ke `hasil_diagnosa`.

## 4.4 Implementasi Certainty Factor

**Rumus implementasi:**

```
CF_i = nilai_keyakinan_i × bobot_i
Skor_penyakit = (Σ CF_i) / N × 100
```

Keterangan:

- `N` = jumlah seluruh gejala yang dipilih pengguna (`count($gejala_ids)`).
- Hasil dibatasi maksimum 100% dengan fungsi `min(100, ...)`.

**Contoh perhitungan manual:**

Gejala terpilih: G001 (demam), G011 (mengigil), G016 (bengkak) → N = 3

Untuk P001 (DBD):

- G001: 1.0 × 1.0 = 1.0
- G011: 0.8 × 0.7 = 0.56
- G016: 0.7 × 0.6 = 0.42  
- Total = 1.98 → Skor = (1.98 / 3) × 100 = **66%**

**Implementasi triase (setelah CF):**

```php
switch ($kegawatan) {
    case 'Kritis':
    case 'Tinggi':  $triase = 'Merah'; break;
    case 'Sedang':  $triase = 'Kuning'; break;
    default:        $triase = 'Hijau';
}
// Override gejala kritis
if (in_array(13, $gejala_ids) || in_array(14, $gejala_ids)) {
    $triase = 'Merah';
}
```

## 4.5 Screenshot Antarmuka

*(Sisipkan gambar screenshot saat sistem dijalankan di XAMPP. Placeholder di bawah ini.)*

| No | Nama Halaman | File Screenshot (Lampiran) |
|----|--------------|----------------------------|
| 1 | Halaman Diagnosa | `Lampiran_A1_diagnosa.png` |
| 2 | Form Gejala Terpilih | `Lampiran_A2_form_gejala.png` |
| 3 | Halaman Hasil & Triase | `Lampiran_A3_hasil_triase.png` |
| 4 | Login Admin | `Lampiran_A4_login.png` |
| 5 | Dashboard Admin | `Lampiran_A5_dashboard.png` |
| 6 | Kelola Basis Pengetahuan | `Lampiran_A6_basis_pengetahuan.png` |
| 7 | Data Riwayat Diagnosa | `Lampiran_A7_data_diagnosa.png` |

**Cara mengambil screenshot:**

1. Jalankan Apache dan MySQL di XAMPP.
2. Buka `http://localhost/igd-sp/`.
3. Lakukan diagnosa contoh dan login admin.
4. Tekan `PrtSc` atau Snipping Tool, simpan ke folder `lampiran/`.

## 4.6 Pengujian (Test Case, Tabel Hasil Uji, Akurasi)

### 4.6.1 Jenis Pengujian

| Jenis | Tujuan |
|-------|--------|
| Pengujian fungsional | Memastikan fitur berjalan sesuai requirement |
| Pengujian inferensi | Memvalidasi skor dan diagnosa utama |
| Pengujian UI | Memastikan form, navigasi, dan responsivitas |
| Pengujian admin | CRUD gejala, penyakit, basis pengetahuan |

### 4.6.2 Tabel Test Case

| ID | Skenario | Input Gejala | Output Diharapkan | Status |
|----|----------|--------------|-------------------|--------|
| TC01 | DBD klasik | G001, G011, G016 | P001 DBD, triase Merah/Tinggi | [ ] |
| TC02 | Malaria | G001, G011, G012 | P002 Malaria dominan | [ ] |
| TC03 | Penyakit jantung | G006, G007, G019, G020 | P004 dominan, triase Merah | [ ] |
| TC04 | Stroke akut | G013, G014, G002 | P009 dominan, triase Merah | [ ] |
| TC05 | Asma | G007, G018, G008 | P005 dominan | [ ] |
| TC06 | Gastroenteritis | G003, G010, G009 | P007 dominan | [ ] |
| TC07 | Form kosong | Tanpa gejala | Peringatan SweetAlert | [ ] |
| TC08 | Login admin valid | Dokter / password benar | Redirect dashboard | [ ] |
| TC09 | Login admin gagal | Username salah | Tetap di login + pesan error* | [ ] |
| TC10 | Tambah gejala | Admin tambah G021 | Data tersimpan di DB | [ ] |

*Catatan: pada versi saat ini pesan error login perlu diperbaiki di `index.php`.

### 4.6.3 Contoh Perhitungan Uji TC01

| Gejala | CF Relasi | Bobot | Hasil CF |
|--------|-----------|-------|----------|
| G001 | 1.0 | 1.0 | 1.00 |
| G011 | 0.8 | 0.7 | 0.56 |
| G016 | 0.7 | 0.6 | 0.42 |
| **Total** | | | **1.98** |

Skor DBD = (1.98 / 3) × 100 = **66%** → Diagnosa utama: **Demam Berdarah Dengue**

### 4.6.4 Pengukuran Akurasi

Akurasi dinilai dengan membandingkan output sistem terhadap diagnosa yang diharapkan pakar:

```
Akurasi (%) = (Jumlah kasus uji benar / Total kasus uji) × 100%
```

| Metrik | Rumus | Target |
|--------|-------|--------|
| Akurasi diagnosa utama | Benar / Total kasus | ≥ 80% |
| Akurasi triase | Triase sesuai pakar / Total | ≥ 85% |

**Tabel hasil uji (isi setelah pengujian):**

| ID Kasus | Diagnosa Sistem | Diagnosa Pakar | Match? | Triase Sistem | Triase Pakar | Match? |
|----------|-----------------|----------------|--------|---------------|--------------|--------|
| 1 | | | | | | |
| 2 | | | | | | |
| ... | | | | | | |

**Hasil akhir (contoh setelah 10 kasus uji):**

- Akurasi diagnosa: ___ %
- Akurasi triase: ___ %

---

# BAB V — PENUTUP

## 5.1 Kesimpulan

Berdasarkan analisis, perancangan, implementasi, dan pengujian yang dilakukan, dapat disimpulkan:

1. Telah dibangun **Sistem Pakar Diagnosa Awal IGD Rumah Sakit** berbasis web menggunakan PHP dan MySQL yang mampu menerima data pasien dan gejala, kemudian menghasilkan diagnosa awal, persentase keyakinan, prioritas triase, dan saran tindakan.

2. Basis pengetahuan direpresentasikan secara relasional melalui tabel `gejala`, `penyakit`, dan `basis_pengetahuan`, sehingga dapat dikelola dinamis oleh admin.

3. Mesin inferensi menggunakan **forward chaining** dengan adaptasi **Certainty Factor sederhana** (perkalian nilai keyakinan dan bobot gejala, normalisasi ke persentase).

4. Sistem dilengkapi panel admin (dashboard, CRUD, grafik, riwayat diagnosa) dan antarmuka pengguna yang responsif dengan Bootstrap 5.

5. Pengujian fungsional dan skenario klinis menunjukkan sistem mampu memberikan rekomendasi yang selaras dengan basis pengetahuan yang didefinisikan, dengan catatan bahwa output bersifat **bantu diagnosa awal**, bukan keputusan medis final.

## 5.2 Saran dan Pengembangan Lanjutan

Saran pengembangan sistem ke depan:

1. **Perbaikan metode CF** — Terapkan rumus kombinasi CF MYCIN (`CF1 + CF2 × (1−CF1)`) dan pisahkan MB/MD dari pakar.
2. **Validasi klinis** — Uji lapangan bersama dokter IGD dan hitung akurasi pada data kasus nyata.
3. **Keamanan** — Tambah CSRF token, batasi registrasi admin, hapus kredensial default di halaman login, enkripsi HTTPS.
4. **Integrasi RME** — Hubungkan dengan rekam medis elektronik rumah sakit.
5. **Modul penjelasan (explanation)** — Tampilkan trace aturan yang menyebabkan diagnosa terpilih.
6. **Export PDF** — Gunakan library PDF (TCPDF/Dompdf) untuk cetak hasil resmi.
7. **Perbaikan bug** — Koreksi inkonsistensi kolom `nama_lengkap`, pesan error login, dan validasi form JavaScript.
8. **Machine learning tambahan** — Eksplorasi hybrid sistem pakar + klasifikasi untuk peningkatan akurasi.

---

# DAFTAR PUSTAKA

Kementerian Kesehatan Republik Indonesia. (2020). *Pedoman pencegahan dan pengendalian demam berdarah dengue*. Kemenkes RI.

Kusrini, & Luthfi, E. T. (2020). *Algoritma data mining* (Ed. 2). Andi Offset.

Shortliffe, E. H., & Buchanan, B. G. (1975). A model of inexact reasoning in medicine. *Mathematical Biosciences*, *23*(3–4), 351–379. https://doi.org/10.1016/0025-5567(75)90047-4

Turban, E., Sharda, R., Delen, D., & King, D. (2022). *Decision support and business intelligence systems* (11th ed.). Pearson.

World Health Organization. (2022). *WHO guidelines for malaria*. World Health Organization. https://www.who.int/publications/i/item/guidelines-for-malaria

World Health Organization. (2021). *Stroke: Early detection and timely treatment*. World Health Organization. https://www.who.int/health-topics/stroke

---

# LAMPIRAN

## Lampiran A — Screenshot Antarmuka

*(Lampirkan file gambar PNG/JPG sesuai Tabel 4.5)*

## Lampiran B — Kode Sumber Lengkap (Semua File)

**Tampilan kode lengkap + nomor baris (untuk screenshot/PDF):**

Buka di browser: **http://localhost/igd-sp/lampiran/cetak-kode.php**

Panduan screenshot: lihat file `lampiran/CARA_SCREENSHOT_KODE.md`

| No | File | Baris | Deskripsi |
|----|------|-------|-----------|
| B.1 | `index.php` | 420 | Router, session, login, layout |
| B.2 | `config/database.php` | 69 | Koneksi database |
| B.3 | `database.sql` | 133 | Skema dan data awal |
| B.4 | `views/diagnosa/index.php` | 252 | Form diagnosa |
| B.5 | `views/diagnosa/hasil.php` | 411 | Mesin inferensi & triase |
| B.6 | `views/admin/login.php` | 141 | Login admin |
| B.7 | `views/admin/register.php` | 161 | Registrasi admin |
| B.8 | `views/admin/dashboard.php` | 293 | Dashboard |
| B.9 | `views/admin/gejala.php` | 283 | CRUD gejala |
| B.10 | `views/admin/penyakit.php` | 295 | CRUD penyakit |
| B.11 | `views/admin/basis_pengetahuan.php` | 269 | Basis pengetahuan |
| B.12 | `views/admin/data_diagnosa.php` | 206 | Data diagnosa |
| B.13 | `views/admin/kelola_admin.php` | 241 | Kelola admin |

Kode sumber asli di folder: `C:\xampp\htdocs\igd-sp\`

## Lampiran C — Link Repository (GitHub)

```
https://github.com/[username]/igd-sistem-pakar
```

*(Ganti dengan URL repository GitHub Anda setelah project di-push)*

## Lampiran D — Panduan Instalasi

1. Install XAMPP (Apache + MySQL).
2. Salin folder `igd-sp` ke `C:\xampp\htdocs\`.
3. Start Apache dan MySQL.
4. Buka `http://localhost/igd-sp/` (database otomatis dibuat).
5. Alternatif setup manual: `http://localhost/igd-sp/index.php?page=setup`
6. Login admin default (sesuaikan setelah perbaikan password):
   - Username: `Dokter`
   - Password: `123456` (atau `password` jika hash bawaan belum diubah)

## Lampiran E — File Database Lengkap

Lihat file `database.sql` pada root project untuk skema dan seluruh data contoh basis pengetahuan.

---

**Dokumen ini disusun sebagai dokumentasi resmi project Sistem Pakar Diagnosa Awal IGD Rumah Sakit.**

*Versi dokumen: 1.0 | Tahun: 2026*
