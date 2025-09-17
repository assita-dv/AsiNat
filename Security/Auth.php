<?php
namespace App\Security;

final class Auth
{
    public static function requireAdmin(): void
    {
        session_start();
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? null) !== 'ADMIN') {
            header('Location: index.php?r=admin.login'); exit;
        }
    }

    public static function user(): ?array
    {
        session_start();
        return $_SESSION['user'] ?? null;
    }
}
