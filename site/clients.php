<?php
require 'pdo2.php';

session_start();

//permet d'ajouter des clients dans la BDD
//prend l'email donner et hash le mdp dans la base de données 
if (isset($_POST['add'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo2->prepare("INSERT INTO clients (email, mot_de_passe) VALUES (?, ?)"); //valeur indéfinis ?,?
    $stmt->execute([$email, $password]);//execution des données qui seront inserer dans la BDD
    //message envoyés
    $_SESSION['message'] = "Client ajouté !";
    header("Location: clients.php");
    exit;
}

//permet de modifier l'email (mdp à faire plutard)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];

    $stmt = $pdo2->prepare("UPDATE clients SET email = ? WHERE id = ?");
    $stmt->execute([$email, $id]);
//message envoyés pour confirmer
    $_SESSION['message'] = "Client modifié !";
    header("Location: clients.php");
    exit;
}

//permet de supprimer un clients
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo2->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['message'] = "Client supprimé !";
    header("Location: clients.php");
    exit;
}


$clientEdit = null; //permet de stocker les infos du clients
//permet de recuperer l'id du client que l'ont souhaite modifier 
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = $pdo2->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $clientEdit = $stmt->fetch();
}

//trie du plus recent (haut) au plus ancien (bas)
$clients = $pdo2->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD Clients</title>
</head>
<body>


<?php
//message envoyer pour confirmer la suppprimation de X clients
if (isset($_SESSION['message'])) {
    echo "<p>" . $_SESSION['message'] . "</p>";
    unset($_SESSION['message']);
}
?>

<h2><?= $clientEdit ? "Modifier un client" : "Ajouter un client" ?></h2>

<!-- FORMULAIRE : stock des id des clients permettant de pouvoir mener des actions tel que les ajouts et les modifications -->
<form method="POST">

    <input type="hidden" name="id" value="<?= $clientEdit['id'] ?? '' ?>">

    <input type="email" name="email"
        value="<?= $clientEdit['email'] ?? '' ?>"
        placeholder="Email" required>

    <?php if (!$clientEdit): ?>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit" name="add">Ajouter</button>
    <?php else: ?>
        <button type="submit" name="update">Modifier</button>
        <a href="clients.php">Annuler</a>
    <?php endif; ?>

</form>

<hr>

<h2>Liste des clients</h2>

<?php foreach ($clients as $client): //liste les id(renvoie visuel) et permet de mener des actions  ?>
    <div style="margin-bottom:10px;">

        <?= $client['email'] ?>

        <a href="?edit=<?= $client['id'] ?>">Modifier</a>

        <a href="?delete=<?= $client['id'] ?>"
           onclick="return confirm('Supprimer ce client ?')">

        </a>

    </div>
<?php endforeach; ?>

</body>
</html>