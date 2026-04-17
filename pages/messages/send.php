<?php
session_start();
include '../../config/dataBase.php';
// include '../../includes/header.php';

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id_discussion = isset($_POST['id_discussion']) ? (int) $_POST['id_discussion'] : 0;var_dump($id_discussion);
    $contenu = isset($_POST['contenu']) ? $_POST['contenu'] : '';
    
    $currentUserId = (int) $_SESSION['id_users'];
    $date_envoi = date('Y-m-d H:i:s');
    
    if ($id_discussion > 0 && !empty($contenu)) {
        $sqlEnvoiMessage = "INSERT INTO message (id_discussion, id_users, contenu) VALUES (?, ?, ?)";
        $envoiMessage = mysqli_prepare($dataBaseConnection, $sqlEnvoiMessage);
        
        mysqli_stmt_bind_param($envoiMessage, "iis", $id_discussion, $currentUserId, $contenu);
        
        if (mysqli_stmt_execute($envoiMessage)) {
            header('Location: conversation.php?id_discussion=' . $id_discussion);
            exit();
        }
    }else{echo "Non, c'est pas parti";}
}

// header('Location: index.php');
// exit();
?>
