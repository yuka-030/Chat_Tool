<?php

namespace App\Models;

use Core\Model;

class Room extends Model
{
    protected $table = 'rooms';

    /**
     * すべてのチャットルームの一覧を取得する
     */
    public function getAllRooms()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * 特定の部屋の情報を1件だけ取得する
     */
    public function getRoomById($room_id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $room_id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
