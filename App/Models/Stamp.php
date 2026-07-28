<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Stamp extends Model
{
    protected $table = 'stamps';

    // スタンプピッカーに表示する一覧
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id ASC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
