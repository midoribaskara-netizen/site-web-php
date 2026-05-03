<?php
session_start();
require 'pdo2.php';

if (!empty($_POST)) {
    $email= trim($_POST['email']);
    $password= trim($_POST['password']);//recupere et nettoie

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //verifie l'email
        $erreur= "Email invalide.";  // Message d'erreur si l'email n'est pas correct
    } else {
        $stmt= $pdo2->prepare("SELECT id, pseudo, email, mot_de_passe FROM clients WHERE email= :email");//requete pour prendre les infos necessaire de la tab clients
        $stmt->execute(['email' =>$email]);
        $user= $stmt->fetch(PDO::FETCH_ASSOC);
        // Vérifie si l'utilisateur existe et si le mot de passe est correct
        if($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['client_id'] = $user['id'];
            $_SESSION['pseudo']= $user['pseudo'];

            header('Location: index.php');
            exit;
        } else {
            $erreur= "Email ou mot de passe incorrect";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <title>Connectez-vous</title>
</head>
 <body>
         <!-- Creation de la structure de la page -->
        <form action="connexion.php" method="POST">
        <center><h2 class="form-title">Connectez-vous</h2></center>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
        </div>
        
         <div>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password">
        </div>

        <?php if (isset($erreur)) : ?>
            <div class="message-error">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <button type="submit">Se connecter</button>

                <a href="formulaires.php" class="btn-bienvenue">S'inscrire</a>

            </div>
        </div>

        </form>

        <style>
            /*mise en page de la page de formulation */
            *{
                font-family: 'Poppins', sans-serif;
                margin: 0;
                box-sizing: border-box;
            }

            body{
                background-color: #f0f4f8;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }

            form{
                max-width: 600px;
                width: 100%;
                padding: 40px;
                border-radius: 16px;
                background-color: #ffffff;
                box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            }


            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
            }
            /*création des rectangles pour faire entrée les infos necessaire*/
            input[type="text"],
            input[type="email"],
            input[type="password"],
            {
                width: 100%;
                padding: 10px;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 14px;
            }

            button {
                background-color: #4CAF50;
                color: white;
                font-weight: bold;
                border: none;
                border-radius: 8px;
                padding: 12px 20px;
                font-size: 16px;
                cursor: pointer;
                transition: 0.3s;
            }

            button:hover {
                background-color: #45a049;
            }


            .btn-bienvenue {
                display: inline-block;
                margin-top: 20px;
                text-align: center;
                background: #ff9800;
                color: white;
                padding: 14px 25px;
                border-radius: 10px;
                text-decoration: none;
                font-weight: bold;
                transition: all 0.3s ease;
            }

/* Hover */
            .btn-bienvenue:hover {
                background: #fb8c00;
                transform: translateY(-2px);
            }

            .btn-bienvenue:active {
                transform: scale(0.95);
            }
        </style>
 </body>
</html>