<?php

session_start();

require 'db.php'; // connexion pour les cartes
require 'pdo2.php'; //connexions pour les clients

$carteMystere= $pdo->query("SELECT*FROM cartes ORDER BY RAND() LIMIT 1")->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/Flip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
    
    <title>Inventary Dreams</title>
</head>
<body>

<header class="header">

    <!-- bouton du menu burger -->
    <div class="ham-menu">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <h1 class="logo">Inventary Dreams</h1>

    <!-- barre de recherche-->
    <div class="recherche">
        <input type="text" placeholder="Recherche...">
    </div>

        <!-- bouton dark mode et inscription -->
<!-- Dans le header, remplace l'ancien lien Sign it -->
<div class="bouton">
    <button class="mode-btn" onclick="changemode()" id="mode-btn">Mode Espion</button>

    <?php if (isset($_SESSION['pseudo'])) : ?>
        <a href="logout2.php" class="tab-btn">👤 <?= htmlspecialchars($_SESSION['pseudo']) ?></a>
    <?php else : ?>
        <a href="connexion.php" class="tab-btn">Sign it</a>
    <?php endif; ?>
</div>

</header>

<!-- API weather : Météo -->
<section class="meteo-section">
    <div class="meteo-box">
        <h3>🌤️ Météo en direct</h3>
        <input type="text" id="city" placeholder="Entrer une ville..."/>
        <button id="getWeather">Voir</button>
        <div id="weather"></div>
    </div>
</section>

<div style="text-align: center; margin: 10px 0;">
    <a href="clients.php" class="btn-admin">Admin</a>
</div>
<!-- menu burger-->
<nav class="burger-menu">
    <a href="#">Menu</a>
    <a href="#">About</a>
    <a href="#">Service</a>
    <a href="#">Contact</a>

</nav>

<!-- banniere logo et perso -->
<section class="top-duo">
    <div class="banniere">
        <img id="banner-img" src="img/spy.png" alt="Bannière Spy x Family">
    </div>

    <div class="image">
        <img id="perso-img" src="img/anyaaaaa.png" alt="Personnages Spy x Family">
    </div>
</section>

<!-- Bandeau bienvenue avec animation -->
<div class="bandeau-noir">
<h1>
    <span>B</span>
    <span>I</span>
    <span>E</span>
    <span>N</span>
    <span>V</span>
    <span>E</span>
    <span>N</span>
    <span>U</span>
    <span>E</span>
    <span>  </span>

    <span>S</span>
    <span>U</span>
    <span>R</span>
    <span>  </span>
    <span>L</span>
    <span>E</span>
    <span>  </span>
    <span>S</span>
    <span>I</span>
    <span>T</span>
    <span>E</span>
    <span>  </span>
    <span>I</span>
    <span>N</span>
    <span>V</span>
    <span>E</span>
    <span>N</span>
    <span>T</span>
    <span>A</span>
    <span>R</span>
    <span>Y</span>
    <span>D</span>
    <span>R</span>
    <span>E</span>
    <span>A</span>
    <span>M</span>
    <span>S</span>
    <span>  </span>
    <span>!</span>
  </h1>
</div>

<!-- Section actualité -->
<section class="actualité">
    <div class="box">
        <div class="images">
            <img src="img/spyfamily.jpg" alt="picture">
        </div>
        <div class="text">
            <h2>Découvrez l'extraordinaire Aventure d'Anya et ses amies !</h2>
            <p>
                Venez Découvrir l'Extraordinaire aventure d'Anya et ses amies en collectionnant des cartes !
                Sortie en 2021 par l'éditeur Shūeisha vous y trouverez tout types de carte tel que :
            </p>
            <ul>
                <li>Les cartes communes</li>
                <li>Les cartes rares</li>
                <li>Les cartes super rares</li>
                <li>Les cartes collectors</li>
            </ul>
            <p>
                Collectionnez-les toutes et apprenez en plus sur la vie d'Anya Forger et de ses amies.
                Bon Espionnage !
            </p>
        </div>


      
         <!-- Swiper -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
       <div class="swiper-slide">
            <img src="img/pAnya.jpg" alt="image1">
        </div>
         <div class="swiper-slide">
            <img src="img/pBecky.jpg" alt="image1">
        </div>
         <div class="swiper-slide">
            <img src="img/pDamian.jpg" alt="image1">
        </div>
         <div class="swiper-slide">
            <img src="img/pLoid.jpg" alt="image1">
        </div>
         <div class="swiper-slide">
            <img src="img/pYor.jpg" alt="image1">
        </div>
         <div class="swiper-slide">
            <img src="img/pBond.jpg" alt="image1">
        </div>
    </div>
    <div class="swiper-pagination"></div>
  </div>

    </div>
</section>



  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

  <!-- Initialize Swiper -->
    <script>
     var swiper = new Swiper(".mySwiper", {
        slidesPerView: 3,
        spaceBetween: 30,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
         },
         autoplay: {
          delay:2000,
          disableOnInteraction: false,
         },
         loop: true,
        });
</script>

<section class="carte-mystere">
    <h2> Cartes mystère du jour ! </h2>
        <div class="card">

            <div class="badge">
                <?= $carteMystere["rarete"]; ?>
            </div>
            
            <img class="card-img" src="<?= $carteMystere["image"]; ?>" alt="carte">
            <h3><?= $carteMystere["nom"]; ?></h3>
            <p><?= $carteMystere["description"]; ?></p>
        </div> 
        

</section>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<!-- Section Galerie GLightbox im^planter dans chaque carte -->
<section class="carte-box">
  <div class="carte-container">
    <div class="galerie">
      
<?php 
//selection des informations des cartes de la BDD+ Glightbox pour un visuel dynamique 
$cartes = $pdo->query("SELECT * FROM cartes")->fetchAll();

foreach($cartes as $carte) {
?>
<div class="carte tab-card">
  <a href="<?= $carte['image'] ?>" class="glightbox"
     data-description="<?= $carte['description'] ?>">
    <img src="<?= $carte['image'] ?>" alt="<?= $carte['titre'] ?>">
  </a>
  <p><?= $carte['titre'] ?></p>
  <span><?= $carte['rarete'] ?></span>
</div>

<?php } ?>

    </div>
  </div>
</section>


<!-- Footer -->
<div class="footer">
    <h3>CONTACT-NOUS POUR PLUS D'INFOS</h3>
    <ul>
        <li>Créé sur Visual Studio Code à l'IIM Digital School</li>
        <li>Sources des images : Pinterest et Weiss Schwarz</li>
    </ul>

    <footer>
        <small>Copyright © 2025 inventarydream.com. Tous droits réservés.</small>
    </footer>
</div>


<script>
    //affichage du glightbox lorsuq'on clique sur une carte
  const lightbox = GLightbox({
    selector: '.glightbox',
    loop: true,
    openEffect: 'zoom',
    descPosition: 'bottom'
  });
</script>

<script src="main.js"></script>
</body>
</html>