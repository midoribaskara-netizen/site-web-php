<?php
$host = 'localhost';
$dbname = 'catalogue';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $stmt = $pdo->prepare("
            INSERT INTO produits (nom, description, prix, stock)
            VALUES (:nom, :description, :prix, :stock)
        ");

        $stmt->execute([
            'nom' => $_POST['nom'],
            'description' => $_POST['description'],
            'prix' => $_POST['prix'],
            'stock' => $_POST['stock']
        ]);

        echo "<p>Produit ajouté avec succès ! ID : " . $pdo->lastInsertId() . "</p>";
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un produit</title>
</head>
<body>

<h2>Ajouter un produit</h2>

<form method="POST">
    <input type="text" name="nom" placeholder="Nom" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="number" step="0.01" name="prix" placeholder="Prix"><br><br>

    <input type="number" name="stock" placeholder="Stock"><br><br>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>