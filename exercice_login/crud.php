<?php
//connexion a la base de donner exercice_login
$pdo = new PDO('mysql:host=localhost;dbname=exercice_login', 'root', '');

// requête SQL (sans mot de passe)
$stmt = $pdo->query("SELECT id, email FROM utilisateurs");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

//parcours de tous les utilisateurs récuépéré dans la BDD
foreach ($users as $user) {
    echo "ID : " . $user['id'] . "<br>";
    echo "Email : " . $user['email'] . "<br><br>";
}

?>