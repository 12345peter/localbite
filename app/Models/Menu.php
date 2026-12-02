<?php
namespace App\Models;

use App\Core\Database;

class Menu
{
    public function active(): array
    {
        return Database::connection()->query("SELECT * FROM menu_items WHERE active=1 ORDER BY name")->fetchAll();
    }

    public function all(): array
    {
        return Database::connection()->query("SELECT * FROM menu_items ORDER BY created_at DESC")->fetchAll();
    }

    public function findMany(array $ids): array
    {
        if (!$ids) return [];
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::connection()->prepare("SELECT * FROM menu_items WHERE active=1 AND id IN ($marks)");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public function create(string $name, string $description, int $price): void
    {
        $stmt = Database::connection()->prepare("INSERT INTO menu_items(name,description,price,active) VALUES(?,?,?,1)");
        $stmt->execute([$name, $description, $price]);
    }

    public function toggle(int $id): void
    {
        $stmt = Database::connection()->prepare("UPDATE menu_items SET active=1-active WHERE id=?");
        $stmt->execute([$id]);
    }
}
