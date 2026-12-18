<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoOrganisasi extends Model
{
    protected $table = 'foto_organisasi';

    protected $fillable = [
        'organisasi',
        'foto',
        'is_hidden',
    ];
}
