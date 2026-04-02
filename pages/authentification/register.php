<?php
include 'config/dataBase.php'; 
include '../projet-DevWeb/includes/header.php';

session_start();

if(isset($_POST["email"])){

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $mdp_confirm = $_POST["mdp_confirm"];
    $adresse = $_POST["adresse"];
    $creation_time = $_POST["creation-time"];

    if(strlen($mdp)<8){
        echo"Mot de passe inférieur à 8 carractère !";
    }elseif($mdp !== $mdp_confirm){
        echo"Mots de passe différent !";
    }else{
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sql_insertionBDD = "INSERT into users ( nom, prenom, email, mdp, adresse, roles,create_at) 
        values ( '$nom','$prenom','$email','$mdp_hash','$adresse',0,$creation_time )";
        mysqli_connect($ConnectionDataBase,$sql_insertionBDD);
        echo"Connection OK !";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="http://localhost/projet-DevWeb/assets/css/style.css">
    <title>Register</title>
</head>
<!-- <?php include '../../includes/header.php';?>     -->
<body class="body bg-secondary" id="bodyRegister">
    <div>
        <!-- <div>
            <img src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png" alt="Affiche_services">
        </div> -->
        <div>
            <form action="register.php" method="POST" class="divRegister shadow-lg p-5 mb-5 border rounded-4 row g-3">
                <h1 class="text-center">Créer un compte</h1>
                <div class="nomPrenom">
                    <div id="nom">
                        <label  for="exampleFormControlInput1">Nom</label>
                        <input class="form-control" id="exampleFormControlInput1" required type="text" name="nom">
                    </div>
                    <div id="prenom">
                        <label for="exampleFormControlInput2">Prénom</label>
                        <input class="form-control" id="exampleFormControlInput2" required type="text" name="prenom">
                    </div>
                </div>
                <div>
                    <label for="exampleFormControlInput3">E-mail</label>
                    <input class="form-control" id="exampleFormControlInput3" required type="email" name="email">
                </div>
                <div>
                    <label for="exampleFormControlInput4">Mot de passe</label>
                    <input class="form-control" id="exampleFormControlInput4" required type="password" name="mdp">
                </div>
                <div>
                    <label for="exampleFormControlInput5">Confirmation Mot de passe</label>
                    <input class="form-control" id="exampleFormControlInput5" required type="password" name="mdp_confirm">
                </div>
                <div>
                    <label for="exampleFormControlInput6">Adresse</label>
                    <input class="form-control" id="exampleFormControlInput6" required type="text" name="adresse">
                </div>                
                <div>
                    <input required type="checkbox" id="exampleFormControlInput7"> <label for="exampleFormControlInput7">J'accepte</label> 
                    <a href="#">les conditions d'utilisations et politiques de confidentilité</a><br>
                </div>
                <button type="submit" class="btn btn-outline-success col-6 m-auto d-grid">Enregistrer</button>
                <div class="Account">
                    <p>Vous avez un compte ? <a href="http://localhost/projet-DevWeb/pages/authentification/login.php">Se connecter</a></p>
                </div>
            </form>
        </div>
        <div>
            <form action="register.php" method="POST" class="divRegister shadow-lg p-5 mb-5 border rounded-4 row g-3">
            <a class="btn col-3" href="http://localhost/projet-DevWeb/index.php"><i class="fa-regular fa-circle-left"></i> Retour</a>
                <h1 class="text-center">Créer un compte</h1>
                <div class="nomPrenom">
                    <div id="nom">
                        <label  for="exampleFormControlInput1">Nom</label>
                        <input class="form-control" id="exampleFormControlInput1" required type="text" name="nom">
                    </div>
                    <div id="prenom">
                        <label for="exampleFormControlInput2">Prénom</label>
                        <input class="form-control" id="exampleFormControlInput2" required type="text" name="prenom">
                    </div>
                </div>
                <div>
                    <label for="exampleFormControlInput3">E-mail</label>
                    <input class="form-control" id="exampleFormControlInput3" required type="email" name="email">
                </div>
                <div>
                    <label for="exampleFormControlInput4">Mot de passe</label>
                    <input class="form-control" id="exampleFormControlInput4" required type="password" name="mdp">
                </div>
                <div>
                    <label for="exampleFormControlInput5">Confirmation Mot de passe</label>
                    <input class="form-control" id="exampleFormControlInput5" required type="password" name="mdp_confirm">
                </div>
                <div>
                    <label for="exampleFormControlInput6">Adresse</label>
                    <input class="form-control" id="exampleFormControlInput6" required type="text" name="adresse">
                </div>                
                <div>
                    <input required type="checkbox" id="exampleFormControlInput7"> <label for="exampleFormControlInput7">J'accepte</label> 
                    <a href="#">les conditions d'utilisations et politiques de confidentilité</a><br>
                </div>
                <button type="submit" class="btn btn-outline-success col-6 m-auto d-grid">Enregistrer</button>
                <div class="Account">
                    <p>Vous avez un compte ? <a href="http://localhost/projet-DevWeb/pages/authentification/login.php">Se connecter</a></p>
                </div>
            </form>
        </div>
        <div>
            <label for="exampleFormControlInput4">Mot de passe</label>
            <input class="form-control" id="exampleFormControlInput4" required type="password" name="mdp">
        </div>
        <div>
            <label for="exampleFormControlInput5">Confirmation Mot de passe</label>
            <input class="form-control" id="exampleFormControlInput5" required type="password" name="mdp_confirm">
        </div>
        <div>
            <label for="exampleFormControlInput6">Adresse</label>
            <input class="form-control" id="exampleFormControlInput6" required type="text" name="adresse">
        </div>                
        <div>
            <input required type="checkbox" id="exampleFormControlInput7"> <label for="exampleFormControlInput7">J'accepte</label> 
            <a href="#">les conditions d'utilisations et politiques de confidentilité</a><br>
        </div>
        <button type="submit" class="btn btn-outline-success col-6 m-auto d-grid">Enregistrer</button>
        <div class="Account">
            <p>Vous avez un compte ? <a href="http://localhost/projet-DevWeb/pages/authentification/login.php">Se connecter</a></p>
        </div>
    </form>
  </div>
</body>

</html>