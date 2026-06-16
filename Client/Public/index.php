<?php
$root = dirname(__DIR__);

require_once $root . '/App/Controllers/LoginController.php';
require_once $root . '/Controllers/HomeController.php';
require_once $root . '/Controllers/LogementController.php'; 
require_once $root . '/Controllers/ServiceController.php'; 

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

    case '/reserver':
        require_once $root . '/Controllers/ReserverController.php';
        $controller = new ReserverController();
        $controller->index();
        break;

    case '/logout':
        require_once $root . '/App/Core/Session.php';
        session_destroy_user();
        header('Location: /login');
        exit;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
}