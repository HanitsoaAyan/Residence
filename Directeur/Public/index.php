<?php
$root = dirname(__DIR__);
define('APP_ROOT', $root);  

require_once $root . '/App/Core/Session.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) 
{
    case '/':
        if (session_is_logged()) 
        {
            $user = session_get_user();
            if ($user['Section'] === 'directeur') 
            {
                header('Location: /directeur/dashboard');
                exit;
            }
        }
        header('Location: /login');
        exit;
        break;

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

    case '/directeur/dashboard':
        session_require_login();
        if (!session_has_access(['directeur'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/DashboardController.php';
        (new DashboardController())->directeur();
        break;

    case '/directeur/budget':
        session_require_login();
        if (!session_has_access(['directeur'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/BudgetController.php';
        (new BudgetController())->index();
        break;

    case '/directeur/rapport':
        session_require_login();
        if (!session_has_access(['directeur'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/RapportDirecteurController.php';
        (new RapportDirecteurController())->index();
        break;

    case '/directeur/rapport/voir':
        session_require_login();
        if (!session_has_access(['directeur'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/RapportDirecteurController.php';
        (new RapportDirecteurController())->voir();
        break;

    case '/directeur/rapport/envoyer':
        session_require_login();
        if (!session_has_access(['directeur'])) 
        {
            header('Location: /login');
            exit;
        }
        require_once $root . '/Controllers/RapportDirecteurController.php';
        (new RapportDirecteurController())->envoyer();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
}