# PERANCANGAN.md
# Sistem Informasi Akademik Sekolah (SIAKAD V2)

## 1. Deskripsi Sistem

SIAKAD V2 (Sistem Informasi Akademik Sekolah) merupakan aplikasi berbasis web untuk membantu sekolah mengelola administrasi dan kegiatan akademik secara terintegrasi. Aplikasi menyediakan pengelolaan data master, periode akademik, penempatan siswa, penugasan guru, jadwal, absensi, penilaian, rapor, materi pembelajaran, tugas, pengumuman, dan laporan.

Sistem memiliki empat role utama:

- **Admin** — mengelola data master, periode akademik, penempatan siswa, penugasan guru, serta memantau data dan laporan sekolah.
- **Guru** — mengelola kegiatan mengajar sesuai penugasan, termasuk jadwal, absensi, penilaian, materi, dan tugas.
- **Siswa** — mengakses informasi akademik dan kegiatan pembelajaran miliknya.
- **Orang tua / wali** — memantau informasi akademik siswa yang terhubung dengan akun orang tua/wali.

Hak akses diterapkan berdasarkan role dan cakupan data. Sebagai contoh, guru dibatasi pada kelas atau penugasan yang menjadi tanggung jawabnya, sedangkan siswa dan orang tua hanya dapat mengakses data yang sesuai dengan keterkaitan mereka.

## 1.1 Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Database | PostgreSQL 16 |
| Frontend | Laravel Blade |
| CSS | Tailwind CSS 4 |
| Asset build | Vite |
| JavaScript | JavaScript melalui asset frontend Laravel |
| Pengujian | PHPUnit |
| Version control | Git dan GitHub |

Database utama aplikasi menggunakan PostgreSQL. Pengujian otomatis juga dikonfigurasi agar menggunakan database pengujian yang terpisah dari database utama.

---

## 2. Role dan Hak Akses

### 2.1 Admin

Admin memiliki akses pengelolaan sistem, meliputi:

- Dashboard sekolah.
- Papan pengumuman.
- Data tahun ajaran dan semester.
- Data siswa, guru, orang tua/wali, kelas, jurusan, dan mata pelajaran.
- Penempatan siswa ke kelas.
- Penugasan guru untuk kelas dan mata pelajaran.
- Jadwal pelajaran.
- Absensi.
- Komponen penilaian dan nilai siswa.
- Rapor dan kenaikan kelas.
- Materi dan tugas.
- Pengelolaan pengumuman.
- Laporan siswa, guru, absensi, dan nilai.
- Pengelolaan akun pengguna.

Pembuatan data siswa dan penempatan siswa merupakan proses yang berbeda. Setelah data siswa dibuat, siswa perlu ditempatkan ke kelas melalui fitur penempatan siswa agar memiliki enrollment pada periode akademik yang sesuai.

### 2.2 Guru

Guru mendapatkan akses sesuai data guru dan penugasan mengajarnya, meliputi:

- Dashboard guru.
- Papan pengumuman.
- Jadwal mengajar.
- Absensi siswa.
- Komponen penilaian.
- Pengelolaan nilai siswa.
- Materi pembelajaran.
- Tugas dan pemeriksaan pengumpulan tugas.
- Laporan siswa, absensi, dan nilai sesuai cakupan akses guru.

### 2.3 Siswa

Siswa dapat mengakses:

- Dashboard siswa.
- Papan pengumuman.
- Jadwal pelajaran.
- Materi pembelajaran.
- Daftar dan detail tugas.
- Pengumpulan tugas.
- Nilai.
- Absensi.
- Rapor.

Data yang ditampilkan mengikuti keterkaitan akun siswa, penempatan kelas, dan periode akademik aktif.

### 2.4 Orang Tua / Wali

Orang tua/wali menggunakan fitur akademik siswa dengan cakupan berdasarkan hubungan akun orang tua/wali dengan siswa yang terdaftar, meliputi:

- Dashboard.
- Papan pengumuman.
- Jadwal pelajaran.
- Materi pembelajaran.
- Tugas.
- Nilai.
- Absensi.
- Rapor.

Jika satu akun orang tua/wali terhubung dengan lebih dari satu siswa, pemilihan siswa digunakan untuk menentukan data akademik yang sedang ditampilkan.

---

## 3. Struktur Menu Aplikasi

