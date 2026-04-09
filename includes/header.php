<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="http://localhost/projet-DevWeb/assets/css/style.css">

<!-- <?php session_start(); ?> -->

<header class="border sticky-top" data-bs-theme="dark">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid px-auto">
            <a class="navbar-brand" href="#">FindIt</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-flex justify-content-evenly" id="navbarSupportedContent">
                <ul class="navbar-nav mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="http://localhost/projet-DevWeb/index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/projet-DevWeb/pages/annonces/index.php">Annonces</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/projet-DevWeb/pages/messages/index.php">Messages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Àpropos</a>
                        </li>
                    </ul>
                <form class="d-flex justify-content-center" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
                <div class="dropdown-center text-center mx-5">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-circle-user"></i> <?php  ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="http://localhost/projet-DevWeb/pages/user/profil.php">Profil</a></li>
                        <li><a class="dropdown-item" href="http://localhost/projet-DevWeb/pages/user/mes-favoris.php">Favoris</a></li>
                        <li><a class="dropdown-item" href="http://localhost/projet-DevWeb/pages/user/mes-annonces.php">Mes annonces</a></li>
                        <li><a class="dropdown-item" href="http://localhost/projet-DevWeb/logout.php">Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header><br>