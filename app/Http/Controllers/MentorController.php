<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Tantangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $mentor = $request->user();

        // Ambil antrean milik mentor yang sedang login, urut dari permintaan terlama.
        // Pagination 20 data per halaman membuat daftar tetap ringan meskipun jumlahnya 1.000+.
        $antrean = Review::with('analisis.user')
            ->where('mentor_id', $mentor->id)
            ->where('status', 'menunggu')
            ->orderByRaw('COALESCE(ditugaskan_pada, created_at) ASC')
            ->orderBy('id')
            ->paginate(20);

        $selesaiBulanIni = Review::where('mentor_id', $mentor->id)
            ->where('status', 'selesai')
            ->whereMonth('direview_pada', now()->month)
            ->whereYear('direview_pada', now()->year)
            ->count();

        return view('mentor.index', [
            'title' => 'Antrean review',
            'antrean' => $antrean,
            'selesaiBulanIni' => $selesaiBulanIni,
        ]);
    }

    public function detailReview(Request $request, Review $review)
    {
        abort_unless(
            $review->mentor_id === $request->user()->id,
            403,
            'Review ini bukan untuk Anda.'
        );

        abort_unless(
            $review->status === 'menunggu',
            404,
            'Review ini sudah selesai.'
        );

        $review->load('analisis.user');

        return view('mentor.review-detail', [
            'title' => 'Detail review',
            'review' => $review,
        ]);
    }

    public function kirimReview(Request $request, Review $review) // # kirim review dari mentor ke member
    {
        abort_unless($review->mentor_id === $request->user()->id, 403, 'Review ini bukan untuk Anda.'); // # pastikan mentor yang mengirim review adalah mentor yang ditugaskan untuk review ini

        if ($review->status !== 'menunggu') { // # pastikan review masih menunggu, jika sudah selesai atau dibatalkan, tidak bisa dikirim
            return redirect()->route('mentor.index'); // # redirect ke antrean review mentor
        }

        $data = $request->validate([ // # validasi input dari form review
            'penilaian' => ['required', 'in:benar,koreksi,salah'], // # penilaian harus diisi dan hanya boleh salah satu dari benar, koreksi, atau salah
            'catatan' => ['required_unless:penilaian,benar', 'nullable', 'string', 'max:1000'], // # catatan wajib diisi jika penilaian bukan benar, dan maksimal 1000 karakter
        ], ['catatan.required_unless' => 'Catatan wajib diisi jika memilih Perlu koreksi atau Salah baca.']); // # custom message untuk catatan jika tidak diisi saat penilaian bukan benar

        $terkirim = DB::transaction(function () use ($review, $data, $request) { // # lakukan transaksi database untuk mengirim review, agar jika ada error, semua perubahan dibatalkan
            $kini = Review::whereKey($review->id)->lockForUpdate()->first(); // # ambil review yang akan dikirim dengan lock untuk update, agar tidak ada perubahan dari proses lain saat ini
            if (! $kini || $kini->status !== 'menunggu' || $kini->mentor_id !== $request->user()->id) { // # pastikan review masih menunggu dan mentor yang mengirim adalah mentor yang ditugaskan, jika tidak, batalkan transaksi
                return false;
            }

            $kini->update([ // # update review dengan data yang dikirim
                'penilaian' => $data['penilaian'], // # update penilaian
                'catatan' => $data['catatan'] ?? null, // # update catatan, jika tidak ada, set null
                'status' => 'selesai', // # update status menjadi selesai
                'direview_pada' => now(), // # update waktu direview menjadi sekarang
            ]);
            $kini->analisis->update(['status_review' => 'direview']); // # update status review analisis menjadi direview

            return true;
        });

        if (! $terkirim) {
            return redirect()->route('mentor.index')->withErrors(['review' => 'Review ini sudah dikirim atau dipindahkan, jadi tidak diubah.']);
        }

        return redirect()->route('mentor.index')
            ->with('sukses', 'Review '.$review->analisis->judul().' terkirim. Member sudah bisa melihatnya.');
    }

    public function tantangan(Request $request) // # menampilkan daftar tantangan yang dibuat oleh mentor
    {
        return view('mentor.tantangan', [ // ## tampilkan halaman mentor.tantangan dengan data yang dibutuhkan
            'title' => 'Tantangan buatan saya', // ## judul halaman
            'daftar' => $request->user()->tantanganDibuat()->withCount('jawaban')->latest()->get(), // # ambil daftar tantangan yang dibuat oleh mentor yang sedang login, beserta jumlah jawaban yang masuk, urutkan dari yang terbaru
        ]);
    }

    public function simpanTantangan(Request $request) // ## menerima request dari mentor untuk menyimpan tantangan baru yang dibuat, lalu disimpan ke database
    {
        $data = $request->validate([ // # validasi input dari form tantangan
            'judul' => ['required', 'string', 'max:120'],
            'gambar_potong' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'gambar_lanjutan' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'jawaban_benar' => ['required', 'in:naik,datar,turun'],
            'pembahasan' => ['nullable', 'string', 'max:1000'],
            'ditutup_pada' => ['required', 'date', 'after:now'],
        ], ['ditutup_pada.after' => 'Waktu tutup harus setelah sekarang.']);

        Tantangan::create([ // # buat tantangan baru dengan data yang sudah divalidasi
            'mentor_id' => $request->user()->id,
            'judul' => $data['judul'],
            'gambar_potong' => $request->file('gambar_potong')->store('tantangan', 'local'),
            'gambar_lanjutan' => $request->file('gambar_lanjutan')->store('tantangan', 'local'),
            'jawaban_benar' => $data['jawaban_benar'],
            'pembahasan' => $data['pembahasan'] ?? null,
            'ditutup_pada' => $data['ditutup_pada'],
            'status' => 'diajukan', // # status tantangan baru selalu diajukan, menunggu persetujuan admin
        ]);

        return back()->with('sukses', 'Tantangan diajukan. Tantangan tayang setelah disetujui admin.');
    }

    public function editTantangan(Request $request, Tantangan $tantangan) // # menerima request dari mentor untuk mengedit tantangan yang sudah dibuat, lalu menampilkan halaman edit tantangan
    {
        $this->pastikanBisaDiubah($request, $tantangan);

        return view('mentor.tantangan-edit', [
            'title' => 'Edit tantangan',
            'tantangan' => $tantangan,
        ]);
    }

    public function updateTantangan(Request $request, Tantangan $tantangan) // # menerima request dari mentor untuk mengubah tantangan yang sudah dibuat, lalu disimpan ke database
    {
        $this->pastikanBisaDiubah($request, $tantangan);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'gambar_potong' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'gambar_lanjutan' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'jawaban_benar' => ['required', 'in:naik,datar,turun'],
            'pembahasan' => ['nullable', 'string', 'max:1000'],
            'ditutup_pada' => ['required', 'date', 'after:now'],
        ], ['ditutup_pada.after' => 'Waktu tutup harus setelah sekarang.']);

        foreach (['gambar_potong', 'gambar_lanjutan'] as $kolom) {
            if ($request->hasFile($kolom)) {
                Storage::disk('local')->delete($tantangan->$kolom);
                $data[$kolom] = $request->file($kolom)->store('tantangan', 'local');
            } else {
                unset($data[$kolom]);
            }
        }

        $diajukanUlang = $tantangan->status === 'ditolak';
        $tantangan->update($data + ['status' => 'diajukan']);

        return redirect()->route('mentor.tantangan')
            ->with('sukses', $diajukanUlang ? 'Tantangan diperbaiki dan diajukan ulang ke admin.' : 'Perubahan tantangan tersimpan.');
    }

    public function hapusTantangan(Request $request, Tantangan $tantangan) // # menerima request dari mentor untuk menghapus tantangan yang sudah dibuat, lalu dihapus dari database
    {
        $this->pastikanBisaDiubah($request, $tantangan);

        Storage::disk('local')->delete([$tantangan->gambar_potong, $tantangan->gambar_lanjutan]);
        $tantangan->delete();

        return redirect()->route('mentor.tantangan')->with('sukses', 'Tantangan dihapus.');
    }

    private function pastikanBisaDiubah(Request $request, Tantangan $tantangan): void // # memastikan tantangan yang akan diubah atau dihapus adalah tantangan milik mentor yang sedang login dan masih bisa diubah, jika tidak, abort dengan status 403
    {
        abort_unless($tantangan->mentor_id === $request->user()->id, 403, 'Ini tantangan mentor lain.'); // ## pastikan tantangan yang akan diubah atau dihapus adalah tantangan milik mentor yang sedang login, jika tidak, abort dengan status 403
        abort_unless($tantangan->bisaDiubah(), 403, 'Tantangan yang sudah tayang tidak bisa diubah atau dihapus.'); // ## pastikan tantangan yang akan diubah atau dihapus masih bisa diubah, jika tidak, abort dengan status 403
    }
}
