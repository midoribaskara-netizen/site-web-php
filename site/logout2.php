<?php

session_start(); //demarre la session
session_unset(); // supprime toutes les variables de la session
session_destroy(); //redirection vers la connexion

header('Location: index.php');
exit;

?>