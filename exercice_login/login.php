<?php

session_start(); // Démarrer la session

//connexion a la base de donnée avec pdo 
$pdo= new PDO('mysql:host=localhost;dbname=exercice_login','root','');

if (!empty($_POST)) {
    //récupere les données du formulaire
    $email= trim($_POST['email']); //nettoyer
    $password= trim($_POST['password']);

    //valider l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email invalide.";
        exit;
    }

    $stmt= $pdo->prepare("SELECT id, email, mot_de_passe FROM utilisateurs WHERE email= :email");
    $stmt->execute(['email' => $email]);
    $user= $stmt->fetch(PDO::FETCH_ASSOC);

     if ($user && password_verify($password, $user['mot_de_passe'])) {
        //Enregistrer les informations dans la session
        $_SESSION['utilisateur_id']= $user['id'];
        $_SESSION['email'] = $user['email'];

        //Redirection vers la page d'accueil
        header('Location: accueil.php');
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
</head>
<body>
<!--formulaire de la page de connexion -->

<form action="login.php" method="POST">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Mot de passe :</label>
    <input  type="password" id="password" name="password" required>

    <button type="submit">Se connecter</button>
</form>

<p> Vous n'avez pas de compte ? Alors inscrivez-vous ! <a href="register.php"> S'inscrire</a></p>

<!--renvoie le message d'erreur en rouge -->
<?php if (isset($erreur)) : ?>
    <p style="color:red;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endif; ?>


</body>
</html>