<?php
    if (defined('SESSION_LOADED')) return;
    define('SESSION_LOADED', true);

    $root = dirname(__DIR__);
    require_once dirname($root) . '/Config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Nom du cookie spécifique pour les admins
    $cookie_name = 'token_admin';

    if (isset($_COOKIE[$cookie_name])) {
        $token = $_COOKIE[$cookie_name];
    } else {
        $token = bin2hex(random_bytes(32));
        setcookie($cookie_name, $token, time() + 7200, '/');
    }

    function session_get_user(): ?array
    {
        global $pdo, $token, $cookie_name;
        $stmt = $pdo->prepare("
            SELECT u.Id_user, u.Nom, u.Prenom, u.Email, u.Section
            FROM Session s
            JOIN User u ON s.Id_user = u.Id_user
            WHERE s.token = ? AND s.Actif = 1
        ");
        $stmt->execute([$token]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    function session_create(int $id_user): void
    {
        global $pdo, $token, $cookie_name;
        $pdo->prepare("UPDATE Session SET Actif = 0 WHERE token = ?")->execute([$token]);
        $stmt = $pdo->prepare("
            INSERT INTO Session (token, Id_user, Date_connexion, Actif)
            VALUES (?, ?, NOW(), 1)
        ");
        $stmt->execute([$token, $id_user]);
    }

    function session_destroy_user(): void
    {
        global $pdo, $token, $cookie_name;
        $pdo->prepare("UPDATE Session SET Actif = 0, Date_deconnexion = NOW() WHERE token = ?")
            ->execute([$token]);
        setcookie($cookie_name, '', time() - 3600, '/');
        $_SESSION = [];
        session_destroy();
    }

    function session_is_logged(): bool
    {
        return session_get_user() !== null;
    }

    function session_has_access(array $sections): bool
    {
        $user = session_get_user();
        if (!$user) return false;
        return in_array($user['Section'], $sections, true);
    }

    function session_require_login(): void
    {
        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }
    }
?>