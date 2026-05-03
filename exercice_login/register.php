<?php

require_once 'pdo.php'; //connexion a la  base
//verifier si les données ont été envoyées
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //recuperer et nettoyer les données du formulaire
    $email= trim($_POST['email']);
    $password= trim($_POST['password']);

    //verifier si les champs sont rempplis
    if (!empty($email) && !empty($password)) {
        //hacher le mot de passe
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        //inserer les données dans la base de données
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (email, mot_de_passe) VALUES (:email, :mot_de_passe)");
        $stmt->execute ([
            'email' => $email,
            'mot_de_passe' => $hashedPassword
        ]);
        //redirige vers login
        header("Location: login.php");
        exit;
        
    } else {
        echo "veuillez remplir tous les champs";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
</head>
<body>

<!--formulaire de la page inscription -->
<form action="register.php" method="POST">
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Mot de passe :</label>
    <input  type="password" id="password" name="password" required>

    <button type="submit">S'inscrire</button>
</form>

<!--Affichage du message d'erreur en rouge -->

<?php if (isset($erreur)) : ?>
    <p style="color:red;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endif; ?>


</body>
</html>