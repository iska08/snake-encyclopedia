<?php

namespace App\Models\Management;

use Illuminate\Database\Eloquent\Model;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Rescue\AlatRescue;
use App\Models\Rescue\UlarAlatRescue;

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
        'deskripsi_umum'
    ];

    public function taksonomi()
    {
        return $this->belongsTo(Taksonomi::class, 'taksonomi_id');
    }

    public function tingkatBisa()
    {
        return $this->belongsTo(TingkatBisa::class, 'tingkat_bisa_id');
    }

    public function caraBerkembangBiak()
    {
        return $this->belongsTo(CaraBerkembangBiak::class, 'reproduksi_id');
    }

    public function ciriFisik()
    {
        return $this->hasOne(CiriFisik::class, 'ular_id');
    }

    public function habitat()
    {
        return $this->hasOne(Habitat::class, 'ular_id');
    }

    public function galeris()
    {
        return $this->hasMany(Galeri::class, 'ular_id');
    }

    public function alatRescues()
    {
        return $this->belongsToMany(AlatRescue::class, 'ular_alat_rescue', 'ular_id', 'alat_id')->using(UlarAlatRescue::class);
    }
}
