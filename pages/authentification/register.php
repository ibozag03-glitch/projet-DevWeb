<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/dataBase.php';

session_start();

include '../../config/dataBase.php'; 

if(isset($_POST["email"])){

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];
    $mdp_confirm = $_POST["mdp_confirm"];
    $adresse = $_POST["adresse"];
    $creation_time_recieve = $_POST["creation-time"];
    $creation_time = date("d/m/y - h:i:s",$creation_time_recieve);

    if(strlen($mdp)<8){

        echo "Mot de passe inférieur à 8 caractères !";

    }elseif($mdp !== $mdp_confirm){

        echo "Mots de passe différents !";

    }else{

        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

        $sql_insertionBDD = $sql = "INSERT INTO users 
        (nom, prenom, email, mdp, adresse, role, created_at) 
        VALUES 
        ('$nom','$prenom','$email','$mdp_hash','$adresse','user','$creation_time')"; 
        

        if(mysqli_query($dataBaseConnection,$sql_insertionBDD)){

            echo "Utilisateur enregistré !";

        }else{

            echo "Erreur SQL : " . mysqli_error($dataBaseConnection);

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
    <input type="hidden" name="creation-time" value="<?php echo time(); ?>">
    </form>
  </div>
</body>

</html>