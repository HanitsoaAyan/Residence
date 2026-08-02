<?php
if (defined('SESSION_LOADED')) return;
define('SESSION_LOADED', true);

$root = dirname(__DIR__);
require_once dirname($root) . '/Config.php';

if (isset($_COOKIE['token'])) {
    $token = $_COOKIE['token'];
} else {
    $token = bin2hex(random_bytes(32));
    setcookie('token', $token, time() + 7200, '/');
}

function session_get_user(): ?array
{
    global $pdo, $token;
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
    global $pdo, $token;
    $pdo->prepare("UPDATE Session SET Actif = 0 WHERE token = ?")->execute([$token]);
    $stmt = $pdo->prepare("
        INSERT INTO Session (token, Id_user, Date_connexion, Actif)
        VALUES (?, ?, NOW(), 1)
    ");
    $stmt->execute([$token, $id_user]);
}

function session_destroy_user(): void
{
    global $pdo, $token;
    $pdo->prepare("UPDATE Session SET Actif = 0, Date_deconnexion = NOW() WHERE token = ?")
        ->execute([$token]);
    setcookie('token', '', time() - 3600, '/');
}

function session_is_logged(): bool
{
    return session_get_user() !== null;
}

// ===== AJOUTER CES FONCTIONS =====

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