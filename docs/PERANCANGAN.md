# PERANCANGAN.md

# Sistem Informasi Akademik Sekolah (SIAKAD V2)

> Dokumen ini menjelaskan rancangan awal SIAKAD V2 sebelum dan selama proses implementasi, meliputi kebutuhan pengguna, struktur navigasi, alur proses bisnis, model data konseptual, serta rancangan antarmuka low-to-mid fidelity.
>
> Diagram ERD dan wireframe menggunakan sintaks Mermaid agar dapat ditampilkan langsung pada GitHub atau editor Markdown yang mendukung Mermaid.

---

## 1. Gambaran Umum

SIAKAD V2 (Sistem Informasi Akademik Sekolah) merupakan aplikasi berbasis web untuk membantu sekolah mengelola administrasi dan kegiatan akademik secara terintegrasi. Ruang lingkup sistem meliputi pengelolaan data master, periode akademik, penempatan siswa, penugasan guru, jadwal, absensi, penilaian, rapor, kenaikan kelas, materi pembelajaran, tugas, pengumuman, dan laporan.

### 1.1 Tujuan Sistem

1. Memusatkan pengelolaan data akademik sekolah dalam satu aplikasi.
2. Membantu admin mengelola data sekolah dan periode akademik.
3. Membantu guru menjalankan kegiatan mengajar sesuai penugasannya.
4. Memberikan akses kepada siswa untuk melihat informasi pembelajaran dan hasil akademik.
5. Memudahkan orang tua/wali memantau perkembangan akademik siswa yang terhubung dengan akunnya.

### 1.2 Pengguna Sistem

| Role | Tanggung Jawab Utama |
|---|---|
| Admin | Mengelola data master, periode akademik, penempatan siswa, penugasan guru, pengaturan akademik, akun, dan laporan. |
| Guru | Mengelola jadwal mengajar, absensi, komponen penilaian, nilai, materi, dan tugas sesuai penugasannya. |
| Siswa | Melihat jadwal, materi, tugas, nilai, absensi, dan rapor miliknya. |
| Orang Tua/Wali | Memantau informasi akademik siswa yang terhubung dengan akun orang tua/wali. |

Hak akses ditentukan di sisi server berdasarkan role dan cakupan data. Guru hanya dapat mengakses kelas atau penugasan yang menjadi tanggung jawabnya. Siswa hanya dapat mengakses data akademiknya sendiri, sedangkan orang tua/wali hanya dapat mengakses data siswa yang memiliki hubungan terdaftar dengannya.

### 1.3 Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Database | PostgreSQL 16 |
| Frontend | Laravel Blade |
| CSS Framework | Tailwind CSS |
| Typography | Google Fonts (Newsreader dan Public Sans) |
| JavaScript | JavaScript pada frontend Laravel |
| Pengujian | PHPUnit |
| Version Control | Git dan GitHub |

Database utama menggunakan PostgreSQL. Pengujian otomatis perlu menggunakan konfigurasi database pengujian yang terpisah agar proses pengujian tidak mengubah data aplikasi utama.

---

## 2. Kebutuhan dan Hak Akses Pengguna

### 2.1 Admin

Admin memiliki kewenangan pengelolaan sistem, meliputi:

- Dashboard sekolah.
- Pengumuman.
- Tahun ajaran dan semester.
- Data siswa, guru, orang tua/wali, kelas, jurusan, dan mata pelajaran.
- Data ruangan.
- Penempatan siswa ke kelas.
- Penugasan guru untuk kelas dan mata pelajaran.
- Jadwal pelajaran.
- Pengelolaan absensi.
- Komponen penilaian, KKM, dan nilai siswa.
- Rapor dan proses finalisasi rapor.
- Rekomendasi serta keputusan kenaikan kelas.
- Materi dan tugas.
- Laporan siswa, guru, absensi, dan nilai.
- Akun pengguna.

Pembuatan data siswa dan penempatan siswa merupakan dua proses berbeda. Data siswa yang sudah dibuat perlu ditempatkan ke kelas pada periode akademik yang sesuai agar tercatat dalam kegiatan belajar.

