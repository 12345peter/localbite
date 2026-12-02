<?php
namespace App\Core;

final class View
{
    private static array $config = [];

    public static function setConfig(array $config): void { self::$config = $config; }
    public static function baseUrl(): string { return self::$config['base_url'] ?? ''; }

    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function url(string $path = ''): string
    {
        return rtrim(self::baseUrl(), '/') . '/' . ltrim($path, '/');
    }

    public static function render(string $view, array $data = []): string
    {
        $file = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('Hiányzó nézet: ' . $view);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    public static function page(string $view, array $data = []): void
    {
        $content = self::render($view, $data);
        echo self::render('layout', array_merge($data, ['content' => $content]));
    }
}
