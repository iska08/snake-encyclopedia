<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AlatRescue extends Model
{
    protected $table   = 'alat_rescues';
    public $timestamps = false;

    protected $fillable = [
        'nama_alat',
        'fungsi',
        'spesifikasi_keamanan',
        'rekomendasi_penggunaan',
        'gambar_alat',
    ];

    public function ular(): BelongsToMany
    {
        return $this->belongsToMany(Ular::class, 'ular_alat_rescue', 'alat_id', 'ular_id')->using(UlarAlatRescue::class);
    }
}
