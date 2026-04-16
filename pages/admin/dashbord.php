<?php

session_start();

include '../../config/dataBase.php';
include '../../includes/header.php';

/* Vérification admin (à activer plus tard) */

// if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
//     header("Location: ../index.php");
//     exit();
// }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard Admin</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">
        Dashboard Administrateur
        </h2>
        <div class="row justify-content-center">
            <!-- Gestion utilisateurs -->
            <div class="col-md-4 mb-3">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">
                            Gestion des utilisateurs
                        </h5>
                        <p class="card-text">
                            Voir, modifier et supprimer les utilisateurs.
                        </p>
                        <a href="users.php"class="btn btn-primary">
                            Voir les utilisateurs
                        </a>
                    </div>
                </div>
            </div>
            <!-- Gestion annonces (plus tard) -->
            <div class="col-md-4 mb-3">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">
                            Gestion des annonces
                        </h5>
                        <p class="card-text">
                            Gérer les annonces du site.
                        </p>
                        <a href="../annonces/index.php" class="btn btn-secondary">
                            Bientôt disponible
                        </a>
                    </div>
                </div>
            </div>
            <!-- Gestion produits (plus tard) -->
            <div class="col-md-4 mb-3">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">
                            Gestion des produits
                        </h5>
                        <p class="card-text">
                            Voir les produits disponibles.
                        </p>
                        <a href="#" class="btn btn-secondary">
                            Bientôt disponible
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>