<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = $_GET['id'];

$check = $pdo->prepare("SELECT * FROM likes WHERE publication_id = ? AND utilisateur_id = ?");
$check->execute([$post_id, $user_id]);

if($check->rowCount() > 0) {
    $sql = $pdo->prepare("DELETE FROM likes WHERE publication_id = ? AND utilisateur_id = ?");
    $sql->execute([$post_id, $user_id]);
} else {
    $sql = $pdo->prepare("INSERT INTO likes (publication_id, utilisateur_id) VALUES (?, ?)");
    $sql->execute([$post_id, $user_id]);
}

header("Location: index.php");
exit;
?>
