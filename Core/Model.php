<?php

namespace Core;

use PDO;
use PDOException;

class Model
{
    protected $table;
    protected $pdo;

    public function __construct()
    {
        try {
            $config = require __DIR__ . '/../config.php';

            $pdo = new \PDO($config['dsn'], $config['user'], $config['password']);

            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            $this->pdo = $pdo;

        } catch (\PDOException $e) {
            // 画面にエラー詳細を出さず、ログに残して処理を止める
            error_log($e->getMessage());
            http_response_code(500);
            exit('データベース接続エラーが発生しました。');
        }
    }

    public function findAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt ->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }

        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $set = implode(', ', array_map(function ($k) {
            return "{$k} = :{$k}";
        }, array_keys($data)));

        $sql = "UPDATE {$this->table} SET {$set} WHERE id = :id";
        // $sql "UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id"
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id;

        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
