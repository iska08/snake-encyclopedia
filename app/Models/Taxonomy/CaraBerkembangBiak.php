<?php

namespace App\Models\Taxonomy;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaraBerkembangBiak extends Model
{
    protected $table   = 'cara_berkembang_biaks';
    public $timestamps = false;

    protected $fillable = [
        'tipe_reproduksi',
        'deskripsi',
    ];

    public function ular(): HasMany
    {
        return $this->hasMany(Ular::class, 'reproduksi_id');
    }
}
