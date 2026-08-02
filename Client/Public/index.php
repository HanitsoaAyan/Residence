<?php
$root = dirname(__DIR__);
define('APP_ROOT', $root);  // ← AJOUTER CETTE LIGNE

require_once $root . '/App/Controllers/LoginController.php';
require_once $root . '/Controllers/HomeController.php';
require_once $root . '/Controllers/LogementController.php'; 
require_once $root . '/Controllers/ServiceController.php'; 
require_once $root . '/Controllers/ReserverController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) 
{
    case '/':
    case '/home':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/login':
        $controller = new LoginController();
        $controller->signin();
        break;

    case '/register':
        $controller = new LoginController();
        $controller->register();
        break;

    case '/logement':                          
        $controller = new LogementController();
        $controller->index();
        break;
        
    case '/service':
        $controller = new ServiceController();
        $controller->index();
        break;
    
    case '/about':
        require_once $root . '/View/About/About.php';
        break;

    case '/contact':
        require_once $root . '/View/Contact/Contact.php';
        break;

    case '/reserver':
        $controller = new ReserverController();
        $controller->index();
        break;

    case '/reservation/annuler':
    require_once $root . '/Controllers/ReserverController.php';
    $controller = new ReserverController();
    $controller->annuler();
    break;

    case '/reservation/statut':
    require_once $root . '/Controllers/ReservationStatusController.php';
    $controller = new ReservationStatusController();
    $controller->verifier();
    break;

    case '/paiement':
        require_once $root . '/Controllers/PaiementController.php';
        $controller = new PaiementController();
        $controller->index();
        break;

    case '/api/payer':
        require_once $root . '/Controllers/ApiController.php';
        $controller = new ApiController();
        $controller->payer();
        break;

    case '/facture/statut':
        require_once $root . '/Controllers/FactureStatusController.php';
        (new FactureStatusController())->verifier();
        break;

    case '/facture/detail':
        require_once $root . '/Controllers/FactureStatusController.php';
        (new FactureStatusController())->detail();
        break;

    case '/logout':
        require_once $root . '/Core/Session.php';
        session_destroy_user();
        header('Location: /login');
        exit;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
}