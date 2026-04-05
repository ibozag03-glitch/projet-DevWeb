<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php require_once'config/dataBase.php'; ?>

<?php
session_start();
// require_once 'includes/functions.php'; // si tu as des fonctions utiles

// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']);

// Récupérer les 12 dernières annonces avec info vendeur
$sql = "SELECT a.id_annonce, a.titre, a.prix, a.etat, a.description, a.image, a.date_creation,
               u.nom AS vendeur_nom, u.prenom AS vendeur_prenom
        FROM annonce a
        JOIN users u ON a.id_users = u.id_users
        ORDER BY a.date_creation DESC
        LIMIT 12";
// // $result = mysqli_query($conn, $sql);
// $annonces = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'acceuil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
<?php include 'includes/header.php'; ?>

<!-- Hero / Bandeau principal -->
<section class="hero bg-light text-center py-5">
    <div class="container">
        <h1 class="display-4">Bienvenue sur FindIt</h1>
        <p class="lead">Publiez, découvrez et échangez des annonces facilement</p>
        <?php if(!$isLoggedIn): ?>
            <a href="pages/authentification/login.php" class="btn btn-primary me-2">Se connecter</a>
            <a href="pages/authentification/register.php" class="btn btn-outline-primary">S'inscrire</a>
        <?php else: ?>
            <a href="pages/annonces/create.php" class="btn btn-success">Créer une annonce</a>
        <?php endif; ?>
    </div>
</section>

<!-- Barre de recherche -->
<section class="search py-4 bg-white">
    <div class="container">
        <form action="pages/annonces/index.php" method="GET" class="d-flex">
            <input type="text" name="query" class="form-control me-2" placeholder="Rechercher une annonce...">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
    </div>
</section>

<!-- Annonces récentes -->
<section class="annonces py-5 bg-light">
    <div class="container">
        <h2 class="mb-4">Dernières annonces</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach($annonces as $annonce): ?>
                <div class="col">
                    <div class="card h-100">
                        <?php if($annonce['image']): ?>
                            <img src="assets/images/<?php echo htmlspecialchars($annonce['image']); ?>" class="card-img-top" alt="Image annonce">
                        <?php else: ?>
                            <img src="assets/images/default.png" class="card-img-top" alt="Image par défaut">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($annonce['titre']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($annonce['description'],0,100)); ?>...</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?php echo htmlspecialchars($annonce['vendeur_nom'] . ' ' . $annonce['vendeur_prenom']); ?></small>
                            <span class="fw-bold"><?php echo number_format($annonce['prix'], 2, ',', ' '); ?> €</span>
                        </div>
                        <a href="pages/annonces/view.php?id=<?php echo $annonce['id_annonce']; ?>" class="stretched-link"></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Présentation du site -->
<section class="about py-5">
    <div class="container text-center">
        <h2>À propos de FindIt</h2>
        <p class="lead">Notre plateforme vous permet de publier, consulter et échanger des annonces facilement et rapidement.</p>
    </div>
</section>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
    
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>

</html>

