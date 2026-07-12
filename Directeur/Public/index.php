<?php
$root = dirname(__DIR__);

require_once $root . '/App/Controllers/LoginController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$controller = new LoginController();

switch ($uri) 
{
    case '/':
    case '/login':
        $controller->index();
        break;

    case '/login/authenticate':
        $controller->authenticate();
        break;

    case '/logout':
        $controller->logout();
        break;

    case '/directeur/dashboard':
        require_once $root . '/Controllers/DashboardController.php';  
        $dashController = new DashboardController();
        $dashController->directeur();
        break;

    case '/directeur/budget':
        require_once $root . '/Controllers/BudgetController.php';  
        $budgetController = new BudgetController();
        $budgetController->index();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 — Page introuvable</h1>";
}