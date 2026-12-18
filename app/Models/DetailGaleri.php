<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGaleri extends Model
{
    protected $table = 'detail_galeri';

    protected $fillable = [
        'galeri_id',
        'foto',
    ];

    public function galeri(): BelongsTo
    {
        return $this->belongsTo(Galeri::class, 'galeri_id');
    }
}
