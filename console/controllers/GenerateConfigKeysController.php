<?php

namespace console\controllers;

use yii\console\Controller;
use yii\helpers\ArrayHelper;

class GenerateConfigKeysController extends Controller
{
    public function actionIndex(): void
    {
        $configs = [
            [
                'path' => '@client/config/main-local.php',
                'keys' => [
                    'components.request.cookieValidationKey' => 32,
                    'components.jwt.key' => 83,
                ]
            ],
            [
                'path' => '@manager/config/main-local.php',
                'keys' => [
                    'components.request.cookieValidationKey' => 32,
                    'components.jwt.key' => 83,
                ]
            ],
            [
                'path' => '@notary/config/main-local.php',
                'keys' => [
                    'components.request.cookieValidationKey' => 32,
                    'components.jwt.key' => 83,
                ]
            ],
            [
                'path' => '@client/config/params-local.php',
                'keys' => [
                    'jwt.id' => 53
                ]
            ],
            [
                'path' => '@manager/config/params-local.php',
                'keys' => [
                    'jwt.id' => 53
                ]
            ],
            [
                'path' => '@notary/config/params-local.php',
                'keys' => [
                    'jwt.id' => 53
                ]
            ]
        ];

        foreach ($configs as $config) {
            if (is_array($config)) {
                if (isset($config['path']) && isset($config['keys'])) {
                    $path = \Yii::getAlias($config['path']);
                    if (file_exists($path)) {
                        $this->processFile($path, $config['keys']);
                    }
                }
            }
        }

        $this->stdout("Keys generated successfully!\n");
    }

    protected function processFile($path, array $keysToGenerate): void
    {
        $config = require $path;
        $modified = false;

        foreach ($keysToGenerate as $keyPath => $length) {
            $parts = explode('.', $keyPath);
            $currentValue = ArrayHelper::getValue($config, $parts);

            if ($currentValue === '' || $currentValue === null) {
                $newKey = \Yii::$app->security->generateRandomString($length);
                ArrayHelper::setValue($config, $parts, $newKey);
                $modified = true;
                $this->stdout("Generated key for {$keyPath} in $path\n");
            }
        }

        if ($modified) {
            $content = $this->formatConfig($config);
            file_put_contents($path, $content);
        }
    }

    protected function formatConfig($config): string
    {
        $content = "<?php\n\nreturn [\n";
        $content .= $this->formatArray($config, 1);
        $content .= "\n];\n";  // Фиксим проблему с закрывающей скобкой
        return $content;
    }

    protected function formatArray($array, $indentLevel): string
    {
        if (empty($array)) {
            return str_repeat('    ', $indentLevel) . '// ...';
        }

        $lines = [];
        $indent = str_repeat('    ', $indentLevel);
        $isList = $this->isIndexedArray($array);

        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $entry = $isList
                    ? "["
                    : "'{$key}' => [";
                $lines[] = "{$indent}{$entry}";
                $lines[] = $this->formatArray($value, $indentLevel + 1);
                $lines[] = "{$indent}],";
            } else {
                $lines[] = $isList
                    ? "{$indent}" . var_export($value, true) . ","
                    : "{$indent}'{$key}' => " . var_export($value, true) . ",";
            }
        }

        // Убираем лишнюю запятую у последнего элемента
        $lastLine = count($lines) - 1;
        if (str_ends_with($lines[$lastLine], ',')) {
            $lines[$lastLine] = substr($lines[$lastLine], 0, -1);
        }

        return implode("\n", $lines);
    }

    protected function isIndexedArray($array): bool
    {
        if (empty($array)) {
            return false;
        }
        return array_keys($array) === range(0, count($array) - 1);
    }
}