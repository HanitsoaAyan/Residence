<?php
$root = dirname(__DIR__);
define('APP_ROOT', $root);

require_once $root . '/App/Core/Session.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) 
{
    case '/':
    case '/login':
        require_once $root . '/Controllers/LoginController.php';
        (new LoginController())->index();
        break;

    case '/login/authenticate':
        require_once $root . '/Controllers/LoginController.php';
        (new LoginController())->authenticate();
        break;

    case '/logout':
        require_once $root . '/Controllers/LoginController.php';
        (new LoginController())->logout();
        break;

    case '/admin/dashboard':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/DashboardController.php';
        (new DashboardController())->index();
        break;
    
    case '/admin/users':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/UserController.php';
        (new UserController())->index();
        break;

    case '/admin/users/ajouter':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/UserController.php';
        (new UserController())->ajouter();
        break;

    case '/admin/users/modifier':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/UserController.php';
        (new UserController())->modifier();
        break;

    case '/admin/users/supprimer':
        if ($method === 'POST') {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }
            require_once $root . '/Controllers/UserController.php';
            (new UserController())->supprimer();
        }
        break;

    case '/admin/logements':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/LogementController.php';
        (new LogementController())->index();
        break;

    case '/admin/logements/ajouter':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/LogementController.php';
        (new LogementController())->ajouter();
        break;

    case '/admin/logements/modifier':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/LogementController.php';
        (new LogementController())->modifier();
        break;

    case '/admin/logements/supprimer':
        if ($method === 'POST') 
        {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }
            require_once $root . '/Controllers/LogementController.php';
            (new LogementController())->supprimer();
        }
        break;

    case '/admin/services':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/ServiceController.php';
        (new ServiceController())->index();
        break;

    case '/admin/services/ajouter':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/ServiceController.php';
        (new ServiceController())->ajouter();
        break;

    case '/admin/services/modifier':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/ServiceController.php';
        (new ServiceController())->modifier();
        break;

    case '/admin/services/supprimer':
        if ($method === 'POST') {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }
            require_once $root . '/Controllers/ServiceController.php';
            (new ServiceController())->supprimer();
        }
        break;

    case '/admin/reservations':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/ReservationController.php';
        (new ReservationController())->index();
        break;

    case '/admin/reservations/details':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/ReservationController.php';
        (new ReservationController())->details();
        break;

    case '/admin/factures':
        session_require_login();
        if (!session_has_access(['admin'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/FactureController.php';
        (new FactureController())->index();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
}