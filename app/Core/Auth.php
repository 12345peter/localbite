<?php
namespace App\Core;

final class Auth
{
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }

    public static function requireRole(array $roles): void
    {
        $user = self::user();
        if (!$user) {
            header('Location: ' . View::url('login'));
            exit;
        }
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            exit('Nincs jogosultságod ehhez a művelethez.');
        }
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
