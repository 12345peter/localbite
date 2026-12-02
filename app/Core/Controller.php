<?php
namespace App\Core;

abstract class Controller
{
    protected function view(string $name, array $data = []): void
    {
        View::page($name, $data);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . View::url($path));
        exit;
    }

    protected function post(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Nem engedélyezett metódus.');
        }
        $token = $_POST['_csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('A munkamenet lejárt. Frissítsd az oldalt és próbáld újra.');
        }
    }

    protected function csrf(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="_csrf" value="' . View::e($_SESSION['_csrf']) . '">';
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
