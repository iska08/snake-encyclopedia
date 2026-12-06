<?php

namespace App\Models\Management;

use App\Models\Concerns\HasLocalizedContent;
use App\Models\Rescue\AlatRescue;
use App\Models\Rescue\UlarAlatRescue;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Ular extends Model
{
    use HasLocalizedContent;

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
        'deskripsi_umum_en',
    ];

    public function getDisplayNameAttribute(): string
    {
        return app()->isLocale('en')
            ? ($this->nama_inggris ?: $this->nama_ilmiah)
            : $this->nama_lokal;
    }

    protected static function booted(): void
    {
        static::creating(function (Ular $ular): void {
            $baseSlug = Str::slug($ular->nama_ilmiah ?: $ular->nama_lokal);
            $baseSlug = $baseSlug !== '' ? $baseSlug : 'ular';
            $slug = $baseSlug;

            while (static::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.Str::lower(Str::random(8));
            }

            $ular->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function taksonomi(): BelongsTo
    {
        return $this->belongsTo(Taksonomi::class, 'taksonomi_id');
    }

    public function tingkatBisa(): BelongsTo
    {
        return $this->belongsTo(TingkatBisa::class, 'tingkat_bisa_id');
    }

    public function caraBerkembangBiak(): BelongsTo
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

    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class, 'ular_id');
    }

    public function alatRescues(): BelongsToMany
    {
        return $this->belongsToMany(AlatRescue::class, 'ular_alat_rescues', 'ular_id', 'alat_id')->using(UlarAlatRescue::class);
    }
}
