<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Setting
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllMap(): array
    {
        $rows = $this->db->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }

    public function set(string $key, ?string $value): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value)
             VALUES (:key, :val)
             ON DUPLICATE KEY UPDATE setting_value = :val2'
        );
        $stmt->execute([
            'key' => $key,
            'val' => $value,
            'val2' => $value,
        ]);
    }
}