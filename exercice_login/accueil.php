<?php
session_start(); //demarrage de la session

//verification si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: login.php'); //redirige la page vers login
    exit;
}

//affiche du message de bienvenue avec le mail de l'utilisateur connecté
echo "Bienvenue " . $_SESSION['email'];
?>
<!-- formulaire de déconnection -->
<form action="logout.php" method="POST">
    <button type="submit">Se déconnecter</button>
</form>