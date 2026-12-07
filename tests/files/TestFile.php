<?php

namespace Tests\files;

use App\Service\External\FilePaths;

class TestFile
{
    public static function getImage1Jpg(): string
    {
        return self::getPath('image1.jpg');
    }

    public static function getImage2Jpg(): string
    {
        return self::getPath('image2.jpg');
    }

    public static function getImage3HEIC(): string
    {
        return self::getPath('image3.HEIC');
    }

    public static function getImage4heif(): string
    {
        return self::getPath('image4.heif');
    }

    public static function getImage5gif(): string
    {
        return self::getPath('image5.gif');
    }

    private static function getPath(string $fileName): string
    {
        $testFilePath = FilePaths::getTestsPath("files/$fileName");
        $tempFIlePath = FilePaths::getFilesPath($fileName);

        if (!copy($testFilePath, $tempFIlePath)) {
            throw new \Exception("Cannot copy $testFilePath to $tempFIlePath.");
        }

        return $tempFIlePath;
    }
}
