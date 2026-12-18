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
    ];

    public static function forPublicPage(string $slug): ?array
    {
        $data = config('organisasi.'.$slug);
        if (! is_array($data)) {
            return null;
        }

        $organisasi = static::where('slug', $slug)->first();
        if ($organisasi) {
            $data['nama'] = $organisasi->nama;
            $data['deskripsi'] = $organisasi->deskripsi;
        }

        return $data;
    }

    public static function allForPublicPage(): array
    {
        $data = config('organisasi');
        $organisasi = static::whereIn('slug', array_keys($data))->get()->keyBy('slug');

        foreach ($data as $slug => &$item) {
            $record = $organisasi->get($slug);
            if ($record) {
                $item['nama'] = $record->nama;
                $item['deskripsi'] = $record->deskripsi;
            }
        }
        unset($item);

        return $data;
    }
}
