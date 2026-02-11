<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = $pdo->prepare("
    SELECT u.id, u.pseudo, u.photo_profil,
    (SELECT message FROM messages_prives WHERE (expediteur_id = u.id AND destinataire_id = ?) OR (expediteur_id = ? AND destinataire_id = u.id) ORDER BY date_envoi DESC LIMIT 1) as dernier_message,
    (SELECT COUNT(*) FROM messages_prives WHERE expediteur_id = u.id AND destinataire_id = ? AND lu = 0) as non_lus
    FROM utilisateurs u
    WHERE u.id IN (
        SELECT DISTINCT CASE WHEN expediteur_id = ? THEN destinataire_id ELSE expediteur_id END
        FROM messages_prives
        WHERE expediteur_id = ? OR destinataire_id = ?
    )
    ORDER BY (SELECT date_envoi FROM messages_prives WHERE (expediteur_id = u.id AND destinataire_id = ?) OR (expediteur_id = ? AND destinataire_id = u.id) ORDER BY date_envoi DESC LIMIT 1) DESC
");
$sql->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
$conversations = $sql->fetchAll();

include 'includes/header.php';
?>

<h2>Messages</h2>

<div class="row">
    <div class="col-md-8">
        <?php if(count($conversations) == 0): ?>
        <div class="alert alert-info">Aucune conversation</div>
        <?php endif; ?>
        
        <?php foreach($conversations as $conv): ?>
        <a href="conversation.php?id=<?php echo $conv['id']; ?>" class="text-decoration-none">
            <div class="card mb-2">
                <div class="card-body d-flex align-items-center">
                    <?php if($conv['photo_profil']): ?>
                    <img src="uploads/<?php echo $conv['photo_profil']; ?>" class="small-avatar me-3">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/40" class="small-avatar me-3">
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <h5 class="mb-1"><?php echo $conv['pseudo']; ?>
                            <?php if($conv['non_lus'] > 0): ?>
                            <span class="notification-badge"><?php echo $conv['non_lus']; ?></span>
                            <?php endif; ?>
                        </h5>
                        <p class="mb-0 text-muted"><?php echo substr($conv['dernier_message'], 0, 50); ?>...</p>
                    </div>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
