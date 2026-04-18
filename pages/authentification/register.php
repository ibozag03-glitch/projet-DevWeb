<?php
include '../../config/dataBase.php'; 
session_start();



if(isset($_POST["email"])){

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $mdp_confirm = $_POST["mdp_confirm"];
    $adresse = $_POST["adresse"];
    $telephone = $_POST["telephone"];
    

    if(strlen($mdp)<8){

        echo "Mot de passe inférieur à 8 caractères !";

    }elseif($mdp !== $mdp_confirm){
        echo"<br>Mots de passe différent !";
    }else{

        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sqlInsertionUser = "INSERT INTO users ( nom, prenom, email, mdp, telephone, adresse, role) 
        VALUES ( '$nom','$prenom','$email','$mdp_hash','$telephone','$adresse','user' )";
        mysqli_query($dataBaseConnection, $sqlInsertionUser);
        
        $emailInsere = $_POST["email"];
        $sqlRecuperationUser = "SELECT * FROM users WHERE email = '$emailInsere'";
        $resultRecuperationUser = mysqli_query($dataBaseConnection, $sqlRecuperationUser);

        $_SESSION['login'] = TRUE;
        $_SESSION["nom"] = $user["nom"];
        $_SESSION["prenom"] = $user["prenom"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["adresse"] = $user["adresse"];
        $_SESSION["role"] = $user["role"];

        if($emailInsere === $user["email"] ){

            $_SESSION['login'] = TRUE;
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["prenom"] = $user["prenom"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["telephone"] = $user["telephone"];
            $_SESSION["adresse"] = $user["adresse"];
            $_SESSION["id_users"] = $user["id_users"];
            $_SESSION["role"] = $user["role"];

            header("location: http://10.5.22.194/projet-DevWeb/index.php");
        }
       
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="http://10.5.22.194/projet-DevWeb/assets/css/style.css">
    <title>Register</title>
</head>
<body class="body bg-secondary" id="bodyRegister">
    <form action="register.php" method="POST" class="mx-auto divRegister shadow-lg p-3 p-md-5 border rounded-4 row g-3" >
        <a class="btn btn-sm col-3 col-md-3 mb-3" href="http://10.5.22.194/projet-DevWeb/index.php"><i class="fa-regular fa-circle-left"></i> Retour</a>
        <h1 class="text-center mb-4">Créer un compte</h1>
        <div class="row g-2 mb-3 nomPrenom">
            <div class="col-12 col-md-6" id="nom">
                <label  for="exampleFormControlInput.1">Nom</label>
                <input class="form-control" id="exampleFormControlInput.1" required type="text" name="nom">
            </div>
            <div class="col-12 col-md-6" id="prenom">
                <label for="exampleFormControlInput.2">Prénom</label>
                <input class="form-control" id="exampleFormControlInput.2" required type="text" name="prenom">
            </div>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput3">E-mail</label>
            <input class="form-control" id="exampleFormControlInput3" required type="email" name="email">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput4">Mot de passe</label>
            <input class="form-control" id="exampleFormControlInput4" required type="password" name="mdp">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput5">Confirmation Mot de passe</label>
            <input class="form-control" id="exampleFormControlInput5" required type="password" name="mdp_confirm">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput6">Téléphone</label>
            <input class="form-control" id="exampleFormControlInput6" required type="tel" name="telephone">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput6">Adresse</label>
            <input class="form-control" id="exampleFormControlInput6" required type="text" name="adresse">
        </div>                
        <div class="mb-3">
            <input required type="checkbox" id="exampleFormControlInput7"> <label for="exampleFormControlInput7">J'accepte</label> 
            <a href="#">les conditions d'utilisations et politiques de confidentilité</a><br>
        </div>
        <button type="submit" class="btn btn-success col-6 m-auto d-grid">Enregistrer</button>
        <div class="mb-3 text-center">
            <p>Vous avez un compte ? <a href="http://10.5.22.194/projet-DevWeb/pages/authentification/login.php">Se connecter</a></p>
        </div>
    </form>
</body>

</html>