### 2.2 Guru

Guru memperoleh akses berdasarkan identitas guru dan penugasan mengajarnya, meliputi:

- Dashboard guru.
- Pengumuman.
- Jadwal mengajar.
- Absensi siswa pada kelas yang menjadi tanggung jawabnya.
- Pengelolaan komponen penilaian dan nilai.
- Materi pembelajaran.
- Tugas dan pemeriksaan pengumpulan tugas.
- Laporan siswa, absensi, dan nilai sesuai cakupan akses.

### 2.3 Siswa

Siswa dapat mengakses:

- Dashboard siswa.
- Pengumuman.
- Jadwal pelajaran.
- Materi pembelajaran.
- Daftar dan detail tugas.
- Pengumpulan tugas.
- Nilai.
- Absensi.
- Rapor.

Informasi yang ditampilkan mengikuti identitas siswa, penempatan kelas, dan periode akademik yang relevan.

### 2.4 Orang Tua/Wali

Orang tua/wali dapat mengakses:

- Dashboard.
- Pengumuman.
- Jadwal pelajaran.
- Materi pembelajaran.
- Tugas.
- Nilai.
- Absensi.
- Rapor.

Jika satu akun orang tua/wali terhubung dengan lebih dari satu siswa, pengguna dapat memilih siswa yang ingin dipantau. Sistem kemudian menampilkan data berdasarkan siswa yang dipilih.

---

## 3. Struktur Navigasi Aplikasi

Struktur berikut merupakan rancangan hierarki menu sidebar. Menu yang tampil pada implementasi harus tetap mengikuti pemeriksaan role, route, dan cakupan data di sisi server.

```text
SIAKAD V2
|
+-- Admin
|   +-- Dashboard
|   +-- Pengumuman
|   +-- Data Master
|   |   +-- Tahun Ajaran
|   |   +-- Semester
|   |   +-- Siswa
|   |   +-- Guru
|   |   +-- Orang Tua / Wali
|   |   +-- Kelas
|   |   +-- Jurusan
|   |   +-- Mata Pelajaran
|   |   +-- Ruangan
|   +-- Akademik
|   |   +-- Penempatan Siswa
|   |   +-- Penugasan Guru
|   |   +-- Jadwal Pelajaran
|   |   +-- Absensi
|   |   +-- Komponen Penilaian
|   |   +-- KKM dan Predikat
|   |   +-- Nilai Siswa
|   |   +-- Rapor
|   |   +-- Kenaikan Kelas
|   +-- E-learning
|   |   +-- Materi
|   |   +-- Tugas
|   +-- Laporan
|   |   +-- Daftar Siswa
|   |   +-- Daftar Guru
|   |   +-- Rekap Absensi
|   |   +-- Rekap Nilai
|   +-- Pengaturan
|       +-- Akun Pengguna
|
+-- Guru
|   +-- Dashboard
|   +-- Pengumuman
|   +-- Mengajar
|   |   +-- Jadwal Mengajar
|   |   +-- Absensi
|   |   +-- Komponen Penilaian
|   |   +-- Nilai Siswa
|   +-- E-learning
|   |   +-- Materi
|   |   +-- Tugas
|   +-- Laporan
|       +-- Daftar Siswa
|       +-- Rekap Absensi
|       +-- Rekap Nilai
|
+-- Siswa
|   +-- Dashboard
|   +-- Pengumuman
|   +-- Belajar
|       +-- Jadwal
|       +-- Materi
|       +-- Tugas
|       +-- Nilai
|       +-- Absensi
|       +-- Rapor
|
+-- Orang Tua / Wali
    +-- Dashboard
    +-- Pengumuman
    +-- Belajar
        +-- Jadwal
        +-- Materi
        +-- Tugas
        +-- Nilai
        +-- Absensi
        +-- Rapor
```

### 3.1 Pola Navigasi Halaman

