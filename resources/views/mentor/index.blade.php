@extends('layouts.app')

@section('isi')
<div class="kepala">
    <div>
        <h1>Antrean review</h1>
        <p class="pengantar">Kerjakan permintaan review dari yang paling lama. Klik nomor antrean untuk melihat detail analisis member.</p>
    </div>
</div>

<div class="ringkasan">
    <div class="perlu"><b>{{ $antrean->total() }}</b><span>Total antrean menunggu</span></div>
    <div><b>{{ $selesaiBulanIni }}</b><span>Review selesai bulan ini</span></div>
</div>

<section class="kartu tumpuk rapat">
    <div>
        <h2>Daftar antrean</h2>
        <p class="bantu">
            Menampilkan {{ $antrean->firstItem() ?? 0 }}–{{ $antrean->lastItem() ?? 0 }}
            dari {{ $antrean->total() }} permintaan review.
        </p>
    </div>

    <div class="tabel-antrean">
        <table>
            <thead>
                <tr>
                    <th>No. Antrean</th>
                    <th>Nama Member</th>
                    <th>Nama Saham / Chart</th>
                    <th>Waktu Masuk</th>
                    <th>Batas Review</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antrean as $index => $r)
                    <tr>
                        <td>
                            <a class="nomor-antrean" href="{{ route('mentor.review.show', $r) }}">
                                {{ $antrean->firstItem() + $index }}
                            </a>
                        </td>
                        <td><strong>{{ $r->analisis->user->name }}</strong></td>
                        <td>{{ $r->analisis->judul() }}</td>
                        <td>{{ $r->mulaiDihitung()->translatedFormat('j M Y, H.i') }}</td>
                        <td>
                            @if ($r->terlambat())
                                <span class="tanda turun">Melewati batas</span>
                            @else
                                <span class="bantu">Sisa {{ $r->sisaMenit() }} menit</span>
                            @endif
                        </td>
                        <td><span class="status-antrean">Menunggu</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="redup">Belum ada antrean review.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $antrean->links('partials.paginasi') }}
</section>
@endsection
