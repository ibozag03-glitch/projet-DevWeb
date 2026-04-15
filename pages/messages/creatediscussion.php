<?php
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: messageIndex.php');
    exit();
}

$other_user_id = isset($_POST['other_user_id']) ? (int) $_POST['other_user_id'] : 0;

if ($other_user_id <= 0 || $other_user_id === $current_user_id) {
    die('Utilisateur invalide.');
}
$insertDiscussion = "INSERT INTO discussion (titre, type_discussion) VALUES (?, 'privee')";
$titre = 'Discussion privée';
$stmtDiscussion = mysqli_prepare($conn, $insertDiscussion);
mysqli_stmt_bind_param($stmtDiscussion, "s", $titre);
mysqli_stmt_execute($stmtDiscussion);

$new_discussion_id = mysqli_insert_id($conn);

$insertParticipant = "INSERT INTO discussion_user (id_discussion, id_user) VALUES (?, ?)";
$stmtParticipant = mysqli_prepare($conn, $insertParticipant);

mysqli_stmt_bind_param($stmtParticipant, "ii", $new_discussion_id, $current_user_id);
mysqli_stmt_execute($stmtParticipant);

mysqli_stmt_bind_param($stmtParticipant, "ii", $new_discussion_id, $other_user_id);
mysqli_stmt_execute($stmtParticipant);

header('Location: discussion.php?id_discussion=' . $new_discussion_id);
exit();
?>