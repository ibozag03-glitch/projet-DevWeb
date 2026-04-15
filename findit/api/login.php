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
    header('location: http://localhost/projet-DevWeb/index.php');
}elseif($connectionEmail !== $row["email"]){
    echo"E-mail incorrect !";
}else{
    echo"Mot de passe incorrect !";
}
?>
