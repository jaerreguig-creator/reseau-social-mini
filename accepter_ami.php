<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$ami_id = $_GET['id'];

$sql = $pdo->prepare("UPDATE amis SET statut = 'accepte' WHERE utilisateur_id = ? AND ami_id = ?");
$sql->execute([$ami_id, $user_id]);

header("Location: amis.php");
exit;
?>
