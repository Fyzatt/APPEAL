<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_peminjaman',
        'tanggal_kembali',
        'terlambat',
        'denda',
    ];

    const DENDA_PER_HARI = 4000; // Rp 4.000 per hari

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function detail()
    {
        return $this->hasMany(DetailPengembalian::class, 'id_pengembalian', 'id_pengembalian');
    }

    /**
     * Hitung jumlah hari keterlambatan
     * Membandingkan tanggal kembali dengan tgl_pengembalian dari peminjaman
     */
    public function hitungHariTerlambat()
    {
        if (!$this->tanggal_kembali || !$this->peminjaman->tgl_pengembalian) {
            return 0;
        }

        $tanggal_kembali = \Carbon\Carbon::parse($this->tanggal_kembali);
        $tgl_pengembalian_rencana = \Carbon\Carbon::parse($this->peminjaman->tgl_pengembalian);

        $hari_terlambat = $tanggal_kembali->diffInDays($tgl_pengembalian_rencana, false);

        // Jika negatif artinya tepat waktu, return 0
        return max(0, $hari_terlambat);
    }

    /**
     * Hitung total denda berdasarkan keterlambatan
     * Denda: 4.000 Rp per hari
     */
    public function hitungTotalDenda()
    {
        $hari_terlambat = $this->hitungHariTerlambat();
        return $hari_terlambat * self::DENDA_PER_HARI;
    }

    /**
     * Update denda dan terlambat otomatis
     */
    public function updateDenda()
    {
        $hari_terlambat = $this->hitungHariTerlambat();
        $total_denda = $this->hitungTotalDenda();

        $this->update([
            'terlambat' => $hari_terlambat,
            'denda' => $total_denda,
        ]);

        return $this;
    }

    /**
     * Format denda untuk tampilan
     */
    public function formatDenda()
    {
        return 'Rp ' . number_format($this->denda ?? 0, 0, ',', '.');
    }

    /**
     * Cek apakah pengembalian terlambat
     */
    public function isTerlambat()
    {
        return $this->terlambat > 0;
    }
}
