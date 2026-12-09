<div align="center">

# 🕯️ Lilin

### Lihat di mana bacaan chart Anda meleset.

Aplikasi web untuk belajar membaca chart saham: **tebak dulu, lalu bandingkan dengan bacaan AI dan review mentor.**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14-4169E1?logo=postgresql&logoColor=white)
![Gemini](https://img.shields.io/badge/Google-Gemini_API-4285F4?logo=google&logoColor=white)
![Railway](https://img.shields.io/badge/Deploy-Railway-0B0D0E?logo=railway&logoColor=white)

<img src="docs/img/01-beranda.jpg" alt="Beranda Lilin" width="860">

</div>

---

## Daftar Isi

- [Tentang Lilin](#tentang-lilin)
- [Fitur](#fitur)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Alur Kerja Sistem](#alur-kerja-sistem)
- [Aturan Bisnis Penting](#aturan-bisnis-penting)
- [Teknologi](#teknologi)
- [Arsitektur dan Struktur Proyek](#arsitektur-dan-struktur-proyek)
- [Basis Data](#basis-data)
- [Instalasi di Laptop](#instalasi-di-laptop)
- [Konfigurasi `.env`](#konfigurasi-env)
- [Akun Contoh](#akun-contoh)
- [Perintah Artisan](#perintah-artisan)
- [Keamanan](#keamanan)
- [Pengujian](#pengujian)
- [Deployment di Railway](#deployment-di-railway)
- [Batasan dan Rencana Pengembangan](#batasan-dan-rencana-pengembangan)
- [Tim Pengembang](#tim-pengembang)
- [Disclaimer](#disclaimer)

---

## Tentang Lilin

Nama **Lilin** berasal dari sebutan sehari-hari untuk *candlestick*, yaitu batang harga pada chart saham.

Banyak investor muda belajar membaca chart dari video atau media sosial, tetapi jarang punya cara untuk memeriksa apakah bacaannya benar. Lilin menyediakan alur latihan yang dimulai dari **tebakan member**, bukan dari jawaban AI:

1. Member mengunggah screenshot chart, lalu menebak **tren, support, dan resistance**.
2. **Google Gemini** membaca chart yang sama dan mengembalikan hasil terstruktur (JSON).
3. Aplikasi menyandingkan tebakan member dengan bacaan AI, dan selisih sampai **2%** dihitung *dekat*.
4. Member **premium** dapat meminta **mentor** memeriksa bacaan AI tersebut.
5. Semua member dapat ikut **tantangan mingguan** buatan mentor.

Lilin dikerjakan sebagai proyek akhir mata kuliah **Pemrograman Web Lanjut**, Program Studi Sistem Informasi, Universitas Lampung (2026).

## Fitur

### Member

- Unggah screenshot chart (PNG, JPG, JPEG, WEBP, maksimal 5 MB) dan tebak tren, support, resistance.
- Bacaan AI: tren, support, resistance, pola candlestick, channel, tingkat keyakinan, penjelasan, dan dua skenario (naik dan turun).
- Tabel **Bacaan Anda vs AI** dengan status sama/berbeda untuk tren dan dekat/jauh untuk support dan resistance.
- Catatan belajar pribadi, riwayat analisis, dan halaman **pergeseran support dan resistance per kode saham**.
- Tantangan mingguan dengan papan poin bulanan.
- Pengajuan paket premium lewat transfer bank dengan unggah bukti.
- Analisis yang gagal dapat diulang tanpa mengunggah gambar lagi dan **tidak memotong kuota**.

### Member premium

Semua fitur member, ditambah kuota 100 analisis per bulan, riwayat tanpa batas waktu, dan **permintaan review mentor**.

### Mentor

- Antrean review (yang paling lama menunggu berada di atas) beserta sisa waktu dari batas 15 menit.
- Penilaian *Benar*, *Perlu koreksi*, atau *Salah baca*, dengan catatan wajib untuk dua pilihan terakhir.
- Membuat, mengubah, dan menghapus tantangan mingguan (dengan gambar potongan dan gambar lanjutan).

### Admin

- Verifikasi pembayaran premium: lihat bukti, setujui, tolak, atau cabut.
- Menyetujui atau menolak tantangan dari mentor.
- Memindahkan review ke mentor lain.
- Mengelola akun: ubah peran, aktifkan atau nonaktifkan, dan buat sandi sementara.
- Setiap tindakan admin tercatat di tabel `catatan_admin`.

## Tampilan Aplikasi

### Pengunjung dan akun

| Beranda | Daftar dan masuk |
|:---:|:---:|
| <img src="docs/img/01-beranda.jpg" alt="Beranda" width="430"> | <img src="docs/img/02-daftar-masuk.jpg" alt="Halaman daftar dan masuk" width="430"> |

### Member: analisis chart

| Analisis baru | Hasil analisis (member biasa) |
|:---:|:---:|
| <img src="docs/img/03-analisis-baru.jpg" alt="Halaman analisis baru" width="430"> | <img src="docs/img/04-hasil-member-biasa.jpg" alt="Hasil analisis member biasa" width="430"> |

**Hasil analisis dengan tabel Bacaan Anda vs AI dan review mentor (member premium):**

<img src="docs/img/05-hasil-member-premium.jpg" alt="Hasil analisis member premium dengan review mentor" width="620">

### Member: riwayat, tantangan, dan paket

| Riwayat dan pergeseran per saham | Tantangan mingguan |
|:---:|:---:|
| <img src="docs/img/06-riwayat-saham.jpg" alt="Riwayat analisis dan pergeseran support resistance" width="430"> | <img src="docs/img/07-tantangan.jpg" alt="Halaman tantangan mingguan" width="430"> |

<img src="docs/img/08-paket-premium.jpg" alt="Halaman pengajuan paket premium" width="620">

### Mentor

| Antrean review | Tantangan buatan mentor |
|:---:|:---:|
| <img src="docs/img/09-antrean-mentor.jpg" alt="Antrean review mentor" width="430"> | <img src="docs/img/10-tantangan-mentor.jpg" alt="Tantangan buatan mentor" width="430"> |

### Admin

| Panel pengelolaan | Akun dan peran |
|:---:|:---:|
| <img src="docs/img/11-panel-admin.jpg" alt="Panel pengelolaan admin" width="430"> | <img src="docs/img/12-akun-peran.jpg" alt="Pengelolaan akun dan peran" width="430"> |

### Halaman galat

<img src="docs/img/13-galat.jpg" alt="Halaman galat 403 dan 404" width="620">

> Seluruh tangkapan layar berasal dari kode cabang `main` dengan data contoh dari seeder.

## Alur Kerja Sistem

### Analisis chart

<img src="docs/img/alur-analisis.png" alt="Alur analisis chart" width="520">

Pemeriksaan formulir dan kuota berjalan **sebelum** gambar disimpan, sehingga permintaan tidak sah tidak pernah sampai ke Gemini dan kuota member tidak terbuang.

### Status review mentor

<img src="docs/img/status-review.png" alt="Perubahan status review mentor" width="760">

| Status analisis | Arti |
|---|---|
| `tidak_diminta` | Belum ada review |
| `menunggu` | Review sudah ditugaskan ke mentor |
| `direview` | Mentor sudah mengirim penilaian, menunggu tanggapan member |
| `final` | Member menekan *Setuju, tandai selesai* |

### Status tantangan dan pembayaran

<img src="docs/img/status-tantangan-pembayaran.png" alt="Perubahan status tantangan dan pembayaran" width="760">

## Aturan Bisnis Penting

| Aturan | Nilai |
|---|---|
| Kuota member biasa | 3 analisis per hari |
| Kuota member premium | 100 analisis per bulan |
| Analisis gagal | Tidak dihitung ke kuota |
| Analisis yang dihapus | Tetap dihitung (soft delete) |
| Toleransi tebakan | Selisih ≤ 2% dari angka AI dihitung *dekat* |
| Status perbandingan | `sama`/`berbeda` (tren); `dekat`/`jauh`, `kosong` (tidak ditebak), `tak terbaca` (AI tak bisa membaca) |
| Batas review mentor | 15 menit sebelum member boleh membatalkan |
| Pembagian review | Mentor aktif dengan antrean paling sedikit, tidak pernah pemilik analisis |
| Harga premium | Rp333.000 per bulan (paket 1 atau 3 bulan) |
| Poin tantangan | Jawaban benar = 10 poin |
| Riwayat member biasa | 7 hari terakhir |
| Batas percobaan masuk | 5 kali per menit per email dan IP |

Tantangan berubah menjadi *dibuka* tanpa penjadwal (cron): pemeriksaan waktu tutup berjalan saat halaman tantangan dimuat.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Bahasa | PHP 8.3 |
| Basis data | PostgreSQL 14 |
| Tampilan | Blade dengan CSS statis (`public/css/lilin.css`), font Plus Jakarta Sans |
| AI | Google Gemini API lewat HTTP client Laravel (`gemini-3-flash-preview`, cadangan `gemini-3.1-flash-lite`) |
| Hosting | Railway (Docker) |
| Kontrol versi | Git dan GitHub |

## Arsitektur dan Struktur Proyek

<img src="docs/img/arsitektur.png" alt="Arsitektur aplikasi Lilin" width="620">

Aplikasi mengikuti pola MVC Laravel dengan lapisan layanan khusus untuk Gemini:

- **`GeminiChart`** mengurus permintaan HTTP ke Gemini dan merapikan JSON.
- **`PembacaChart`** mengatur status analisis dan menerjemahkan galat menjadi pesan yang mudah dipahami member.

```
app/
├── Http/
│   ├── Controllers/      # Auth, Beranda, Informasi, Profil, Analisis, Review,
│   │                     # Tantangan, Paket, Mentor, Admin
│   └── Middleware/       # CekPeran, WajibGantiSandi, HeaderKeamanan
├── Models/               # User, Analisis, Review, Tantangan, JawabanTantangan,
│                         # Pembayaran, CatatanAdmin
├── Services/             # PembacaChart, GeminiChart
└── Support/              # Harga (parser angka/rupiah), Bank (aturan digit rekening)
config/lilin.php          # Pengaturan aplikasi (kuota, harga, batas review)
database/
├── migrations/           # 6 migrasi untuk 7 tabel aplikasi + sessions
└── seeders/              # Data contoh akun, analisis, tantangan, pembayaran
resources/
├── prompts/baca-chart.txt  # Petunjuk analisis teknikal untuk Gemini
└── views/                # Blade: publik, member, mentor, admin, profil, errors
routes/
├── web.php               # 45 route, dikelompokkan per peran
└── console.php           # Perintah lilin:buat-admin
```

### Peran dan hak akses

Hak akses dijaga middleware `CekPeran` di setiap kelompok route (`peran:member`, `peran:mentor`, `peran:admin`), ditambah Gate kepemilikan analisis. Pengguna yang sudah masuk tetapi membuka halaman peran lain mendapat **403**, sedangkan pengunjung dialihkan ke halaman masuk.

<img src="docs/img/use-case.png" alt="Diagram use case Lilin" width="520">

## Basis Data

7 tabel aplikasi ditambah `sessions` dan `migrations` bawaan Laravel.

<img src="docs/img/erd.png" alt="ERD basis data Lilin" width="760">

| Tabel | Fungsi |
|---|---|
| `users` | Akun, peran (`member`/`mentor`/`admin`), paket, masa premium, status |
| `analisis` | Chart yang diunggah, tebakan (JSON), hasil AI (JSON), status, soft delete |
| `review` | Pemeriksaan mentor atas satu analisis (unik per analisis) |
| `tantangan` | Soal tebak arah harga buatan mentor |
| `jawaban_tantangan` | Jawaban dan poin member (unik per tantangan dan member) |
| `pembayaran` | Pengajuan premium dan bukti transfer |
| `catatan_admin` | Jejak tindakan admin |

Kolom bertipe enum disimpan sebagai `varchar` dengan batasan `CHECK`, sehingga PostgreSQL langsung menolak nilai di luar pilihan.

## Instalasi di Laptop

### Prasyarat

- PHP 8.3 dengan ekstensi `pdo_pgsql`, `curl`, `mbstring`, `fileinfo`
- Composer
- PostgreSQL 14 (di Windows, Laragon sudah menyediakannya)
- API key Google Gemini dari [Google AI Studio](https://aistudio.google.com/)

### Langkah

```bash
# 1. Ambil kode dan pasang dependensi
git clone https://github.com/SI-Pijar/projekLilin.git
cd projekLilin
composer install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate
```

3. Buat basis data PostgreSQL bernama `lilin_db`, lalu isi `DB_PASSWORD` dan `GEMINI_API_KEY` di `.env`.

```bash
# 4. Bangun skema, isi data contoh, dan tautkan folder penyimpanan
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan
php artisan serve --port=8002
```

Buka <http://127.0.0.1:8002>. Aplikasi tidak memerlukan `npm`, karena tampilan memakai CSS statis di `public/css/lilin.css`.

> Seeder data contoh **tidak berjalan di lingkungan `production`**.

## Konfigurasi `.env`

| Variabel | Bawaan | Keterangan |
|---|---|---|
| `APP_URL` | `http://127.0.0.1:8002` | Alamat aplikasi |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu |
| `APP_LOCALE` | `id` | Bahasa pesan validasi |
| `DB_CONNECTION` | `pgsql` | Hanya PostgreSQL yang diuji |
| `DB_DATABASE` | `lilin_db` | Nama basis data |
| `GEMINI_API_KEY` | *(kosong)* | **Wajib diisi**, kunci API Gemini |
| `GEMINI_MODEL` | `gemini-3-flash-preview` | Model utama |
| `GEMINI_MODEL_CADANGAN` | `gemini-3.1-flash-lite` | Dipakai bila model utama gagal |
| `GEMINI_TIMEOUT` | `60` | Batas waktu permintaan (detik) |
| `GEMINI_CA_BUNDLE` | *(kosong)* | Path `cacert.pem`, berguna bila muncul galat cURL 77 di Windows |
| `LILIN_BATAS_REVIEW_MENIT` | `15` | Batas waktu sebelum review boleh dibatalkan |
| `LILIN_KUOTA_PREMIUM_BULANAN` | `100` | Kuota analisis member premium |
| `LILIN_HARGA_BULAN` | `333000` | Harga premium per bulan (rupiah) |
| `LILIN_PEMBAYARAN_SIMULASI` | `true` (contoh) | Mode uji coba pembayaran, tanpa uang sungguhan |
| `LILIN_REKENING_BANK`, `_NOMOR`, `_NAMA` | *(kosong)* | Rekening tujuan transfer premium |
| `LILIN_EMAIL_KONTAK` | *(kosong)* | Email kontak di halaman bantuan |

> ⚠️ **Jangan pernah mengunggah `.env` ke Git atau membagikannya.** File ini berisi `APP_KEY` dan `GEMINI_API_KEY`. Di produksi, set `APP_ENV=production` dan `APP_DEBUG=false`.

## Akun Contoh

Dibuat oleh seeder untuk pengembangan lokal. Semua memakai kata sandi **`rahasia123`**.

| Peran | Nama | Email |
|---|---|---|
| Member biasa | Nadia, Bima, Tari | `nadia@contoh.id`, `bima@contoh.id`, `tari@contoh.id` |
| Member premium | Fajar, Sari | `fajar@contoh.id`, `sari@contoh.id` |
| Mentor | Dina, Yoga, Laras | `dina@contoh.id`, `yoga@contoh.id`, `laras@contoh.id` |
| Admin | Rahmat | `rahmat@contoh.id` |

## Perintah Artisan

```bash
# Buat admin pertama (atau jadikan akun yang sudah ada sebagai admin)
php artisan lilin:buat-admin admin@contoh.id --nama="Nama Admin"
```

Untuk akun baru, sandi diminta lewat terminal (minimal 8 karakter, memuat huruf dan angka). Bila akun sudah ada, sandinya tidak diubah.

## Keamanan

| Risiko | Kendali |
|---|---|
| Akses tanpa hak | Middleware peran, Gate kepemilikan analisis, pola angka pada parameter route |
| Menebak kata sandi | Throttle masuk 5 kali per menit per email dan IP |
| Pemalsuan permintaan (CSRF) | Token CSRF di setiap formulir |
| Kebocoran sandi | Hash bcrypt; sandi sementara tampil sekali dan wajib diganti |
| Berkas sensitif | Bukti transfer dan gambar tantangan disimpan di disk privat dan dikirim lewat controller |
| Clickjacking dan skrip asing | `X-Frame-Options: DENY`, `Content-Security-Policy`, `X-Content-Type-Options`, HSTS (HTTPS) |
| Balapan data (race condition) | Kuota dan persetujuan pembayaran berjalan dalam transaksi dengan kunci baris |
| Kebocoran rahasia | Kunci API dan sandi basis data hanya di `.env` atau variabel Railway |

## Pengujian

Pengujian **black box** pada 6 Desember 2026 menjalankan **120 pemeriksaan otomatis** (skrip Python yang mengirim permintaan HTTP seperti peramban, lalu mencocokkan isi tabel lewat `psql`) terhadap kode cabang `main`.

- **118** pemeriksaan lulus pada putaran pertama, termasuk seluruh pemeriksaan kontrol akses dan kuota.
- 2 pemeriksaan sisanya gagal karena harapan yang keliru di skrip uji, bukan karena aplikasi, dan lulus setelah skrip diperbaiki.
- Pemeriksaan basis data setelah semua skenario: tidak ada baris yatim, tidak ada review atau jawaban ganda, dan 33 berkas unggahan yang tercatat seluruhnya ada di penyimpanan.

> Pengujian PHPUnit yang sempat dibuat tidak lagi ada di cabang `main`. Mengembalikannya ada di [rencana pengembangan](#batasan-dan-rencana-pengembangan).

## Deployment di Railway

<img src="docs/img/deployment.png" alt="Deployment Lilin di Railway" width="760">

- Satu project Railway berisi layanan aplikasi (dibangun dari Dockerfile berbasis `php:8.3-cli`) dan layanan PostgreSQL 14.
- Saat kontainer menyala, skrip start menjalankan migrasi, mengisi data contoh bila tabel `users` masih kosong, menyimpan cache konfigurasi, route, dan view, lalu menjalankan server PHP.
- Layanan PostgreSQL **tidak dibuka ke internet**; hanya dapat dijangkau lewat jaringan privat Railway.
- Berkas unggahan (chart, bukti transfer, gambar tantangan) disimpan di volume terpisah agar tidak hilang saat layanan dibangun ulang.
- Rahasia (`APP_KEY`, `GEMINI_API_KEY`, kredensial basis data) diatur lewat variabel Railway.

## Batasan dan Rencana Pengembangan

**Batasan**

- Bacaan AI dan review mentor adalah **bahan belajar**, bukan saran membeli atau menjual saham.
- Chart berupa screenshot unggahan member; Lilin tidak mengambil data harga langsung dari bursa.
- Pembayaran premium memakai transfer manual yang diperiksa admin.
- Pemanggilan Gemini berjalan di dalam permintaan HTTP, sehingga member menunggu beberapa detik sampai analisis selesai.

**Rencana pengembangan**

- [ ] Mengembalikan pengujian otomatis PHPUnit dan menjalankannya lewat GitHub Actions pada setiap pull request.
- [ ] Memindahkan pemanggilan Gemini ke antrean tugas (queue) Laravel.
- [ ] Menghubungkan pembayaran ke gerbang pembayaran resmi (virtual account atau QRIS).
- [ ] Ringkasan ketepatan bacaan AI per pola chart untuk mentor, guna memperbaiki `baca-chart.txt`.

## Tim Pengembang

**Kelompok 3**, Program Studi Sistem Informasi, Jurusan Ilmu Komputer, FMIPA, Universitas Lampung.

| Nama | NPM | Peran |
|---|---|---|
| Hilmy Ahmad Sahl Syafiq R. | 2417052026 | Ketua, basis data, model, `AnalisisController` |
| Khalisha Zahwa Nafisyah | 2417052020 | Fitur mentor dan review |
| Pijar Rizky Hentawan | 2417052023 | Integrasi Gemini, route, deployment |
| Salsabila Yuriska | 2417052025 | Antarmuka (Blade, partial, halaman galat) |

**Dosen pengampu:** Muhammad Ikhsan, S.Kom., M.Cs. dan M. Iqbal Parabi, S.Si., M.T.

## Disclaimer

Lilin dibuat untuk **belajar membaca chart**. Hasil bacaan AI dan review mentor dapat keliru dan **bukan merupakan saran investasi**. Keputusan membeli atau menjual saham sepenuhnya tanggung jawab pengguna.
