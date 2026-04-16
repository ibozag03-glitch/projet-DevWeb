<?php
include '../../config/dataBase.php';
include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}

$other_user_id = isset($_POST['other_user_id']) ? (int) $_POST['other_user_id'] : 0;
$current_user_id = (int) $_SESSION['id_users'];

if ($other_user_id <= 0 || $other_user_id === $current_user_id) {
    die('Utilisateur invalide.');
}

$insertDiscussion = "INSERT INTO discussion (titre, type_discussion) VALUES (?, 'privee')";
$titre = 'Discussion privée';
$stmtDiscussion = mysqli_prepare($dataBaseConnection, $insertDiscussion);
mysqli_stmt_bind_param($stmtDiscussion, "s", $titre);
mysqli_stmt_execute($stmtDiscussion);

$new_discussion_id = mysqli_insert_id($dataBaseConnection);

$insertParticipant = "INSERT INTO discussion_user (id_discussion, id_user) VALUES (?, ?)";
$stmtParticipant = mysqli_prepare($dataBaseConnection, $insertParticipant);

mysqli_stmt_bind_param($stmtParticipant, "ii", $new_discussion_id, $current_user_id);
mysqli_stmt_execute($stmtParticipant);

mysqli_stmt_bind_param($stmtParticipant, "ii", $new_discussion_id, $other_user_id);
mysqli_stmt_execute($stmtParticipant);

header('Location: conversation.php?id_discussion=' . $new_discussion_id);
exit();
?>