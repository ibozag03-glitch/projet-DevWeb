<?php
session_start();
?>

<?php require_once 'config/dataBase.php'; ?>
<<<<<<< HEAD
<<<<<<< HEAD
        
=======

<?php
session_start();
// require_once 'includes/functions.php'; // si tu as des fonctions utiles
// Cette ligne conduit à l'erreur suivante:
// Warning: require_once(includes/functions.php): Failed to open stream: No such file or directory in C:\xampp\htdocs\projet-DevWeb\index.php on line 9


// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']);

// Récupérer les 12 dernières annonces avec info vendeur
$sql = "SELECT a.id_annonce, a.titre, a.prix, a.etat, a.description, a.image, a.date_creation,
               u.nom AS vendeur_nom, u.prenom AS vendeur_prenom
        FROM annonce a
        JOIN users u ON a.id_users = u.id_users
        ORDER BY a.date_creation DESC
        LIMIT 12";
$result = mysqli_query($conn, $sql);
//Cette ligne ne s'exécutera pas car la variable "$conn" n'existe pas dans le fichier dataBase.php destiné à la connexion à la BDD.
$annonces = mysqli_fetch_all($result, MYSQLI_ASSOC);
//Utilise les noms de variables déjà choisi ensemble, il ne faut pas en invanter en cours de route.
//Si tu te retrouve à être obligé de créer de nouvelle variables donne leur des noms qui indique ce qu'elles font.
// Pare exemple ta requète "$sql" pourrait s'appeller "$sqlRecuperationAnnonces"
?>


>>>>>>> e5642d5766776393fe24229fe444d58e68525f98
=======
        
>>>>>>> 42f736d9eea9f8fcd02886cc2be1be6aa594bae4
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
</head>
<body class="bodyIndex">
<!-- Contenu header -->
    <header class="border sticky-top">
        <?php if(!isset($_SESSION["login"])):?>
            <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
                <div class="container-fluid sticky-top">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <a class="navbar-brand mx-5" href="#">FindIt</a>
                    <div class="collapse navbar-collapse d-flex justify-content-evenly" id="navbarSupportedContent">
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
        <?php endif; ?>
        <?php  if(isset($_SESSION["login"])){ include 'includes/header.php';} ?>
    </header><br>
<!-- Contenue principale -->
    <main class="border" style="width: 80%; margin:auto;">
        <!-- Section Présentation !login -->
        <?php if(!isset($_SESSION["login"])): ?>
            <img class="z-n1 position-absolute rounded-3 col-2 card-img-top" src="http://localhost/projet-DevWeb/assets/images/KitGaming.png" 
            alt="Logo" title="Logo FindIt" style="width:auto; height:20%">
            <section id="Accueil">
                <div class="text-center">
                    <h1 class="display-4">Bienvenue sur FindIt</h1>
                    <p class="lead">Publiez, découvrez et échangez des annonces facilement</p>
                    <div>
                        <a class="btn btn-success" href="http://localhost/projet-DevWeb/pages/authentification/register.php">S'inscription</a>
                        <a class="btn btn-outline-primary" href="http://localhost/projet-DevWeb/">En savoir plus</a>
                    </div>
                </div>
            </section>
        <?php endif;?>
        <!-- Section Presentation Login -->
        <?php if(isset($_SESSION["login"])): ?>
            <section class="d-grid">
                <div class="border border-dark overflow-hidden text-center" style="width:100%; height:auto;">
                    <img src="http://localhost/projet-DevWeb/assets/images/logo.png" alt="Logo" title="Logo FindIt" style="width:100%;">
                </div>
            </section>
        <?php endif; ?>
        <hr>
    <!-- Section des Annonces -->
        <section class="row p-4 gap-4 border border-dark m-4 border" id="Annonces">
            <h1 class="text-start">Annonces récentes</h1>
            <p class="text-start">Ici vous verrez toute l'actus des Annonces publiés.</p>
            
            <div class="col-3 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine.webp" style="width: 100%; height:150px;" class="card-img-top" alt="...">
                <div class="card-body d-flex flex-column" >
                    <h5 class="card-title">Card title 1</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                        </button>
                        <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine2.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body d-flex flex-column" >
                    <h5 class="card-title">Card title 2</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                        </button>
                        <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitPlayStation.png" style="width: 100%; height:150px;" class="card-img-top" > 
                <div class="card-body d-flex flex-column" >
                    <h5 class="card-title">Card title 3</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                        </button>
                        <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitGaming.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body d-flex flex-column" >
                    <h5 class="card-title">Card title 4</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                        </button>
                        <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-4 p-0 card hoverElements rounded">
                <img src="http://localhost/projet-DevWeb/assets/images/KitLaptop.png" style="width: 100%; height:150px;" class="card-img-top">
                <div class="card-body d-flex flex-column" >
                    <h5 class="card-title">Card title 5</h5><hr>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                        </button>
                        <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-3 p-0 card hoverElements rounded">
                <div class="card-body d-flex flex-column">
                    <img src="http://localhost/projet-DevWeb/assets/images/KitTV.png" style="width: 100%; height:150px;" class="card-img-top">
                    <div class="card-body" >
                        <h5 class="card-title">Card title</h5><hr>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <button class="btn btn-sm btn-outline-primary">
                                <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                            </button>
                            <a href="view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <hr>
    <!-- Section À propos --> 
        <?php if(!isset($_SESSION["login"])):?>
        <section class="row border m-auto d-grid overflow-hidden border-dark">
            <div class="d-flex align-items-center gap-5 col">
                <div class="col-5 ms-2">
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
                    <a class="btn btn-outline-dark text-start mb-2" href="#">Découvrir nos services</a>
                </div>
                <div class="">
                    <img class="col-5 card mx-auto shadow rounded"  src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png">
                </div>
            </div> 
        </section>
        <hr><?php endif; ?>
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
    <footer class="border">
        <?php include 'includes/footer.php'; ?>
    </footer>
</body>
</html>
