<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../Vendor/autoload.php';

use Core\Logger;

// -----------------------------------------------------------------
// エラー表示とログの設定
// 開発中は true、公開時は false にする
// -----------------------------------------------------------------
$isDebug = true;

ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// 警告・注意（Undefined array key など）をログに残す
set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    Logger::warning(sprintf('%s in %s on line %d', $message, $file, $line));

    // false を返すとPHP標準の表示もそのまま行われる
    return false;
});

// 捕捉されなかった例外をログに残す
set_exception_handler(function (\Throwable $e) use ($isDebug): void {
    Logger::error(sprintf(
        '%s: %s in %s on line %d',
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    ));

    http_response_code(500);

    if ($isDebug) {
        echo '<pre>' . htmlspecialchars((string)$e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo 'エラーが発生しました。時間をおいて再度お試しください。';
    }
});

// 致命的エラー（メモリ不足など）をログに残す
register_shutdown_function(function (): void {
    $error = error_get_last();

    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        Logger::error(sprintf(
            'FATAL %s in %s on line %d',
            $error['message'],
            $error['file'],
            $error['line']
        ));
    }
});

// -----------------------------------------------------------------
// アプリケーションの起動
// -----------------------------------------------------------------
$app = new Core\App();

$app->run();
