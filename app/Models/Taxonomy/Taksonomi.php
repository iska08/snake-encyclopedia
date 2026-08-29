<?php

namespace App\Models\Taxonomy;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taksonomi extends Model
{
    protected $table   = 'taksonomis';
    public $timestamps = false;

    protected $fillable = [
        'kerajaan',
        'filum',
        'kelas',
        'ordo',
        'subordo',
        'famili',
        'subfamili',
        'genus',
    ];

    public function ular(): HasMany
    {
        return $this->hasMany(Ular::class, 'taksonomi_id');
    }
}