- **Sidebar:** navigasi utama yang berubah sesuai role pengguna.
- **Navbar:** menampilkan identitas aplikasi, informasi periode aktif, dan menu akun pengguna.
- **Breadcrumb:** menunjukkan posisi halaman dalam hierarki menu.
- **Konten utama:** menampilkan ringkasan, tabel, formulir, atau detail sesuai menu yang dipilih.
- **Aksi halaman:** menyediakan tombol tambah, ubah, hapus, lihat detail, atau aksi khusus sesuai hak akses.

---

## 4. Gambaran Proses Bisnis

### 4.1 Pengelolaan Data dan Periode Akademik

1. Admin menyiapkan tahun ajaran dan semester.
2. Admin mengelola data master siswa, guru, orang tua/wali, kelas, jurusan, mata pelajaran, dan ruangan.
3. Admin menempatkan siswa ke kelas melalui fitur Penempatan Siswa.
4. Admin membuat penugasan yang menghubungkan guru, kelas, mata pelajaran, dan semester.
5. Admin menyusun jadwal berdasarkan penugasan mengajar serta kebutuhan ruangan.
6. Sistem memeriksa konflik jadwal dan kapasitas ruangan sesuai aturan yang ditetapkan.

### 4.2 Kegiatan Guru

1. Guru masuk menggunakan akun yang disediakan.
2. Sistem menampilkan jadwal dan penugasan yang dimiliki guru.
3. Guru mencatat absensi siswa sesuai kegiatan belajar.
4. Guru mengelola komponen penilaian dan memasukkan nilai.
5. Guru mengunggah materi pembelajaran.
6. Guru membuat tugas dan memeriksa pengumpulan tugas siswa.
7. Guru melengkapi data akademik yang diperlukan sebelum rapor dapat diproses.

### 4.3 Kegiatan Siswa

1. Siswa masuk ke aplikasi.
2. Sistem menentukan identitas siswa dan penempatan kelas yang relevan.
3. Siswa melihat jadwal, materi, dan tugas sesuai kelas serta semester.
4. Siswa mengumpulkan tugas melalui aplikasi.
5. Siswa melihat nilai, absensi, dan rapor miliknya.

### 4.4 Pemantauan Orang Tua/Wali

1. Orang tua/wali masuk ke aplikasi.
2. Sistem memeriksa hubungan akun orang tua/wali dengan siswa.
3. Orang tua/wali memilih siswa jika akun terhubung dengan lebih dari satu anak.
4. Sistem menampilkan informasi akademik berdasarkan siswa yang dipilih.

### 4.5 Penilaian dan Rapor

1. Komponen penilaian ditentukan untuk setiap penugasan mengajar.
2. Total bobot komponen penilaian harus tepat 100%.
3. Nilai akhir tidak dapat difinalisasi jika komponen wajib atau nilai yang diperlukan belum lengkap.
4. KKM ditetapkan oleh admin berdasarkan mata pelajaran dan semester.
5. Rentang predikat ditetapkan oleh admin untuk satu semester dan berlaku sama pada seluruh mata pelajaran dalam semester tersebut.
6. Predikat nilai dan status ketuntasan KKM merupakan dua informasi yang berbeda.
7. Rapor dapat difinalisasi oleh wali kelas setelah seluruh nilai dan data wajib dinyatakan lengkap.
8. Pembukaan kembali rapor yang telah difinalisasi memerlukan permintaan wali kelas dan persetujuan admin, disertai pencatatan audit.

### 4.6 Kenaikan Kelas

1. Wali kelas memberikan rekomendasi berdasarkan hasil akademik dan data pendukung.
2. Keputusan kenaikan kelas ditetapkan melalui proses yang disediakan sistem.
3. Keputusan disimpan sebagai riwayat, misalnya naik, tinggal kelas, atau lulus.
4. Perubahan status dan penempatan siswa tidak menghapus riwayat akademik sebelumnya.

### 4.7 Pengelolaan Jadwal dan Ruangan

