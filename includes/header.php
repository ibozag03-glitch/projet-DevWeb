<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="http://10.5.22.194/projet-DevWeb/assets/css/style.css">

<!-- <?php //session_start(); ?> -->

<header class="border sticky-top" data-bs-theme="dark">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid px-2 px-md-4">
        <a class="navbar-brand" href="#">FindIt</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul class="navbar-nav mb-2 mb-lg-0 flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="http://10.5.22.194/projet-DevWeb/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://10.5.22.194/projet-DevWeb/pages/annonces/index.php">Annonces</a>
                </li>
                <li class="nav-item">
                    <a href="http://10.5.22.194/projet-DevWeb/pages/messages/index.php">Message</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Àpropos</a>
                </li>
            </ul>
            <form class="d-flex flex-grow-1 flex-lg-grow-0 ms-2 ms-lg-3 me-2 me-lg-3" method="GET" action="http://10.5.22.194/projet-DevWeb/pages/annonces/index.php">
                <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? '') ?>" class="form-control rounded" placeholder="Recherche" style="min-width: 150px;">
                <button class="btn btn-outline-success" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <div class="dropdown-center text-center ms-auto ms-lg-3">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-circle-user"></i> <?php echo $_SESSION["prenom"]; ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="http://10.5.22.194/projet-DevWeb/pages/user/profil.php">Profil</a></li>
                    <li><a class="dropdown-item" href="http://10.5.22.194/projet-DevWeb/pages/user/mes-favoris.php">Favoris</a></li>
                    <li><a class="dropdown-item" href="http://10.5.22.194/projet-DevWeb/pages/user/mes-annonces.php">Mes annonces</a></li>
                    <?php  ?>
                    <li><a class="dropdown-item" href="http://10.5.22.194/projet-DevWeb/pages/admin/dashbord.php">Dashboard</a></li>
                    <?php  ?>
                    <li><a class="dropdown-item" href="http://10.5.22.194/projet-DevWeb/logout.php">Déconnexion</a></li>
                </ul>
            </div>
        </div>
  </div>
</nav>
</header><br>