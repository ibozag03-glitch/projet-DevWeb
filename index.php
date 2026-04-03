<?php require_once 'config/dataBase.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'acceuil</title>
</head>
<?php include 'includes/header.php'; ?>
<body class="body bg-secondary">
    <div class="divId">
        <img class="w-3" src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png">
    </div>
<hr>
    <h1 class="text-center">Nos Annonces</h1>
    <p class="text-center">Ici vous verrez toute l'actus des Annonces publiés.</p>
    <section class="row p-4 gap-4 border m-2">
        <div class="col-3 card card-hover">
            <img src="http://localhost/projet-DevWeb/assets/images/KitCuisine.webp" style="width: 100%; height:150px;" class="card-img-top" alt="...">
            <div class="card-body" >
                <h5 class="card-title">Card title 1</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
        <div class="col-4 card border rounded" id="box2">
            <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitCuisine2.png" style="width: 30%;" class="card-img-top">
            <div class="card-body" >
                <h5 class="card-title">Card title 2</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
        <div class="col-4 card border rounded" id="box3">
            <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitPlayStation.png" style="width: 30%;" class="card-img-top" > 
            <div class="card-body" >
                <h5 class="card-title">Card title 3</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
        <div class="col-4 card border rounded" id="box4">
            <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitGaming.png" style="width: 30%;" class="card-img-top">
            <div class="card-body" >
                <h5 class="card-title">Card title 4</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
        <div class="col-4 card border rounded" id="box5">
            <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitLaptop.png" style="width: 30%;" class="card-img-top">
            <div class="card-body" >
                <h5 class="card-title">Card title 5</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
        <div class="col-3 card border rounded" id="box6">
            <img class="AnnoncesImg" src="http://localhost/projet-DevWeb/assets/images/KitTV.png"  style="width: 30%;" class="card-img-top">
            <div class="card-body" >
                <h5 class="card-title">Card title</h5><hr>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            </div>
        </div>
    </section>
</body>
</html>