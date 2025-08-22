<?php

require __DIR__ . '/vendor/autoload.php';

// load helper env() dari Illuminate\Support
if (!function_exists('env')) {
    function env($key, $default = null)
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

$configPath = __DIR__ . '/config';

foreach (glob($configPath . '/*.php') as $file) {
    try {
        $config = include $file;

        if (!is_array($config)) {
            echo "⚠️ File config bermasalah: " . basename($file) . " -> ";
            var_export($config);
            echo PHP_EOL;
        }
    } catch (Throwable $e) {
        echo "💥 Error saat load " . basename($file) . ": " . $e->getMessage() . PHP_EOL;
    }
}

echo "✅ Selesai cek config\n";
