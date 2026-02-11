<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$ami_id = $_GET['id'];

if($user_id == $ami_id) {
    header("Location: index.php");
    exit;
}

$check = $pdo->prepare("SELECT * FROM amis WHERE (utilisateur_id = ? AND ami_id = ?) OR (utilisateur_id = ? AND ami_id = ?)");
$check->execute([$user_id, $ami_id, $ami_id, $user_id]);

if($check->rowCount() == 0) {
    $sql = $pdo->prepare("INSERT INTO amis (utilisateur_id, ami_id, statut) VALUES (?, ?, 'en_attente')");
    $sql->execute([$user_id, $ami_id]);
}

header("Location: profil.php?id=" . $ami_id);
exit;
?>
