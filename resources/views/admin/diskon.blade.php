@extends('layouts.app')

@section('isi')
<div class="kepala">
    <div>
        <h1>Diskon</h1>
        <p class="pengantar">Tentukan persentase, masa berlaku, dan buat kode voucher angka.</p>
    </div>
</div>

@if (session('sukses'))
    <p class="pesan sukses">{{ session('sukses') }}</p>
@endif

<form method="POST" action="{{ route('admin.diskon.store') }}" class="kartu lapang tumpuk">
    @csrf

    <div class="isian">
        <label for="deskripsi">Keterangan diskon</label>
        <input id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" required maxlength="255">
        @error('deskripsi') <span class="salah">{{ $message }}</span> @enderror
    </div>

    <div class="isian">
        <label for="persentase">Persentase diskon</label>
        <input id="persentase" name="persentase" type="number" min="1" max="99"
            value="{{ old('persentase') }}" required>
        @error('persentase') <span class="salah">{{ $message }}</span> @enderror
    </div>

    <div class="kisi-2">
        <div class="isian">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date"
                value="{{ old('tanggal_mulai') }}" required>
            @error('tanggal_mulai') <span class="salah">{{ $message }}</span> @enderror
        </div>

        <div class="isian">
            <label for="tanggal_berakhir">Tanggal berakhir</label>
            <input id="tanggal_berakhir" name="tanggal_berakhir" type="date"
                value="{{ old('tanggal_berakhir') }}" required>
            @error('tanggal_berakhir') <span class="salah">{{ $message }}</span> @enderror
        </div>
    </div>

    <label>
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', true))>
        Aktif
    </label>

    <button class="tombol" type="submit">Buat kode voucher</button>
</form>

<section class="kartu lapang tumpuk">
    <h2>Daftar voucher</h2>

    @if ($diskon->isEmpty())
        <p class="redup">Belum ada voucher.</p>
    @else
        <div class="gulir tabel">
            <table>
                <thead>
                    <tr>
                        <th>Kode angka</th>
                        <th>Keterangan</th>
                        <th>Diskon</th>
                        <th>Masa berlaku</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($diskon as $d)
                        <tr>
                            <td><b>{{ $d->kode }}</b></td>
                            <td>{{ $d->deskripsi }}</td>
                            <td>{{ $d->persentase }}%</td>
                            <td>
                                {{ $d->tanggal_mulai->translatedFormat('j M Y') }}
                                – {{ $d->tanggal_berakhir->translatedFormat('j M Y') }}
                            </td>
                            <td>{{ $d->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.diskon.status', $d) }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="tombol kecil" type="submit">
                                        {{ $d->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection