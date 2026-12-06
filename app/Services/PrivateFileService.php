<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Penyimpanan berkas privat di storage/app/private/{folder}
 * agar tidak dapat diakses langsung melalui URL publik tanpa autentikasi & otorisasi.
 */
class PrivateFileService
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $filename = time() . '_' . $file->hashName();
        Storage::disk('local')->putFileAs('private/' . $folder, $file, $filename);

        return $filename;
    }

    /**
     * Cari berkas di storage/app/private/{folder} terlebih dahulu;
     * fallback ke public/uploads/{folder} untuk berkas lama sebelum migrasi.
     */
    public static function resolvePath(string $folder, ?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }

        $safeName = basename($filename);
        $privatePath = storage_path('app/private/' . $folder . '/' . $safeName);
        if (file_exists($privatePath)) {
            return $privatePath;
        }

        $legacyPath = public_path('uploads/' . $folder . '/' . $safeName);
        if (file_exists($legacyPath)) {
            return $legacyPath;
        }

        return null;
    }

    public static function romanMonth(int $month): string
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        return $map[$month] ?? 'I';
    }
}
