<?php

namespace App\Models;

use Core\Model;

class Chat extends Model
{
    protected $table = 'chats';

    /**
     * 特定のチャットルームのメッセージ一覧を、投稿者・スタンプ情報付きで取得する
     */
    public function getMessagesByRoomId($room_id)
    {
        $sql = "SELECT chats.id, chats.room_id, chats.user_id, chats.chat, chats.stamp_id, chats.created_at,
                       users.name AS user_name, users.icon AS user_icon,
                       stamps.image_path AS stamp_image
                FROM {$this->table}
                JOIN users ON chats.user_id = users.id
                LEFT JOIN stamps ON chats.stamp_id = stamps.id
                WHERE chats.room_id = :room_id
                ORDER BY chats.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $room_id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * キーワードでルーム内メッセージを検索する(本文一致のみ、スタンプ投稿は対象外)
     */
    public function searchByKeyword($room_id, $keyword)
    {
        $sql = "SELECT chats.id, chats.room_id, chats.user_id, chats.chat, chats.stamp_id, chats.created_at,
                       users.name AS user_name, users.icon AS user_icon,
                       stamps.image_path AS stamp_image
                FROM {$this->table}
                JOIN users ON chats.user_id = users.id
                LEFT JOIN stamps ON chats.stamp_id = stamps.id
                WHERE chats.room_id = :room_id AND chats.chat LIKE :keyword
                ORDER BY chats.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $room_id, \PDO::PARAM_INT);
        $stmt->bindValue(':keyword', '%' . $keyword . '%', \PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * 日付でルーム内メッセージを検索する(YYYY-MM-DD形式で1日分)
     */
    public function searchByDate($room_id, $date)
    {
        $sql = "SELECT chats.id, chats.room_id, chats.user_id, chats.chat, chats.stamp_id, chats.created_at,
                       users.name AS user_name, users.icon AS user_icon,
                       stamps.image_path AS stamp_image
                FROM {$this->table}
                JOIN users ON chats.user_id = users.id
                LEFT JOIN stamps ON chats.stamp_id = stamps.id
                WHERE chats.room_id = :room_id AND DATE(chats.created_at) = :date
                ORDER BY chats.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $room_id, \PDO::PARAM_INT);
        $stmt->bindValue(':date', $date, \PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * 新しいチャットメッセージを投稿(保存)する
     * $stampId が指定されていれば「スタンプそのものの投稿」、なければ通常のテキスト投稿
     */
    public function createMessage($room_id, $user_id, $chat_text, $stampId = null)
    {
        $sql = "INSERT INTO {$this->table} (room_id, user_id, chat, stamp_id) 
                VALUES (:room_id, :user_id, :chat, :stamp_id)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $room_id, \PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $user_id, \PDO::PARAM_INT);
        $stmt->bindValue(':chat', $chat_text, \PDO::PARAM_STR);
        if ($stampId === null) {
            $stmt->bindValue(':stamp_id', null, \PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':stamp_id', $stampId, \PDO::PARAM_INT);
        }

        return $stmt->execute();
    }

    /**
     * ポーリング用: 指定したID以降の新着メッセージだけ取得する
     */
    public function getMessagesAfter($room_id, $lastId)
    {
        $sql = "SELECT chats.id, chats.room_id, chats.user_id, chats.chat, chats.stamp_id, chats.created_at,
                       users.name AS user_name, users.icon AS user_icon,
                       stamps.image_path AS stamp_image
                FROM {$this->table}
                JOIN users ON chats.user_id = users.id
                LEFT JOIN stamps ON chats.stamp_id = stamps.id
                WHERE chats.room_id = :room_id AND chats.id > :last_id
                ORDER BY chats.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':room_id', $room_id, \PDO::PARAM_INT);
        $stmt->bindValue(':last_id', $lastId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * メッセージIDから、そのメッセージが属するルームIDを取得する
     * (お気に入り・リアクション操作後にどのルームへ戻ればいいか判定するために使う)
     */
    public function getRoomIdByChatId($chatId)
    {
        $stmt = $this->pdo->prepare("SELECT room_id FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $chatId, \PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? (int)$row['room_id'] : null;
    }
}
