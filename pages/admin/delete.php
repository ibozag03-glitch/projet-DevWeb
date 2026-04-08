<?php

session_start();

include '../../config/dataBase.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM users 
            WHERE id_users='$id'";

    $result = mysqli_query($dataBaseConnection, $sql);

    if(!$result){
        die("Erreur suppression : " . mysqli_error($dataBaseConnection));
    }

}

header("Location: users.php");
exit();

?>