Struktur navigasi disesuaikan dengan role pengguna.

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
|   +-- Akademik
|   |   +-- Penempatan Siswa
|   |   +-- Penugasan Guru
|   |   +-- Jadwal Pelajaran
|   |   +-- Absensi
|   |   +-- Komponen Penilaian
|   |   +-- Nilai Siswa
|   |   +-- Rapor
|   |   +-- Kenaikan Kelas
|   +-- E-learning
|   |   +-- Materi
|   |   +-- Tugas
|   |   +-- Kelola Pengumuman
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

Catatan: Struktur di atas merangkum navigasi aplikasi. Akses aktual tetap ditentukan oleh route, middleware, role, dan pembatasan data pada controller.

---

## 4. Gambaran Proses Bisnis

### 4.1 Pengelolaan Data dan Periode Akademik

1. Admin menyiapkan tahun ajaran dan semester.
2. Admin mengelola data master seperti siswa, guru, kelas, jurusan, mata pelajaran, dan orang tua/wali.
3. Admin menempatkan siswa ke kelas melalui fitur Penempatan Siswa.
4. Admin menghubungkan guru, mata pelajaran, kelas, dan semester melalui Penugasan Guru.
5. Admin mengatur jadwal berdasarkan penugasan mengajar.

### 4.2 Kegiatan Guru

1. Guru masuk ke aplikasi menggunakan akun yang telah disediakan.
2. Sistem menampilkan informasi dan jadwal sesuai penugasan guru.
3. Guru melakukan pencatatan absensi.
4. Guru mengelola komponen penilaian dan memasukkan nilai.
5. Guru mengunggah materi pembelajaran.
6. Guru membuat tugas dan memeriksa pengumpulan tugas siswa.

### 4.3 Kegiatan Siswa

1. Siswa masuk ke aplikasi.
2. Sistem mengambil konteks siswa dan penempatan kelas yang aktif.
3. Siswa melihat jadwal, materi, dan tugas yang sesuai dengan kelas serta semester aktif.
4. Siswa mengumpulkan tugas.
5. Siswa melihat nilai, absensi, dan rapor.

### 4.4 Pemantauan oleh Orang Tua / Wali

1. Orang tua/wali masuk ke aplikasi.
2. Sistem memeriksa hubungan akun orang tua/wali dengan data siswa.
3. Orang tua/wali memilih siswa yang ingin dipantau jika terdapat lebih dari satu anak yang terhubung.
4. Sistem menampilkan informasi akademik siswa sesuai pilihan tersebut.

---

## 5. Perancangan Data dan Relasi

Database menggunakan PostgreSQL. Entitas di bawah merupakan gambaran domain data aplikasi, bukan pengganti struktur tabel aktual. Nama tabel, kolom, foreign key, dan kardinalitas final harus mengikuti migration serta relasi model pada kode sumber.

### 5.1 Kelompok Entitas

| Kelompok | Entitas / data |
|---|---|
| Akun dan akses | User, role, status akun |
| Data sekolah | Student, Teacher, Guardian, Classroom, Major, Subject |
| Periode akademik | AcademicYear, Semester |
| Penempatan dan pengajaran | Enrollment, TeachingAssignment, Schedule |
| Kegiatan akademik | Attendance, AssessmentComponent, ReportGrade, rapor |
| E-learning | LearningMaterial, Assignment, Submission |
| Informasi | Announcement, AcademicEvent |

### 5.2 Relasi Konseptual

```mermaid
erDiagram
    USER ||--o| STUDENT : memiliki_akun
    USER ||--o| TEACHER : memiliki_akun
    USER ||--o| GUARDIAN : memiliki_akun

    GUARDIAN }o--o{ STUDENT : terhubung_dengan

    ACADEMIC_YEAR ||--o{ SEMESTER : memiliki
    ACADEMIC_YEAR ||--o{ ENROLLMENT : menjadi_periode
    SEMESTER ||--o{ ENROLLMENT : digunakan

    STUDENT ||--o{ ENROLLMENT : memiliki_riwayat
    CLASSROOM ||--o{ ENROLLMENT : menampung
    MAJOR ||--o{ CLASSROOM : mengelompokkan

    TEACHER ||--o{ TEACHING_ASSIGNMENT : menerima
    SUBJECT ||--o{ TEACHING_ASSIGNMENT : diajarkan
    CLASSROOM ||--o{ TEACHING_ASSIGNMENT : memiliki
    SEMESTER ||--o{ TEACHING_ASSIGNMENT : berlaku_pada

    TEACHING_ASSIGNMENT ||--o{ SCHEDULE : memiliki
    TEACHING_ASSIGNMENT ||--o{ ASSIGNMENT : menjadi_konteks
    TEACHING_ASSIGNMENT ||--o{ LEARNING_MATERIAL : menjadi_konteks

    STUDENT ||--o{ ATTENDANCE : tercatat
    STUDENT ||--o{ REPORT_GRADE : memperoleh
    STUDENT ||--o{ SUBMISSION : mengumpulkan

    ASSIGNMENT ||--o{ SUBMISSION : menerima
    ASSESSMENT_COMPONENT ||--o{ REPORT_GRADE : menjadi_komponen
```