1. Jadwal pembelajaran reguler disusun untuk hari Senin sampai Jumat.
2. Hari Sabtu tidak termasuk dalam jadwal pembelajaran reguler.
3. Jadwal dibuat berdasarkan penugasan guru, kelas, mata pelajaran, waktu, dan kebutuhan ruangan.
4. Pelajaran reguler tidak wajib menggunakan ruangan khusus.
5. Kegiatan praktikum komputer menggunakan ruangan laboratorium yang sesuai.
6. Sistem memeriksa bentrok jadwal guru, kelas, dan ruangan.
7. Sistem juga memeriksa kapasitas ruangan sebelum jadwal disimpan.

---

## 5. Perancangan Data dan Relasi

Model data pada bagian ini adalah **ERD konseptual**, yaitu gambaran entitas dan hubungan utama berdasarkan kebutuhan sistem. Diagram ini bukan pernyataan bahwa seluruh nama tabel, kolom, atau foreign key sudah sama persis dengan migration. Struktur fisik final harus diverifikasi terhadap migration dan model Laravel.

### 5.1 Kelompok Entitas

| Kelompok | Entitas Konseptual | Keterangan |
|---|---|---|
| Akun dan akses | User | Akun untuk login dan identitas role pengguna. |
| Profil pengguna | Student, Teacher, Guardian | Data profil siswa, guru, dan orang tua/wali. |
| Data sekolah | Classroom, Major, Subject, Room | Kelas, jurusan, mata pelajaran, dan ruangan. |
| Periode akademik | AcademicYear, Semester | Periode penyelenggaraan kegiatan akademik. |
| Penempatan dan pengajaran | Enrollment, TeachingAssignment, Schedule | Penempatan siswa, penugasan guru, dan jadwal. |
| Kehadiran | Attendance | Catatan kehadiran siswa. |
| Penilaian | AssessmentComponent, StudentScore, SubjectKKM, SemesterGradeScale | Komponen, nilai, KKM, dan rentang predikat. |
| Rapor | Report, ReportGrade, RemedialHistory | Dokumen rapor, hasil per mata pelajaran, dan riwayat remedial. |
| Kenaikan kelas | PromotionDecision | Rekomendasi dan keputusan akhir kenaikan kelas. |
| E-learning | LearningMaterial, Assignment, Submission | Materi, tugas, dan pengumpulan tugas. |
| Informasi | Announcement, AcademicEvent | Pengumuman dan agenda akademik. |
| Audit | AuditLog | Catatan aktivitas penting yang membutuhkan jejak perubahan. |

### 5.2 ERD Konseptual

