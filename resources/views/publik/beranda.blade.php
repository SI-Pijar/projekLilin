@extends('layouts.publik')
@php
    use App\Support\Harga;
    $kuotaPremium = config('lilin.kuota_premium_bulanan');
    $batasReview = \App\Models\Review::batasMenit();
    $toleransi = rtrim(rtrim(number_format(\App\Models\Analisis::TOLERANSI_TEBAKAN, 1, ',', ''), '0'), ',');
@endphp
@section('isi')
    @include('partials.publik-atas')
    <section class="sampul">
        <div class="bungkus">
            @include('partials.flash')
            <div class="sampul-teks">
                <h1>Lihat di mana bacaan chart Anda meleset</h1>
                <p>Unggah screenshot chart dari aplikasi sekuritas, tulis tebakan tren, support, dan resistance, lalu bandingkan dengan hasil bacaan AI.</p>
                <div class="baris">
                    @auth
                        <a class="tombol besar" href="{{ auth()->user()->halamanAwal() }}">Buka ruang belajar</a>
                    @else
                        <a class="tombol besar" href="{{ route('daftar') }}">Daftar gratis</a>
                        <a class="tautan-masuk" href="{{ route('masuk') }}">Sudah punya akun? <b>Masuk</b></a>
                    @endauth
                </div>
                <dl class="fakta">
                    <div><dt>{{ $kuota }}</dt><dd>analisis gratis per hari</dd></div>
                    <div><dt>{{ $batasReview }} menit</dt><dd>batas review mentor</dd></div>
                </dl>
            </div>
            <figure class="peraga">
                <img src="{{ asset('img/chart-anotasi.webp') }}" width="1400" height="800" alt="Chart ABCD harian dengan support 4.790, resistance 5.200, dan lembah yang makin tinggi">
                <figcaption>
                <b>Tebakan Anda dibandingkan hasil AI</b>
                <table>
                    <tr><td>Tren naik</td><td class="sama">Sama</td></tr>
                    <tr><td>Support 4.750 dan 4.790</td><td class="dekat">Selisih 0,8%</td></tr>
                    <tr><td>Resistance 5.200</td><td class="sama">Sama</td></tr>
                </table>
                </figcaption>
            </figure>
        </div>
    </section>
    <main>
        <section id="fitur" class="bungkus bagian-publik">
            <div class="judul">
                <h2>Cara belajar di Lilin</h2>
                <p class="pengantar">Setiap chart dibaca oleh Anda, lalu AI, lalu mentor. Dari perbedaannya Anda tahu bagian mana yang perlu dilatih.</p>
            </div>
            <div class="pembaca">
                <div>
                    <span class="urut">Langkah 1</span>
                    <h3>Tulis tebakan Anda</h3>
                    <p>Unggah screenshot dari aplikasi sekuritas mana pun, lalu isi arah tren, support, dan resistance.</p>
                    <dl>
                        <div><dt>Tren</dt><dd>Naik</dd></div>
                        <div><dt>Support</dt><dd>4.750</dd></div>
                        <div><dt>Resistance</dt><dd>5.200</dd></div>
                    </dl>
                </div>
                <div>
                    <span class="urut">Langkah 2</span>
                    <h3>Bandingkan dengan AI</h3>
                    <p>Google Gemini membaca gambar yang sama. Selisih harga sampai {{ $toleransi }}% dihitung dekat.</p>
                    <dl>
                        <div><dt>Tren</dt><dd class="naik">Naik, sama</dd></div>
                        <div><dt>Support</dt><dd class="tunggu">4.790, dekat</dd></div>
                        <div><dt>Resistance</dt><dd class="naik">5.200, sama</dd></div>
                    </dl>
                </div>
                <div>
                    <span class="urut">Langkah 3</span>
                    <h3>Minta review mentor</h3>
                    <p>AI bisa keliru. Member premium dapat meminta mentor memeriksa hasil AI, paling lama {{ $batasReview }} menit.</p>
                    <dl>
                        <div><dt>Penilaian</dt><dd class="naik">Benar</dd></div>
                        <div><dt>Catatan</dt><dd>Higher low terlihat jelas</dd></div>
                    </dl>
                </div>
            </div>
            <div class="fitur-tambahan">
                <div>
                    @include('partials.ikon', ['nama' => 'bendera'])
                    <h3>Tantangan mingguan</h3>
                    <p>Mentor mengunggah chart yang dipotong. Tebak arah berikutnya dan kumpulkan poin.</p>
                </div>
                <div>
                    @include('partials.ikon', ['nama' => 'chart'])
                    <h3>Riwayat per saham</h3>
                    <p>Lihat perubahan support dan resistance satu kode saham dari analisis ke analisis.</p>
                </div>
                <div>
                    @include('partials.ikon', ['nama' => 'profil'])
                    <h3>Catatan belajar</h3>
                    <p>Tulis catatan pada setiap analisis. Catatan hanya terlihat oleh Anda.</p>
                </div>
            </div>
        </section>
        <section id="harga" class="lembar-terang">
            <div class="bungkus bagian-publik">
                <div class="judul">
                    <h2>Paket dan harga</h2>
                    <p class="pengantar">Premium bisa dibayar per 1 bulan atau 3 bulan ({{ Harga::rupiah(Harga::paket(3)) }}).</p>
                </div>
                <div class="paket">
                    <article class="kartu">
                        <h3>Member biasa</h3>
                        <p class="harga">Gratis</p>
                        <ul>
                            <li>@include('partials.ikon', ['nama' => 'cek']) {{ $kuota }} analisis AI per hari</li>
                            <li>@include('partials.ikon', ['nama' => 'cek']) Tantangan mingguan</li>
                            <li>@include('partials.ikon', ['nama' => 'cek']) Riwayat 7 hari terakhir</li>
                            <li class="tidak">@include('partials.ikon', ['nama' => 'silang']) Review mentor</li>
                        </ul>
                        <a class="tombol kedua" href="{{ route('daftar') }}">Daftar gratis</a>
                    </article>
                    <article class="kartu utama">
                        <h3>Premium</h3>
                        <p class="harga">{{ Harga::rupiah(Harga::paket(1)) }} <small>/ bulan</small></p>
                        <ul>
                            <li>@include('partials.ikon', ['nama' => 'cek']) {{ $kuotaPremium }} analisis AI per bulan</li>
                            <li>@include('partials.ikon', ['nama' => 'cek']) Review mentor, paling lama {{ $batasReview }} menit</li>
                            <li>@include('partials.ikon', ['nama' => 'cek']) Riwayat lengkap tanpa batas waktu</li>
                            <li>@include('partials.ikon', ['nama' => 'cek']) Tantangan mingguan</li>
                        </ul>
                        <a class="tombol aksen" href="{{ route('daftar') }}">Daftar, lalu pilih premium</a>
                    </article>
                </div>
            </div>
        </section>
        <section id="tanya" class="bungkus bagian-publik tanya-singkat">
            <div class="judul">
                <h2>Pertanyaan umum</h2>
                <p class="pengantar">Pertanyaan lain ada di halaman <a href="{{ route('bantuan') }}">Bantuan</a>.</p>
            </div>
            <div class="tumpuk rapat">
                <details class="tanya" open>
                    <summary>Apakah Lilin memberi saran membeli atau menjual saham?</summary>
                    <p>Tidak. Lilin hanya alat belajar membaca chart. Keputusan investasi tetap di tangan Anda.</p>
                </details>
                <details class="tanya">
                    <summary>Screenshot dari aplikasi apa yang bisa dipakai?</summary>
                    <p>Dari aplikasi sekuritas mana pun, format PNG, JPG, atau WEBP, maksimal 5 MB. Angka harga di sumbu kanan harus terlihat.</p>
                </details>
                <details class="tanya">
                    <summary>Seberapa akurat hasil AI?</summary>
                    <p>Angka harga dibaca dari gambar sehingga bisa meleset sedikit. AI juga tidak membaca berita atau laporan keuangan. Karena itu hasilnya bisa diperiksa mentor.</p>
                </details>
                <details class="tanya">
                    <summary>Bagaimana dengan gambar yang saya unggah?</summary>
                    <p>Gambar dikirim ke Google Gemini untuk dibaca, lalu disimpan dengan nama acak. Jika analisis dihapus, gambarnya ikut terhapus.</p>
                </details>
            </div>
        </section>
        <section class="ajakan">
            <div class="bungkus">
                <div>
                    <h2>Mulai dengan chart pertama Anda</h2>
                    <p>Daftar gratis, tanpa kartu kredit. {{ $kuota }} analisis per hari.</p>
                </div>
                <a class="tombol besar" href="{{ auth()->check() ? auth()->user()->halamanAwal() : route('daftar') }}">{{ auth()->check() ? 'Buka ruang belajar' : 'Daftar gratis' }}</a>
            </div>
        </section>
    </main>
    @include('partials.publik-bawah')
@endsection