Relasi orang tua/wali dengan siswa dapat memiliki bentuk tabel penghubung atau relasi lain sesuai implementasi migration. Diagram ini menggambarkan hubungan fungsional, bukan memastikan nama tabel fisik.

### 5.3 Prinsip Pengelolaan Data Akademik

- Penempatan siswa menyimpan hubungan siswa dengan kelas pada periode akademik tertentu.
- Penugasan guru menghubungkan guru, mata pelajaran, kelas, dan semester.
- Jadwal mengacu pada penugasan mengajar.
- Data siswa ditampilkan berdasarkan enrollment yang relevan.
- Data guru dibatasi berdasarkan penugasan yang dimiliki.
- Data orang tua/wali dibatasi berdasarkan hubungan dengan siswa.
- Tahun ajaran dan semester aktif menjadi konteks untuk fitur akademik yang bergantung pada periode.

---

## 6. Perancangan Antarmuka

### 6.1 Konsep Visual

SIAKAD V2 menggunakan pendekatan **Modern Academic Dashboard** dengan tampilan yang sederhana, terstruktur, dan berorientasi pada keterbacaan informasi.

Area konten utama menggunakan latar terang agar tabel, formulir, dan informasi akademik mudah dibaca. Sidebar menggunakan warna **Forest Green** sebagai identitas visual navigasi.

### 6.2 Palet Warna

| Elemen | Warna | Kode |
|---|---|---|
| Sidebar utama | Forest Green | `#0B3F35` |
| Menu aktif | Green | `#167A67` |
| Hover menu | Deep Green | `#145447` |
| Teks utama sidebar | Soft White | `#F5F3E9` |
| Teks menu | Pale Green | `#D5E2DB` |
| Ikon menu | Muted Green | `#AFC9BD` |
| Garis sidebar | Green Border | `#31594D` |
| Aksen | Terracotta | Mengikuti token warna pada antarmuka |
| Konten utama | Netral terang | Mengikuti komponen halaman |

### 6.3 Tipografi dan Komponen

Antarmuka menggunakan komponen Blade yang dapat digunakan kembali dan utility class Tailwind CSS. Komponen UI yang digunakan antara lain:

- Sidebar dan navigasi berdasarkan role.
- Navbar dan informasi akun.
- Breadcrumb dan judul halaman.
- Card ringkasan dashboard.
- Tabel dan pagination.
- Form input, select, textarea, dan checkbox.
- Tombol aksi.
- Alert dan badge status.
- Dialog atau modal sesuai kebutuhan halaman.

Ikon navigasi pada sidebar menggunakan SVG inline. Perubahan tema sidebar tidak mengubah fungsi, route, atau struktur navigasi.

---

## 7. Arsitektur dan Struktur Aplikasi

Aplikasi menggunakan pola arsitektur Laravel dengan pembagian tanggung jawab:

| Bagian | Tanggung jawab |
|---|---|
| Routes | Mendefinisikan URL dan pengelompokan akses |
| Middleware | Memeriksa autentikasi, role, dan status akun |
| Controllers | Menangani request, validasi, dan alur proses |
| Models | Merepresentasikan data dan relasi |
| Migrations | Mendefinisikan perubahan struktur database |
| Seeders | Menyiapkan data awal |
| Blade Views | Menampilkan halaman aplikasi |
| Public assets | Menyediakan asset frontend hasil build |

Validasi dan pembatasan akses tidak hanya mengandalkan tampilan menu. Request ke route dan pengambilan data tetap harus diperiksa di sisi server.

---