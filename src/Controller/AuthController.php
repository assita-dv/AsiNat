<?php
namespace App\Controller;

use App\Security\Auth;                // <— IMPORTANT
use App\Repository\PathologieRepository;
use PDO;

class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function showLogin(): void {
        $error = null;
        require __DIR__ . '/../../views/admin/login.php';
    }

    public function login(): void {
        session_start();
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $stmt = $this->pdo->prepare('SELECT id,email,password_hash,role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id'   => (int)$user['id'],
                'mail' => $user['email'],
                'role' => $user['role'],
            ];
            session_regenerate_id(true);
            header('Location: index.php?r=admin_pathologies'); exit;
        }

        $error = "Identifiants invalides.";
        require __DIR__ . '/../../views/admin/login.php';
    }

    public function logout(): void {
        session_start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        header('Location: index.php?r=admin_login'); exit;
    }
}
