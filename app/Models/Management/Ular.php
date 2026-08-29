<?php

namespace App\Models\Management;

use App\Models\Management\CiriFisik;
use App\Models\Management\Galeri;
use App\Models\Management\Habitat;
use App\Models\Management\UlarAlatRescue;
use App\Models\Rescue\AlatRescue;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ular extends Model
{
    protected $table = 'ulars';

    protected $fillable = [
        'taksonomi_id',
        'tingkat_bisa_id',
        'reproduksi_id',
        'author_id',
        'nama_lokal',
        'nama_ilmiah',
        'nama_inggris',
        'status_konservasi',
        'deskripsi_umum',
    ];

    public function taksonomi(): BelongsTo
    {
        return $this->belongsTo(Taksonomi::class, 'taksonomi_id');
    }

    public function tingkatBisa(): BelongsTo
    {
        return $this->belongsTo(TingkatBisa::class, 'tingkat_bisa_id');
    }

    public function reproduksi(): BelongsTo
    {
        return $this->belongsTo(CaraBerkembangBiak::class, 'reproduksi_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function ciriFisik(): HasOne
    {
        return $this->hasOne(CiriFisik::class, 'ular_id');
    }

    public function habitat(): HasOne
    {
        return $this->hasOne(Habitat::class, 'ular_id');
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'ular_id');
    }

    public function alatRescue(): BelongsToMany
    {
        return $this->belongsToMany(AlatRescue::class, 'ular_alat_rescue', 'ular_id', 'alat_id')->using(UlarAlatRescue::class);
    }
}
