<?php
$host = 'localhost';
$dbname = 'exercice_login'; // le nom de ta base
$username = 'root'; // ou ton user MySQL
$password = ''; // ou ton mot de passe MySQL

//sécurisation pour la connexion et connexion entre PDO et BDD
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>