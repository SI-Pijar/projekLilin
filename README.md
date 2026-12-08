# Lilin

**Lilin** adalah aplikasi web untuk **belajar membaca chart saham** dari screenshot (tangkapan layar).

Cara kerjanya sederhana:

1. Anda mengunggah gambar chart saham dari aplikasi sekuritas mana pun.
2. Sebelum melihat jawaban, Anda menebak sendiri: harganya sedang naik, turun, atau datar? Di harga berapa batas bawahnya (support) dan batas atasnya (resistance)?
3. AI (Google Gemini) membaca gambar yang sama.
4. Lilin menampilkan tebakan Anda dan jawaban AI berdampingan, jadi Anda tahu di bagian mana bacaan Anda masih meleset.
5. Kalau Anda member premium, Anda bisa meminta **mentor** (manusia) memeriksa apakah jawaban AI tadi benar.
6. Setiap minggu ada **tantangan**: chart sengaja dipotong, Anda menebak arah selanjutnya, dan tebakan yang benar mendapat poin.

> Lilin adalah **alat belajar**, **bukan** saran untuk membeli atau menjual saham.

Aplikasi ini dibuat dengan **Laravel 13**, **PHP 8.3**, dan database **PostgreSQL**.

---

## Daftar isi

- [Bagian A. Sebelum mulai](#bagian-a-sebelum-mulai)
  - [A1. Kamus kecil (istilah yang dipakai di panduan ini)](#a1-kamus-kecil-istilah-yang-dipakai-di-panduan-ini)
  - [A2. Siapa saja pengguna Lilin](#a2-siapa-saja-pengguna-lilin)
  - [A3. Yang harus ada di laptop](#a3-yang-harus-ada-di-laptop)
- [Bagian B. Memasang Lilin di laptop (cukup sekali)](#bagian-b-memasang-lilin-di-laptop-cukup-sekali)
- [Bagian C. Menyalakan Lilin setiap hari](#bagian-c-menyalakan-lilin-setiap-hari)
- [Bagian D. Mengambil kode terbaru dari GitHub](#bagian-d-mengambil-kode-terbaru-dari-github)
- [Bagian E. Akun contoh untuk mencoba](#bagian-e-akun-contoh-untuk-mencoba)
- [Bagian F. Isi file .env yang perlu diketahui](#bagian-f-isi-file-env-yang-perlu-diketahui)
- [Bagian G. Halaman yang bisa dibuka tanpa login](#bagian-g-halaman-yang-bisa-dibuka-tanpa-login)
- [Bagian H. Panduan member](#bagian-h-panduan-member)
- [Bagian I. Panduan mentor](#bagian-i-panduan-mentor)
- [Bagian J. Panduan admin](#bagian-j-panduan-admin)
- [Bagian K. Latihan demo dari awal sampai akhir](#bagian-k-latihan-demo-dari-awal-sampai-akhir)
- [Bagian L. Aturan dan batasan](#bagian-l-aturan-dan-batasan)
- [Bagian M. Arti setiap status](#bagian-m-arti-setiap-status)
- [Bagian N. Kalau ada masalah](#bagian-n-kalau-ada-masalah)
- [Bagian O. Isi folder proyek](#bagian-o-isi-folder-proyek)

---

# Bagian A. Sebelum mulai

## A1. Kamus kecil (istilah yang dipakai di panduan ini)

Baca bagian ini dulu kalau Anda belum terbiasa dengan istilah komputer atau pemrograman.

| Istilah | Artinya |
|---|---|
| **Klik** | Tekan tombol kiri mouse satu kali |
| **Klik kanan** | Tekan tombol kanan mouse satu kali. Biasanya memunculkan menu kecil |
| **Klik dua kali** | Tekan tombol kiri mouse dua kali dengan cepat |
| **Laragon** | Aplikasi yang "menyalakan mesin" supaya Lilin bisa berjalan di laptop: PHP, database, dan lain-lain |
| **Terminal** | Jendela hitam tempat kita mengetik perintah. Di panduan ini, terminal yang dipakai adalah terminal dari Laragon |
| **Perintah** | Tulisan yang diketik di terminal, lalu dijalankan dengan menekan tombol **Enter** |
| **Folder proyek** | Folder tempat semua file Lilin disimpan, yaitu `C:\laragon\www\projekLilin` |
| **VS Code** | Aplikasi untuk membuka dan mengubah isi file kode |
| **File `.env`** | File pengaturan Lilin, misalnya password database dan kunci AI. Setiap laptop punya `.env` sendiri dan file ini **tidak** ikut diunggah ke GitHub |
| **Browser** | Aplikasi untuk membuka website, misalnya Google Chrome atau Microsoft Edge |
| **Database** | Tempat menyimpan semua data Lilin: akun, analisis, pembayaran, dan lain-lain |
| **Sidebar** | Kolom menu di sisi **kiri** layar setelah Anda masuk. Kalau layar sempit (misalnya HP), sidebar pindah ke bagian **atas** |
| **Kolom isian** | Kotak tempat mengetik, misalnya kolom Email |
| **Pilihan bulat** | Bulatan kecil yang hanya bisa dipilih salah satu, misalnya Naik, Datar, atau Turun |
| **Kotak centang** | Kotak kecil yang bisa dicentang atau dikosongkan |
| **Menu tarik turun** | Kolom yang kalau diklik akan memunculkan daftar pilihan, misalnya daftar bank |
| **Pesan hijau** | Kotak berwarna hijau di bagian atas halaman, artinya tindakan Anda **berhasil** |
| **Pesan merah** | Kotak berwarna merah di bagian atas halaman, atau tulisan merah di bawah kolom isian, artinya ada yang **salah** dan perlu diperbaiki |
| **Kotak konfirmasi** | Jendela kecil dari browser yang bertanya "Yakin?". Klik **OK** untuk lanjut, atau **Cancel/Batal** untuk tidak jadi |
| **Ctrl + C** | Menyalin (copy) tulisan yang sedang ditandai |
| **Ctrl + V** | Menempel (paste) tulisan yang tadi disalin |
| **Ctrl + S** | Menyimpan file yang sedang dibuka |
| **Jendela penyamaran** | Jendela browser yang tidak berbagi login dengan jendela biasa. Di Chrome dibuka dengan **Ctrl + Shift + N**, di Edge dengan **Ctrl + Shift + N** juga. Berguna untuk login dua akun sekaligus |

**Cara menulis perintah di panduan ini.** Perintah selalu ditulis di dalam kotak abu-abu seperti ini:

```bash
php -v
```

Artinya: ketik `php -v` di terminal (atau salin lalu tempel), kemudian tekan **Enter**. Jangan ikut menyalin tulisan lain di luar kotak.

## A2. Siapa saja pengguna Lilin

Ada tiga peran di Lilin. Semua peran masuk lewat halaman yang sama, lalu Lilin otomatis membawa masing-masing ke halamannya sendiri.

| Peran | Setelah masuk, langsung dibawa ke | Bisa melakukan apa |
|---|---|---|
| **Member biasa** | Halaman **Analisis baru** | 3 analisis AI setiap hari, melihat riwayat 7 hari terakhir, ikut tantangan mingguan, mengajukan pembayaran premium |
| **Member premium** | Halaman **Analisis baru** | 100 analisis AI setiap bulan, melihat semua riwayat, **meminta review mentor**, ikut tantangan mingguan |
| **Mentor** | Halaman **Antrean review** | Menilai hasil AI milik member premium, membuat tantangan mingguan |
| **Admin** | Halaman **Pengelolaan** | Memeriksa pembayaran, menyetujui tantangan, memindahkan review, mengatur akun, membuat voucher diskon |

Orang yang mendaftar sendiri **selalu** menjadi member biasa. Untuk menjadi mentor atau admin, perannya harus diubah oleh admin.

## A3. Yang harus ada di laptop

| Yang dibutuhkan | Versi minimal | Untuk apa |
|---|---|---|
| **Laragon** | versi terbaru | Menyalakan PHP dan PostgreSQL |
| **PHP** | **8.3** | Bahasa pemrograman Lilin. Laravel 13 **tidak bisa** berjalan di PHP 8.2 atau lebih lama |
| **Composer** | 2 | Mengunduh paket-paket Laravel. Biasanya sudah ikut di Laragon |
| **PostgreSQL** | 14 | Database Lilin. **Wajib PostgreSQL**, tidak bisa diganti MySQL, karena ada perintah database yang hanya dimengerti PostgreSQL |
| **Git** | 2 | Mengambil kode dari GitHub. Biasanya sudah ikut di Laragon |
| **VS Code** | versi terbaru | Membuka dan mengubah file `.env` |
| **Browser** | Chrome atau Edge | Membuka Lilin |
| **Akun Google** | | Untuk membuat kunci AI (API key) Gemini, gratis |
| **Koneksi internet** | | AI Gemini berjalan di server Google, jadi analisis butuh internet |

Lilin **tidak perlu** `npm install`. File tampilannya (`public/css/lilin.css`) sudah jadi dan sudah ada di GitHub.

---

# Bagian B. Memasang Lilin di laptop (cukup sekali)

Bagian ini hanya perlu dikerjakan **satu kali** di setiap laptop. Ikuti urutannya dari Langkah 1 sampai Langkah 14 (termasuk Langkah 3B) tanpa melompat.

## Langkah 1. Menyalakan Laragon

1. Tekan tombol **Windows** di keyboard, ketik `Laragon`, lalu tekan **Enter**.
2. Jendela Laragon terbuka. Di bagian bawah jendela ada beberapa tombol: **Start All**, **Web**, **Database**, **Terminal**, **Root**.
3. Klik tombol **Start All**.
4. Tunggu beberapa detik.

Langkah ini berhasil kalau di jendela Laragon muncul tulisan layanan yang menyala, misalnya **Apache** atau **Nginx**, dan **PostgreSQL** dengan port **5432**. Tombol **Start All** berubah menjadi **Stop**.

**Kalau tidak ada tulisan PostgreSQL:** PostgreSQL belum terpasang di Laragon. Lakukan ini:

1. **Klik kanan** di bagian mana saja di dalam jendela Laragon.
2. Arahkan mouse ke **Tools**, lalu ke **Quick add**.
3. Klik **PostgreSQL** (pilih versi yang paling baru kalau ada beberapa).
4. Tunggu sampai proses unduh selesai.
5. Klik **Stop**, lalu klik **Start All** lagi.

> Nama menu bisa sedikit berbeda tergantung versi Laragon. Yang penting, cari menu yang berhubungan dengan menambah PostgreSQL.

## Langkah 2. Memilih PHP versi 8.3

1. **Klik kanan** di dalam jendela Laragon.
2. Arahkan mouse ke **PHP**, lalu ke **Version**.
3. Lihat daftar versi yang muncul. Klik versi yang angkanya **8.3** atau lebih tinggi (misalnya `php-8.3.x`).

**Kalau tidak ada versi 8.3 di daftar:** PHP 8.3 belum terpasang.

1. Buka browser, kunjungi `https://windows.php.net/download/`.
2. Unduh **PHP 8.3** versi **VS16 x64 Thread Safe** (file `.zip`).
3. Buka folder `C:\laragon\bin\php` di File Explorer.
4. Ekstrak (klik kanan file zip, pilih **Extract All**) isi zip tadi ke dalam folder baru di `C:\laragon\bin\php`, misalnya `C:\laragon\bin\php\php-8.3`.
5. Kembali ke Laragon, klik kanan, pilih **PHP**, **Version**, lalu pilih versi 8.3 yang baru muncul.

## Langkah 3. Menyalakan ekstensi PostgreSQL di PHP

PHP butuh "penerjemah" supaya bisa bicara dengan PostgreSQL. Penerjemahnya bernama `pdo_pgsql` dan `pgsql`.

1. **Klik kanan** di dalam jendela Laragon.
2. Arahkan mouse ke **PHP**, lalu ke **Extensions**.
3. Muncul daftar panjang. Cari **`pdo_pgsql`**.
   - Kalau di depannya **belum** ada tanda centang, klik tulisannya satu kali supaya tercentang.
   - Kalau sudah ada tanda centang, jangan diklik (kalau diklik, centangnya malah hilang).
4. Ulangi langkah 2 dan 3 untuk **`pgsql`**.
5. Ulangi juga untuk **`fileinfo`** (dipakai untuk mengenali jenis file gambar yang diunggah).
6. Klik tombol **Stop** di Laragon, lalu klik **Start All** lagi.

## Langkah 3B. Memperbesar batas ukuran file unggahan

Lilin menerima gambar chart sampai 5 MB. Bawaan PHP sering hanya mengizinkan 2 MB, sehingga gambar yang lebih besar akan gagal diunggah. Ubah batasnya seperti ini:

1. **Klik kanan** di dalam jendela Laragon.
2. Arahkan mouse ke **PHP**, lalu klik **php.ini**. File pengaturan PHP terbuka di Notepad atau editor lain.
3. Tekan **Ctrl + F**, ketik `upload_max_filesize`, lalu tekan **Enter**.
4. Ubah barisnya menjadi:

   ```ini
   upload_max_filesize = 10M
   ```

5. Tekan **Ctrl + F** lagi, cari `post_max_size`, lalu ubah barisnya menjadi:

   ```ini
   post_max_size = 12M
   ```

6. Tekan **Ctrl + S** untuk menyimpan, lalu tutup file itu.
7. Klik **Stop** di Laragon, lalu klik **Start All** lagi.

> Kalau nilainya ternyata sudah lebih besar dari angka di atas, biarkan saja.

## Langkah 4. Membuka terminal Laragon

1. Di jendela Laragon, klik tombol **Terminal** (di bagian bawah).
2. Muncul jendela terminal. Biasanya posisinya sudah berada di folder `C:\laragon\www`. Anda bisa melihatnya dari tulisan di depan tempat mengetik, misalnya:

   ```
   C:\laragon\www
   λ
   ```

Biarkan terminal ini tetap terbuka sampai Langkah 14 selesai.

## Langkah 5. Memeriksa PHP, Composer, dan Git

Ketik perintah berikut **satu per satu**. Setiap selesai mengetik satu perintah, tekan **Enter**, lihat hasilnya, baru lanjut ke perintah berikutnya.

```bash
php -v
```

Seharusnya muncul tulisan yang diawali `PHP 8.3` (atau angka lebih tinggi seperti `PHP 8.4`).
Kalau muncul `PHP 8.2` atau lebih rendah, ulangi Langkah 2, lalu **tutup terminal dan buka lagi** dari tombol Terminal.

```bash
composer -V
```

Seharusnya muncul tulisan seperti `Composer version 2.x.x`.

```bash
git --version
```

Seharusnya muncul tulisan seperti `git version 2.x.x`.

## Langkah 6. Mengambil kode Lilin dari GitHub

1. Pastikan terminal sedang berada di folder `C:\laragon\www`. Kalau belum yakin, ketik:

   ```bash
   cd C:\laragon\www
   ```

2. Ambil kodenya dari GitHub:

   ```bash
   git clone https://github.com/SI-Pijar/projekLilin.git
   ```

   Tunggu sampai muncul tulisan `done` dan Anda bisa mengetik lagi.

   **Kalau diminta login GitHub:** masukkan username dan password (atau token) akun GitHub Anda yang sudah diundang ke repository ini.

   **Kalau muncul `destination path 'projekLilin' already exists`:** artinya folder Lilin sudah pernah diambil sebelumnya. Lewati langkah ini dan lanjutkan ke nomor 3.

3. Masuk ke folder proyek:

   ```bash
   cd projekLilin
   ```

   Tulisan di depan tempat mengetik berubah menjadi `C:\laragon\www\projekLilin`.

## Langkah 7. Mengunduh paket Laravel

```bash
composer install
```

Proses ini bisa memakan waktu **2 sampai 10 menit** tergantung kecepatan internet. Layar akan penuh tulisan, itu normal. Jangan tutup terminal.

Kalau berhasil, di akhir muncul tulisan seperti `Generating optimized autoload files` dan tidak ada tulisan merah `Error`. Di folder proyek akan muncul folder baru bernama `vendor`.

**Kalau muncul tulisan merah tentang versi PHP** (misalnya `requires php ^8.3`): versi PHP Anda masih terlalu lama. Ulangi Langkah 2.

**Kalau muncul tulisan merah tentang ekstensi** (misalnya `ext-fileinfo`): ulangi Langkah 3 untuk ekstensi yang disebut.

## Langkah 8. Membuat file `.env`

Ketik dua perintah ini satu per satu:

```bash
copy .env.example .env
```

Hasilnya muncul tulisan `1 file(s) copied.`

```bash
php artisan key:generate
```

Di layar akan muncul tulisan `Application key set successfully.`

Perintah pertama membuat file `.env` dengan menyalin file contoh. Perintah kedua mengisi kunci rahasia aplikasi (`APP_KEY`) secara otomatis.

## Langkah 9. Membuat kunci AI (API key) Gemini

Lilin memakai AI Google Gemini untuk membaca chart. Supaya bisa memakainya, Anda butuh kunci (API key). Gratis.

1. Buka browser, kunjungi `https://aistudio.google.com`.
2. Login dengan akun Google Anda.
3. Kalau muncul halaman persetujuan, centang kotak persetujuan lalu klik **Continue** atau **Lanjutkan**.
4. Di menu kiri, cari dan klik **Get API key** (bisa juga tertulis **API keys**).
5. Klik tombol **Create API key**.
6. Kalau diminta memilih project, pilih project yang ada atau buat project baru.
7. Muncul kunci panjang yang diawali `AIza...`. Klik ikon **salin** di sebelahnya, atau tandai seluruh tulisannya lalu tekan **Ctrl + C**.
8. Tempel kunci itu sementara di Notepad supaya tidak hilang. Kunci ini akan dipakai di Langkah 11.

> **Jangan bagikan kunci ini** ke grup chat atau ke GitHub. Siapa pun yang memegang kunci ini bisa memakai kuota AI Anda.

> Tampilan Google AI Studio kadang berubah. Kalau nama tombolnya sedikit berbeda, cari saja tombol yang berhubungan dengan "API key".

## Langkah 10. Membuat database `lilin_db`

Database adalah "lemari" tempat menyimpan semua data Lilin. Kita perlu membuat lemari kosong bernama `lilin_db`. Pilih **salah satu** cara di bawah.

### Cara A: Lewat terminal (lebih cepat)

Di terminal Laragon, ketik:

```bash
psql -U postgres -c "CREATE DATABASE lilin_db;"
```

- Kalau diminta `Password for user postgres:`, ketik password PostgreSQL Anda lalu tekan **Enter**. Saat mengetik password, layar memang **tidak menampilkan apa-apa**, itu normal.
- Password bawaan PostgreSQL di Laragon biasanya **kosong**. Kalau begitu, langsung tekan **Enter** saja.

Tandanya sudah benar: muncul tulisan `CREATE DATABASE`.

**Kalau muncul `'psql' is not recognized`:** pakai Cara B.

**Kalau muncul `database "lilin_db" already exists`:** database sudah pernah dibuat sebelumnya. Tidak apa-apa, lanjut ke Langkah 11.

### Cara B: Lewat HeidiSQL (pakai klik)

1. Di jendela Laragon, klik tombol **Database**. Aplikasi **HeidiSQL** terbuka.
2. Di kiri bawah, klik tombol **New** (Baru).
3. Di sebelah kanan muncul pengaturan koneksi. Isi seperti ini:
   - **Network type**: klik menu tarik turunnya, pilih **PostgreSQL (TCP/IP)**.
   - **Hostname / IP**: `127.0.0.1`
   - **User**: `postgres`
   - **Password**: password PostgreSQL Anda (kosongkan kalau memang tidak ada password)
   - **Port**: `5432`
4. Klik tombol **Open** di kanan bawah.
5. Di panel kiri muncul nama koneksi. **Klik kanan** nama koneksi itu.
6. Arahkan mouse ke **Create new**, lalu klik **Database**.
7. Ketik nama `lilin_db`, lalu klik **OK**.

Langkah ini berhasil kalau `lilin_db` muncul di panel kiri.

## Langkah 11. Mengisi file `.env`

1. Di terminal (masih di folder `C:\laragon\www\projekLilin`), ketik:

   ```bash
   code .
   ```

   VS Code akan terbuka dan langsung menampilkan folder Lilin.

   Kalau `code` tidak dikenali: buka VS Code secara manual, klik menu **File**, pilih **Open Folder...**, cari dan pilih folder `C:\laragon\www\projekLilin`, lalu klik **Select Folder**.

2. Di panel kiri VS Code (Explorer), cari file bernama **`.env`** (ada titik di depannya). Klik satu kali untuk membukanya.

   > Hati-hati, ada juga file `.env.example`. Yang diubah adalah **`.env`**, bukan `.env.example`.

3. Cari baris-baris di bawah ini. Cara cepat mencarinya: tekan **Ctrl + F**, ketik nama barisnya (misalnya `DB_PASSWORD`), lalu tekan **Enter**.

4. Ubah bagian **database** menjadi seperti ini:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=lilin_db
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

   Di `DB_PASSWORD=`, ketik password PostgreSQL Anda **tepat setelah tanda sama dengan**, tanpa spasi. Kalau PostgreSQL Anda tidak memakai password, biarkan kosong.

5. Ubah bagian **AI Gemini**:

   ```env
   GEMINI_API_KEY=tempel_kunci_dari_langkah_9_di_sini
   GEMINI_CA_BUNDLE=C:\laragon\etc\ssl\cacert.pem
   ```

   - Hapus tulisan `tempel_kunci_dari_langkah_9_di_sini` lalu tempel kunci Anda dengan **Ctrl + V**.
   - `GEMINI_CA_BUNDLE` **wajib diisi** kalau memakai Laragon. Tanpa baris ini, analisis akan selalu gagal dengan pesan soal sertifikat SSL.

6. Pastikan baris **mode pembayaran uji coba** bernilai `true`:

   ```env
   LILIN_PEMBAYARAN_SIMULASI=true
   ```

   Dengan `true`, pembayaran premium hanya pura-pura (tidak ada transfer uang sungguhan). Cocok untuk belajar dan presentasi.

7. Tekan **Ctrl + S** untuk menyimpan. Tanda bulatan putih di tab nama file akan hilang, artinya file sudah tersimpan.

## Langkah 12. Membuat tabel dan mengisi data contoh

Kembali ke **terminal Laragon**, lalu ketik:

```bash
php artisan migrate --seed
```

Kalau muncul pertanyaan apakah ingin membuat database, ketik `yes` lalu **Enter**.

Kalau berhasil, muncul daftar tulisan berwarna hijau `DONE`, misalnya:

```
2026_11_09_000001_create_analisis_table ........ DONE
...
Database\Seeders\UserSeeder ..................... DONE
```

Perintah ini melakukan dua hal sekaligus:

- **migrate**: membuat semua tabel (users, analisis, review, tantangan, pembayaran, catatan_admin, diskon).
- **--seed**: mengisi data contoh, yaitu 9 akun, beberapa analisis, tantangan, dan pembayaran, supaya aplikasi langsung bisa dicoba.

**Kalau muncul `could not find driver`:** ekstensi PostgreSQL belum aktif. Ulangi Langkah 3, lalu tutup dan buka lagi terminal.

**Kalau muncul `password authentication failed`:** password di `.env` salah. Perbaiki `DB_PASSWORD`, simpan, lalu ulangi perintah ini.

**Kalau muncul `database "lilin_db" does not exist`:** database belum dibuat. Ulangi Langkah 10.

> Kalau suatu saat ingin **mengosongkan semua data dan mulai dari awal lagi**, pakai perintah ini. **Hati-hati: semua data lama terhapus.**
>
> ```bash
> php artisan migrate:fresh --seed
> ```

## Langkah 13. Menyambungkan folder gambar

```bash
php artisan storage:link
```

Hasilnya muncul tulisan yang diakhiri `link has been connected to [...]`.

Langkah ini **wajib**. Tanpa langkah ini, gambar chart yang diunggah member akan tampil sebagai gambar rusak.

Kalau muncul `The [public\storage] link already exists.`: artinya sudah pernah dilakukan. Tidak apa-apa.

## Langkah 14. Menjalankan Lilin dan membukanya di browser

1. Di terminal, ketik:

   ```bash
   php artisan serve --port=8002
   ```

   Di layar akan muncul tulisan:

   ```
   INFO  Server running on [http://127.0.0.1:8002].
   Press Ctrl+C to stop the server
   ```

2. **Jangan tutup terminal ini.** Selama terminal ini terbuka, Lilin tetap menyala. Kalau terminalnya ditutup, Lilin ikut mati.
3. Buka browser.
4. Klik kolom alamat di bagian paling atas browser, ketik:

   ```
   http://127.0.0.1:8002
   ```

   lalu tekan **Enter**.

Tandanya sudah benar: muncul halaman depan Lilin dengan judul besar **"Lihat di mana bacaan chart Anda meleset"**.

Sampai di sini Lilin sudah terpasang. Lanjut ke [Bagian E](#bagian-e-akun-contoh-untuk-mencoba) untuk mencoba masuk dengan akun contoh.

## Langkah tambahan (opsional). Membuat admin tanpa data contoh

Langkah ini **hanya** untuk yang memakai database kosong, yaitu menjalankan `php artisan migrate` **tanpa** `--seed`. Kalau Anda sudah mengikuti Langkah 12 dengan `--seed`, lewati bagian ini karena akun admin contoh sudah ada.

1. Buka terminal **baru** dari Laragon (terminal lama sedang dipakai untuk menjalankan Lilin).
2. Masuk ke folder proyek:

   ```bash
   cd C:\laragon\www\projekLilin
   ```

3. Ketik (ganti email dan nama sesuai keinginan):

   ```bash
   php artisan lilin:buat-admin admin@lilin.test --nama="Admin Lilin"
   ```

4. Muncul pertanyaan `Kata sandi admin (minimal 8 karakter)`. Ketik sandi (minimal 8 karakter, harus ada huruf dan angka, misalnya `adminlilin1`). Saat mengetik, layar tidak menampilkan apa-apa, itu normal. Tekan **Enter**.

Hasilnya muncul tulisan `Admin admin@lilin.test dibuat. Silakan masuk lewat halaman /masuk.`

Kalau email yang diketik sudah terdaftar, akun itu langsung diubah menjadi admin **tanpa** mengganti sandinya.

---

# Bagian C. Menyalakan Lilin setiap hari

Setelah Bagian B selesai, Anda **tidak perlu** mengulang instalasi. Setiap kali ingin memakai Lilin lagi (misalnya besok), cukup lakukan ini:

1. Buka **Laragon**, klik **Start All**. Pastikan PostgreSQL menyala.
2. Klik tombol **Terminal**.
3. Masuk ke folder proyek:

   ```bash
   cd C:\laragon\www\projekLilin
   ```

4. Jalankan Lilin:

   ```bash
   php artisan serve --port=8002
   ```

5. Buka browser, kunjungi `http://127.0.0.1:8002`.

**Cara mematikan Lilin:** klik jendela terminal yang sedang menjalankan Lilin, lalu tekan **Ctrl + C**. Setelah itu klik **Stop** di Laragon kalau ingin mematikan semuanya.

---

# Bagian D. Mengambil kode terbaru dari GitHub

Lakukan ini kalau teman satu kelompok baru saja menambahkan fitur dan Anda ingin ikut mendapatkannya.

1. Matikan Lilin dulu kalau sedang menyala (klik terminalnya, tekan **Ctrl + C**).
2. Pastikan terminal berada di folder `C:\laragon\www\projekLilin`.
3. Cek apakah ada perubahan Anda yang belum disimpan ke Git:

   ```bash
   git status
   ```

   - Kalau muncul `nothing to commit, working tree clean`, lanjut ke nomor 4.
   - Kalau ada daftar file berwarna merah atau hijau, simpan dulu perubahan Anda:

     ```bash
     git stash
     ```

4. Pindah ke branch utama dan ambil kode terbaru:

   ```bash
   git checkout main
   git pull origin main
   ```

5. Pasang paket baru (kalau ada):

   ```bash
   composer install
   ```

6. Jalankan migration baru (kalau ada tabel baru, misalnya tabel `diskon`):

   ```bash
   php artisan migrate
   ```

7. Kalau tadi Anda menjalankan `git stash` di nomor 3, kembalikan perubahan Anda:

   ```bash
   git stash pop
   ```

8. Nyalakan lagi Lilin:

   ```bash
   php artisan serve --port=8002
   ```

---

# Bagian E. Akun contoh untuk mencoba

Semua akun di bawah ini otomatis dibuat waktu Anda menjalankan `php artisan migrate --seed` di Langkah 12.

> **Kata sandi semua akun contoh sama: `rahasia123`**

| Nama | Email | Peran | Keadaan awal |
|---|---|---|---|
| Nadia | `nadia@contoh.id` | Member biasa | Punya 1 analisis |
| Fajar | `fajar@contoh.id` | Member premium (30 hari) | Banyak analisis, ada yang sudah direview mentor, ada yang menunggu mentor |
| Sari | `sari@contoh.id` | Member premium (60 hari) | Ada analisis yang sedang menunggu mentor |
| Bima | `bima@contoh.id` | Member biasa | Punya pengajuan premium 1 bulan yang menunggu admin |
| Tari | `tari@contoh.id` | Member biasa | Punya pengajuan premium 3 bulan yang menunggu admin |
| Dina | `dina@contoh.id` | Mentor | Ada beberapa review di antreannya, punya tantangan yang sudah tayang dan yang ditolak |
| Yoga | `yoga@contoh.id` | Mentor | Punya tantangan yang menunggu persetujuan admin |
| Laras | `laras@contoh.id` | Mentor | |
| Rahmat | `rahmat@contoh.id` | Admin | |

**Cara masuk dengan akun contoh:**

1. Buka `http://127.0.0.1:8002/masuk`.
2. Di kolom **Email**, ketik misalnya `rahmat@contoh.id`.
3. Di kolom **Kata sandi**, ketik `rahasia123`.
4. Klik tombol **Masuk**.

**Cara berganti akun:** klik **Keluar** di pojok kiri bawah sidebar, lalu masuk lagi dengan akun lain.

---

# Bagian F. Isi file .env yang perlu diketahui

File `.env` ada di folder proyek dan dibuka dengan VS Code (lihat Langkah 11). Berikut baris-baris khusus Lilin:

| Nama baris | Nilai bawaan | Artinya |
|---|---|---|
| `GEMINI_API_KEY` | kosong | Kunci AI Gemini dari Langkah 9. **Wajib diisi**, kalau kosong semua analisis gagal |
| `GEMINI_MODEL` | `gemini-3-flash-preview` | Model AI utama yang dipakai |
| `GEMINI_MODEL_CADANGAN` | `gemini-3.1-flash-lite` | Model AI cadangan. Otomatis dipakai kalau model utama sedang gagal |
| `GEMINI_CA_BUNDLE` | kosong | Lokasi file sertifikat. Di Laragon isi `C:\laragon\etc\ssl\cacert.pem` |
| `GEMINI_TIMEOUT` | `60` | Berapa detik Lilin mau menunggu jawaban AI sebelum menyerah |
| `LILIN_HARGA_BULAN` | `333000` | Harga premium per bulan dalam rupiah. Harga 3 bulan otomatis 3 kali lipat |
| `LILIN_KUOTA_PREMIUM_BULANAN` | `100` | Berapa analisis yang boleh dibuat member premium setiap bulan |
| `LILIN_BATAS_REVIEW_MENIT` | `15` | Berapa menit waktu yang diberikan ke mentor untuk menilai satu review |
| `LILIN_PEMBAYARAN_SIMULASI` | `true` | `true` artinya pembayaran pura-pura (tanpa transfer sungguhan). `false` artinya pembayaran sungguhan |
| `LILIN_REKENING_BANK` | kosong | Nama bank tujuan transfer. Hanya dipakai kalau simulasi `false` |
| `LILIN_REKENING_NOMOR` | kosong | Nomor rekening tujuan transfer |
| `LILIN_REKENING_NAMA` | kosong | Nama pemilik rekening tujuan transfer |
| `LILIN_EMAIL_KONTAK` | kosong | Email kontak. Kalau diisi, muncul di halaman Bantuan dan di bagian bawah halaman depan |

**Setiap kali mengubah `.env`:**

1. Simpan file dengan **Ctrl + S**.
2. Di terminal yang menjalankan Lilin, tekan **Ctrl + C** untuk mematikannya.
3. Ketik `php artisan config:clear` lalu **Enter**.
4. Nyalakan lagi dengan `php artisan serve --port=8002`.

> **Perhatian:** kalau `LILIN_PEMBAYARAN_SIMULASI=false` tetapi ketiga baris `LILIN_REKENING_...` masih kosong, tombol kirim di halaman **Paket saya** akan terkunci dan tidak bisa diklik.

---

# Bagian G. Halaman yang bisa dibuka tanpa login

## G1. Halaman depan (beranda)

**Alamat:** `http://127.0.0.1:8002`

Ini halaman pertama yang muncul. Dari atas ke bawah, isinya:

1. **Baris paling atas (menu):**
   - Logo Lilin di kiri.
   - Tautan **Cara belajar**, **Harga**, dan **Bantuan** di tengah. Klik **Cara belajar** atau **Harga** untuk langsung menggulir ke bagian itu.
   - Tautan **Masuk** dan tombol **Daftar gratis** di kanan.
2. **Judul besar** "Lihat di mana bacaan chart Anda meleset", beserta tombol **Daftar gratis** dan tautan **Sudah punya akun? Masuk**. Di sebelahnya ada contoh gambar chart dan contoh perbandingan tebakan dengan AI.
3. **Cara belajar di Lilin:** tiga kotak, yaitu Langkah 1 (tulis tebakan), Langkah 2 (bandingkan dengan AI), Langkah 3 (minta review mentor). Di bawahnya ada penjelasan fitur Tantangan mingguan, Riwayat per saham, dan Catatan belajar.
4. **Paket dan harga:** perbandingan **Member biasa** (gratis) dan **Premium** (Rp333.000 per bulan).
5. **Pertanyaan umum:** klik pertanyaannya untuk membuka atau menutup jawabannya.
6. **Bagian paling bawah:** tautan ke Bantuan, Syarat dan disclaimer, Masuk, dan Daftar gratis.

Kalau Anda **sudah login** lalu membuka halaman depan, tombol **Daftar gratis** berubah menjadi **Buka ruang belajar**. Di kanan atas juga muncul tulisan "Masuk sebagai [nama Anda]" dan tombol **Keluar**.

## G2. Mendaftar akun baru

**Alamat:** `http://127.0.0.1:8002/daftar`

1. Di halaman depan, klik tombol **Daftar gratis** di pojok kanan atas.
2. Muncul halaman **"Buat akun gratis"**.
3. Klik kolom **Nama panggilan**, ketik nama Anda (maksimal 60 huruf). Contoh: `Budi`.
4. Klik kolom **Email**, ketik email Anda. Contoh: `budi@contoh.id`.
   - Email ini tidak boleh sudah dipakai akun lain.
   - Email tidak perlu email sungguhan, karena Lilin tidak mengirim email verifikasi.
5. Klik kolom **Kata sandi**, ketik sandi baru.
   - Minimal **8 karakter**.
   - Harus ada **huruf** dan **angka**.
   - Contoh yang benar: `belajar2026`. Contoh yang salah: `belajar` (tidak ada angka), `12345678` (tidak ada huruf).
6. Klik kolom **Ulangi kata sandi**, ketik sandi yang **sama persis** dengan nomor 5.
7. Klik **kotak centang** di depan tulisan "Saya mengerti Lilin hanya untuk belajar dan bukan saran investasi, serta menyetujui syarat dan disclaimer."
   - Kotak ini **wajib dicentang**. Kalau tidak, akun tidak akan dibuat.
   - Tulisan **syarat dan disclaimer** bisa diklik untuk membaca isinya di tab baru.
8. Klik tombol **Buat akun**.

Langkah ini berhasil kalau Anda langsung masuk ke halaman **Analisis baru**, dan di atasnya muncul pesan hijau **"Akun dibuat. Selamat datang di Lilin!"**

**Pesan merah yang mungkin muncul:**

| Pesan | Artinya | Yang harus dilakukan |
|---|---|---|
| Email sudah dipakai. | Email itu sudah terdaftar | Pakai email lain, atau masuk lewat halaman Masuk |
| Konfirmasi kata sandi tidak cocok | Isi kolom Kata sandi dan Ulangi kata sandi berbeda | Ketik ulang keduanya dengan teliti |
| kata sandi harus memuat sedikitnya satu huruf. / satu angka. | Sandi kurang huruf atau kurang angka | Tambahkan huruf dan angka |
| Centang dulu persetujuan syarat dan disclaimer. | Kotak centang belum dicentang | Centang kotaknya |

## G3. Masuk (login)

**Alamat:** `http://127.0.0.1:8002/masuk`

1. Di halaman depan, klik tautan **Masuk** di pojok kanan atas.
2. Muncul halaman **"Masuk ke Lilin"**. Halaman ini dipakai oleh member, mentor, maupun admin.
3. Klik kolom **Email**, ketik email Anda.
4. Klik kolom **Kata sandi**, ketik sandi Anda.
5. (Boleh dilewati) Centang **"Ingat saya di perangkat ini"** kalau tidak ingin login ulang setiap kali browser ditutup. Jangan centang ini di komputer umum atau komputer lab.
6. Klik tombol **Masuk**.

Kalau berhasil, Anda dibawa ke halaman awal sesuai peran Anda:

| Peran | Halaman yang terbuka |
|---|---|
| Member (biasa atau premium) | **Analisis baru** |
| Mentor | **Antrean review** |
| Admin | **Pengelolaan** |

**Kalau ada pesan merah:**

| Pesan | Artinya | Yang harus dilakukan |
|---|---|---|
| Email atau kata sandi salah. | Email tidak terdaftar atau sandi keliru | Periksa huruf besar kecil dan ketik ulang |
| Akun Anda sedang dinonaktifkan admin. | Admin menonaktifkan akun Anda | Hubungi admin |
| Halaman **"Terlalu banyak percobaan"** (kode 429) | Anda salah memasukkan sandi lebih dari 5 kali dalam 1 menit | Tunggu 1 menit, lalu coba lagi |

## G4. Lupa kata sandi

Lilin **tidak** mengirim email untuk reset sandi. Penggantian sandi dilakukan lewat admin.

1. Di halaman Masuk, klik tautan **Lupa kata sandi?** (di atas kolom Kata sandi). Anda dibawa ke halaman **Bantuan**.
2. Hubungi admin Lilin. Kalau email kontak sudah diatur, alamatnya tertulis di bagian **"Masih butuh bantuan?"** di halaman Bantuan.
3. Admin akan membuatkan **sandi sementara** untuk Anda (cara admin melakukannya ada di [J8](#j8-membuatkan-sandi-sementara-untuk-pengguna-yang-lupa-sandi)).
4. Masuk memakai email Anda dan sandi sementara itu.
5. Anda otomatis dibawa ke halaman **Profil dan sandi** dengan pesan hijau **"Anda masuk dengan sandi sementara dari admin. Ganti kata sandi sekarang untuk melanjutkan."**
6. Ganti sandi Anda (caranya di [H12](#h12-mengubah-nama-email-dan-kata-sandi)). Sebelum sandi diganti, Anda **tidak bisa** membuka halaman lain.

## G5. Halaman Bantuan dan Syarat

| Halaman | Alamat | Isinya |
|---|---|---|
| **Bantuan** | `/bantuan` | Jawaban untuk pertanyaan yang sering muncul: kuota habis, analisis gagal, cara menjadi premium, premium belum aktif, lama review mentor, lupa sandi, akun dinonaktifkan, cara menghapus data, dan apakah Lilin memberi saran saham. Klik pertanyaannya untuk membuka jawaban |
| **Syarat dan disclaimer** | `/syarat` | Penjelasan bahwa Lilin adalah alat belajar, AI dan mentor bisa keliru, bagaimana gambar dan data disimpan, aturan paket dan pembayaran |

Kedua halaman ini bisa dibuka sebelum maupun sesudah login. Setelah login, keduanya ada di sidebar bagian **Akun**.

---

# Bagian H. Panduan member

Untuk mencoba bagian ini, masuk dengan akun member, misalnya:

- `nadia@contoh.id` untuk mencoba sebagai **member biasa**
- `fajar@contoh.id` untuk mencoba sebagai **member premium**

Sandinya `rahasia123`.

## H1. Mengenal tampilan setelah masuk

Setelah masuk, layar terbagi dua: **sidebar** di kiri dan **isi halaman** di kanan. (Kalau layar sempit seperti HP, sidebar pindah ke atas.)

Isi sidebar member dari atas ke bawah:

1. **Logo Lilin.**
2. **Belajar**, berisi empat menu:
   - **Analisis baru**: mengunggah chart untuk dibaca AI.
   - **Riwayat dan review**: daftar semua analisis yang pernah dibuat.
   - **Tantangan mingguan**: tebak arah chart yang dipotong.
   - **Paket saya**: melihat status paket dan mengajukan premium.
3. **Kotak kuota.** Contoh: "Kuota hari ini: **2** dari 3 tersisa" lengkap dengan bar.
   - Member biasa melihat "Kuota **hari ini**" dan tautan **Naikkan ke premium**.
   - Member premium melihat "Kuota **bulan ini**".
4. **Akun**, berisi **Profil dan sandi**, **Syarat dan disclaimer**, dan **Bantuan**.
5. **Paling bawah:** lingkaran berisi huruf depan nama Anda, nama Anda, label akun (**Member biasa** atau **Premium**), dan tombol **Keluar**.

Menu yang sedang dibuka akan tampak berbeda (tersorot) supaya Anda tahu sedang berada di halaman mana.

## H2. Membuat analisis baru (langkah demi langkah)

### Persiapan: siapkan gambar chart

1. Buka aplikasi sekuritas atau situs chart saham.
2. Buka chart saham yang ingin dipelajari, misalnya chart harian BBRI.
3. Ambil screenshot. Di Windows, tekan **Windows + Shift + S**, lalu tarik kotak di sekitar chart. Gambarnya tersalin. Buka aplikasi **Paint**, tekan **Ctrl + V**, lalu simpan dengan **Ctrl + S** sebagai file `.png`.
4. Pastikan:
   - **Angka harga di sumbu kanan terlihat jelas.** AI membaca harga dari angka-angka ini.
   - Formatnya **PNG, JPG, atau WEBP**.
   - Ukurannya **paling besar 5 MB**.
   - Tidak ada saldo, nama akun, atau nomor rekening yang ikut terfoto. Potong dulu bagian itu.

### Membuka halaman Analisis baru

Klik menu **Analisis baru** di sidebar. Muncul halaman berjudul **"Analisis baru"**. Formnya terdiri dari tiga bagian bernomor **1**, **2**, dan **3**. Di sebelah kanan ada kotak **Analisis terakhir**.

### Bagian 1: Unggah screenshot chart

1. Cari kotak besar bertuliskan **"Tarik gambar ke sini atau klik untuk memilih"**.
2. Pilih salah satu cara:
   - **Cara klik:** klik kotak itu, cari file gambar di jendela yang muncul, klik filenya, lalu klik **Open**.
   - **Cara seret:** buka File Explorer, tarik file gambar, lalu lepaskan di atas kotak tersebut.
3. Gambar langsung muncul di dalam kotak sebagai pratinjau. Di bawahnya tertulis nama file dan "klik untuk mengganti".
4. Kalau salah pilih gambar, klik gambarnya untuk memilih file lain.
5. Klik kolom **Kode saham** (boleh dikosongkan), ketik kode saham.
   - **Hanya huruf**, tanpa angka atau spasi.
   - **Maksimal 4 huruf**. Contoh: `BBRI`, `TLKM`, `ASII`.
   - Huruf kecil otomatis diubah jadi huruf besar.
   - Sebaiknya **diisi**, karena kode saham dipakai untuk melihat perkembangan satu saham dari waktu ke waktu (lihat [H7](#h7-melihat-perkembangan-satu-saham)).
6. Klik menu tarik turun **Rentang waktu chart**, pilih sesuai chart Anda:
   - **Per jam**: setiap batang (candle) mewakili 1 jam.
   - **Harian** (pilihan bawaan): setiap candle mewakili 1 hari.
   - **Mingguan**: setiap candle mewakili 1 minggu.

### Bagian 2: Tebak dulu sebelum melihat jawaban AI

Bagian ini adalah inti belajarnya. Lihat chart Anda baik-baik, lalu tulis bacaan Anda sendiri **sebelum** AI menjawab.

1. Di **Arah tren menurut Anda**, klik salah satu pilihan:
   - **Tren naik**: harga cenderung bergerak ke atas.
   - **Tren datar**: harga bergerak menyamping.
   - **Tren turun**: harga cenderung bergerak ke bawah.

   Bagian ini **wajib** dipilih.

2. Klik kolom **Support** (boleh dikosongkan), ketik harga yang menurut Anda menjadi "lantai", yaitu harga yang beberapa kali ditahan dan tidak tembus ke bawah. Contoh: `4790`.
3. Klik kolom **Resistance** (boleh dikosongkan), ketik harga yang menurut Anda menjadi "atap", yaitu harga yang beberapa kali ditahan dan tidak tembus ke atas. Contoh: `5200`.

Cara menulis angka yang diterima: `4790`, `4.790`, atau `4790,5`. Kalau yang diketik bukan angka, muncul tulisan merah **"Tulis angka harga saja, misalnya 4790."**

### Bagian 3: Kirim ke AI

1. Lihat tulisan kecil di sebelah tombol, misalnya **"Memakai 1 dari 2 kuota tersisa hari ini."** Artinya analisis ini akan memakai 1 kuota.
2. Klik tombol **Jelaskan chart ini**.
3. Tombol berubah menjadi **Sedang dibaca…** dan tidak bisa diklik lagi. Muncul tulisan **"AI sedang membaca chart…"** beserta bar berjalan.
4. **Tunggu.** Biasanya 5 sampai 20 detik, kadang sampai 1 menit. **Jangan tutup atau muat ulang halaman.**
5. Setelah selesai, Anda otomatis dibawa ke **halaman hasil** (penjelasannya di [H3](#h3-membaca-halaman-hasil-analisis)).

Beberapa pesan merah yang bisa muncul:

| Pesan | Artinya | Yang harus dilakukan |
|---|---|---|
| Tebak dulu tren chart ini sebelum melihat jawaban AI. | Arah tren belum dipilih | Pilih Tren naik, Tren datar, atau Tren turun |
| Screenshot chart wajib diisi. | Belum memilih gambar | Pilih gambar di Bagian 1 |
| Screenshot chart harus berupa file bertipe: png, jpg, jpeg, webp. | Format gambar tidak diterima | Simpan ulang gambar sebagai PNG atau JPG |
| Screenshot chart paling besar 5120 kilobyte. | File lebih dari 5 MB | Perkecil gambar, misalnya dengan memotong bagian yang tidak perlu |
| Screenshot chart gagal diunggah. Periksa ukuran file. | Batas unggah PHP di Laragon masih terlalu kecil | Ikuti Langkah 3B di Bagian B |
| Kode saham hanya boleh berisi huruf | Ada angka atau simbol di kode saham | Hapus angka atau simbolnya |
| Kuota hari ini habis. Kuota kembali penuh besok, atau upgrade ke premium. | Member biasa sudah memakai 3 analisis hari ini | Tunggu besok, atau ajukan premium |
| Kuota 100 analisis bulan ini habis... | Member premium sudah memakai 100 analisis bulan ini | Tunggu tanggal 1 bulan depan |

Kalau kuota sudah habis **sebelum** Anda mengisi form, tombol **Jelaskan chart ini** langsung terkunci (abu-abu) dan pesan kuota habis tampil di atas tombol.

### Kotak "Analisis terakhir" di sebelah kanan

- Berisi **5 analisis terbaru** Anda.
- Setiap baris menampilkan judul (kode saham dan rentang), hasil tren (atau tulisan **Gagal**), sudah berapa lama, dan status review.
- Klik salah satu baris untuk membuka hasilnya.
- Klik **Lihat semua** untuk membuka halaman Riwayat dan review.
- Kalau belum pernah membuat analisis, tertulis "Belum ada analisis. Hasil pertama Anda akan muncul di sini."

## H3. Membaca halaman hasil analisis

Halaman ini muncul otomatis setelah AI selesai, atau bisa dibuka dari Riwayat.

### Bagian paling atas

- Tautan **"Semua riwayat"** di kiri atas untuk kembali ke daftar riwayat.
- **Judul**, contoh: **"BBRI · harian"**. Kalau kode saham tidak diisi, tertulis **"Tanpa kode · harian"**.
- **Tiga penanda langkah:** **Diunggah**, **Dijelaskan AI**, **Direview mentor**. Langkah yang sudah terjadi akan tampak terisi.
- Di kanan atas ada **label status** (misalnya **Belum direview**) dan, kalau kode saham diisi, tombol **"Lihat perubahan BBRI dari waktu ke waktu"**.

### Kolom kiri

**1. Gambar chart**

Gambar yang Anda unggah, dengan keterangan waktu unggah di bawahnya, misalnya "Diunggah 7 Desember 2026, 20.15".

**2. Tabel "Bacaan Anda vs AI"**

Tabel ini membandingkan tebakan Anda dengan hasil AI. Contoh:

| Yang dibaca | Tebakan Anda | Hasil AI | Hasil |
|---|---|---|---|
| Tren | Naik | Naik | **Sama** |
| Support | 4.770 | 4.790 | **Dekat · selisih 0,4%** |
| Resistance | 5.500 | 5.200 | **Jauh · selisih 5,8%** |

Cara membacanya:

- **Sama / Berbeda**: apakah arah tren tebakan Anda sama dengan AI.
- **Dekat**: selisih harga Anda dengan AI **paling banyak 2%**. Bacaan Anda sudah bagus.
- **Jauh**: selisihnya **lebih dari 2%**. Coba perhatikan lagi chartnya.
- **Tidak diisi**: Anda mengosongkan kolom itu.
- **Tidak terbaca**: AI tidak berhasil membaca angka harga dari gambar.

> Hasil yang berbeda dengan AI **belum tentu salah**. AI juga bisa keliru. Karena itu ada fitur review mentor.

**3. Catatan belajar** (ada label **Pribadi**)

Tempat Anda menulis apa yang dipelajari dari chart ini. Hanya Anda yang bisa membacanya, mentor dan admin tidak.

1. Klik kotak di bawah tulisan **"Apa yang Anda pelajari dari chart ini?"**.
2. Ketik catatan Anda (maksimal 2.000 karakter). Contoh: "Saya salah mengira 4.770 sebagai support, padahal itu hanya ekor candle."
3. Di form yang sama, Anda juga bisa memperbaiki **Kode saham** dan **Rentang waktu chart** kalau tadi salah isi.
4. Klik tombol **Simpan catatan**.
5. Akan muncul pesan hijau **"Catatan dan data chart tersimpan."**

### Kolom kanan: Penjelasan AI

Kalau AI berhasil membaca chart, kolom ini menampilkan:

| Bagian | Isinya |
|---|---|
| **Tren** | Naik, Turun, atau Datar |
| **Support (kekuatan)** | Harga support dan seberapa kuat, misalnya `±4.790` |
| **Resistance (kekuatan)** | Harga resistance dan seberapa kuat |
| **Pola** | Pola yang terlihat di chart, atau "tidak ada yang jelas" |
| **Keyakinan** | Seberapa yakin AI dengan bacaannya |
| **Channel** | Muncul kalau AI melihat harga bergerak di dalam saluran naik atau turun |
| **Penjelasan** | Paragraf penjelasan dari AI |
| **Jika naik / Jika turun** | Apa yang perlu diperhatikan kalau harga bergerak naik atau turun |
| **Yang tidak bisa dibaca dari gambar ini** | Hal yang tidak bisa dipastikan AI dari gambar |

Di bawahnya ada dua tombol:

- **Minta review mentor**: untuk meminta mentor memeriksa hasil AI. Hanya bisa dipakai member premium (lihat [H4](#h4-meminta-review-mentor-khusus-premium)). Member biasa melihat tombol yang sama dengan label kecil **Premium**. Kalau diklik, member biasa dibawa ke halaman Paket saya.
- **Unggah chart lain**: kembali ke halaman Analisis baru.

### Kolom kanan: tampilan lain yang mungkin muncul

| Yang tampil | Artinya | Yang harus dilakukan |
|---|---|---|
| **AI sedang membaca chart** dan bar berjalan | AI belum selesai | Tunggu saja. Halaman memuat ulang sendiri setiap 3 detik |
| **"Proses ini terlalu lama dan sepertinya terhenti."** | Sudah lebih dari 3 menit belum selesai | Klik tombol **Coba baca ulang** |
| **AI belum berhasil membaca chart** dan sebuah pesan | Analisis gagal. Pesannya menjelaskan penyebabnya | Klik tombol **Coba baca ulang**. Analisis yang gagal **tidak memakai kuota** |
| **Gambar ini sepertinya bukan chart harga** | AI menilai gambar yang diunggah bukan chart | Klik **Unggah chart lain**, lalu pakai screenshot chart candlestick yang memperlihatkan angka harga |

### Bagian paling bawah: Hapus analisis

Lihat [H8](#h8-menghapus-analisis).

## H4. Meminta review mentor (khusus premium)

Mentor adalah orang yang paham chart. Mentor akan menilai apakah bacaan AI sudah benar.

### Meminta review

1. Masuk sebagai member **premium** (misalnya `fajar@contoh.id`).
2. Buka halaman hasil analisis yang **sudah selesai** dibaca AI.
3. Di kolom kanan, klik tombol **Minta review mentor**.
4. Kalau berhasil, muncul pesan hijau **"Permintaan review masuk ke antrean [nama mentor]. Admin dapat memindahkannya bila mentor berhalangan."**
   - Lilin otomatis memilih **mentor aktif yang antreannya paling sedikit**.
5. Label status di kanan atas berubah menjadi **Menunggu mentor**.
6. Di kolom kanan muncul kotak **"Menunggu review mentor"** berisi nama mentor dan **sisa waktu**, misalnya "Batas review 15 menit, sisa sekitar 12 menit."

Kalau muncul **"Belum ada mentor aktif. Coba lagi nanti."**: tidak ada akun mentor yang aktif. Minta admin mengaktifkan mentor.

### Kalau mentor terlambat (lebih dari 15 menit)

1. Tulisan di kotak berubah menjadi "Sudah melewati batas 15 menit..."
2. Admin bisa memindahkan review ke mentor lain.
3. Anda juga bisa membatalkannya sendiri:
   1. Klik tombol **Batalkan permintaan review**.
   2. Muncul kotak konfirmasi "Batalkan permintaan review ini? Anda bisa memintanya lagi nanti." Klik **OK**.
   3. Nanti muncul pesan hijau **"Permintaan review dibatalkan. Anda bisa memintanya lagi kapan saja."**
   4. Tombol **Minta review mentor** muncul lagi, jadi Anda bisa meminta ulang.

Tombol **Batalkan permintaan review** **hanya muncul setelah lewat 15 menit** dan selama mentor belum mengirim penilaiannya.

### Setelah mentor mengirim review

1. Buka lagi halaman hasil analisis tersebut (dari menu **Riwayat dan review**, klik **Buka**).
2. Label status di kanan atas berubah menjadi **Menunggu tanggapan Anda**.
3. Di kolom kanan muncul kotak **Review mentor** berisi:
   - **Penilaian mentor**:
     - **Benar**: bacaan AI sudah tepat.
     - **Perlu koreksi**: sebagian benar, ada yang perlu diperbaiki.
     - **Salah baca**: AI keliru membaca chart.
   - Nama mentor dan waktu review dikirim.
   - **Catatan mentor.** Kalau mentor memilih Benar tanpa catatan, tertulis "Bacaan AI sudah tepat, tidak ada koreksi."
4. Baca catatan mentor dengan teliti, lalu bandingkan dengan chart Anda.
5. Klik tombol **Setuju, tandai selesai**.
6. Muncul pesan hijau **"Analisis ini sekarang final."** Label status berubah menjadi **Final**, dan di kotak review tertulis "Analisis ini sudah final."

Setiap analisis hanya bisa direview **satu kali**.

## H5. Melihat riwayat analisis

1. Klik menu **Riwayat dan review** di sidebar.
2. Muncul halaman **"Riwayat dan review"**.
   - **Member biasa** hanya melihat analisis **7 hari terakhir**. Tulisan di bawah judul mengingatkan hal ini.
   - **Member premium** melihat **semua** analisis.
3. Di kanan atas ada tombol **Analisis baru** untuk langsung membuat analisis.
4. Kalau ada analisis yang punya kode saham, muncul bagian **"Lihat perubahan per saham"** berisi tombol-tombol seperti **"ABCD · 5 analisis"** (lihat [H7](#h7-melihat-perkembangan-satu-saham)).
5. Di bawahnya ada tabel dengan kolom:

| Kolom | Isinya |
|---|---|
| **Chart** | Kode saham dan rentang waktu |
| **Tren** | Hasil tren dari AI, atau **Gagal**, atau tanda strip (garis pendek) kalau belum ada |
| **Support** | Harga support dari AI |
| **Resistance** | Harga resistance dari AI |
| **Review** | Status review (Belum direview, Menunggu mentor, Menunggu tanggapan Anda, atau Final) |
| **Waktu** | Tanggal dan jam analisis dibuat |
| (tanpa judul) | Tautan **Buka** untuk membuka halaman hasil |

6. Setiap halaman berisi **10 analisis**. Kalau lebih, gunakan tombol nomor halaman di bawah tabel.

## H6. Mengikuti tantangan mingguan

1. Klik menu **Tantangan mingguan** di sidebar.

### Kalau sedang ada tantangan

2. Di bagian atas tertulis waktu tutup, misalnya **"Ditutup Jumat, 11 Desember pukul 16.00"**, judul tantangan, dan penjelasan singkat.
3. Di bawahnya tertulis siapa mentor pembuatnya dan berapa member yang sudah menjawab.
4. Perhatikan **gambar chart yang sengaja dipotong**. Tebak ke mana harga bergerak setelah bagian yang dipotong.
5. Di **"Pilih tebakan Anda"**, klik salah satu: **Naik**, **Datar**, atau **Turun**.
6. (Boleh dikosongkan) Klik kolom **Alasan singkat**, tulis alasan Anda (maksimal 200 karakter). Contoh: `higher low sejak candle ke-8`.
7. Klik tombol **Kirim tebakan**.
8. Akan muncul pesan hijau **"Tebakan tersimpan. Lanjutan chart dibuka [hari, tanggal, jam]."** Form hilang dan berganti tulisan **"Tebakan Anda: Naik..."**

Perlu diingat, setiap tantangan **hanya bisa dijawab sekali** dan jawabannya **tidak bisa diubah**. Pikirkan baik-baik sebelum klik Kirim tebakan.

### Kalau belum ada tantangan

Tertulis **"Belum ada tantangan yang sedang berjalan. Mentor sedang menyiapkan yang berikutnya."**

### Melihat hasil tantangan yang sudah ditutup

1. Gulir ke bagian **"Tantangan yang sudah dibuka"**. Bagian ini berisi 3 tantangan terakhir yang sudah ditutup.
2. Setiap baris menampilkan judul, **jawaban yang benar**, dan kalau Anda ikut menjawab, jawaban Anda beserta poinnya.
3. Klik judulnya untuk membuka detail:
   - **Gambar lanjutan chart** (bagian yang tadinya disembunyikan).
   - **Pembahasan dari mentor**, kalau ada.

### Papan poin bulan ini

Ada di sisi kanan halaman.

- Menampilkan **5 member dengan poin tertinggi** bulan ini.
- Posisi Anda **selalu ditampilkan** dengan tanda **(Anda)**, walaupun tidak masuk 5 besar.
- Setiap tebakan yang benar mendapat **10 poin**, tebakan salah mendapat 0 poin.
- Poin dihitung otomatis begitu tantangan ditutup.

## H7. Melihat perkembangan satu saham

Fitur ini menunjukkan bagaimana support, resistance, dan tren satu saham berubah dari analisis ke analisis.

1. Klik menu **Riwayat dan review**.
2. Di bagian **"Lihat perubahan per saham"**, klik tombol kode sahamnya, misalnya **"ABCD · 5 analisis"**.
   - Cara lain: di halaman hasil analisis, klik tombol **"Lihat perubahan [KODE] dari waktu ke waktu"** di kanan atas.
3. Muncul halaman **"[KODE] dari waktu ke waktu"**.
4. Kalau saham itu punya analisis dengan rentang berbeda (misalnya ada yang Harian dan ada yang Mingguan), muncul tombol pilihan rentang di atas, misalnya **"Harian · 4"** dan **"Mingguan · 1"**. Klik salah satu. Bandingkan hanya dalam rentang yang sama supaya adil.
5. Baca **ringkasan**:

| Kotak | Contoh isi | Artinya |
|---|---|---|
| **Analisis (harian)** | `5` | Jumlah analisis yang dibandingkan |
| **Support** | `4.620 → 4.790`, `+3,7%` | Support pertama, support terbaru, dan persen perubahannya |
| **Resistance** | `5.050 → 5.200`, `+3,0%` | Resistance pertama, resistance terbaru, dan persen perubahannya |
| **Tren** | `Datar → Naik`, `berubah 1 kali` | Tren pertama, tren terbaru, dan berapa kali tren berganti |

6. Kalau ada **minimal 2 analisis**, muncul **grafik garis**:
   - Garis **hijau** = support.
   - Garis **merah putus-putus** = resistance.
   - Tanggal pertama di kiri bawah, tanggal terakhir di kanan bawah.
7. Kalau baru ada 1 analisis, tertulis "Baru ada satu analisis [KODE] pada rentang ini..."
8. Di bawah ada tabel **"Semua analisis [KODE]"**. Klik **Buka** untuk membuka salah satunya.

Yang masuk halaman ini hanya analisis yang **berhasil** dibaca AI dan **punya kode saham**. Member biasa hanya melihat 7 hari terakhir.

## H8. Menghapus analisis

1. Buka halaman hasil analisis yang ingin dihapus.
2. Gulir ke **paling bawah** halaman.
3. Klik tombol **Hapus analisis**.
4. Muncul kotak konfirmasi **"Hapus analisis dan screenshot ini? Tindakan ini tidak bisa dibatalkan."** Klik **OK**.
5. Anda dibawa ke halaman Riwayat dengan pesan hijau **"Analisis dan screenshot-nya sudah dihapus."**

Yang perlu diketahui:

- Analisis yang **masih diproses AI** atau **sedang menunggu mentor** **tidak bisa** dihapus. Tombolnya tidak muncul, dan tertulis "Analisis ini sedang diproses atau diperiksa mentor, jadi belum bisa dihapus."
- **Kuota yang sudah terpakai tidak kembali** walaupun analisisnya dihapus. Aturan ini dibuat supaya kuota tidak bisa diakali dengan membuat lalu menghapus analisis berkali-kali.

## H9. Memakai kode voucher diskon

Voucher adalah kode 8 angka dari admin yang membuat harga premium lebih murah.

1. Klik menu **Paket saya** di sidebar.
2. Di bagian atas halaman, cari kolom **Kode voucher**.
3. Klik kolom itu, ketik kode voucher (8 angka). Contoh: `48213907`.
4. Klik tombol **Terapkan kode**.
5. Kalau berhasil, muncul pesan hijau **"Voucher diterapkan. Periksa total sebelum transfer."**
   - Harga di **Durasi langganan** langsung berubah menjadi harga setelah diskon.
   - Di bawahnya muncul keterangan, contoh: "Voucher 48213907 memberi diskon 20%. Harga awal Rp 333.000 / Rp 999.000; potongan Rp 66.600 / Rp 199.800."
6. Kalau muncul pesan merah **"Kode tidak valid, belum berlaku, sudah berakhir, atau nonaktif."**, periksa lagi kodenya atau tanyakan ke admin.

**Menghapus voucher yang sudah diterapkan:** hapus isi kolom **Kode voucher** sampai kosong, lalu klik **Terapkan kode**. Muncul pesan **"Voucher dihapus."**

Kolom voucher hanya bisa dicoba **10 kali per menit**.

## H10. Mengajukan premium

### Mode uji coba (pengaturan bawaan)

Kalau di atas halaman tertulis **"Mode uji coba. Tidak ada uang yang dipindahkan..."**, artinya pembayaran hanya pura-pura. Anda tidak perlu transfer uang sungguhan. Gunakan nomor rekening contoh dan gambar apa saja sebagai bukti.

### Langkah mengajukan

1. Klik menu **Paket saya** di sidebar.
2. (Kalau punya voucher) Terapkan dulu vouchernya seperti di [H9](#h9-memakai-kode-voucher-diskon).
3. Lihat urutan langkah di bagian atas form: **1. Pilih durasi**, **2. Isi data pengirim** (atau **Transfer**), **3. Unggah bukti**, **4. Admin memeriksa**.
4. Di **Durasi langganan**, klik salah satu:
   - **1 bulan**, Rp 333.000
   - **3 bulan**, Rp 999.000

   (Harga ini sudah terpotong otomatis kalau voucher diterapkan.)
5. **Kalau bukan mode uji coba:** muncul kotak **Transfer ke** berisi bank, nomor rekening, dan nama penerima. Transfer sesuai nominal yang Anda pilih lewat aplikasi bank Anda, lalu screenshot bukti transfernya.
6. Di bagian **Rekening Anda (asal transfer)**:
   1. Klik menu tarik turun **Bank**, pilih bank Anda.
   2. Klik kolom **Nomor rekening**, ketik nomor rekening **hanya angka**, tanpa spasi atau titik. Jumlah digitnya harus sesuai bank yang dipilih (lihat tabel di bawah).
   3. Kolom **Nama pemilik rekening** sudah terisi nama akun Anda. Ubah kalau nama di rekening berbeda.
7. Di **Bukti transfer** (atau **Bukti pembayaran** pada mode uji coba), klik **Choose File** / **Pilih File**, lalu pilih foto bukti.
   - Format **JPG atau PNG**.
   - Ukuran **paling besar 2 MB**.
8. Klik tombol **Kirim bukti pembayaran** (atau **Kirim pengajuan** pada mode uji coba).
9. Nanti muncul pesan hijau **"Bukti terkirim. Admin akan memeriksa dan mengaktifkan premium Anda."**

**Jumlah digit nomor rekening yang diterima:**

| Bank | Jumlah digit | Contoh nomor uji coba |
|---|---|---|
| BCA | 10 | `1234567890` |
| Bank Mandiri | 10 sampai 13 | `1234567890123` |
| BNI | 9 sampai 10 | `123456789` |
| BRI | 10 sampai 15 | `123456789012345` |
| BSI (Bank Syariah Indonesia) | 10 | `1234567890` |
| CIMB Niaga | 12 sampai 13 | `123456789012` |
| Permata Bank | 10 | `1234567890` |
| Bank Danamon | 9 sampai 10 | `123456789` |
| BTN | 16 | `1234567890123456` |
| Bank Jago | 12 | `123456789012` |
| SeaBank | 12 | `123456789012` |
| Jenius (BTPN) | 12 | `123456789012` |

**Pesan merah yang mungkin muncul:**

| Pesan | Yang harus dilakukan |
|---|---|
| Pilih bank asal transfer Anda. | Pilih bank di menu tarik turun |
| Nomor rekening BCA terdiri dari 10 digit (hanya angka). | Sesuaikan jumlah angka dengan tabel di atas |
| Isi nama pemilik rekening sesuai buku tabungan atau aplikasi bank. | Isi kolom Nama pemilik rekening |
| Unggah foto bukti transfer dulu. | Pilih file bukti |
| Kode voucher sudah tidak berlaku atau tidak valid. | Voucher kedaluwarsa atau dinonaktifkan. Hapus voucher (lihat H9) lalu kirim lagi |
| Masih ada pembayaran yang menunggu diperiksa admin. | Anda sudah punya pengajuan yang belum diperiksa. Tunggu admin, atau perbaiki pengajuan yang ada |
| Premium Anda masih aktif. Pengajuan baru dibuka setelah masa premium berakhir. | Tunggu sampai masa premium habis |

### Sambil menunggu admin

Setelah mengirim, halaman Paket saya berubah:

- Kotak **Status paket** di kanan menampilkan "Pembayaran [1 atau 3] bulan yang Anda kirim [berapa lama] yang lalu sedang menunggu pemeriksaan admin."
- Form berubah judul menjadi **"Perbaiki pengajuan pembayaran"**.

**Memperbaiki pengajuan** (misalnya salah ketik nomor rekening):

1. Ubah isian yang salah.
2. Kalau ingin mengganti foto bukti, pilih file baru. Kalau tidak memilih file baru, foto lama tetap dipakai.
3. Klik tombol **Simpan perbaikan pengajuan**.
4. Muncul pesan hijau **"Pengajuan pembayaran diperbarui. Admin akan memeriksa data yang terbaru."**

**Membatalkan pengajuan:**

1. Di kotak **Status paket** sebelah kanan, klik tombol **Batalkan pengajuan**.
2. Muncul kotak konfirmasi "Batalkan pengajuan ini? Bukti transfer yang diunggah ikut dihapus." Klik **OK**.
3. Akan muncul pesan hijau **"Pengajuan pembayaran dibatalkan. Silakan kirim ulang bukti yang benar."**

Pengajuan yang **sudah diperiksa** admin tidak bisa diperbaiki atau dibatalkan lagi.

### Setelah admin memeriksa

| Hasil | Yang terlihat |
|---|---|
| **Disetujui** | Kotak Status paket menampilkan **Premium aktif** dan "Berlaku sampai [tanggal]". Sidebar menampilkan label **Premium** dan kuota berubah menjadi kuota bulanan. Masa premium dihitung dari **hari disetujui** ditambah 1 atau 3 bulan |
| **Ditolak** | Di bagian **Riwayat pembayaran** statusnya menjadi **Ditolak**. Form pengajuan muncul lagi dan Anda bisa mengirim pengajuan baru |

Selama premium masih aktif, form pengajuan diganti tulisan **"Premium Anda masih aktif"**, supaya tidak ada pembayaran ganda.

### Riwayat pembayaran

Di sisi kanan bawah halaman Paket saya ada **Riwayat pembayaran** berisi 5 pengajuan terakhir: durasi, tanggal, label **Uji coba** kalau mode simulasi, dan status (**Menunggu**, **Disetujui**, **Ditolak**, atau **Dicabut**).

## H11. Mengecek sisa kuota

Ada dua tempat:

1. **Sidebar**, di kotak kuota: "Kuota hari ini: **2** dari 3 tersisa".
2. **Halaman Analisis baru**, di sebelah tombol **Jelaskan chart ini**: "Memakai 1 dari 2 kuota tersisa hari ini."

Member premium juga bisa melihatnya di kotak **Status paket** di halaman Paket saya.

## H12. Mengubah nama, email, dan kata sandi

1. Klik **Profil dan sandi** di sidebar bagian Akun, atau klik **nama Anda** di pojok kiri bawah.
2. Muncul halaman **"Profil dan sandi"** dengan dua kotak.

### Kotak kiri: Data diri

1. Ubah **Nama panggilan** kalau perlu.
2. Ubah **Email** kalau perlu.
3. Kolom **Kata sandi sekarang**:
   - **Kosongkan** kalau hanya mengganti nama.
   - **Wajib diisi** dengan sandi Anda yang sekarang kalau mengganti email.
4. Klik tombol **Simpan profil**.
5. Kalau berhasil, muncul pesan hijau **"Profil diperbarui."**

Kalau muncul **"Isi kata sandi sekarang untuk mengganti email."** atau **"Kata sandi sekarang salah."**, isi atau perbaiki kolom Kata sandi sekarang.

### Kotak kanan: Ganti kata sandi

1. Klik kolom **Kata sandi sekarang**, ketik sandi lama.
2. Klik kolom **Kata sandi baru**, ketik sandi baru (minimal 8 karakter, berisi huruf dan angka, dan **harus berbeda** dari sandi lama).
3. Klik kolom **Ulangi kata sandi baru**, ketik sandi baru sekali lagi.
4. Klik tombol **Ganti kata sandi**.
5. Nanti muncul pesan hijau **"Kata sandi diganti. Perangkat lain yang memakai "ingat saya" perlu masuk ulang."**

## H13. Keluar

1. Lihat pojok **kiri bawah** sidebar.
2. Klik tombol **Keluar**.
3. Anda dibawa ke halaman depan dengan pesan hijau **"Anda sudah keluar."**

---

# Bagian I. Panduan mentor

Untuk mencoba bagian ini, masuk dengan akun mentor, misalnya `dina@contoh.id` dengan sandi `rahasia123`.

## I1. Mengenal tampilan mentor

Sidebar mentor berjudul **Ruang mentor** dan berisi:

- **Antrean review**: daftar hasil AI yang perlu dinilai. Kalau ada yang menunggu, muncul **angka** di samping menu ini, misalnya **2**.
- **Tantangan buatan saya**: membuat dan mengatur tantangan mingguan.

Bagian **Akun** (Profil dan sandi, Syarat dan disclaimer, Bantuan) dan tombol **Keluar** sama seperti member. Mentor **tidak** punya kotak kuota.

## I2. Menilai review dari member

1. Klik menu **Antrean review** di sidebar.
2. Muncul halaman **"Antrean review"**. Di bagian atas ada dua angka:
   - **Menunggu Anda**: jumlah review yang belum dinilai.
   - **Review selesai bulan ini**: jumlah review yang sudah Anda kirim bulan ini.
3. Di sebelah kiri ada **Daftar antrean**, diurutkan dari yang **paling lama menunggu**. Setiap item menampilkan:
   - Judul chart (kode saham dan rentang).
   - Nama member dan kapan masuk antrean.
   - **"Sisa ... menit"**, atau **"Melewati batas"** kalau sudah lebih dari 15 menit.
4. Klik item yang ingin dinilai. (Kalau tidak memilih, item paling atas otomatis terbuka.)
5. Di sebelah kanan muncul:
   - **Gambar chart** milik member.
   - **Bacaan AI**: tren, support, resistance (beserta kekuatannya), pola, keyakinan, dan penjelasan AI.
6. Periksa gambar chart, lalu bandingkan dengan bacaan AI.
7. Di **Penilaian Anda**, klik salah satu:

| Pilihan | Kapan dipilih |
|---|---|
| **Benar** | Bacaan AI sudah tepat |
| **Perlu koreksi** | Sebagian benar, tapi ada yang perlu diperbaiki, misalnya angka support kurang pas |
| **Salah baca** | AI keliru membaca chart, misalnya tren yang seharusnya turun dibaca naik |

8. Klik kotak **Catatan untuk member**, tulis penjelasan Anda (maksimal 1.000 karakter).
   - **Wajib diisi** kalau memilih **Perlu koreksi** atau **Salah baca**.
   - Boleh dikosongkan kalau memilih **Benar**.
   - Gunakan aturan yang sama dengan AI: lihat puncak dan lembah, support atau resistance minimal disentuh 2 kali, dan dianggap tembus kalau harga **penutupan** sudah melewatinya.
   - Contoh catatan: "Tren naik sudah tepat. Support lebih pas di 4.790 sampai 4.800 karena ada dua lembah di area itu, bukan 4.770 yang hanya ekor candle."
9. Klik tombol **Kirim review**.
10. Muncul pesan hijau **"Review [judul] terkirim. Member sudah bisa melihatnya."** Item tersebut hilang dari daftar antrean.

**Kalau ada pesan merah:**

| Pesan | Artinya |
|---|---|
| Catatan wajib diisi jika memilih Perlu koreksi atau Salah baca. | Isi dulu kotak Catatan untuk member |
| Review ini sudah dikirim atau dipindahkan, jadi tidak diubah. | Admin sudah memindahkan review ini ke mentor lain sebelum Anda mengirim |

Kalau antrean kosong, tertulis **"Tidak ada yang perlu direview"** dan ada tautan untuk membuat tantangan mingguan.

## I3. Membuat tantangan mingguan

### Persiapan: siapkan dua gambar

Satu chart yang sama, disimpan menjadi **dua gambar**:

1. **Chart yang dipotong**: chart sampai titik tertentu saja. Ini yang dilihat member.
2. **Chart lengkap**: chart yang sama, tetapi sudah sampai beberapa candle setelahnya. Ini kunci jawaban, baru ditampilkan setelah tantangan ditutup.

Keduanya berformat **PNG, JPG, atau WEBP**, masing-masing paling besar **5 MB**.

### Langkah membuat

1. Klik menu **Tantangan buatan saya** di sidebar.
2. Di sebelah kiri ada form **"Buat tantangan baru"**.
3. Klik kolom **Judul**, ketik judul tantangan. Contoh: `Ke mana harga 8 candle berikutnya?`
4. Di **Chart yang dipotong**, klik **Choose File** / **Pilih File**, pilih gambar chart yang dipotong.
5. Di **Chart lengkap (kunci jawaban)**, klik **Choose File** / **Pilih File**, pilih gambar chart lengkap.
6. Di **Jawaban yang benar**, klik salah satu: **Naik**, **Datar**, atau **Turun**.
7. (Boleh dikosongkan) Klik kotak **Pembahasan**, tulis penjelasan kenapa jawabannya begitu. Pembahasan ini baru tampil ke member setelah tantangan ditutup.
8. Di **Ditutup pada**, atur tanggal dan jam tantangan ditutup.
   - Isi bawaannya adalah **hari Jumat berikutnya pukul 16.00**.
   - Klik kolomnya untuk memilih tanggal dan jam lain.
   - Waktunya **harus setelah saat ini**.
9. Klik tombol **Ajukan ke admin**.
10. Akan muncul pesan hijau **"Tantangan diajukan. Tantangan tayang setelah disetujui admin."**
11. Tantangan muncul di **Daftar tantangan** sebelah kanan dengan status **Diajukan**.

Kalau muncul **"Waktu tutup harus setelah sekarang."**, ubah kolom Ditutup pada ke waktu yang belum lewat.

### Membaca Daftar tantangan

Setiap tantangan di daftar sebelah kanan menampilkan:

- Judul dan **status** (Diajukan, Ditolak, Disetujui, atau Dibuka).
- Waktu tutup, jumlah member yang sudah menjawab, dan kunci jawaban.
- Tombol yang tersedia, tergantung statusnya:

| Status | Tombol | Keterangan |
|---|---|---|
| **Diajukan** | **Edit** dan **Hapus** | Masih menunggu admin, jadi masih boleh diubah semuanya |
| **Ditolak** | **Perbaiki** dan **Hapus** | Ditolak admin. Setelah diperbaiki, otomatis diajukan ulang |
| **Disetujui** | Tidak ada | Sudah tayang ke member |
| **Dibuka** | Tidak ada | Sudah ditutup dan kunci jawaban sudah ditampilkan |

Tantangan yang sudah tayang **tidak bisa diubah** supaya adil untuk member yang sudah menjawab. Tertulis "Sudah tayang, tidak bisa diubah supaya jawaban member tetap adil."

## I4. Mengedit atau memperbaiki tantangan

1. Di **Daftar tantangan**, klik tombol **Edit** (untuk yang Diajukan) atau **Perbaiki** (untuk yang Ditolak).
2. Muncul halaman **"Edit tantangan"** atau **"Perbaiki tantangan"**.
3. Ubah isian yang perlu. Gambar yang sekarang terpasang ditampilkan.
   - Untuk mengganti gambar, pilih file baru di **Ganti gambar**.
   - Kalau tidak memilih file baru, gambar lama tetap dipakai.
4. Klik tombol **Simpan perubahan** (atau **Simpan dan ajukan ulang** untuk tantangan yang ditolak).
5. Kalau berhasil, muncul pesan hijau **"Perubahan tantangan tersimpan."** atau **"Tantangan diperbaiki dan diajukan ulang ke admin."**

Untuk batal mengedit, klik tautan **Batal** di sebelah tombol simpan.

## I5. Menghapus tantangan

1. Di **Daftar tantangan**, klik tombol **Hapus** pada tantangan yang ingin dihapus.
2. Muncul kotak konfirmasi **"Hapus tantangan ini?"**. Klik **OK**.
3. Nanti muncul pesan hijau **"Tantangan dihapus."**

Hanya tantangan berstatus **Diajukan** atau **Ditolak** yang bisa dihapus.

---

# Bagian J. Panduan admin

Untuk mencoba bagian ini, masuk dengan akun admin `rahmat@contoh.id` dengan sandi `rahasia123`.

Semua halaman admin **hanya** bisa dibuka akun admin. Kalau member atau mentor mencoba membuka alamat `http://127.0.0.1:8002/admin`, muncul halaman **"Halaman ini bukan untuk peran Anda"** (kode 403).

## J1. Mengenal tampilan admin

Sidebar admin berjudul **Admin** dan berisi:

- **Pengelolaan**: memeriksa pembayaran, tantangan, dan review. **Angka** di sampingnya adalah jumlah pembayaran dan tantangan yang menunggu tindakan.
- **Akun dan peran**: mengatur akun semua pengguna.
- **Diskon**: membuat voucher diskon.

## J2. Halaman Pengelolaan

1. Klik menu **Pengelolaan** di sidebar.
2. Di bagian atas ada tiga kotak angka:
   - **Pembayaran menunggu**
   - **Tantangan menunggu**
   - **Review menunggu**
3. Klik salah satu kotak untuk langsung melompat ke bagiannya di halaman yang sama.

Halaman ini berisi lima bagian dari atas ke bawah: **Verifikasi pembayaran**, **Disetujui baru-baru ini**, **Persetujuan tantangan**, **Antrean review mentor**, dan **Catatan tindakan admin**.

## J3. Menyetujui atau menolak pembayaran premium

Ada di bagian **Verifikasi pembayaran**. Isinya pengajuan yang menunggu, diurutkan dari yang **paling lama**. Paling banyak 25 sekaligus. Kalau lebih, sisanya muncul setelah yang lama diproses.

Setiap baris tabel berisi:

| Kolom | Isinya |
|---|---|
| **Member** | Nama dan email member |
| **Paket** | Durasi (1 atau 3 bulan), nominal yang harus dibayar, keterangan voucher kalau ada (contoh: "Voucher 48213907 · hemat Rp 66.600"), dan label **Uji coba** kalau mode simulasi |
| **Rekening pengirim** | Bank, nomor rekening, dan nama pemilik rekening |
| **Dikirim** | Tanggal dan jam pengajuan dikirim |
| **Bukti** | Tautan **Lihat foto** |
| **Tindakan** | Tombol **Setujui** dan **Tolak** |

**Langkah memeriksa:**

1. Klik **Lihat foto**. Foto bukti terbuka di tab baru.
2. Cocokkan isi foto dengan data di tabel:
   - Apakah **nominalnya** sama dengan kolom Paket?
   - Apakah **nama dan rekening pengirim** sama?
   - Apakah tanggal transfernya masuk akal?
3. Tutup tab foto, kembali ke tab Lilin.
4. Pilih tindakan:
   - Kalau sesuai, klik **Setujui**.
     - Muncul pesan hijau **"[Nama] sekarang member premium sampai [tanggal]."**
     - Masa premium dihitung **mulai hari ini** ditambah 1 atau 3 bulan.
   - Kalau tidak sesuai, klik **Tolak**.
     - Akan muncul pesan hijau **"Pembayaran [nama] ditolak."**
     - Member bisa mengirim pengajuan baru.

Kalau muncul **"Pembayaran sudah diperiksa atau member masih memiliki premium aktif..."**: pembayaran ini sudah diproses admin lain, atau membernya masih premium sehingga tidak bisa disetujui lagi.

## J4. Mencabut premium

Dipakai kalau pembayaran **salah disetujui** atau **dananya dikembalikan**.

1. Di bawah tabel Verifikasi pembayaran, cari tabel **"Disetujui baru-baru ini"** (10 pembayaran terakhir yang disetujui).
2. Pada baris yang dimaksud, klik tombol **Cabut premium**.
3. Muncul kotak konfirmasi **"Cabut premium [durasi] bulan milik [nama]?"**. Klik **OK**.
4. Akan muncul pesan hijau, misalnya **"Premium Fajar dicabut sebanyak 1 bulan. Akunnya kembali ke paket biasa."**
   - Masa premium member dimundurkan sebanyak durasi paket itu.
   - Kalau hasilnya jatuh hari ini atau sebelumnya, akun langsung kembali menjadi member biasa.
   - Kalau masih tersisa, tertulis "Masa berlakunya sekarang sampai [tanggal]."

Kalau muncul **"Pembayaran ini sudah tidak disetujui atau ada langganan yang lebih baru."**: hanya pembayaran **terbaru** milik member itu yang bisa dicabut.

## J5. Menyetujui atau menolak tantangan dari mentor

Ada di bagian **Persetujuan tantangan**.

1. Setiap tantangan menampilkan judul, nama mentor, kunci jawaban, dan waktu tutup.
2. Di bawahnya ada dua gambar berdampingan:
   - **Yang dilihat member**: chart yang dipotong.
   - **Kunci jawaban**: chart lengkap.
3. Periksa apakah:
   - Kedua gambar memang chart yang sama.
   - Chart yang dipotong **tidak** membocorkan jawabannya.
   - Kunci jawaban (Naik, Datar, atau Turun) sesuai dengan chart lengkap.
   - Waktu tutup masuk akal.
4. Pilih tindakan:
   - Klik **Setujui**. Akan muncul pesan **'Tantangan "[judul]" disetujui dan tayang.'** Tantangan langsung bisa dijawab member.
   - Klik **Tolak**. Akan muncul pesan **'Tantangan "[judul]" ditolak.'** Mentor bisa memperbaiki lalu mengajukan ulang.

> Kalau ada beberapa tantangan yang disetujui bersamaan, member hanya melihat **satu** tantangan aktif, yaitu yang waktu tutupnya **paling cepat**. Tantangan berikutnya muncul setelah yang pertama ditutup.

## J6. Memindahkan review ke mentor lain

Ada di bagian **Antrean review mentor**.

Review dari member otomatis masuk ke mentor yang antreannya paling sedikit. Kalau mentor itu berhalangan atau sudah lewat 15 menit, admin bisa memindahkannya.

1. Setiap baris menampilkan judul chart, nama member, nama mentor yang sedang memegang, dan sudah berapa lama.
2. Klik tombol **Pindahkan ke mentor lain** pada baris yang dimaksud.
3. Kalau berhasil, muncul pesan hijau **"Review dipindahkan ke [nama mentor baru]. Member dapat melihat mentor yang baru di halaman hasil."**
   - Mentor baru dipilih otomatis (mentor aktif lain dengan antrean paling sedikit).
   - Hitungan 15 menit dimulai lagi dari awal.

Kalau muncul **"Tidak ada mentor aktif lain yang bisa menerima review ini..."**: aktifkan atau tambah akun mentor dulu di menu **Akun dan peran**.

Di bawah bagian ini ada tautan **Kelola akun mentor** yang langsung membuka daftar akun mentor.

## J7. Mengatur akun dan peran

1. Klik menu **Akun dan peran** di sidebar.
2. Di atas tabel ada tombol saring: **Semua**, **Member**, **Mentor**, **Admin**. Klik salah satu untuk menampilkan peran itu saja.
3. Tabel berisi:

| Kolom | Isinya |
|---|---|
| **Nama** | Nama pengguna |
| **Email** | Email pengguna |
| **Paket** | Untuk member: **Biasa** atau **"Premium s.d. [tanggal]"**. Untuk mentor dan admin: tanda strip (garis pendek) |
| **Peran dan status** | Dua menu tarik turun (peran dan status) dan tombol **Simpan** |
| (tanpa judul) | Tombol **Setel sandi sementara** |

4. Setiap halaman berisi 20 akun. Kalau lebih, pakai tombol nomor halaman di bawah tabel.

### Mengubah peran (misalnya menjadikan member sebagai mentor)

1. Cari baris akun yang dimaksud.
2. Klik menu tarik turun **peran** (isinya Member, Mentor, atau Admin), pilih peran baru.
3. Klik tombol **Simpan** di baris yang **sama**.
4. Nanti muncul pesan hijau **"Akun [nama] diperbarui."**
5. Saat pengguna itu membuka halaman berikutnya, menu di sidebarnya ikut berubah sesuai peran barunya.

### Menonaktifkan akun

1. Cari baris akun yang dimaksud.
2. Klik menu tarik turun **status**, pilih **Nonaktif**.
3. Klik tombol **Simpan** di baris yang sama.
4. Muncul pesan hijau **"Akun [nama] diperbarui."**
5. Kalau pengguna itu sedang login, ia otomatis dikeluarkan saat membuka halaman berikutnya, dengan pesan "Akun Anda sedang dinonaktifkan admin." Ia tidak bisa masuk lagi sampai statusnya diubah kembali menjadi **Aktif**.

Untuk mengaktifkan kembali, lakukan langkah yang sama dan pilih **Aktif**.

**Hal yang perlu diketahui:**

- Kalau akun **mentor** diturunkan menjadi member atau dinonaktifkan, review yang sedang ia pegang **otomatis dipindahkan** ke mentor lain. Pesannya bertambah, misalnya "2 review yang ia pegang dipindah ke mentor lain."
- Admin **tidak bisa** menurunkan peran atau menonaktifkan **akunnya sendiri**. Kalau dicoba, muncul pesan merah **"Anda tidak bisa menurunkan atau menonaktifkan akun sendiri."**

## J8. Membuatkan sandi sementara untuk pengguna yang lupa sandi

1. Di halaman **Akun dan peran**, cari baris akun yang lupa sandi.
2. Klik tombol **Setel sandi sementara** di ujung kanan barisnya.
3. Muncul kotak konfirmasi **"Setel sandi sementara untuk [nama]? Sandi lamanya langsung tidak berlaku."**. Klik **OK**.
4. Di atas tabel muncul kotak **"Sandi sementara untuk [nama]"** berisi sandi baru, contoh: `kq8vbz2mx47`.
5. **Langsung catat atau salin sandi itu.** Sandi ini **hanya tampil sekali**. Kalau halamannya dimuat ulang, sandinya tidak bisa dilihat lagi dan Anda harus membuat yang baru.
6. Kirimkan sandi itu ke pemilik akun lewat jalur yang aman, misalnya chat pribadi.
7. Saat pemilik akun masuk dengan sandi itu, ia langsung diminta mengganti sandi di halaman Profil. Semua sesi login lamanya juga sudah diputus.

Tombol ini **tidak muncul** untuk akun admin dan untuk akun Anda sendiri. Admin mengganti sandinya sendiri lewat halaman **Profil dan sandi**. Tombol ini bisa dipakai paling banyak 20 kali per menit.

## J9. Membuat voucher diskon

1. Klik menu **Diskon** di sidebar.
2. Muncul halaman **"Diskon"** dengan form di atas dan tabel **Daftar voucher** di bawah.
3. Klik kolom **Keterangan diskon**, tulis nama atau tujuan voucher. Contoh: `Promo awal semester`.
4. Klik kolom **Persentase diskon**, ketik angka bulat **1 sampai 99**. Contoh: `20` untuk diskon 20%.
5. Klik kolom **Tanggal mulai**, pilih tanggal voucher mulai berlaku.
6. Klik kolom **Tanggal berakhir**, pilih tanggal voucher berhenti berlaku. Tanggal ini tidak boleh lebih awal dari tanggal mulai.
7. Kotak **Aktif** sudah tercentang. Biarkan tercentang kalau voucher ingin langsung bisa dipakai. Kosongkan kalau ingin membuat voucher dulu tapi belum dipakai.
8. Klik tombol **Buat kode voucher**.
9. Akan muncul pesan hijau **"Voucher berhasil dibuat. Kode voucher ada di daftar."**
10. Lihat tabel **Daftar voucher**. Voucher baru ada di baris **paling atas**. Kodenya berupa **8 angka acak**, misalnya `48213907`. Kode ini tidak akan sama dengan kode voucher lain.
11. Bagikan kode itu ke member.

**Kolom di Daftar voucher:**

| Kolom | Isinya |
|---|---|
| **Kode angka** | Kode 8 angka yang diketik member |
| **Keterangan** | Keterangan dari admin |
| **Diskon** | Besar diskon, misalnya `20%` |
| **Masa berlaku** | Tanggal mulai sampai tanggal berakhir |
| **Status** | **Aktif** atau **Nonaktif** |
| **Tindakan** | Tombol **Nonaktifkan** atau **Aktifkan** |

### Menonaktifkan atau mengaktifkan voucher

1. Di baris voucher yang dimaksud, klik tombol **Nonaktifkan** (atau **Aktifkan** kalau sedang nonaktif).
2. Kalau berhasil, muncul pesan hijau **"Status voucher berhasil diperbarui."** dan kolom Status berubah.

**Voucher hanya bisa dipakai member kalau tiga syarat ini terpenuhi semuanya:**

1. Statusnya **Aktif**.
2. Hari ini **sudah sampai** tanggal mulai.
3. Hari ini **belum lewat** tanggal berakhir.

## J10. Melihat catatan tindakan admin

1. Di halaman **Pengelolaan**, gulir ke paling bawah, ke bagian **"Catatan tindakan admin"**.
2. Isinya **20 tindakan terakhir** semua admin, dengan kolom **Tindakan**, **Keterangan**, **Admin**, dan **Waktu**.
3. Tindakan yang tercatat:
   - Setujui pembayaran
   - Tolak pembayaran
   - Cabut premium
   - Setujui tantangan
   - Tolak tantangan
   - Pindahkan review
   - Ubah akun (peran atau status)
   - Setel sandi sementara

Catatan ini berguna untuk melacak siapa melakukan apa dan kapan.

---

# Bagian K. Latihan demo dari awal sampai akhir

Latihan ini mencoba **semua peran** secara berurutan. Cocok untuk persiapan presentasi.

**Persiapan:**

1. Pastikan Lilin sedang berjalan (lihat [Bagian C](#bagian-c-menyalakan-lilin-setiap-hari)).
2. Supaya data bersih, Anda boleh mengulang data contoh dengan `php artisan migrate:fresh --seed`. **Ingat, semua data lama terhapus.**
3. Siapkan **dua jendela browser**:
   - Jendela biasa.
   - Jendela penyamaran (tekan **Ctrl + Shift + N** di Chrome atau Edge).

   Dengan begitu Anda bisa login dua akun berbeda sekaligus tanpa harus keluar masuk.
4. Siapkan satu **screenshot chart saham** dan satu **gambar apa saja** untuk bukti pembayaran (JPG atau PNG, maksimal 2 MB).

## Latihan 1: Admin membuat voucher

1. Di **jendela biasa**, buka `http://127.0.0.1:8002/masuk`.
2. Masuk sebagai admin: email `rahmat@contoh.id`, sandi `rahasia123`.
3. Klik menu **Diskon**.
4. Isi **Keterangan diskon**: `Promo demo`.
5. Isi **Persentase diskon**: `20`.
6. **Tanggal mulai**: pilih tanggal hari ini.
7. **Tanggal berakhir**: pilih tanggal minggu depan.
8. Biarkan **Aktif** tercentang, klik **Buat kode voucher**.
9. Catat kode 8 angka yang muncul di baris paling atas **Daftar voucher**.

## Latihan 2: Member biasa mengajukan premium dengan voucher

1. Di **jendela penyamaran**, buka `http://127.0.0.1:8002/masuk`.
2. Masuk sebagai `nadia@contoh.id`, sandi `rahasia123`.
3. Perhatikan sidebar: tertulis **Member biasa** dan **"Kuota hari ini: 2 dari 3 tersisa"**.
4. Klik menu **Paket saya**.
5. Ketik kode voucher dari Latihan 1 di kolom **Kode voucher**, klik **Terapkan kode**.
6. Harga **1 bulan** berubah dari Rp 333.000 menjadi **Rp 266.400**.
7. Pilih **1 bulan**.
8. **Bank**: pilih **BCA**. **Nomor rekening**: `1234567890`.
9. Pilih file gambar bukti, lalu klik **Kirim pengajuan**.
10. Akan muncul pesan **"Bukti terkirim..."**.

## Latihan 3: Admin menyetujui pembayaran

1. Kembali ke **jendela biasa** (admin). Klik menu **Pengelolaan**.
2. Di **Verifikasi pembayaran**, cari baris **Nadia**. Pastikan di kolom Paket tertulis keterangan voucher dan potongannya.
3. Klik **Lihat foto**, lalu tutup tab fotonya.
4. Klik **Setujui** di baris Nadia.
5. Akan muncul pesan **"Nadia sekarang member premium sampai [tanggal]."**

## Latihan 4: Member premium membuat analisis

1. Kembali ke **jendela penyamaran** (Nadia). Tekan **F5** untuk memuat ulang.
2. Sidebar sekarang menampilkan **Premium** dan **"Kuota bulan ini"**.
3. Klik menu **Analisis baru**.
4. Pilih screenshot chart Anda.
5. **Kode saham**: `BBRI`. **Rentang waktu chart**: **Harian**.
6. Pilih **Tren naik**. Isi **Support** dan **Resistance** sesuai tebakan Anda.
7. Klik **Jelaskan chart ini**, lalu tunggu.
8. Di halaman hasil, perhatikan tabel **Bacaan Anda vs AI** dan **Penjelasan AI**.
9. Tulis sesuatu di **Catatan belajar**, klik **Simpan catatan**.

## Latihan 5: Member meminta review, mentor menilai

1. Masih sebagai Nadia, klik **Minta review mentor**.
2. Lihat pesan hijaunya, lalu **catat nama mentor** yang disebut. Dengan data contoh, biasanya **Yoga**, karena antreannya masih kosong.
3. Di **jendela biasa**, klik **Keluar**, lalu masuk sebagai mentor tersebut (misalnya `yoga@contoh.id`, sandi `rahasia123`).
4. Klik **Antrean review**, lalu klik analisis **BBRI** milik Nadia.
5. Pilih **Perlu koreksi**, tulis catatan, klik **Kirim review**.
6. Kembali ke **jendela penyamaran** (Nadia). Buka menu **Riwayat dan review**, klik **Buka** pada analisis BBRI.
7. Kotak **Review mentor** muncul. Klik **Setuju, tandai selesai**.
8. Status berubah menjadi **Final**.

## Latihan 6: Tantangan mingguan

1. Di **jendela biasa** (mentor), klik **Tantangan buatan saya**.
2. Isi judul, pilih dua gambar (boleh gambar yang sama untuk latihan), pilih jawaban **Naik**.
3. Di **Ditutup pada**, ubah ke **5 menit dari sekarang**.
4. Klik **Ajukan ke admin**.
5. Keluar, lalu masuk sebagai admin `rahmat@contoh.id`. Di **Pengelolaan**, bagian **Persetujuan tantangan**, klik **Setujui** pada tantangan tadi.
6. Di **jendela penyamaran** (Nadia), klik **Tantangan mingguan**. Tantangan Anda tampil karena waktu tutupnya paling cepat. Pilih **Naik**, klik **Kirim tebakan**.
7. Tunggu sampai 5 menit lewat, lalu tekan **F5** di halaman Tantangan mingguan.
8. Tantangan pindah ke **Tantangan yang sudah dibuka**, Nadia mendapat **10 poin**, dan **Papan poin bulan ini** ikut berubah.

## Latihan 7: Mengatur akun

1. Di **jendela biasa** (admin), klik **Akun dan peran**, lalu klik saringan **Member**.
2. Di baris **Bima**, ubah peran menjadi **Mentor**, klik **Simpan**.
3. Masih di baris Bima, klik **Setel sandi sementara**, klik **OK**, lalu salin sandi yang muncul.
4. Di **jendela penyamaran**, klik **Keluar**, lalu masuk sebagai `bima@contoh.id` dengan sandi sementara tadi.
5. Bima langsung dibawa ke halaman **Profil dan sandi** dan diminta mengganti sandi. Sidebarnya juga sudah menampilkan **Ruang mentor** karena perannya sekarang mentor.

---

# Bagian L. Aturan dan batasan

| Aturan | Nilai |
|---|---|
| Kuota member biasa | 3 analisis per hari. Kembali penuh besok |
| Kuota member premium | 100 analisis per bulan. Kembali penuh setiap tanggal 1 |
| Analisis yang dihapus | **Tetap** dihitung dalam kuota |
| Analisis yang gagal | **Tidak** dihitung dalam kuota |
| Coba baca ulang analisis yang gagal | Butuh sisa kuota minimal 1 |
| Gambar chart untuk analisis | PNG, JPG, JPEG, atau WEBP, maksimal 5 MB |
| Gambar tantangan | PNG, JPG, JPEG, atau WEBP, maksimal 5 MB |
| Foto bukti pembayaran | JPG atau PNG, maksimal 2 MB |
| Kode saham | Hanya huruf, maksimal 4 huruf |
| Tebakan dianggap "Dekat" | Selisih dengan harga AI paling banyak 2% |
| Analisis dianggap macet | Masih diproses setelah 3 menit |
| Batas waktu mentor | 15 menit sejak review masuk antrean |
| Review per analisis | Hanya 1 kali |
| Poin tantangan | 10 poin untuk jawaban benar, 0 untuk jawaban salah |
| Jawaban tantangan | Hanya 1 kali per tantangan, tidak bisa diubah |
| Riwayat member biasa | 7 hari terakhir |
| Riwayat member premium | Semua, tanpa batas waktu |
| Harga premium | Rp 333.000 per bulan, Rp 999.000 per 3 bulan |
| Pengajuan pembayaran yang menunggu | Maksimal 1 dalam satu waktu |
| Persentase voucher | 1 sampai 99 persen |
| Kode voucher | 8 angka acak |
| Kata sandi | Minimal 8 karakter, ada huruf dan angka |
| Catatan belajar | Maksimal 2.000 karakter |
| Catatan mentor | Maksimal 1.000 karakter |
| Alasan tebakan tantangan | Maksimal 200 karakter |
| Percobaan masuk | Maksimal 5 kali per menit untuk email yang sama |
| Pendaftaran akun | Maksimal 20 kali per menit dari satu alamat internet |
| Kirim analisis | Maksimal 10 kali per menit |
| Terapkan kode voucher | Maksimal 10 kali per menit |
| Setel sandi sementara | Maksimal 20 kali per menit |

---

# Bagian M. Arti setiap status

### Status analisis

| Status | Artinya |
|---|---|
| Diproses | AI sedang membaca gambar |
| Selesai | AI berhasil membaca gambar |
| Gagal | AI tidak berhasil membaca gambar. Bisa dicoba ulang |

### Status review (terlihat di Riwayat dan di halaman hasil)

| Status | Artinya |
|---|---|
| Belum direview | Belum pernah meminta review |
| Menunggu mentor | Review sudah diminta, mentor belum mengirim penilaian |
| Menunggu tanggapan Anda | Mentor sudah mengirim penilaian, member belum menekan **Setuju, tandai selesai** |
| Final | Member sudah menekan **Setuju, tandai selesai** |

### Status pembayaran

| Status | Artinya |
|---|---|
| Menunggu | Belum diperiksa admin |
| Disetujui | Premium sudah aktif |
| Ditolak | Bukti tidak sesuai. Member boleh mengirim pengajuan baru |
| Dicabut | Premium dari pembayaran ini sudah dicabut admin |

### Status tantangan

| Status | Artinya |
|---|---|
| Diajukan | Menunggu persetujuan admin |
| Ditolak | Ditolak admin. Mentor bisa memperbaiki dan mengajukan ulang |
| Disetujui | Sudah tayang dan bisa dijawab member |
| Dibuka | Sudah ditutup. Jawaban benar, gambar lanjutan, dan pembahasan sudah ditampilkan |

### Status akun

| Status | Artinya |
|---|---|
| Aktif | Bisa masuk dan memakai Lilin |
| Nonaktif | Tidak bisa masuk. Kalau sedang login, otomatis dikeluarkan |

---

# Bagian N. Kalau ada masalah

## N1. Masalah saat instalasi

| Yang muncul | Penyebab | Cara memperbaiki |
|---|---|---|
| `could not find driver` | Ekstensi PostgreSQL di PHP belum aktif | Ulangi [Langkah 3](#langkah-3-menyalakan-ekstensi-postgresql-di-php), lalu tutup dan buka lagi terminal |
| `Connection refused` | PostgreSQL belum menyala | Buka Laragon, klik **Start All**, pastikan PostgreSQL ada |
| `password authentication failed for user "postgres"` | Password database di `.env` salah | Perbaiki `DB_PASSWORD` di `.env`, simpan, ulangi perintah |
| `database "lilin_db" does not exist` | Database belum dibuat | Ulangi [Langkah 10](#langkah-10-membuat-database-lilin_db) |
| Composer menolak karena `php ^8.3` | Versi PHP terlalu lama | Ulangi [Langkah 2](#langkah-2-memilih-php-versi-83) |
| `'psql' is not recognized` | Program psql tidak ditemukan | Pakai Cara B di Langkah 10 (HeidiSQL) |
| `No application encryption key has been specified` | `APP_KEY` di `.env` masih kosong | Jalankan `php artisan key:generate` |
| Muncul `Server running on [http://127.0.0.1:8003]`, bukan 8002 | Port 8002 sedang dipakai, biasanya Lilin sudah menyala di terminal lain | Buka alamat yang tertulis di terminal (misalnya `http://127.0.0.1:8003`), atau tutup terminal lain yang menjalankan Lilin lalu nyalakan ulang |

## N2. Masalah saat memakai Lilin

| Yang muncul | Penyebab | Cara memperbaiki |
|---|---|---|
| Browser menampilkan **"This site can't be reached"** | Lilin belum dinyalakan, atau terminalnya tertutup | Jalankan lagi `php artisan serve --port=8002` |
| Analisis gagal: **"GEMINI_API_KEY belum diisi di file .env."** | Kunci AI kosong | Isi `GEMINI_API_KEY` di `.env` (Langkah 9 dan 11), lalu nyalakan ulang Lilin |
| Analisis gagal: pesan soal **sertifikat SSL** atau **GEMINI_CA_BUNDLE** | Laragon tidak menemukan sertifikat | Isi `GEMINI_CA_BUNDLE=C:\laragon\etc\ssl\cacert.pem` di `.env`, nyalakan ulang Lilin |
| Analisis gagal: **"Layanan AI sedang penuh..."** | Batas pemakaian AI Google sedang penuh | Tunggu beberapa menit, lalu klik **Coba baca ulang** |
| Analisis gagal: **"Layanan AI sedang tidak bisa dihubungi..."** | Internet terputus | Periksa koneksi internet, lalu klik **Coba baca ulang** |
| Gambar chart tampil sebagai ikon gambar rusak | Folder gambar belum disambungkan | Jalankan `php artisan storage:link` |
| **"Screenshot chart gagal diunggah. Periksa ukuran file."** | Batas unggah PHP terlalu kecil | Ikuti [Langkah 3B](#langkah-3b-memperbesar-batas-ukuran-file-unggahan) |
| Halaman **"Sesi sudah habis"** (kode 419) | Halaman dibiarkan terlalu lama sebelum mengirim form | Tekan **F5** untuk memuat ulang, isi lagi formnya, lalu kirim |
| Halaman **"Terlalu banyak percobaan"** (kode 429) | Terlalu banyak mencoba dalam 1 menit | Tunggu 1 menit |
| Halaman **"Halaman ini bukan untuk peran Anda"** (kode 403) | Membuka halaman yang bukan untuk peran akun Anda | Masuk dengan akun yang sesuai. Klik **Kembali ke halaman saya** |
| Halaman **"Halaman tidak ditemukan"** (kode 404) | Alamat salah, atau data sudah dihapus | Periksa alamat di browser, atau kembali lewat menu |
| Halaman **"Terjadi kesalahan di server"** (kode 500) | Ada kesalahan di kode atau pengaturan | Lihat isi file `storage/logs/laravel.log` di VS Code, bagian paling bawah |
| Tombol kirim di **Paket saya** tidak bisa diklik | Mode uji coba mati, tapi rekening tujuan belum diisi | Isi `LILIN_REKENING_BANK`, `LILIN_REKENING_NOMOR`, `LILIN_REKENING_NAMA` di `.env`, atau ubah `LILIN_PEMBAYARAN_SIMULASI=true` |
| Menu **Diskon** error, tabel `diskon` tidak ada | Migration terbaru belum dijalankan | Jalankan `php artisan migrate` |
| Perubahan `.env` tidak berpengaruh | Pengaturan lama masih tersimpan | Jalankan `php artisan config:clear`, lalu nyalakan ulang Lilin |
| **"Belum ada mentor aktif. Coba lagi nanti."** | Semua mentor nonaktif atau belum ada mentor | Admin mengaktifkan atau membuat akun mentor di **Akun dan peran** |
| Tantangan baru yang sudah disetujui tidak muncul di member | Ada tantangan lain yang waktu tutupnya lebih cepat | Tunggu tantangan itu ditutup, atau buat waktu tutup yang lebih cepat |

## N3. Melihat catatan error lengkap

Kalau ada error yang tidak tercantum di atas:

1. Buka folder proyek di VS Code.
2. Di panel kiri, buka folder **storage**, lalu **logs**, lalu klik file **laravel.log**.
3. Tekan **Ctrl + End** untuk melompat ke bagian paling bawah.
4. Baca beberapa baris terakhir. Biasanya penyebab error tertulis di sana.

---

# Bagian O. Isi folder proyek

```
projekLilin/
├── app/
│   ├── Http/
│   │   ├── Controllers/     Logika setiap halaman
│   │   │   ├── AuthController.php        Daftar, masuk, keluar
│   │   │   ├── AnalisisController.php    Analisis baru, hasil, riwayat, per saham, hapus
│   │   │   ├── ReviewController.php      Minta, setujui, dan batalkan review (sisi member)
│   │   │   ├── TantanganController.php   Tantangan mingguan (sisi member)
│   │   │   ├── PaketController.php       Paket saya, voucher, pengajuan premium
│   │   │   ├── ProfilController.php      Profil dan ganti sandi
│   │   │   ├── MentorController.php      Antrean review dan tantangan (sisi mentor)
│   │   │   └── AdminController.php       Pengelolaan, akun, sandi sementara, diskon
│   │   └── Middleware/
│   │       ├── CekPeran.php              Membatasi halaman sesuai peran dan menolak akun nonaktif
│   │       ├── WajibGantiSandi.php       Memaksa ganti sandi setelah memakai sandi sementara
│   │       └── HeaderKeamanan.php        Menambahkan pengaman di setiap halaman
│   ├── Models/              User, Analisis, Review, Tantangan, JawabanTantangan,
│   │                        Pembayaran, Diskon, CatatanAdmin
│   ├── Services/
│   │   ├── GeminiChart.php               Mengirim gambar ke AI Gemini
│   │   └── PembacaChart.php              Menyimpan hasil AI dan menangani kegagalan
│   └── Support/
│       ├── Harga.php                     Harga paket dan format rupiah
│       └── Bank.php                      Daftar bank dan aturan jumlah digit rekening
├── bootstrap/app.php        Pendaftaran middleware
├── config/lilin.php         Pengaturan khusus Lilin (harga, kuota, batas review, rekening)
├── database/
│   ├── migrations/          Struktur tabel database
│   └── seeders/             Data contoh dan gambar chart contoh
├── lang/id/validation.php   Pesan kesalahan form dalam bahasa Indonesia
├── public/css/lilin.css     Tampilan aplikasi
├── resources/
│   ├── prompts/             Instruksi untuk AI saat membaca chart
│   └── views/               Halaman (publik, member, mentor, admin, profil, halaman error)
├── routes/
│   ├── web.php              Daftar alamat halaman dan pembatasan perannya
│   └── console.php          Perintah lilin:buat-admin
├── storage/logs/laravel.log Catatan error
└── .env.example             Contoh pengaturan, disalin menjadi .env
```
