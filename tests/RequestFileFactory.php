<?php

namespace Tests;

use App\Service\External\Files\FileInfo;

class RequestFileFactory
{
    /**
     * @param string $path
     * @param string $inputName
     * @return void
     * @throws \Exception
     */
    public static function createFile(string $path, string $inputName = 'files'): void
    {
        $pathInfo = new FileInfo($path);

        $_FILES[$inputName] = [
            'name' => $pathInfo->getBasename(),
            'full_path' => $pathInfo->getBasename(),
            'type' => $pathInfo->getMimeType(),
            'tmp_name' => $pathInfo->getAbsolutePath(),
            'error' => 0,
            'size' => $pathInfo->getSize()
        ];
    }

    /**
     * @param array $paths
     * @param string $inputName
     * @return void
     * @throws \Exception
     */
    public static function createFiles(array $paths, string $inputName = 'files'): void
    {
        $build = function (array $input) use (&$build) {
            $output = [];

            foreach ($input as $key => $value) {
                if (is_array($value)) {
                    $output[$key] = $build($value);
                } else {
                    $fileInfo = new FileInfo($value);
                    $output[$key] = [
                        'name' => $fileInfo->getBasename(),
                        'full_path' => $fileInfo->getBasename(),
                        'type' => $fileInfo->getMimeType(),
                        'tmp_name' => $fileInfo->getAbsolutePath(),
                        'error' => 0,
                        'size' => $fileInfo->getSize(),
                    ];
                }
            }

            return $output;
        };

        $flat = $build($paths);

        $extractField = function (string $field) use (&$flat, &$extractField) {
            $walker = function ($node) use (&$walker, $field) {
                if (is_array($node) && isset($node[$field])) {
                    return $node[$field];
                }

                if (is_array($node)) {
                    $result = [];
                    foreach ($node as $k => $v) {
                        $result[$k] = $walker($v);
                    }
                    return $result;
                }

                return null;
            };

            return $walker($flat);
        };

        $files = [
            'name' => $extractField('name'),
            'full_path' => $extractField('full_path'),
            'type' => $extractField('type'),
            'tmp_name' => $extractField('tmp_name'),
            'error' => $extractField('error'),
            'size' => $extractField('size'),
        ];

        $_FILES[$inputName] = $files;
    }
}
