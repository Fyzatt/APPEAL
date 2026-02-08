<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'id_kategori',
        'nama_alat',
        'jumlah_stok',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Adjust stock by a delta (positive to increase, negative to decrease).
     * Ensures jumlah_stok never goes below 0 and updates status accordingly.
     * Returns the new stock value.
     */
    public function adjustStock(int $delta): int
    {
        $new = $this->jumlah_stok + $delta;
        if ($new < 0) {
            $new = 0;
        }

        $this->jumlah_stok = $new;
        $this->status = $new > 0 ? 'tersedia' : 'tidak_tersedia';
        $this->save();

        return $this->jumlah_stok;
    }

    /**
     * Set absolute stock value and update status accordingly.
     */
    public function setStock(int $value): int
    {
        $value = max(0, $value);
        $this->jumlah_stok = $value;
        $this->status = $value > 0 ? 'tersedia' : 'tidak_tersedia';
        $this->save();

        return $this->jumlah_stok;
    }
}
