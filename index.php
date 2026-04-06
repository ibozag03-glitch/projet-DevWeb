<?php require_once 'config/dataBase.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/header.php';?>
    <title>Page d'acceuil</title>
</head>
<body class="bodyIndex">
    <!-- Contenue principale -->
    <main class="p-5" style="width: 70%; margin:auto;">
        <!-- Section Présentation -->
        <section class="text-center py-5">
            <div>
                <h1 class="display-4">Bienvenue sur FindIt</h1>
                <p class="lead">Publiez, découvrez et échangez des annonces facilement</p>
            </div>
        </section>
        <hr>
        <!-- Section des Annonces -->
        <section class="row p-4 gap-4 borde m-4 border">
            <h1 class="text-center">Nos Annonces</h1>
            <p class="text-center">Ici vous verrez toute l'actus des Annonces publiés.</p>
            <div class="col-3 p-0 card hoverElements border rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine.webp" style="width: 100%; height:150px;" class="card-img-top" alt="...">
                <div class="card" >
                    <h5 class="card-title">Card title 1</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 card hoverElements border rounded" id="box2">
                <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitCuisine2.png" style="width: 30%;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 2</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 card hoverElements border rounded" id="box3">
                <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitPlayStation.png" style="width: 30%;" class="card-img-top" > 
                <div class="card-body" >
                    <h5 class="card-title">Card title 3</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 card hoverElements border rounded" id="box4">
                <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitGaming.png" style="width: 30%;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 4</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 card hoverElements border rounded" id="box5">
                <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitLaptop.png" style="width: 30%;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 5</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-3 card hoverElements border rounded" id="box6">
                <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitTV.png"  style="width: 30%;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
        </section>
        <hr>
        <!-- Section À propos -->
        <section class="row gap-4 border m-4 d-grid ">
            <div class="d-flex align-items-center d-grid gap-3 column-gap-5  col-11 p-4">
                <span class="border col-4 m-5">
                    <h1>À propos de FindIt</h1>
                    <p>Nous sommes une équipe passionnée dédiée à créer des solutions innovantes qui transforment la façon dont vous travaillez. 
                        Notre mission est de vous fournir les meilleurs outils pour réussir.</p>
                    <p class="">
                        <ul>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                        </ul>
                    </p>
                    <a class="btn btn-outline-dark test-start" href="#">Découvrir nos services</a>
                </span>
                <div class="col-3 card border float-end shadow rounded divId">
                    <img class="w-3 shadow" src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png">
                </div>
            </div> 
        </section>
        <hr>
        <!-- Section affichage des produits -->
        <section  class="row p-4 gap-4 border m-4 d-grid">
                <div class="border d-flex align-items-center d-grid gap-3 p-4 overflow-hidden divProduit">
                    <span class="border produit display-5">PRODUIT1</span>
                    <span class="border produit display-5">PRODUIT2</span>
                    <span class="border produit display-5">PRODUIT3</span>
                    <span class="border produit display-5">PRODUIT4</span>
                    <span class="border produit display-5">PRODUIT5</span>
                    <span class="border produit display-5">PRODUIT1</span>
                    <span class="border produit display-5">PRODUIT2</span>
                    <span class="border produit display-5">PRODUIT3</span>
                    <span class="border produit display-5">PRODUIT4</span>
                    <span class="border produit display-5">PRODUIT5</span>
                </div>
        </section>
    </main>
    <!-- Contenu footer -->
</body>
</html>