<?php

namespace App\Models\Rescue;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UlarAlatRescue extends Pivot
{
    // Deklarasikan nama tabel secara eksplisit sesuai migrasi Anda
    protected $table = 'ular_alat_rescues';

    // Matikan timestamp jika migrasi tabel pivot tidak memakai created_at & updated_at
    public $timestamps = false;

    protected $fillable = [
        'ular_id',
        'alat_id',
    ];

    public function ular(): BelongsTo
    {
        return $this->belongsTo(Ular::class, 'ular_id');
    }

    public function alatRescue(): BelongsTo
    {
        return $this->belongsTo(AlatRescue::class, 'alat_id');
    }
}
