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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <title>Register</title>
</head>

<body class="body bg-secondary">
  <div id="divRegister">
    <form action="register.php" method="POST" class="form-control shadow-lg p-5 mb-5 border rounded-4">
        <h1 class="text-center">Inscription</h1>
        <label>Nom*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="text" name="nom"><br>
        <label>Prénom*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="text" name="prenom"><br>
        <label>E-mail*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="email" name="email"><br>
        <label>Mot de passe*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="password" name="mdp"><br>
        <label>Confirmation Mot de passe*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="password" name="mdp_confirm"><br>
        <label>Adresse*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="text" name="adresse"><br>
        <input required type="checkbox"> J'accepte <a href="#">les termes et conditions de confidentilité</a><br><br>
    <button type="submit" class="btn btn-outline-success col-6 m-auto d-grid">Enregistrer</button>
    <input type="hidden" name="creation-time" value="<?php time(); ?>">
    </form>
  </div>
</body>

</html>