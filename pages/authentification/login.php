<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login FindIt </title>
  <link rel="stylesheet" href="style.css">
  <script src="https://kit.fontawesome.com/ed32345796.js" crossorigin="anonymous"></script>
</head>
<body>
  <section>
    <h1>Connexion</h1>
    <div class="input box">
      <input type="email" placeholder="E-mail" required>
      <i class="fa-solid fa-user"></i>
    </div>
    <div class="input box">
      <input type="password" placeholder="Mot de passe" required>
      <i class="fa-solid fa-lock"></i>
    </div>
    <div class="remember">
      <label><input type="checkbox"> Se souvenir de moi</label>

    </div>
    <div class="input box">
      <button  class="login-button" type="submit">Se connecter</button> 
    </div>
    <p>Pas de compte ? <a href="register.php">S'inscrire</a></p>
  </section>
  
</body>
</html>