<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$autre_id = $_GET['id'];

$sql = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$sql->execute([$autre_id]);
$autre = $sql->fetch();

if(!$autre) {
    header("Location: messages.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = $_POST['message'];
    $sql = $pdo->prepare("INSERT INTO messages_prives (expediteur_id, destinataire_id, message) VALUES (?, ?, ?)");
    $sql->execute([$user_id, $autre_id, $message]);
    header("Location: conversation.php?id=" . $autre_id);
    exit;
}

$sql = $pdo->prepare("UPDATE messages_prives SET lu = 1 WHERE expediteur_id = ? AND destinataire_id = ?");
$sql->execute([$autre_id, $user_id]);

$sql = $pdo->prepare("
    SELECT m.*, u.pseudo 
    FROM messages_prives m 
    JOIN utilisateurs u ON m.expediteur_id = u.id
    WHERE (m.expediteur_id = ? AND m.destinataire_id = ?) OR (m.expediteur_id = ? AND m.destinataire_id = ?)
    ORDER BY m.date_envoi ASC
");
$sql->execute([$user_id, $autre_id, $autre_id, $user_id]);
$messages = $sql->fetchAll();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <?php if($autre['photo_profil']): ?>
                <img src="uploads/<?php echo $autre['photo_profil']; ?>" class="small-avatar me-2">
                <?php else: ?>
                <img src="https://via.placeholder.com/40" class="small-avatar me-2">
                <?php endif; ?>
                <h5 class="mb-0"><?php echo $autre['pseudo']; ?></h5>
            </div>
            <div class="card-body message-box" id="messages">
                <?php foreach($messages as $msg): ?>
                <div class="<?php echo $msg['expediteur_id'] == $user_id ? 'text-end' : 'text-start'; ?>">
                    <div class="<?php echo $msg['expediteur_id'] == $user_id ? 'my-message' : 'other-message'; ?> d-inline-block">
                        <?php echo htmlspecialchars($msg['message']); ?>
                        <br><small><?php echo $msg['date_envoi']; ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="card-footer">
                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="message" class="form-control" placeholder="Écrire un message..." required>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
var box = document.getElementById('messages');
box.scrollTop = box.scrollHeight;

function refreshMessages() {
    location.reload();
}
setInterval(refreshMessages, 10000);
</script>

<?php include 'includes/footer.php'; ?>
