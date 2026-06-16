<?php
    if (defined('CONFIG_LOADED')) return;
    define('CONFIG_LOADED', true);
    $server = 'localhost';
    $user = 'laravel';
    $password = 'Azertyuiop123!';
    $dbname = 'Residence';

    try 
    {
        $pdo = new PDO("mysql:host=$server;dbname=$dbname;charset=utf8", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    } 
    catch (PDOException $e) 
    {
        echo 'Erreur : ' . $e->getMessage();
    }

?>