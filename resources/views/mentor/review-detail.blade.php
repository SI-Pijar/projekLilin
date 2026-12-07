@extends('layouts.app')

@php
    use App\Models\Analisis;
    use App\Models\Review;
    $a = $review->analisis;
    $tren = $a->h('tren');
    $kelasTren = ['naik' => 'naik', 'turun' => 'turun'][$tren] ?? '';
    $tebak = $a->bandingkanTebakan();
    $namaTren = ['naik' => 'Naik', 'turun' => 'Turun', 'datar' => 'Datar'];
    $angkaHarga = fn ($v) => $v !== null ? number_format((float) $v, floor((float) $v) == (float) $v ? 0 : 2, ',', '.') : '—';
@endphp

@section('isi')
<div class="kepala">
    <div>
        <a class="kembali" href="{{ route('mentor.index') }}">← Kembali ke antrean</a>
        <h1>Detail review</h1>
        <p class="pengantar">Periksa hasil analisis yang dikirim oleh member.</p>
        @if ($a->model_ai === 'data-demo-antrean')
            <span class="tanda tunggu">Data demo untuk pengujian</span>
        @endif
    </div>
</div>

<div class="ringkasan">
    <div><b>{{ $a->user->name }}</b><span>Nama member</span></div>
    <div><b>{{ $a->judul() }}</b><span>Analisis yang diminta</span></div>
    <div><b>{{ $review->sisaMenit() }} menit</b><span>Sisa waktu review</span></div>
</div>

<div class="hasil-grid">
    <div class="hasil-kolom">
        <figure class="tumpuk rapat">
            <div class="layar-chart"><img src="{{ $a->urlGambar() }}" alt="Chart {{ $a->judul() }} yang dikirim member"></div>
            <figcaption class="bantu">Diunggah {{ $a->created_at->translatedFormat('j F Y, H.i') }}</figcaption>
        </figure>

        @if ($tebak)
            <section class="kartu tumpuk">
                <h2>Bacaan member vs AI</h2>
                <div class="gulir tabel">
                    <table>
                        <thead><tr><th>Yang dibaca</th><th>Tebakan member</th><th>Hasil AI</th><th>Hasil</th></tr></thead>
                        <tbody>
                            <tr>
                                <td><b>Tren</b></td>
                                <td>{{ $namaTren[$tebak['tren']['tebakan']] ?? '—' }}</td>
                                <td>{{ $namaTren[$tebak['tren']['ai']] ?? '—' }}</td>
                                <td><span class="tanda {{ $tebak['tren']['sama'] ? 'naik' : 'tunggu' }}">{{ $tebak['tren']['sama'] ? 'Sama' : 'Berbeda' }}</span></td>
                            </tr>
                            @foreach (['support' => 'Support', 'resistance' => 'Resistance'] as $kunci => $label)
                                @php $b = $tebak[$kunci]; @endphp
                                <tr>
                                    <td><b>{{ $label }}</b></td>
                                    <td>{{ $b['tebakan'] !== null ? $angkaHarga($b['tebakan']) : 'Tidak diisi' }}</td>
                                    <td>{{ $b['ai'] !== null ? $angkaHarga($b['ai']) : 'Tidak terbaca' }}</td>
                                    <td>{{ $b['status'] === 'dekat' ? 'Dekat' : ($b['status'] === 'jauh' ? 'Jauh' : '—') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="bantu">Selisih sampai {{ Analisis::TOLERANSI_TEBAKAN }}% dihitung dekat.</p>
            </section>
        @endif
    </div>

    <div class="hasil-kolom">
        <section class="kartu lapang tumpuk">
            <h2>Penjelasan AI</h2>
            <dl class="angka-kunci">
                <div class="{{ $kelasTren }}"><dt>Tren</dt><dd>{{ ucfirst($tren ?? '—') }}</dd></div>
                <div><dt>Support ({{ $a->h('support.kekuatan') ?: '—' }})</dt><dd>{{ Analisis::formatHarga($a->h('support.harga')) }}</dd></div>
                <div><dt>Resistance ({{ $a->h('resistance.kekuatan') ?: '—' }})</dt><dd>{{ Analisis::formatHarga($a->h('resistance.harga')) }}</dd></div>
            </dl>
            <p class="meta-ai">
                <span>Pola <b>{{ implode(', ', $a->h('pola', [])) ?: 'tidak ada yang jelas' }}</b></span>
                <span>Keyakinan <b>{{ $a->h('keyakinan') ?: '—' }}</b></span>
                @if ($a->h('channel.ada'))
                    <span>Channel <b>{{ $a->h('channel.arah') }}</b>{{ $a->h('channel.posisi_harga') ? ', harga ' . $a->h('channel.posisi_harga') : '' }}</span>
                @endif
            </p>
            <p class="isi-teks">{{ $a->h('penjelasan') ?: 'Tidak ada penjelasan AI.' }}</p>
            @if ($a->h('skenario_naik') || $a->h('skenario_turun'))
                <div class="skenario">
                    <div class="naik"><b>Jika naik</b><span>{{ $a->h('skenario_naik') }}</span></div>
                    <div class="turun"><b>Jika turun</b><span>{{ $a->h('skenario_turun') }}</span></div>
                </div>
            @endif
            @if ($a->h('tidak_terbaca'))
                <div class="pesan catatan"><span><b>Informasi yang tidak terbaca.</b> {{ $a->h('tidak_terbaca') }}</span></div>
            @endif
            <p class="bantu">Catatan belajar pribadi member tidak ditampilkan kepada mentor.</p>
        </section>
    </div>
</div>

<form method="POST" action="{{ route('mentor.review.update', $review) }}" class="kartu lapang tumpuk">
    @csrf
    @method('PUT')
    <fieldset>
        <legend>Penilaian Anda</legend>
        <div class="pilihan">
            @foreach (Review::PENILAIAN as $nilai => $label)
                <label><input type="radio" name="penilaian" value="{{ $nilai }}" @checked(old('penilaian') === $nilai) required>{{ $label }}</label>
            @endforeach
        </div>
    </fieldset>
    <div class="isian">
        <label for="catatan">Catatan untuk member</label>
        <textarea id="catatan" name="catatan" rows="4" maxlength="1000">{{ old('catatan') }}</textarea>
        <span class="bantu">Wajib diisi jika memilih Perlu koreksi atau Salah baca.</span>
        @error('catatan') <span class="salah">{{ $message }}</span> @enderror
    </div>
    <div class="baris">
        <button class="tombol besar" type="submit">Kirim review</button>
    </div>
</form>
@endsection
