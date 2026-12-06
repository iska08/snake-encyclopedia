<?php

namespace App\Models\Management;

use App\Models\Concerns\HasLocalizedContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    use HasLocalizedContent;

    protected $table = 'galeris';

    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'url_gambar',
        'caption',
        'caption_en',
        'fotografer',
        'is_thumbnail',
    ];

    protected $casts = [
        'is_thumbnail' => 'boolean',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }
}
