<?php

declare(strict_types=1);

spl_autoload_register(function ($class) {
    // 名前空間の区切りをディレクトリの区切りに変換
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
