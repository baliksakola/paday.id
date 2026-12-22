<?php
declare(strict_types=1);

final class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $pdo = db();
        if (!$pdo) return false;
        $statement = $pdo->prepare('SELECT id, name, username, password_hash, is_active FROM admins WHERE username = ? LIMIT 1');
        $statement->execute([strtolower(trim($username))]);
        $admin = $statement->fetch();
        if (!$admin || !(int)$admin['is_active'] || !password_verify($password, $admin['password_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id'=>(int)$admin['id'], 'name'=>$admin['name'], 'username'=>$admin['username']];
        $update = $pdo->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?');
        $update->execute([(int)$admin['id']]);
        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin']['id']) && (int)$_SESSION['admin']['id'] > 0;
    }

    public static function user(): array
    {
        return $_SESSION['admin'] ?? [];
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['admin']);
        session_regenerate_id(true);
    }
}
