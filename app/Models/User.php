<?php
namespace App\Models;

use App\Core\Database;

class User
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $email, string $password, string $role='admin'): void
    {
        $stmt = Database::connection()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)");
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
    }
}
