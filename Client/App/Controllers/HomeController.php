<?php
class HomeController
{
    public function index()
    {
        require_once __DIR__ . '/../Core/Session.php';

        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }

        $user = session_get_user();

        require_once __DIR__ . '/../View/Home/Home.php';
    }
}
