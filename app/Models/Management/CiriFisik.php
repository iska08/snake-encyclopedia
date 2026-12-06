<?php

namespace App\Models\Management;

use App\Models\Concerns\HasLocalizedContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CiriFisik extends Model
{
    use HasLocalizedContent;

    protected $table = 'ciri_fisiks';

    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'panjang_rata_rata_cm',
        'panjang_maksimum_cm',
        'warna_dominan',
        'warna_dominan_en',
        'pola_tubuh',
        'pola_tubuh_en',
        'bentuk_kepala',
        'bentuk_kepala_en',
        'bentuk_pupil',
        'ciri_khas_lain',
        'ciri_khas_lain_en',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }
}
