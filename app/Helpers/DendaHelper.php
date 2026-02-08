<?php

namespace App\Helpers;

use Carbon\Carbon;

class DendaHelper
{
    const DENDA_PER_HARI = 4000; // Rp 4.000 per hari

    /**
     * Hitung jumlah hari keterlambatan
     * 
     * @param string|Carbon $tanggal_kembali Tanggal sebenarnya pengembalian
     * @param string|Carbon $tgl_pengembalian_rencana Tanggal rencana pengembalian
     * @return int Jumlah hari terlambat (0 jika tepat waktu)
     */
    public static function hitungHariTerlambat($tanggal_kembali, $tgl_pengembalian_rencana)
    {
        $tanggal_kembali = Carbon::parse($tanggal_kembali);
        $tgl_pengembalian_rencana = Carbon::parse($tgl_pengembalian_rencana);

        $hari_terlambat = $tanggal_kembali->diffInDays($tgl_pengembalian_rencana, false);

        return max(0, $hari_terlambat);
    }

    /**
     * Hitung total denda berdasarkan hari keterlambatan
     * 
     * @param int $hari_terlambat Jumlah hari keterlambatan
     * @return int Total denda dalam Rupiah
     */
    public static function hitungTotalDenda($hari_terlambat)
    {
        return $hari_terlambat * self::DENDA_PER_HARI;
    }

    /**
     * Format denda untuk tampilan
     * 
     * @param int $denda Jumlah denda dalam Rupiah
     * @return string Format denda dengan Rp
     */
    public static function formatDenda($denda)
    {
        return 'Rp ' . number_format($denda, 0, ',', '.');
    }

    /**
     * Cek apakah ada keterlambatan
     * 
     * @param string|Carbon $tanggal_kembali
     * @param string|Carbon $tgl_pengembalian_rencana
     * @return bool
     */
    public static function isTerlambat($tanggal_kembali, $tgl_pengembalian_rencana)
    {
        return self::hitungHariTerlambat($tanggal_kembali, $tgl_pengembalian_rencana) > 0;
    }

    /**
     * Dapatkan deskripsi keterlambatan
     * 
     * @param int $hari_terlambat
     * @param int $denda
     * @return string
     */
    public static function getDeskripsiTerlambat($hari_terlambat, $denda)
    {
        if ($hari_terlambat == 0) {
            return "Pengembalian tepat waktu";
        }

        $hari_text = $hari_terlambat == 1 ? "1 hari" : "{$hari_terlambat} hari";
        $denda_text = self::formatDenda($denda);

        return "Terlambat {$hari_text} - Denda: {$denda_text}";
    }

    /**
     * Dapatkan status denda berdasarkan jumlah
     * 
     * @param int $denda
     * @return string Status: 'tidak_ada', 'terbayar', 'sebagian', 'belum_bayar'
     */
    public static function getStatusDenda($denda)
    {
        if ($denda == 0) {
            return 'tidak_ada';
        }
        if ($denda < 0) {
            return 'terbayar';
        }

        return 'belum_bayar';
    }
}
