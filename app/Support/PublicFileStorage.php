<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PublicFileStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        if (! $this->usesSupabase()) {
            $path = $file->store($directory, 'public');

            if ($path === false) {
                throw new RuntimeException('File gagal disimpan.');
            }

            return $path;
        }

        $extension = $file->guessExtension();
        $path = trim($directory, '/').'/'.Str::uuid().($extension ? '.'.$extension : '');
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('File gagal dibaca untuk diunggah.');
        }

        Http::timeout(30)
            ->withToken($this->serviceRoleKey())
            ->withHeaders([
                'apikey' => $this->serviceRoleKey(),
                'Content-Type' => $mimeType,
                'x-upsert' => 'false',
            ])
            ->withBody($contents, $mimeType)
            ->post($this->objectUrl($path))
            ->throw();

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path === null) {
            return;
        }

        if ($this->usesSupabase()) {
            Http::timeout(30)
                ->withToken($this->serviceRoleKey())
                ->withHeaders(['apikey' => $this->serviceRoleKey()])
                ->delete($this->bucketUrl(), ['prefixes' => [$path]])
                ->throw();

            return;
        }

        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gagal menghapus file.');
        }
    }

    public function url(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        if (! $this->usesSupabase()) {
            return Storage::disk('public')->url($path);
        }

        $publicUrl = rtrim(
            config('filesystems.supabase_storage.public_url')
                ?: $this->supabaseUrl().'/storage/v1/object/public/'.rawurlencode($this->bucket()),
            '/'
        );

        return $publicUrl.'/'.implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    }

    private function usesSupabase(): bool
    {
        return config('filesystems.disks.public.driver') === 'supabase';
    }

    private function objectUrl(string $path): string
    {
        return $this->bucketUrl().'/'.implode('/', array_map('rawurlencode', explode('/', $path)));
    }

    private function bucketUrl(): string
    {
        return $this->supabaseUrl().'/storage/v1/object/'.rawurlencode($this->bucket());
    }

    private function supabaseUrl(): string
    {
        $url = config('filesystems.supabase_storage.url');
        if (! is_string($url) || $url === '') {
            throw new RuntimeException('SUPABASE_URL wajib diatur untuk penyimpanan Supabase.');
        }

        return rtrim($url, '/');
    }

    private function bucket(): string
    {
        $bucket = config('filesystems.supabase_storage.bucket');
        if (! is_string($bucket) || $bucket === '') {
            throw new RuntimeException('SUPABASE_STORAGE_BUCKET wajib diatur untuk penyimpanan Supabase.');
        }

        return $bucket;
    }

    private function serviceRoleKey(): string
    {
        $key = config('filesystems.supabase_storage.service_role_key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('SUPABASE_SERVICE_ROLE_KEY wajib diatur untuk penyimpanan Supabase.');
        }

        return $key;
    }
}
