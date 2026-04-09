<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!-- Tu n'as vraiment pas besoin de ces lignes de detection d'erreur. Je les ais retirer et les erreurs ce sint quand même afficher. -->
<?php require_once 'config/dataBase.php'; ?>
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="http://localhost/projet-DevWeb/assets/css/style.css">
    <title>Page d'acceuil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tu n'as pas besion de remettre des "link" pour le bootstrap car ils déjà présent dans le fichier header.php que tu appels. -->
</head>
<body class="bodyIndex">
    <!-- Contenu header -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
            <div class="container-fluid sticky-top">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand mx-5" href="#">FindIt</a>
                <div class="collapse navbar-collapse text-center" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0" id="nav-ul">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Acceuil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#annonces">Annonces</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#apropos">À propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#produits">produits</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- Contenue principale -->
    <main class="" style="width: 80%; margin:auto;">
        <!-- Section Présentation -->
        <section class="text-center py-5" id="Accueil">
            <div>
                <h1 class="display-4">Bienvenue sur FindIt</h1>
                <p class="lead">Publiez, découvrez et échangez des annonces facilement</p>
            </div>
            <div>
                <a class="btn btn-success" href="http://localhost/projet-DevWeb/pages/authentification/register.php">S'inscription</a>
                <a class="btn btn-outline-primary" href="http://localhost/projet-DevWeb/pages/authentification/login.php">En savoir plus</a>
            </div>
        </section>
        <hr>
        <!-- Section des Annonces -->
        <section class="row p-4 gap-4 border border-dark m-4 border" id="Annonces">
            <h1 class="text-center">Nos Annonces</h1>
            <p class="text-center">Ici vous verrez toute l'actus des Annonces publiés.</p>
            <div class="col-3 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine.webp" style="width: 100%; height:150px;" class="card-img-top" alt="...">
                <div class="card-body" >
                    <h5 class="card-title">Card title 1</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine2.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 2</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitPlayStation.png" style="width: 100%; height:150px;" class="card-img-top" > 
                <div class="card-body" >
                    <h5 class="card-title">Card title 3</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitGaming.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 4</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitLaptop.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title 5</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
            <div class="col-3 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitTV.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body" >
                    <h5 class="card-title">Card title</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                </div>
            </div>
        </section>
        <!-- <hr> -->
        <!-- Section À propos -->
        <section class="row border m-4 d-grid  border-dark" id="apropos">
            <div class="d-flex align-items-center d-grid gap-1 col-9">
                <span class="col-4 m-5">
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
                <div class="col-3 card shadow rounded">
                    <img class="" src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png">
                </div>
            </div> 
        </section>
        <!-- <hr> -->
        <!-- Section affichage des produits -->
        <section  class="row p-4 gap-4 m-4 d-grid" id="produits">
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
    <?php include 'includes/footer.php'; ?>
</body>
</html>
