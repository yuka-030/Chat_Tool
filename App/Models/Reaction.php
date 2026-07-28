<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Reaction extends Model
{
    protected $table = 'message_reactions';

    /**
     * 同じユーザー・同じメッセージ・同じスタンプの組み合わせがあれば解除、無ければ追加
     */
    public function toggle(int $chatId, int $userId, int $stampId): void
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM {$this->table}
             WHERE chat_id = :chat_id AND user_id = :user_id AND stamp_id = :stamp_id"
        );
        $stmt->bindValue(':chat_id', $chatId, \PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':stamp_id', $stampId, \PDO::PARAM_INT);
        $stmt->execute();
        $existing = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($existing) {
            $del = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $del->bindValue(':id', $existing['id'], \PDO::PARAM_INT);
            $del->execute();
            return;
        }

        $ins = $this->pdo->prepare(
            "INSERT INTO {$this->table} (chat_id, user_id, stamp_id) VALUES (:chat_id, :user_id, :stamp_id)"
        );
        $ins->bindValue(':chat_id', $chatId, \PDO::PARAM_INT);
        $ins->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $ins->bindValue(':stamp_id', $stampId, \PDO::PARAM_INT);
        $ins->execute();
    }

    /**
     * 複数メッセージ分のリアクションを、スタンプごとに集計してまとめて取得する
     * 戻り値: [ chat_id => [ [stamp_id, image_path, count, reacted_by_me], ... ], ... ]
     */
    public function getReactionsForChats(array $chatIds, int $currentUserId): array
    {
        if (empty($chatIds)) {
            return [];
        }

        // IN句用にプレースホルダを動的に組み立てる
        $placeholders = implode(',', array_fill(0, count($chatIds), '?'));

        $sql = "SELECT message_reactions.chat_id, message_reactions.stamp_id, stamps.image_path,
                       COUNT(*) AS cnt,
                       SUM(CASE WHEN message_reactions.user_id = ? THEN 1 ELSE 0 END) AS mine
                FROM message_reactions
                JOIN stamps ON message_reactions.stamp_id = stamps.id
                WHERE message_reactions.chat_id IN ({$placeholders})
                GROUP BY message_reactions.chat_id, message_reactions.stamp_id";

        $stmt = $this->pdo->prepare($sql);
        // 先頭は currentUserId、その後にchatIdsを並べてバインド
        $stmt->bindValue(1, $currentUserId, \PDO::PARAM_INT);
        foreach (array_values($chatIds) as $i => $chatId) {
            $stmt->bindValue($i + 2, $chatId, \PDO::PARAM_INT);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[$row['chat_id']][] = [
                'stamp_id'   => (int)$row['stamp_id'],
                'image_path' => $row['image_path'],
                'count'      => (int)$row['cnt'],
                'reacted_by_me' => (int)$row['mine'] > 0,
            ];
        }
        return $result;
    }
}
