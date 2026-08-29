<?php

namespace App\Models\Management;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Habitat extends Model
{
    protected $table   = 'habitats';
    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'tipe_habitat',
        'wilayah_penyebaran',
        'ketinggian_mdpl',
        'aktivitas',
        'makanan_utama',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }
}
