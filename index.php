<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contenu'])) {
    $contenu = $_POST['contenu'];
    $image = '';
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $filename = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $filename);
        $image = $filename;
    }
    
    $sql = $pdo->prepare("INSERT INTO publications (utilisateur_id, contenu, image) VALUES (?, ?, ?)");
    $sql->execute([$user_id, $contenu, $image]);
    header("Location: index.php");
    exit;
}

$sql = $pdo->prepare("
    SELECT p.*, u.pseudo, u.photo_profil,
    (SELECT COUNT(*) FROM likes WHERE publication_id = p.id) as nb_likes,
    (SELECT COUNT(*) FROM likes WHERE publication_id = p.id AND utilisateur_id = ?) as user_liked
    FROM publications p 
    JOIN utilisateurs u ON p.utilisateur_id = u.id 
    WHERE p.utilisateur_id = ? 
    OR p.utilisateur_id IN (SELECT ami_id FROM amis WHERE utilisateur_id = ? AND statut = 'accepte')
    OR p.utilisateur_id IN (SELECT utilisateur_id FROM amis WHERE ami_id = ? AND statut = 'accepte')
    ORDER BY p.date_publication DESC
");
$sql->execute([$user_id, $user_id, $user_id, $user_id]);
$publications = $sql->fetchAll();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <textarea name="contenu" class="form-control" rows="3" placeholder="Quoi de neuf?" required></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Publier</button>
                </form>
            </div>
        </div>
        
        <?php foreach($publications as $post): ?>
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <?php if($post['photo_profil']): ?>
                    <img src="uploads/<?php echo $post['photo_profil']; ?>" class="small-avatar me-2">
                    <?php else: ?>
                    <img src="" class="small-avatar me-2">
                    <?php endif; ?>
                    <div>
                        <a href="profil.php?id=<?php echo $post['utilisateur_id']; ?>"><strong><?php echo $post['pseudo']; ?></strong></a>
                        <br><small class="text-muted"><?php echo $post['date_publication']; ?></small>
                    </div>
                </div>
                <p><?php echo nl2br(htmlspecialchars($post['contenu'])); ?></p>
                <?php if($post['image']): ?>
                <img src="uploads/<?php echo $post['image']; ?>" class="post-img mb-3">
                <?php endif; ?>
                <div>
                    <a href="like.php?id=<?php echo $post['id']; ?>" class="btn btn-sm <?php echo $post['user_liked'] ? 'btn-danger' : 'btn-outline-danger'; ?>">
                        ❤ <?php echo $post['nb_likes']; ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Notifications</div>
            <div class="card-body" id="notifications">
                Chargement...
            </div>
        </div>
    </div>
</div>

<script>
function loadNotifications() {
    fetch('notifications.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('notifications').innerHTML = data;
        });
}
loadNotifications();
setInterval(loadNotifications, 5000);
</script>

<?php include 'includes/footer.php'; ?>
