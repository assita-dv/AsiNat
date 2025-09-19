<?php
namespace App\Security;
/*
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
}*/

final class Auth
{
    public static function requireAdmin(): void
    {
        // démarre la session si besoin
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // vérifie l'admin
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? null) !== 'ADMIN') {
            header('Location: index.php?r=admin_login');
            exit;
        }
    }

    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        return $_SESSION['user'] ?? null;
    }
}
