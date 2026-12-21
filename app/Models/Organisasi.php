<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    protected $table = 'organisasi';

    protected $fillable = [
        'slug',
        'nama',
        'deskripsi',
        'ikon',
    ];

    public static function forPublicPage(string $slug): ?array
    {
        $data = config('organisasi.'.$slug);
        $organisasi = static::where('slug', $slug)->first();

        if (! is_array($data) && ! $organisasi) {
            return null;
        }

        $data = is_array($data) ? $data : [
            'nama' => '',
            'deskripsi' => '',
            'ikon' => 'fa-users',
            'gambar' => [],
        ];

        if ($organisasi) {
            $data['nama'] = $organisasi->nama;
            $data['deskripsi'] = $organisasi->deskripsi;
            $data['ikon'] = $organisasi->ikon ?: ($data['ikon'] ?? 'fa-users');
        }

        return $data;
    }

    public static function allForPublicPage(): array
    {
        $data = config('organisasi');
        $organisasi = static::all();

        foreach ($organisasi as $record) {
            if (isset($data[$record->slug])) {
                $data[$record->slug]['nama'] = $record->nama;
                $data[$record->slug]['deskripsi'] = $record->deskripsi;
                $data[$record->slug]['ikon'] = $record->ikon ?: $data[$record->slug]['ikon'];
            } else {
                $data[$record->slug] = [
                    'nama' => $record->nama,
                    'deskripsi' => $record->deskripsi,
                    'ikon' => $record->ikon ?: 'fa-users',
                    'gambar' => [],
                ];
            }
        }

        return $data;
    }
}
