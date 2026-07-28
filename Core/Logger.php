<?php

declare(strict_types=1);

namespace Core;

/**
 * ログ出力クラス
 *
 * logs/ ディレクトリに日付ごとのファイルを作成して追記する。
 *   logs/error-2026-07-28.log  … PHPのエラー・例外
 *   logs/audit-2026-07-28.log  … ログインなど重要操作の記録
 *
 * 使い方:
 *   Logger::error('DBに接続できませんでした');
 *   Logger::audit('LOGIN_SUCCESS', 'user_id=' . $user['id']);
 */
class Logger
{
    /** ログの保存先ディレクトリ */
    private const LOG_DIR = __DIR__ . '/../logs';

    /** ログを保持する日数（これより古いファイルは自動削除する） */
    private const RETENTION_DAYS = 30;

    /**
     * エラーログを記録する
     */
    public static function error(string $message): void
    {
        self::write('error', 'ERROR', $message);
    }

    /**
     * 警告レベルのログを記録する
     */
    public static function warning(string $message): void
    {
        self::write('error', 'WARNING', $message);
    }

    /**
     * 監査ログを記録する
     * $action には LOGIN_SUCCESS / LOGIN_FAILED などの識別子を渡す
     */
    public static function audit(string $action, string $detail = ''): void
    {
        $message = $detail === '' ? $action : $action . ' ' . $detail;
        self::write('audit', 'AUDIT', $message);
    }

    /**
     * 実際にファイルへ書き込む
     */
    private static function write(string $type, string $level, string $message): void
    {
        if (!is_dir(self::LOG_DIR)) {
            // 作成に失敗してもアプリを止めない
            @mkdir(self::LOG_DIR, 0755, true);
        }

        $file = self::LOG_DIR . '/' . $type . '-' . date('Y-m-d') . '.log';

        $line = sprintf(
            "[%s] %s ip=%s user=%s %s%s",
            date('Y-m-d H:i:s'),
            $level,
            self::clientIp(),
            self::currentUserId(),
            self::sanitize($message),
            PHP_EOL
        );

        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);

        self::cleanup();
    }

    /**
     * 保持期間を過ぎた古いログファイルを削除する
     * 毎回全件チェックすると重いので、1日1回だけ実行する
     */
    private static function cleanup(): void
    {
        $marker = self::LOG_DIR . '/.last_cleanup';

        // 今日すでに実行済みなら何もしない
        if (is_file($marker) && date('Y-m-d', (int)filemtime($marker)) === date('Y-m-d')) {
            return;
        }

        @touch($marker);

        $limit = time() - (self::RETENTION_DAYS * 24 * 60 * 60);

        foreach (glob(self::LOG_DIR . '/*.log') ?: [] as $path) {
            if (filemtime($path) < $limit) {
                @unlink($path);
            }
        }
    }

    /**
     * アクセス元のIPアドレスを取得する
     */
    private static function clientIp(): string
    {
        return (string)($_SERVER['REMOTE_ADDR'] ?? '-');
    }

    /**
     * ログイン中ならユーザーIDを返す
     */
    private static function currentUserId(): string
    {
        return isset($_SESSION['user_id']) ? (string)$_SESSION['user_id'] : '-';
    }

    /**
     * 改行を除去してログを1行に保つ（ログ偽装対策）
     */
    private static function sanitize(string $message): string
    {
        return str_replace(["\r", "\n"], ' ', $message);
    }
}
