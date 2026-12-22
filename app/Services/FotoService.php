<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use InvalidArgumentException;

class FotoService
{
    public const MAX_WIDTH = 512;
    public const MAX_HEIGHT = 512;

    public static function prosesDanSimpanFoto(UploadedFile $file): string
    {
        $maxBytes = (int) env('MAX_UPLOAD_MB', 2) * 1024 * 1024;
        if ($file->getSize() > $maxBytes) {
            throw new InvalidArgumentException('Ukuran foto melebihi batas maksimum ' . env('MAX_UPLOAD_MB', 2) . ' MB.');
        }

        $mime = $file->getMimeType();
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true)) {
            throw new InvalidArgumentException('Format foto harus JPG, PNG, atau WEBP.');
        }

        $rawPath = $file->getRealPath();
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($rawPath),
            'image/png' => @imagecreatefrompng($rawPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($rawPath) : false,
            default => false,
        };

        if (!$src) {
            throw new InvalidArgumentException('File gambar tidak valid atau rusak.');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $ratio = min(self::MAX_WIDTH / $origW, self::MAX_HEIGHT / $origH, 1.0);
        $newW = max(1, (int) round($origW * $ratio));
        $newH = max(1, (int) round($origH * $ratio));

        $dst = imagecreatetruecolor($newW, $newH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        $dir = public_path('uploads/pemain');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = Str::uuid()->toString() . '.jpg';
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        imagejpeg($dst, $fullPath, 88);

        imagedestroy($src);
        imagedestroy($dst);

        return '/uploads/pemain/' . $filename;
    }

    public static function hapusFileFoto(?string $fotoPath): void
    {
        if (!$fotoPath || !str_starts_with($fotoPath, '/uploads/')) {
            return;
        }
        $fullPath = public_path(ltrim($fotoPath, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