```mermaid
erDiagram
    USER ||--o| STUDENT : memiliki_profil
    USER ||--o| TEACHER : memiliki_profil
    USER ||--o| GUARDIAN : memiliki_profil

    GUARDIAN }o--o{ STUDENT : terhubung_dengan

    ACADEMIC_YEAR ||--o{ SEMESTER : memiliki

    STUDENT ||--o{ ENROLLMENT : memiliki_riwayat
    CLASSROOM ||--o{ ENROLLMENT : menampung
    ACADEMIC_YEAR ||--o{ ENROLLMENT : periode_penempatan

    MAJOR ||--o{ CLASSROOM : mengelompokkan

    TEACHER ||--o{ TEACHING_ASSIGNMENT : menerima
    SUBJECT ||--o{ TEACHING_ASSIGNMENT : mata_pelajaran
    CLASSROOM ||--o{ TEACHING_ASSIGNMENT : kelas
    SEMESTER ||--o{ TEACHING_ASSIGNMENT : periode

    ROOM o|--o{ SCHEDULE : digunakan
    TEACHING_ASSIGNMENT ||--o{ SCHEDULE : dijadwalkan

    STUDENT ||--o{ ATTENDANCE : memiliki_catatan
    TEACHING_ASSIGNMENT ||--o{ ATTENDANCE : konteks_kehadiran

    TEACHING_ASSIGNMENT ||--o{ ASSESSMENT_COMPONENT : memiliki_komponen
    ASSESSMENT_COMPONENT ||--o{ STUDENT_SCORE : dasar_nilai
    STUDENT ||--o{ STUDENT_SCORE : memperoleh_nilai

    SUBJECT ||--o{ SUBJECT_KKM : memiliki_aturan
    SEMESTER ||--o{ SUBJECT_KKM : berlaku_pada

    SEMESTER ||--o{ SEMESTER_GRADE_SCALE : memiliki_rentang

    STUDENT ||--o{ REPORT : memiliki
    SEMESTER ||--o{ REPORT : periode_rapor
    REPORT ||--o{ REPORT_GRADE : memuat
    SUBJECT ||--o{ REPORT_GRADE : nilai_mata_pelajaran
    REPORT_GRADE ||--o{ REMEDIAL_HISTORY : memiliki_riwayat

    STUDENT ||--o{ PROMOTION_DECISION : memperoleh_keputusan
    ACADEMIC_YEAR ||--o{ PROMOTION_DECISION : periode_keputusan
    CLASSROOM ||--o{ PROMOTION_DECISION : kelas_asal

    TEACHING_ASSIGNMENT ||--o{ LEARNING_MATERIAL : menyediakan
    TEACHING_ASSIGNMENT ||--o{ ASSIGNMENT : konteks_tugas
    ASSIGNMENT ||--o{ SUBMISSION : menerima
    STUDENT ||--o{ SUBMISSION : mengumpulkan

    USER ||--o{ ANNOUNCEMENT : membuat
    USER ||--o{ ACADEMIC_EVENT : membuat

    USER ||--o{ AUDIT_LOG : melakukan_aktivitas
```

**Catatan pembacaan ERD:**

- `USER` terhubung ke profil siswa, guru, atau orang tua/wali. Bentuk implementasi role dan profil mengikuti struktur autentikasi aplikasi.
- Hubungan `GUARDIAN` dan `STUDENT` dapat direalisasikan melalui tabel penghubung.
- `ENROLLMENT` menyimpan riwayat penempatan siswa berdasarkan tahun ajaran, sehingga perpindahan kelas tidak sekadar menimpa informasi lama.
- `TEACHING_ASSIGNMENT` menjadi konteks jadwal, absensi, komponen penilaian, materi, dan tugas.
- `STUDENT_SCORE` menggambarkan nilai siswa pada komponen penilaian. `REPORT_GRADE` menggambarkan hasil yang disajikan pada rapor.
- `SUBJECT_KKM` menggambarkan aturan KKM berdasarkan mata pelajaran dan semester.
- `SEMESTER_GRADE_SCALE` menggambarkan rentang predikat yang berlaku sama untuk seluruh mata pelajaran dalam satu semester.
- Riwayat aturan KKM dan predikat perlu dipertahankan agar perubahan aturan pada periode berikutnya tidak mengubah hasil akademik periode sebelumnya.
- `ROOM` bersifat fleksibel. Jadwal reguler dapat tidak memerlukan ruangan khusus, sedangkan kegiatan praktikum menggunakan ruangan yang sesuai.
- Entitas `REPORT`, `REPORT_GRADE`, `REMEDIAL_HISTORY`, dan `PROMOTION_DECISION` merupakan representasi konseptual kebutuhan proses rapor, remedial, dan kenaikan kelas. Nama serta pemisahan tabel fisiknya perlu disesuaikan dengan implementasi.
- `AUDIT_LOG` menggambarkan pencatatan aktivitas penting, seperti finalisasi dan pembukaan kembali rapor.

### 5.3 Aturan Data Akademik

