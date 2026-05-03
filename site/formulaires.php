<?php
session_start();
require_once 'pdo2.php'; //connexion a la  base

$erreur="";
$succes="";
//verifier si les données ont été envoyées
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //recuperer et nettoyer les données du formulaire
    $pseudo= trim($_POST['pseudo']);
    $email= trim($_POST['email']);
    $password= trim($_POST['password']);
    $password2= trim($_POST['password2']);

    //verifier si les champs sont rempplis
    if (empty($pseudo) || empty($email) || empty($password) || empty($password2)) {
        $erreur= "Tous les champs sont obligatoires";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide";
    }

    elseif ($password !== $password2) {
        $erreur= "Les mots de passe ne correspondent pas";
    }

    else {
        $check= $pdo2->prepare("SELECT id FROM clients WHERE email= :email");
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $erreur= "Email déjà utilisé";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            //inserer les données dans la base de données
            $stmt= $pdo2->prepare("INSERT INTO clients (pseudo, email, mot_de_passe) VALUES(:pseudo, :email, :mot_de_passe)");

            $stmt->execute ([
            'pseudo' => $pseudo,
            'email' => $email,
            'mot_de_passe' => $hashedPassword
        ]);
            //permet de prendre en consideration le pseudo pour le renvoyer dans l'index.php apres la finalisation de l'inscription
            $_SESSION['client_id'] = $pdo2->lastInsertId();
            $_SESSION['pseudo'] = $pseudo;
            $succes = "Inscription réussie !";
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
    <title>Formulaire d'inscription</title>
</head>
 <body>
         <!-- Creation de la structure de la page -->
        <form action="" method="POST" enctype="multipart/form-data">

        <center><h2 class="form-title">Formulaire d'inscription</h2></center>
        
        <div>
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo">
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
        </div>
        
         <div>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password">
        </div>

        <div>
            <label for="password2">Entrez à nouveau votre Mot de passe</label>
            <input type="password" id="password2" name="password2">
        </div>

        <button type="submit">S'inscrire</button>

        <?php if (!empty($erreur)) : //couleur rouge lorsque c'est invalide?>
            <p style="color:red;">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($succes)) : //couleur verte lorsqu'elle est valide ?>
            <p style="color:green;">
                <?= htmlspecialchars($succes) ?>
            </p>
        <?php endif; ?>

<!--creation des qcm a choix unique et multiple-->
        <div class="qcm">

            <div>
                <p> Aimes-tu Spy x Family ?</p>
                <div class="option">
                    <input type="radio" name="like" id="oui" value="oui">
                    <label for="oui">Oui</label>
                </div>

                <div class="option">
                    <input type="radio" name="like" id="non" value="non">
                    <label for="non">Non</label>
                </div>

                <p>Qui est ton personnage préféré ?</p>
                <div class="option">
                    <input type="radio" name="perso" id="A" value="A">
                    <label for="A">Anya</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="B" value="B">
                    <label for="B">Becky</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="D" value="D">
                    <label for="D">Damian</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="BO" value="BO">
                    <label for="BO">Bond</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="L" value="L">
                    <label for="L">Loid</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="Y" value="Y">
                    <label for="Y">Yor</label>
                </div>

                <div class="option">
                    <input type="radio" name="perso" id="T" value="T">
                    <label for="T">Tous le monde !</label>
                </div>

                <p>Pourquoi t'inscrit tu dans notre site ?</p>

                <div class="option">
                    <input type="checkBox" name="why" id="why1" value="fan">
                    <label for="why1">Parce que je suis fan de spy family</label>
                </div>

                <div class="option">
                    <input type="checkBox" name="why" id="why2" value="amis">
                    <label for="why2">Parce que je veux me faire des amis !</label>
                </div>

                <div class="option">
                    <input type="checkBox" name="why" id="why3" value="collectionneur">
                    <label for="why3">Je suis juste un simple collectionneur....</label>
                </div>

                <!-- creation de la case ou l'ont peut écrire tous ce qu'on veut-->
                <label for="story">as tu un avis à nous partager ? (une suggestion d'amélioration sur l'ensemble du site et sa DA, sur les cartes ou encore...nous laisser un petit message pour le plaisir ?)</label>
                <textarea id="story" name="story" rows="5" cols="33"></textarea>

                <?php if (!empty($succes)) : ?>
                    <a href="index.php" class="btn-bienvenue">Bienvenue dans la Team !</a>
                <?php else : ?>
                    <a href="#" class="btn-bienvenue">Bienvenue dans la Team !</a>
                <?php endif; ?>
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

            form > div, .qcm {
                margin-top: 20px;
                padding:20px;
                border-radius: 12px;
                background-color: #f7f7f7;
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
            textarea{
                width: 100%;
                padding: 10px;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 14px;
            }

            /*zone de texte*/
            textarea{
                min-height: 120px;
                resize: vertical;
            }

            input:focus,textarea:focus {
                border-color: #4CAF50;
                outline: none;
                transition: border 0.3s;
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

            .message-error {
                border:1px solid rgba(212, 42, 0, 1);
                color: rgb(212, 42,0);
                background-color: rgba(212, 42, 0, 0.4);
                padding: 16px 32px;
                margin-bottom: 20px;
                display: none;
            }

            .message-success {
                border:1px solid rgba(81, 150, 2);
                color: rgb(81, 150, 2);
                background-color: rgba(113, 212, 0, 0.4);
                padding: 16px 32px;
                margin-bottom: 20px;
                display: none;
            }

            .success {
                border: 1px solid rgb(81, 150, 2);
                background-color: rgba(113, 212, 0, 0.4);
            }

            .error {
                border: 1px solid red;
                background-color: rgba(255, 0, 0, 0.2);
            }

            .qcm .option {
                display: flex;
                align-items: center;
                gap:10px;
                margin-bottom: 8px;
            }

            .qcm p {
                font-weight: 600;
                margin-bottom: 10px;
                color:#333;
            }

            .qcm div:not(.option) {
                display: flex;
                flex-direction: column; 
                gap: 6px;
                margin-bottom: 15px;
            }

            .qcm input[type="radio"],
            .qcm input[type="checkbox"] {
                transform: scale(1.2);
                cursor: pointer;
            }

            .qcm label{
                cursor: pointer;
                transition: 0.2s;
            }


            .qcm textarea {
                width: 100%;
                padding: 12px;
                border-radius: 8px;
                border: 1px solid #ccc;
                resize: vertical;
                margin-top: 10px;
            }

            .qcm button {
                margin-top: 15px;
                background-color: #ff9800;
                border-radius: 8px;
            }

            .qcm button:hover {
                background-color: #fb8c00;
            }

            .message-error.visible { 
                display: block; 
            }
            
            .message-success.visible { 
                display: block; 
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