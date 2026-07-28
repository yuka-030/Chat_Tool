<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected $table = 'users';

    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function findByName($name)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE name LIKE :name");
        $stmt->bindValue(':name', "%{$name}%", \PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * プロフィール編集用: 渡された項目だけをUPDATEする(パスワード未入力なら更新しない)
     */
    public function updateProfile(int $id, array $fields): bool
    {
        if (empty($fields)) {
            return true;
        }

        $set = implode(', ', array_map(fn ($k) => "{$k} = :{$k}", array_keys($fields)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        foreach ($fields as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }
}
