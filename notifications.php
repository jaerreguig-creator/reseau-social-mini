<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = $pdo->prepare("
    SELECT u.pseudo 
    FROM amis a 
    JOIN utilisateurs u ON a.utilisateur_id = u.id 
    WHERE a.ami_id = ? AND a.statut = 'en_attente'
");
$sql->execute([$user_id]);
$demandes = $sql->fetchAll();

$sql = $pdo->prepare("
    SELECT COUNT(*) as total 
    FROM messages_prives 
    WHERE destinataire_id = ? AND lu = 0
");
$sql->execute([$user_id]);
$messages = $sql->fetch();

if(count($demandes) == 0 && $messages['total'] == 0) {
    echo "<p>Aucune notification</p>";
} else {
    if(count($demandes) > 0) {
        echo "<p><strong>Demandes d'amis:</strong></p>";
        foreach($demandes as $d) {
            echo "<p>" . htmlspecialchars($d['pseudo']) . " veut être votre ami</p>";
        }
        echo "<a href='amis.php' class='btn btn-sm btn-primary'>Voir les demandes</a><hr>";
    }
    
    if($messages['total'] > 0) {
        echo "<p><strong>Messages non lus:</strong> " . $messages['total'] . "</p>";
        echo "<a href='messages.php' class='btn btn-sm btn-success'>Voir les messages</a>";
    }
}
?>
