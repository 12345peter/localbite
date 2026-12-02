<?php
namespace App\Models;

use App\Core\Database;
use RuntimeException;

class Order
{
    public function all(): array
    {
        return Database::connection()->query(
            "SELECT o.*, r.code, r.guest_name, r.reservation_date, r.start_time,
                    GROUP_CONCAT(CONCAT(m.name,' × ',oi.quantity) SEPARATOR ', ') AS items
             FROM orders o JOIN reservations r ON r.id=o.reservation_id
             JOIN order_items oi ON oi.order_id=o.id JOIN menu_items m ON m.id=oi.menu_item_id
             GROUP BY o.id ORDER BY r.reservation_date,r.start_time"
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $allowed=['accepted','preparing','completed'];
        if (!in_array($status,$allowed,true)) throw new RuntimeException('Érvénytelen rendelési státusz.');
        $stmt=Database::connection()->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$status,$id]);
    }
}
