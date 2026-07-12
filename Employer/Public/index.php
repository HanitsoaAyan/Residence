<?php
// Public/index.php

$root = dirname(__DIR__);
define('APP_ROOT', $root);

// Charger les fichiers nécessaires
require_once $root . '/App/Core/Session.php';
require_once $root . '/Controller/LoginController.php';
require_once $root . '/Controller/PointageController.php';
// Ne pas charger ReservationController ici, il sera chargé dans la route

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) {
    case '/':
        require_once $root . '/View/Index/Index.php';
        break;

    case '/login':
        if ($method === 'GET') {
            (new LoginController())->index();
        } elseif ($method === 'POST') {
            (new LoginController())->authenticate();
        }
        break;

    case '/login/authenticate':
        if ($method === 'POST') {
            (new LoginController())->authenticate();
        }
        break;

    case '/logout':
        (new LoginController())->logout();
        break;

    case '/home':
        session_require_login();
        if (!session_has_access(['employer'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/View/Home/Home.php';
        break;

    case '/reservation':
        session_require_login();
        if (!session_has_access(['employer'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controller/ReservationController.php';
        (new ReservationController())->index();
        break;

    case '/reservation/accepter':
        if ($method === 'POST') {
            require_once $root . '/Controller/ReservationController.php';
            (new ReservationController())->accepter();
        }
        break;

    case '/reservation/refuser':
        if ($method === 'POST') {
            require_once $root . '/Controller/ReservationController.php';
            (new ReservationController())->refuser();
        }
        break;

    case '/reservation/annuler':
        if ($method === 'POST') {
            require_once $root . '/Controller/ReservationController.php';
            (new ReservationController())->annuler();
        }
        break;

    case '/facture':
        session_require_login();
        if (!session_has_access(['employer'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/View/Facture/Facture.php';
        break;

    case '/pointage':
        if ($method === 'GET') {
            (new PointageController())->index();
        }
        break;

    case '/pointage/getEmployer':
        if ($method === 'GET') {
            (new PointageController())->getEmployer();
        }
        break;

    case '/pointage/enregistrer':
        if ($method === 'POST') {
            (new PointageController())->enregistrer();
        }
        break;

    case '/pointage/historique':
        if ($method === 'GET') {
            (new PointageController())->getHistorique();
        }
        break;

    case '/pointage/stats':
        if ($method === 'GET') {
            (new PointageController())->getStats();
        }
        break;

    case '/rapports':
        session_require_login();
        if (!session_has_access(['admin', 'directeur'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/View/Rapport/Rapport.php';
        break;

    case '/paiement':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controller/PaiementController.php';
        (new PaiementController())->index();
        break;

    case '/paiement/ajouter':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controller/PaiementController.php';
        (new PaiementController())->ajouter();
        break;

    case '/paiement/details':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controller/PaiementController.php';
        (new PaiementController())->details();
        break;

    case '/facture':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/App/Controller/FactureController.php';
        (new FactureController())->index();
        break;

    case '/facture/details':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/App/Controller/FactureController.php';
        (new FactureController())->details();
        break;

    case '/facture/telecharger':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/App/Controller/FactureController.php';
        (new FactureController())->telecharger();
        break;

    case '/facture/visualiser':
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }
        require_once $root . '/App/Controller/FactureController.php';
        (new FactureController())->visualiser();
        break;

    case '/facture/renvoyer':
        if ($method === 'POST') {
            require_once $root . '/App/Controller/FactureController.php';
            (new FactureController())->renvoyer();
        }
        break;

    case '/facture/generer':
        if ($method === 'POST') {
            require_once $root . '/App/Controller/FactureController.php';
            (new FactureController())->generer();
        }
        break;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
        break;
}