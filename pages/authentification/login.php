<?php 
<<<<<<< HEAD
include '../../config/dataBase.php';
session_start();

echo"<br>Yoo I'm Here !!!<br>";


var_dump($_POST);
=======
//require_once __DIR__ . '/../../config/dataBase.php';
session_start();

echo"Yoo I'm Here !!!";


//var_dump($POST);
>>>>>>> 0f6c64a582ee0e58b460424f91b66ec3bab1f927
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Login</title>
</head>

<?php include '../../includes/header.php';?>    

<body class="body bg-secondary">
    <div id="divLogin">
        <form action="login.php" method="POST" class="form-control shadow-lg p-5 mb-5 border rounded-4">
            <h1 class="text-center">Connexion</h1><br>
            <label>E-mail*</label>
            <input class="form-control" id="exampleFormControlInput1" required type="email" name="email"  ><br>
            <label>Mot de passe*</label>
            <input class="form-control" id="exampleFormControlInput1" required type="password" name="mdp" ><br><br>
            <button type="submit" class="btn btn-outline-primary col-6 m-auto d-grid">Enregistrer</button>
        </form>
    </div>
=======
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <title>Login</title>
</head>

<?php //require_once __DIR__ . '/../../includes/header.php';?>    

<body class="body bg-secondary">
  <div id="divLogin">
    <form action="login.php" method="POST" class="form-control shadow-lg p-5 mb-5 border rounded-4">
        <h1 class="text-center">Connexion</h1><br>
        <label>E-mail*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="email" name="email"  ><br>
        <label>Mot de passe*</label>
        <input class="form-control" id="exampleFormControlInput1" required type="password" name="mdp" ><br><br>
        <button type="submit" class="btn btn-outline-primary col-6 m-auto d-grid">Enregistrer</button>
    </form>
  </div>
>>>>>>> 0f6c64a582ee0e58b460424f91b66ec3bab1f927
</body>
</html>
