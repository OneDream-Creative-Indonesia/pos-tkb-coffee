<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MenuImageService
{
    private const UPLOAD_DIR = 'uploads/menus';
    private const MAX_DIMENSION = 600;
    private const JPEG_QUALITY = 75;

    /**
     * Upload foto menu, ubah nama menjadi acak, resize & kompres menggunakan GD.
     * Disimpan langsung di public/uploads/menus agar langsung berjalan di Hostinger.
     */
    public function storeCompressed(UploadedFile $file): string
    {
        $targetDir = public_path(self::UPLOAD_DIR);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $randomName = Str::lower(Str::random(32)) . '.jpg';
        $relativePath = self::UPLOAD_DIR . '/' . $randomName;
        $fullPath = $targetDir . DIRECTORY_SEPARATOR . $randomName;

        $rawData = @file_get_contents($file->getRealPath());
        $srcImage = $rawData ? @imagecreatefromstring($rawData) : false;

        if ($srcImage === false) {
            // Fallback jika GD tidak bisa decode format tertentu: tetap simpan dengan nama acak
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fallbackName = Str::lower(Str::random(32)) . '.' . $ext;
            $file->move($targetDir, $fallbackName);
            return self::UPLOAD_DIR . '/' . $fallbackName;
        }

        $origWidth = imagesx($srcImage);
        $origHeight = imagesy($srcImage);

        // Hitung dimensi baru secara proporsional (maks 600x600)
        $newWidth = $origWidth;
        $newHeight = $origHeight;

        if ($origWidth > self::MAX_DIMENSION || $origHeight > self::MAX_DIMENSION) {
            $ratio = min(self::MAX_DIMENSION / $origWidth, self::MAX_DIMENSION / $origHeight);
            $newWidth = max(1, (int) round($origWidth * $ratio));
            $newHeight = max(1, (int) round($origHeight * $ratio));
        }

        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        // Background putih agar gambar PNG/WebP transparan tidak menjadi hitam saat dikompres ke JPEG
        $white = imagecolorallocate($dstImage, 255, 255, 255);
        imagefill($dstImage, 0, 0, $white);

        imagecopyresampled(
            $dstImage,
            $srcImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $origWidth,
            $origHeight
        );

        imageinterlace($dstImage, true);
        imagejpeg($dstImage, $fullPath, self::JPEG_QUALITY);

        imagedestroy($srcImage);
        imagedestroy($dstImage);

        return $relativePath;
    }

    public function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $clean = ltrim($relativePath, '/');
        if (str_starts_with($clean, self::UPLOAD_DIR . '/')) {
            $fullPath = public_path($clean);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