1. Satu semester aktif menjadi konteks utama fitur akademik yang sedang berjalan.
2. Penempatan siswa menyimpan hubungan siswa, kelas, dan tahun ajaran.
3. Penugasan guru menghubungkan guru, mata pelajaran, kelas, dan semester.
4. Total bobot komponen penilaian harus tepat 100%. Nilai tidak dihitung dengan normalisasi otomatis ketika komponen belum lengkap.
5. KKM disimpan berdasarkan mata pelajaran dan semester, dengan riwayat aturan untuk menjaga hasil periode sebelumnya.
6. Rentang predikat ditentukan admin untuk satu semester dan berlaku sama pada seluruh mata pelajaran dalam semester tersebut.
7. Predikat nilai tidak disamakan dengan status tuntas atau tidak tuntas berdasarkan KKM.
8. Riwayat remedial tetap disimpan. Hasil remedial mengikuti aturan nilai akhir yang ditetapkan sistem.
9. Rapor hanya dapat difinalisasi setelah seluruh data wajib lengkap.
10. Perubahan penting seperti finalisasi atau pembukaan kembali rapor perlu tercatat dalam audit.
11. Data akademik historis tetap dipertahankan meskipun status siswa berubah.
12. Jadwal reguler menggunakan hari Senin sampai Jumat, dengan pemeriksaan bentrok guru, kelas, dan ruangan.

---

## 6. Perancangan Antarmuka (Low-to-Mid Fidelity)

### 6.1 Arah Visual

SIAKAD V2 menggunakan pendekatan **Modern Academic Dashboard**. Antarmuka dirancang sederhana, konsisten, dan berorientasi pada keterbacaan data. Struktur halaman menggunakan sidebar untuk navigasi utama, navbar untuk informasi akun dan periode, serta area konten untuk ringkasan dan pengelolaan data.

Identitas visual menggunakan palet **Navy & Blue**. Warna hijau atau forest green tidak digunakan sebagai warna utama rancangan.

### 6.2 Palet Warna Awal

| Token | Penggunaan | Kode |
|---|---|---|
| Navy 900 | Sidebar dan area navigasi utama | `#142B4A` |
| Navy 800 | Hover atau elemen navigasi sekunder | `#1D3B63` |
| Blue 600 | Tombol utama dan menu aktif | `#2563EB` |
| Blue 100 | Latar aksen dan elemen terpilih | `#DBEAFE` |
| Slate 900 | Teks utama | `#0F172A` |
| Slate 600 | Teks sekunder | `#475569` |
| Slate 200 | Border dan pemisah | `#E2E8F0` |
| Slate 50 | Latar konten | `#F8FAFC` |
| White | Permukaan card dan form | `#FFFFFF` |
| Green 600 | Status berhasil | `#16A34A` |
| Amber 500 | Status perlu perhatian | `#F59E0B` |
| Red 600 | Status gagal atau berbahaya | `#DC2626` |

Palet ini merupakan token awal dan dapat disesuaikan ketika Design System disusun di Figma. Warna status digunakan secara konsisten dan tidak menggantikan warna identitas utama.

### 6.3 Tipografi

- **Font utama:** sans-serif yang mudah dibaca untuk navigasi, tabel, formulir, dan informasi akademik.
- **Heading:** ukuran dan ketebalan lebih tinggi untuk membedakan judul halaman dan bagian.
- **Body:** ukuran reguler untuk isi halaman dan deskripsi.
- **Label dan caption:** ukuran lebih kecil untuk label form, keterangan, dan metadata.

Rancangan menggunakan Newsreader untuk heading dan Public Sans untuk teks antarmuka. Pengaturan ukuran, line-height, dan weight ditetapkan sebagai Text Styles di Figma agar konsisten dengan implementasi.

### 6.4 Komponen Reusable

| Komponen | Varian atau Keadaan yang Dirancang |
|---|---|
| Button | Primary, secondary, outline, danger, disabled, loading |
| Form Input | Default, focus, error, disabled, read-only |
| Select | Default, focus, error, disabled |
| Textarea | Default, focus, error, disabled |
| Checkbox | Checked, unchecked, disabled |
| Card | Summary, content, information |
| Badge | Success, warning, danger, neutral, info |
| Table | Header, row, empty state, loading, pagination |
| Alert | Success, warning, error, information |
| Sidebar Item | Default, hover, active, disabled |
| Modal/Dialog | Confirmation, form, information |

