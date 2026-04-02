<?php
session_start();
require 'config.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($motdepasse, $user['motdepasse'])){
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['prenom'] = $user['prenom'];
        header("Location: welcome.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - FindIt</title>
</head>
<body>
<h2>Connexion</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="motdepasse" placeholder="Mot de passe" required><br><br>
    <button type="submit" name="login">Se connecter</button>
</form>
<p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
</body>
</html>