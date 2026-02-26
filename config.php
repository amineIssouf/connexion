<?php
$host = 'localhost';
$db   = 'users.sql';
$user = 'root';
$pass = ''; // Sur MAMP/WAMP, c'est souvent 'root' ou vide

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}