Komponen reusable harus menjaga konsistensi jarak, radius, warna, tipografi, dan keadaan interaksi. Komponen dibuat sebagai komponen Figma agar dapat digunakan ulang pada halaman lain.

### 6.5 Wireframe Dashboard Admin

Rancangan low-fidelity dashboard admin memprioritaskan ringkasan kondisi sekolah dan akses cepat ke aktivitas utama.

```mermaid
flowchart TB
    A["Navbar: Logo | Periode Aktif | Notifikasi | Profil"]
    B["Sidebar Admin"]
    C["Konten Dashboard"]
    A --> C
    B --> C
    C --> D["Judul: Dashboard"]
    D --> E["Kartu Ringkasan: Siswa | Guru | Kelas | Mata Pelajaran"]
    E --> F["Area Statistik Akademik"]
    E --> G["Agenda / Kalender Akademik"]
    F --> H["Ringkasan Absensi dan Aktivitas"]
    G --> I["Pengumuman Terbaru"]
```

**Susunan komponen:**

1. Sidebar di sisi kiri berisi menu sesuai role admin.
2. Navbar berada di bagian atas konten, menampilkan periode aktif, notifikasi, dan profil.
3. Bagian atas dashboard berisi kartu ringkasan data utama.
4. Bagian tengah berisi statistik akademik dan ringkasan absensi.
5. Bagian samping atau bawah berisi kalender/agenda serta pengumuman terbaru.

### 6.6 Wireframe Halaman Data Master

Halaman data master menggunakan pola tampilan yang konsisten agar admin dapat mengelola berbagai jenis data dengan alur yang serupa.

```mermaid
flowchart TB
    A["Navbar"]
    B["Sidebar Admin"]
    C["Breadcrumb dan Judul: Data Siswa"]
    D["Toolbar: Pencarian | Filter | Tombol Tambah"]
    E["Tabel Data: Kolom | Baris | Aksi"]
    F["Pagination dan Informasi Jumlah Data"]
    G["Form Tambah/Ubah: Input | Select | Validasi"]

    A --> C
    B --> C
    C --> D
    D --> E
    E --> F
    D --> G
```

**Susunan komponen:**

1. Judul halaman dan breadcrumb menjelaskan posisi halaman.
2. Toolbar menyediakan pencarian, filter, dan tombol tambah data.
3. Tabel menampilkan data dengan kolom yang relevan.
4. Setiap baris menyediakan aksi sesuai hak akses, seperti detail, ubah, atau hapus.
5. Form tambah/ubah menggunakan label yang jelas, validasi, dan pesan kesalahan.
6. Pagination digunakan ketika jumlah data melebihi kapasitas tampilan halaman.

### 6.7 Prinsip Responsif dan Aksesibilitas

- Sidebar dapat berubah menjadi navigasi ringkas pada layar kecil.
- Tabel memiliki penanganan tampilan layar kecil, misalnya scroll horizontal atau susunan alternatif.
- Form menggunakan label yang jelas dan pesan validasi yang mudah dipahami.
- Warna bukan satu-satunya penanda status; teks atau ikon pendukung tetap disediakan.
- Tombol dan elemen interaktif memiliki keadaan hover, focus, disabled, dan loading bila diperlukan.

---

## 7. UI Design, Prototype, dan Design System

Bagian ini menghubungkan rancangan konseptual dengan artefak visual yang dibuat menggunakan Stitch dan Figma.

### 7.1 Stitch – Eksplorasi Layout dan User Flow

Google Stitch digunakan untuk eksplorasi awal tata letak antarmuka, penyusunan komponen, dan pemetaan alur penggunaan halaman.

Fokus rancangan meliputi:

- Eksplorasi layout dashboard admin.
- Penyusunan struktur sidebar dan navbar.
- Penempatan kartu ringkasan, tabel, dan komponen informasi.
- Eksplorasi halaman Data Master.
- Pemetaan alur navigasi dari Dashboard menuju Data Master.

