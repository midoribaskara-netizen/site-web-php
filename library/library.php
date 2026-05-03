<?php
$host= 'localhost';
$dbname='library';
$user='root';
$password='';

try {
    $pdo= new PDO('mysql:host=localhost;dbname=library', 'root','');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo"Connexion réussie !";

    //preparer la requete avec des parametres
    $stmt=  $pdo->prepare("INSERT INTO livres(titre,auteur,annee_publication,disponible) 
                            VALUES(:titre, :auteur, :annee_publication, :disponible)");

    //executer la requete avec des valeurs sécurisée
    $stmt-> execute([
        'titre' => 'Le petit prince',
        'auteur'=> 'Antoine de saint exupéry',
        'annee_publication'=> 2007,
        'disponible'=> true
    ]);

    echo"livre ajouté avec succès !";

    $stmt=$pdo->prepare("SELECT * FROM livres WHERE annee_publication > :annee_publication ORDER BY titre ASC");
    $stmt->execute (['annee_publication' => 2000 ]);

    $result=$stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($result as $row) {
        echo $row['titre'] . '-' . $row['auteur']. '<br>';
    }

    //recuperation des livres
    $result= $pdo->query("SELECT titre, auteur, annee_publication FROM livres");

    echo "<ul>";
    while($livre= $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>";
        echo $livre['titre'] . " - " . $livre['auteur'] . "(". $livre['annee_publication'] . ")";
        echo "</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    //gestion de l'erreur
    echo "Erreur de connexion :". $e->getMessage(); //affiche erreur
}

?>