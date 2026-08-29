<?php

namespace App\Models\Taxonomy;

use App\Models\Management\Ular;
use App\Models\Taxonomy\PenangananGigitan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TingkatBisa extends Model
{
    protected $table   = 'tingkat_bisas';
    public $timestamps = false;

    protected $fillable = [
        'kategori',
        'tipe_racun',
        'deskripsi_efek',
    ];

    public function ular(): HasMany
    {
        return $this->hasMany(Ular::class, 'tingkat_bisa_id');
    }

    public function penangananGigitan(): HasOne
    {
        return $this->hasOne(PenangananGigitan::class, 'tingkat_bisa_id');
    }
}
