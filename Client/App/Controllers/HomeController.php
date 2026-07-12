<?php
// App/Controllers/HomeController.php

require_once __DIR__ . '/../Core/Session.php';

class HomeController
{
    public function index()
    {
        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }

        $user = session_get_user();

        require_once __DIR__ . '/../View/Home/Home.php';
    }
}