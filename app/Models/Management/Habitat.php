<?php

namespace App\Models\Management;

use App\Models\Concerns\HasLocalizedContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Habitat extends Model
{
    use HasLocalizedContent;

    protected $table = 'habitats';

    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'tipe_habitat',
        'tipe_habitat_en',
        'wilayah_penyebaran',
        'wilayah_penyebaran_en',
        'ketinggian_mdpl',
        'ketinggian_mdpl_en',
        'aktivitas',
        'makanan_utama',
        'makanan_utama_en',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }
}
