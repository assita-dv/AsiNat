<?php

// config/parameters.php
declare(strict_types=1);

function getPDO(): \PDO {
    static $pdo = null;
    if ($pdo instanceof \PDO) {
        return $pdo; // singleton simple
    }

    $DB_HOST = 'localhost';
    $DB_PORT = '3306';
    $DB_NAME = 'asinat';    // ← ton nom de BDD
    $DB_USER = 'root';
    $DB_PASS = '';

    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";

    $options = [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new \PDO($dsn, $DB_USER, $DB_PASS, $options);
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");

    return $pdo;
}

// Option pratique pour les liens (?r=...)
define('BASE_URL', '/AsiNat/public/index.php');

// Auto BASE_URL that works on both Wamp (…/AsiNat/public) and VSCode server (/)
if (!defined('BASE_URL')) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $base   = rtrim(str_replace('\\', '/', dirname($script)), '/');
    define('BASE_URL', ($base === '' || $base === '.') ? '/' : $base . '/');
}
