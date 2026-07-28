<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Favorite extends Model
{
    protected $table = 'favorites';

    /**
     * お気に入りの追加/解除を切り替える
     * 戻り値: true = 追加された(お気に入り状態), false = 解除された
     */
    public function toggle(int $userId, int $chatId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM {$this->table} WHERE user_id = :user_id AND chat_id = :chat_id"
        );
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':chat_id', $chatId, \PDO::PARAM_INT);
        $stmt->execute();
        $existing = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($existing) {
            $del = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $del->bindValue(':id', $existing['id'], \PDO::PARAM_INT);
            $del->execute();
            return false;
        }

        $ins = $this->pdo->prepare(
            "INSERT INTO {$this->table} (user_id, chat_id) VALUES (:user_id, :chat_id)"
        );
        $ins->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $ins->bindValue(':chat_id', $chatId, \PDO::PARAM_INT);
        $ins->execute();
        return true;
    }

    /**
     * ログインユーザーがお気に入りにしたメッセージIDの一覧(高速判定用)
     */
    public function getFavoriteChatIds(int $userId): array
    {
        $stmt = $this->pdo->prepare("SELECT chat_id FROM {$this->table} WHERE user_id = :user_id");
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();
        return array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'chat_id');
    }

    /**
     * お気に入り一覧ページ用に、メッセージ本文・投稿者・ルーム名まで含めて取得
     */
    public function getFavoritesByUser(int $userId): array
    {
        $sql = "SELECT chats.id, chats.chat, chats.stamp_id, chats.room_id, chats.created_at,
                       users.name AS user_name, rooms.name AS room_name,
                       stamps.image_path AS stamp_image
                FROM {$this->table}
                JOIN chats ON favorites.chat_id = chats.id
                JOIN users ON chats.user_id = users.id
                JOIN rooms ON chats.room_id = rooms.id
                LEFT JOIN stamps ON chats.stamp_id = stamps.id
                WHERE favorites.user_id = :user_id
                ORDER BY favorites.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
