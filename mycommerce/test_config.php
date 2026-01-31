<?php
echo "🔍 Revisando archivos en config/ ...\n\n";

$path = __DIR__ . '/config';
foreach (glob($path . '/*.php') as $file) {
    $name = basename($file);
    echo "➡️  Revisando $name ... ";

    try {
        $value = include $file;
        if (!is_array($value)) {
            echo "❌ ERROR: devuelve " . gettype($value) . "\n";
        } else {
            echo "✅ OK\n";
        }
    } catch (Throwable $e) {
        echo "💥 ERROR: " . $e->getMessage() . "\n";
    }
}
