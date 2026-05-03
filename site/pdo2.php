<?php
//connexion a la base de donnée
$host = 'localhost';
$dbname = 'formulaire'; // le nom de labase
$username = 'root'; 
$password = ''; 

try {
    $pdo2 = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>