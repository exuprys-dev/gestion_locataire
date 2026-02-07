<?php

if (session_status() === PHP_SESSION_NONE) session_start();

try {
    $db = new PDO('mysql:unix_socket=/opt/lampp/var/mysql/mysql.sock;dbname=renting_db;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
