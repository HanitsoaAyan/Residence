<?php
// App/Core/Session.php

if (defined('SESSION_LOADED')) return;
define('SESSION_LOADED', true);

$root = dirname(__DIR__);
require_once dirname($root) . '/Config.php';

// Démarrer la session PHP native pour les messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nom du cookie spécifique pour les employés (différent du client)
$cookie_name = 'token_employer';

if (isset($_COOKIE[$cookie_name])) {
    $token = $_COOKIE[$cookie_name];
} else {
    $token = bin2hex(random_bytes(32));
    setcookie($cookie_name, $token, time() + 7200, '/');
}

function session_get_user(): ?array
{
    global $pdo, $token;
    try {
        $stmt = $pdo->prepare("
            SELECT u.Id_user, u.Nom, u.Prenom, u.Email, u.Section
            FROM Session s
            JOIN User u ON s.Id_user = u.Id_user
            WHERE s.token = ? AND s.Actif = 1
        ");
        $stmt->execute([$token]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function session_create(int $id_user): void
{
    global $pdo, $token, $cookie_name;
    try {
        // Désactiver les anciennes sessions du même token
        $pdo->prepare("UPDATE Session SET Actif = 0 WHERE token = ?")->execute([$token]);
        $stmt = $pdo->prepare("
            INSERT INTO Session (token, Id_user, Date_connexion, Actif)
            VALUES (?, ?, NOW(), 1)
        ");
        $stmt->execute([$token, $id_user]);
    } catch (PDOException $e) {
        // Gérer l'erreur
    }
}

function session_destroy_user(): void
{
    global $pdo, $token, $cookie_name;
    try {
        $pdo->prepare("UPDATE Session SET Actif = 0, Date_deconnexion = NOW() WHERE token = ?")
            ->execute([$token]);
    } catch (PDOException $e) {
        // Gérer l'erreur
    }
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

// ============================================
// FONCTIONS POUR LE DASHBOARD
// ============================================

function getDashboardStats(): array {
    global $pdo;
    
    try {
        $stats = [];
        
        // Vérifier si les tables existent
        $check = $pdo->query("SHOW TABLES LIKE 'Reservation'");
        if ($check->rowCount() == 0) {
            return ['totalReservations' => 0, 'pendingReservations' => 0, 'confirmedReservations' => 0, 'totalRevenue' => 0, 'totalClients' => 0];
        }
        
        // Total réservations
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation");
        $stats['totalReservations'] = (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        // En attente
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation WHERE Statut = 'en_attente'");
        $stats['pendingReservations'] = (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        // Confirmées
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation WHERE Statut = 'confirmée'");
        $stats['confirmedReservations'] = (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        // Revenus
        $stmt = $pdo->query("SELECT SUM(Montant) as total FROM Paiement WHERE Statut = 'payé'");
        $stats['totalRevenue'] = (float)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        // Clients
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM User WHERE Section = 'client'");
        $stats['totalClients'] = (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        return $stats;
        
    } catch (PDOException $e) {
        return ['totalReservations' => 0, 'pendingReservations' => 0, 'confirmedReservations' => 0, 'totalRevenue' => 0, 'totalClients' => 0];
    }
}

function getRecentReservations(int $limit = 5): array {
    global $pdo;
    
    try {
        $check = $pdo->query("SHOW TABLES LIKE 'Reservation'");
        if ($check->rowCount() == 0) {
            return [];
        }
        
        $stmt = $pdo->prepare("
            SELECT 
                r.Id_reservation,
                r.Date_arrivee,
                r.Date_depart,
                r.Statut,
                u.Nom,
                u.Prenom,
                l.Numero as Chambre_numero,
                l.Type_logement as Chambre_type
            FROM Reservation r
            JOIN Client c ON r.CIN_client = c.CIN
            JOIN User u ON c.Id_user = u.Id_user
            JOIN Logement l ON r.Id_logement = l.Id_logement
            ORDER BY r.Date_reservation DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        return [];
    }
}