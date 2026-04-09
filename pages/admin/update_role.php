<?php

session_start();

include '../../config/dataBase.php';

/* Vérifier que les données existent */

if(isset($_POST['id']) && isset($_POST['role'])){

    $id = $_POST['id'];
    $role = $_POST['role'];

    /* Requête SQL */

    $sql = "UPDATE users 
            SET role='$role' 
            WHERE id_users='$id'";

    mysqli_query($dataBaseConnection, $sql);

}

/* Retour à la page users */

header("Location: users.php");
exit();

?>