**Project Stitch:** [Buka Project Stitch](https://stitch.google.com/projects/3806317566157101399)

### 7.2 Figma – Design System dan High-Fidelity Design

Figma digunakan untuk menyusun Design System awal dan rancangan high-fidelity, dengan cakupan minimum:

- **Color Styles:** palet Navy & Blue serta warna status.
- **Typography Styles:** heading, body, label, dan caption.
- **Reusable Components:** button, form input, select, card, badge, table, dan sidebar item.
- **Halaman Dashboard Admin:** rancangan tampilan dashboard utama.
- **Halaman Data Master:** rancangan halaman daftar data dan formulir tambah/ubah.
- **Prototype:** navigasi dasar dari Dashboard menuju Data Master.

**Project Figma:** [Buka Project Figma](https://www.figma.com/design/brul7ju3CKBnwmg1u4Fp5o/Untitled?node-id=0-1)

### 7.3 Bukti Visual Rancangan

Tautan project Stitch dan Figma dicantumkan sebagai akses ke artefak rancangan. Screenshot berikut digunakan untuk menunjukkan hasil rancangan antarmuka.

**Screenshot Dashboard Admin**

![Dashboard Admin](images/admin_dashboard.jpg)

**Screenshot Data Master**

![Halaman Data Master](images/data_siswa.jpg)

---

## 8. Arsitektur dan Struktur Aplikasi

Aplikasi menggunakan pola arsitektur Laravel dengan pembagian tanggung jawab sebagai berikut:

| Bagian | Tanggung Jawab |
|---|---|
| Routes | Mendefinisikan URL dan pengelompokan akses. |
| Middleware | Memeriksa autentikasi, role, dan status akun. |
| Controllers | Menangani request, validasi, dan alur proses. |
| Models | Merepresentasikan data dan relasi. |
| Migrations | Mendefinisikan struktur database. |
| Seeders | Menyiapkan data awal. |
| Blade Views | Menampilkan halaman aplikasi. |
| Public Assets | Menyediakan aset frontend yang digunakan aplikasi. |

Validasi dan pembatasan akses tidak hanya mengandalkan tampilan menu. Setiap request ke route dan proses pengambilan data harus tetap diperiksa di sisi server.

---

## 9. Batasan dan Catatan Implementasi

1. Dokumen ini merupakan rancangan sistem. Detail struktur tabel final harus diselaraskan dengan migration dan model yang benar-benar digunakan.
2. Diagram ERD menunjukkan relasi konseptual dan tidak dimaksudkan sebagai hasil reverse engineering database.
3. Desain visual pada bagian wireframe merupakan rancangan low-to-mid fidelity. Detail visual final mengikuti file Figma.
4. Link project tidak otomatis menjamin akses publik. Pengaturan berbagi dan akses tanpa login harus diuji sebelum pengumpulan.
5. Screenshot Stitch/Figma harus berasal dari hasil rancangan aktual, bukan gambar placeholder.
6. Nama entitas dan relasi dalam ERD dapat disesuaikan dengan implementasi database selama kebutuhan dan hubungan data tetap terpenuhi.
7. Perubahan rancangan atau kebutuhan selama implementasi perlu diperbarui pada dokumen ini agar dokumentasi tetap sesuai dengan aplikasi.

---

## 10. Kesimpulan

Perancangan SIAKAD V2 mencakup empat bagian utama, yaitu kebutuhan dan hak akses pengguna, struktur navigasi, model data konseptual, serta rancangan antarmuka. Struktur ini menjadi acuan pengembangan agar fitur, relasi data, dan tampilan aplikasi memiliki arah yang konsisten.

Google Stitch digunakan untuk eksplorasi layout dan user flow, sedangkan Figma digunakan untuk menyusun Design System dan rancangan high-fidelity halaman utama. Dengan adanya dokumentasi ini, proses pengembangan dan evaluasi aplikasi dapat dilakukan berdasarkan rancangan yang terstruktur.

---

**Dokumentasi Perancangan Sistem Informasi Akademik Sekolah (SIAKAD V2).**