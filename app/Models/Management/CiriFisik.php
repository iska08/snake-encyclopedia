<?php

namespace App\Models\Management;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CiriFisik extends Model
{
    protected $table   = 'ciri_fisiks';
    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'panjang_rata_rata_cm',
        'panjang_maksimum_cm',
        'warna_dominan',
        'pola_tubuh',
        'bentuk_kepala',
        'bentuk_pupil',
        'ciri_khas_lain',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }
}
