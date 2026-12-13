# SIAKAD V2

SIAKAD V2 adalah aplikasi web Sistem Informasi Akademik Sekolah yang
dikembangkan menggunakan Laravel dan PostgreSQL. Aplikasi ditujukan
untuk membantu pengelolaan data sekolah dan aktivitas akademik
berdasarkan hak akses pengguna.

Dokumen ini menjelaskan **ruang lingkup dan batasan aplikasi pada
kondisi pengembangan saat ini**. Fitur yang belum tersedia atau belum
diterapkan secara menyeluruh tidak dianggap sebagai kemampuan aplikasi.

## Teknologi

  Bagian            Teknologi
  ----------------- ---------------------
  Backend           PHP 8.2, Laravel 12
  Database          PostgreSQL 16
  Frontend          Laravel Blade
  CSS               Tailwind CSS 4
  Asset build       Vite
  Pengujian         PHPUnit
  Version control   Git dan GitHub

## Role Pengguna

Aplikasi memiliki empat role:

-   **Admin:** mengelola data dan konfigurasi akademik serta memantau
    informasi sekolah.
-   **Guru:** mengakses kegiatan mengajar sesuai penugasan.
-   **Siswa:** mengakses informasi akademik miliknya.
-   **Orang tua/wali:** memantau informasi akademik siswa yang terhubung
    dengan akunnya.

Aplikasi tidak menyediakan pendaftaran akun secara publik. Akun pengguna
disiapkan melalui pengelolaan akun oleh pihak yang berwenang.

## Ruang Lingkup Aplikasi Saat Ini

Aplikasi dikembangkan untuk mendukung pengelolaan dan akses informasi
berikut:

-   Data siswa, guru, orang tua/wali, kelas, jurusan, dan mata
    pelajaran.
-   Tahun ajaran dan semester.
-   Penempatan siswa ke kelas.
-   Penugasan guru berdasarkan kelas, mata pelajaran, dan semester.
-   Jadwal pelajaran.
-   Pencatatan absensi.
-   Komponen penilaian dan pengelolaan nilai.
-   Materi pembelajaran dan tugas.
-   Pengumuman.
-   Informasi akademik dan laporan sesuai hak akses pengguna.

Ketersediaan setiap fungsi mengikuti implementasi pada aplikasi. Daftar
ini tidak berarti seluruh proses akademik telah memiliki alur otomatis
atau telah lulus pengujian menyeluruh.

## Batasan Aplikasi

### 1. Akun dan Hak Akses

-   Sistem hanya menyediakan role Admin, Guru, Siswa, dan Orang
    tua/wali.
-   Tidak tersedia fitur registrasi akun secara mandiri atau publik.
-   Hak akses guru dibatasi berdasarkan penugasan mengajarnya.
-   Siswa hanya dapat mengakses data akademik yang berkaitan dengan
    dirinya.
-   Orang tua/wali hanya dapat mengakses data siswa yang telah terhubung
    dengan akunnya.

### 2. Periode Akademik dan Penempatan Siswa

-   Pengelolaan kegiatan akademik menggunakan konteks tahun ajaran dan
    semester.
-   Penempatan siswa ke kelas merupakan proses tersendiri dan tidak
    otomatis terjadi saat data siswa dibuat.
-   Perubahan kelas dan status siswa perlu mengikuti proses pengelolaan
    data akademik; aplikasi tidak dimaksudkan sebagai sistem
    administrasi kependudukan atau penerimaan peserta didik baru yang
    lengkap.

### 3. Jadwal dan Ruangan

-   Jadwal pelajaran reguler dirancang untuk hari Senin sampai Jumat.
-   Penggunaan ruangan belum mencakup sistem peminjaman fasilitas
    sekolah yang kompleks.
-   Kebutuhan ruangan khusus, seperti laboratorium untuk praktikum,
    masih mengikuti pengaturan jadwal yang diterapkan pada aplikasi.

### 4. Absensi

-   Absensi digunakan untuk mencatat kehadiran siswa dalam kegiatan
    pembelajaran.
-   Rekap atau penyampaian informasi absensi kepada orang tua masih
    dapat dilakukan melalui komunikasi langsung, seperti WhatsApp/japri.
-   Aplikasi belum mencakup integrasi otomatis dengan WhatsApp atau
    layanan pesan eksternal.

### 5. Penilaian dan Rapor

-   Pengelolaan nilai mengikuti komponen penilaian pada penugasan
    mengajar.
-   Bobot komponen penilaian ditetapkan dengan total 100%.
-   KKM dan predikat merupakan aturan penilaian yang perlu dikelola
    sesuai periode akademik.
-   Alur finalisasi rapor, pembukaan kembali rapor dengan persetujuan,
    serta audit perubahan rapor belum tersedia sebagai satu alur lengkap
    pada kondisi aplikasi saat ini.
-   Riwayat remedial yang terstruktur belum tersedia sebagai modul
    tersendiri.

### 6. Kenaikan Kelas dan Riwayat Siswa

-   Proses kenaikan kelas dilakukan melalui keputusan manual pihak
    sekolah.
-   Aplikasi belum dimaksudkan untuk menentukan kenaikan kelas secara
    otomatis berdasarkan algoritma atau rekomendasi otomatis.
-   Pengelolaan riwayat perubahan status siswa dan perpindahan siswa
    masih memiliki keterbatasan dan perlu disesuaikan dengan kebutuhan
    administrasi sekolah.

### 7. Integrasi dan Layanan Eksternal

-   Aplikasi berfokus pada pengelolaan internal sekolah.
-   Integrasi otomatis dengan layanan eksternal, seperti WhatsApp,
    payment gateway, sistem pemerintah, atau platform pembelajaran pihak
    ketiga, tidak termasuk dalam ruang lingkup saat ini kecuali
    dinyatakan telah tersedia pada implementasi.

## Di Luar Ruang Lingkup Saat Ini

Hal-hal berikut tidak menjadi kemampuan yang dijanjikan oleh versi
aplikasi saat ini:

-   Pendaftaran siswa baru secara daring dan proses seleksi penerimaan.
-   Pembayaran biaya sekolah dan pencatatan transaksi keuangan.
-   Integrasi otomatis WhatsApp/SMS/email untuk seluruh notifikasi.
-   Presensi biometrik atau perangkat fingerprint.
-   Aplikasi mobile native Android/iOS.
-   Penentuan kenaikan kelas secara otomatis.
-   Integrasi langsung dengan sistem eksternal milik pemerintah atau
    pihak ketiga.

## Catatan

Batasan di atas menggambarkan ruang lingkup aplikasi pada tahap
pengembangan saat ini, bukan batasan permanen. Fitur dapat berubah
melalui pengembangan berikutnya. Status implementasi dan kesiapan setiap
fitur tetap perlu dibuktikan melalui pemeriksaan kode serta pengujian
aplikasi.