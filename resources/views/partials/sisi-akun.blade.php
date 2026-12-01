<aside class="akun-sisi">
    <div class="akun-sisi-isi">
        <p class="akun-judul">{{ $judul }}</p>
        <p>{{ $teks }}</p>
        <ul class="cek">
            @foreach ($poin as $butir)
                <li>@include('partials.ikon', ['nama' => 'cek']) {{ $butir }}</li>
            @endforeach
        </ul>
        <figure class="akun-gambar">
            <img src="{{ asset('img/chart-anotasi.webp') }}" width="1400" height="800" alt="Contoh hasil bacaan AI: chart ABCD harian dengan support 4.790 dan resistance 5.200">
        </figure>
    </div>
</aside>