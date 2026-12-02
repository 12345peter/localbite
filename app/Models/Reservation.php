<?php
namespace App\Models;

use App\Core\Database;
use DateTimeImmutable;
use PDO;
use RuntimeException;

class Reservation
{
    public function tables(): array
    {
        return Database::connection()->query("SELECT * FROM dining_tables WHERE active=1 ORDER BY capacity,id")->fetchAll();
    }

    public function all(): array
    {
        return Database::connection()->query(
            "SELECT r.*, t.label AS table_label FROM reservations r
             JOIN dining_tables t ON t.id=r.table_id ORDER BY r.reservation_date DESC,r.start_time DESC"
        )->fetchAll();
    }

    public function create(array $data, array $items, int $duration): string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $table = $pdo->prepare("SELECT * FROM dining_tables WHERE id=? AND active=1 FOR UPDATE");
            $table->execute([$data['table_id']]);
            $tableRow = $table->fetch();
            if (!$tableRow || (int)$tableRow['capacity'] < (int)$data['party_size']) {
                throw new RuntimeException('A kiválasztott asztal kapacitása nem megfelelő.');
            }

            $start = new DateTimeImmutable($data['reservation_date'].' '.$data['start_time']);
            $end = $start->modify("+$duration minutes");
            $check = $pdo->prepare(
                "SELECT COUNT(*) FROM reservations
                 WHERE table_id=? AND reservation_date=?
                 AND status IN ('pending','accepted')
                 AND start_time < ? AND ADDTIME(start_time, SEC_TO_TIME(? * 60)) > ?"
            );
            $check->execute([$data['table_id'],$data['reservation_date'],$end->format('H:i:s'),$duration,$start->format('H:i:s')]);
            if ((int)$check->fetchColumn() > 0) {
                throw new RuntimeException('Erre az asztalra ebben az időpontban már van foglalás.');
            }

            $code = strtoupper(bin2hex(random_bytes(4)));
            $stmt = $pdo->prepare(
                "INSERT INTO reservations(code,guest_name,guest_email,guest_phone,reservation_date,start_time,party_size,table_id,note,status)
                 VALUES(?,?,?,?,?,?,?,?,?,'pending')"
            );
            $stmt->execute([
                $code,$data['guest_name'],$data['guest_email'],$data['guest_phone'],
                $data['reservation_date'],$data['start_time'],$data['party_size'],
                $data['table_id'],$data['note']
            ]);
            $reservationId = (int)$pdo->lastInsertId();

            if ($items) {
                $insert = $pdo->prepare("INSERT INTO order_items(order_id,menu_item_id,quantity,unit_price) VALUES(?,?,?,?)");
                $order = $pdo->prepare("INSERT INTO orders(reservation_id,status) VALUES(?,'pending')");
                $order->execute([$reservationId]);
                $orderId = (int)$pdo->lastInsertId();
                foreach ($items as $item) {
                    $insert->execute([$orderId,$item['id'],$item['quantity'],$item['price']]);
                }
            }
            $pdo->commit();
            return $code;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): void
    {
        $allowed = ['accepted','rejected','cancelled'];
        if (!in_array($status,$allowed,true)) throw new RuntimeException('Érvénytelen státusz.');
        $stmt = Database::connection()->prepare("UPDATE reservations SET status=? WHERE id=?");
        $stmt->execute([$status,$id]);
    }

    public function findByCode(string $code): ?array
    {
        $stmt=Database::connection()->prepare("SELECT * FROM reservations WHERE code=?");
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }
}
