<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'paket', 'premium_sampai', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const KUOTA_HARIAN = 3;

    protected function casts(): array
    {
        return [
            'premium_sampai' => 'date',
            'password' => 'hashed',
            'sandi_sementara' => 'boolean',
        ];
    }

    public function analisis()
    {
        return $this->hasMany(Analisis::class);
    }

    public function reviewDitugaskan()
    {
        return $this->hasMany(Review::class, 'mentor_id');
    }

    public function tantanganDibuat() // ## mengembalikan relasi tantangan yang dibuat oleh user, jika user adalah mentor
    {
        return $this->hasMany(Tantangan::class, 'mentor_id'); // ## mengembalikan relasi tantangan yang dibuat oleh user, jika user adalah mentor
    }

    public function jawabanTantangan()
    {
        return $this->hasMany(JawabanTantangan::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPremium(): bool
    {
        return $this->paket === 'premium'
            && $this->premium_sampai !== null
            && $this->premium_sampai->endOfDay()->isFuture();
    }

    public function analisisHariIni(): int
    {
        return $this->analisis()
            ->withTrashed()
            ->whereDate('created_at', today())
            ->where('status', '!=', 'gagal')
            ->count();
    }

    public function analisisBulanIni(): int
    {
        return $this->analisis()
            ->withTrashed()
            ->where('created_at', '>=', now()->startOfMonth())
            ->where('status', '!=', 'gagal')
            ->count();
    }

    public function batasKuota(): int
    {
        return $this->isPremium() ? (int) config('lilin.kuota_premium_bulanan') : self::KUOTA_HARIAN;
    }

    public function periodeKuota(): string
    {
        return $this->isPremium() ? 'bulan' : 'hari';
    }

    public function sisaKuota(): int
    {
        $terpakai = $this->isPremium() ? $this->analisisBulanIni() : $this->analisisHariIni();

        return max(0, $this->batasKuota() - $terpakai);
    }

    public function labelPeran(): string
    {
        return match ($this->role) {
            'mentor' => 'Mentor',
            'admin' => 'Admin',
            default => $this->isPremium() ? 'Member premium' : 'Member biasa',
        };
    }

    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function halamanAwal(): string // ## menentukan halaman awal yang akan dituju setelah user login, berdasarkan peran user
    {
        return match ($this->role) {
            'mentor' => route('mentor.index'), // ## jika user adalah mentor, arahkan ke halaman mentor.index
            'admin' => route('admin.index'), // ## jika user adalah admin, arahkan ke halaman admin.index
            default => route('analisis.create'), // ## jika user adalah member, arahkan ke halaman analisis.create
        };
    }

    public static function mentorPalingLuang(array $kecuali = []): ?self // #pilih mentor yang paling sedikit antrean reviewnya, kecuali yang ada di $kecuali, lalu review masuk ke mentor dan ditampilkan di mentor controller
    {
        return self::where('role', 'mentor') // # pilih mentor
            ->where('status', 'aktif') // # hanya yang aktif
            ->whereNotIn('id', $kecuali) // # kecuali mentor yang sudah dipilih
            ->withCount(['reviewDitugaskan as antrean' => fn ($q) => $q->where('status', 'menunggu')]) // # hitung jumlah review yang menunggu
            ->orderBy('antrean') // # urutkan dari yang paling sedikit antrean
            ->orderBy('id') // # urutkan dari id terkecil jika jumlah antrean sama
            ->first(); // # ambil mentor pertama
    }
}
