<?php

namespace app\utils;

/**
 * RandomImage - Selecciona una imagen aleatoria de un directorio
 */
class RandomImage
{
    /**
     * Get a random image from the login directory
     *
     * @return string Path to random image
     */
    public static function getLoginBackground(): string
    {
        $imageDir = __DIR__ . '/../../public/assets/images/login';
        $publicPath = '/assets/images/login';

        if (!is_dir($imageDir)) {
            // Return default if directory doesn't exist
            return $publicPath . '/bg-1.webp';
        }

        $images = glob($imageDir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);

        if (empty($images)) {
            return $publicPath . '/bg-1.webp';
        }

        $randomImage = $images[array_rand($images)];
        $filename = basename($randomImage);

        return $publicPath . '/' . $filename;
    }
}
