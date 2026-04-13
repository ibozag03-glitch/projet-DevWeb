<?php 
include '../../config/dataBase.php';
session_start();

$connectionEmail = $_POST["email"];
$connectionMdp = $_POST["mdp"];

$sqlSearchUser = mysqli_prepare($dataBaseConnection,"SELECT * from users where email = ?");
mysqli_stmt_bind_param($sqlSearchUser,"s",$connectionEmail);
mysqli_stmt_execute($sqlSearchUser);
$searchUserResult = mysqli_stmt_get_result($sqlSearchUser);

$row = mysqli_fetch_assoc($searchUserResult); var_dump($row);

if($row && password_verify($connectionMdp, $row["mdp"]) && $connectionEmail == $row["email"]){
    $_SESSION["nom"] = $row["nom"];
    $_SESSION["prenom"] = $row["prenom"];
    $_SESSION["email"] = $row["email"];
    $_SESSION["adresse"] = $row["adresse"];
    $_SESSION["telephone"] = $row["telephone"];
    $_SESSION["id_users"] = $row["id_users"];
    $_SESSION['login'] = TRUE;
<<<<<<< HEAD
    header('location: http://localhost/projet-DevWeb/index.php');
=======
    header('location: http://192.168.1.190/projet-DevWeb/index.php');
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
}elseif($connectionEmail !== $row["email"]){
    echo"E-mail incorrect !";
}else{
    echo"Mot de passe incorrect !";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<<<<<<< HEAD
    <link rel="stylesheet" href="http://localhost/projet-DevWeb/assets/css/style.css">
=======
    <link rel="stylesheet" href="http://192.168.1.190/projet-DevWeb/assets/css/style.css">
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Login</title>
</head>    

<body class="body bg-secondary" id="bodyLogin">

    <form action="login.php" method="POST" class="divRegister shadow-lg p-5 mb-5 border row g-3">
<<<<<<< HEAD
        <a class="btn col-3" href="http://localhost/projet-DevWeb/index.php"><i class="fa-regular fa-circle-left"></i> Acceuil</a>
=======
        <a class="btn col-3" href="http://192.168.1.190/projet-DevWeb/index.php"><i class="fa-regular fa-circle-left"></i> Acceuil</a>
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
        <h1 class="text-center">Connexion</h1><br>
        <label for="emailEntry"><i class="fa-solid fa-envelope"></i> E-mail</label>
        <input class="form-control" id="emailEntry" required type="email" name="email"><br>
        <label for="passwordEntry"><i class="fa-solid fa-lock"></i> Mot de passe</label>
        <input class="form-control" id="passwordEntry" required type="password" name="mdp"><br>
        <div>
            <input required type="checkbox" id="remember"> <label for="remember">Se souvenir de moi</label><br><br>
        </div>
        <button type="submit" class="btn btn-outline-primary col-6 m-auto d-grid">Se connecter</button>
        <div class="text-center">
<<<<<<< HEAD
            <p>Vous n'avez pas de compte ? <a href="http://localhost/projet-DevWeb/pages/authentification/register.php">S'inscrire</a></p>
=======
            <p>Vous n'avez pas de compte ? <a href="http://192.168.1.190/projet-DevWeb/pages/authentification/register.php">S'inscrire</a></p>
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
        </div>
    </form>
    
</body>
</html>