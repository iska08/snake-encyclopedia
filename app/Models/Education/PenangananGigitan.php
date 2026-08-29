<?php

namespace App\Models\Education;

use App\Models\Taxonomy\TingkatBisa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenangananGigitan extends Model
{
    protected $table   = 'penanganan_gigitans';
    public $timestamps = false;

    protected $fillable = [
        'tingkat_bisa_id',
        'langkah_pertolongan_pertama',
        'tindakan_terlarang',
        'gejala_klinis',
        'penanganan_medis_lanjutan',
    ];

    public function tingkatBisa(): BelongsTo
    {
        return $this->belongsTo(TingkatBisa::class, 'tingkat_bisa_id');
    }
}
