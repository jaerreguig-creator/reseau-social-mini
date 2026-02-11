<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profile_id = isset($_GET['id']) ? $_GET['id'] : $user_id;
$is_own_profile = ($profile_id == $user_id);

$sql = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$sql->execute([$profile_id]);
$profile = $sql->fetch();

if (!$profile) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $is_own_profile) {
    $nom_complet = $_POST['nom_complet'];
    $bio = $_POST['bio'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $filename = time() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $filename);
        $sql = $pdo->prepare("UPDATE utilisateurs SET nom_complet = ?, bio = ?, photo_profil = ? WHERE id = ?");
        $sql->execute([$nom_complet, $bio, $filename, $user_id]);
    } else {
        $sql = $pdo->prepare("UPDATE utilisateurs SET nom_complet = ?, bio = ? WHERE id = ?");
        $sql->execute([$nom_complet, $bio, $user_id]);
    }

    header("Location: profil.php");
    exit;
}

$sql = $pdo->prepare("SELECT p.*, u.pseudo, u.photo_profil,
    (SELECT COUNT(*) FROM likes WHERE publication_id = p.id) as nb_likes
    FROM publications p 
    JOIN utilisateurs u ON p.utilisateur_id = u.id 
    WHERE p.utilisateur_id = ?
    ORDER BY p.date_publication DESC");
$sql->execute([$profile_id]);
$publications = $sql->fetchAll();

$friend_status = null;
if (!$is_own_profile) {
    $check = $pdo->prepare("SELECT * FROM amis WHERE (utilisateur_id = ? AND ami_id = ?) OR (utilisateur_id = ? AND ami_id = ?)");
    $check->execute([$user_id, $profile_id, $profile_id, $user_id]);
    $friend = $check->fetch();
    if ($friend) {
        $friend_status = $friend['statut'];
    }
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <?php if ($profile['photo_profil']): ?>
                    <img src="uploads/<?php echo $profile['photo_profil']; ?>" class="profile-img mb-3">
                <?php else: ?>
                    <img src="https://via.placeholder.com/150" class="profile-img mb-3">
                <?php endif; ?>
                <h4><?php echo $profile['pseudo']; ?></h4>
                <p><?php echo $profile['nom_complet']; ?></p>
                <p><?php echo $profile['bio']; ?></p>

                <?php if (!$is_own_profile): ?>
                    <?php if ($friend_status == 'accepte'): ?>
                        <span class="badge bg-success">Amis</span>
                    <?php elseif ($friend_status == 'en_attente'): ?>
                        <span class="badge bg-warning">Demande en attente</span>
                    <?php else: ?>
                        <a href="ajouter_ami.php?id=<?php echo $profile_id; ?>" class="btn btn-primary">Ajouter en ami</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($is_own_profile): ?>
            <div class="card mt-3">
                <div class="card-header">Modifier le profil</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="nom_complet" class="form-control" value="<?php echo $profile['nom_complet']; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control"><?php echo $profile['bio']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Photo de profil</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <h4>Publications</h4>
        <?php foreach ($publications as $post): ?>
            <div class="card">
                <div class="card-body">
                    <small class="text-muted"><?php echo $post['date_publication']; ?></small>
                    <p><?php echo nl2br(htmlspecialchars($post['contenu'])); ?></p>
                    <?php if ($post['image']): ?>
                        <div style="    justify-self: center;">
                            <img src="uploads/<?php echo $post['image']; ?>" class="post-img mb-3">
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="text-danger">❤ <?php echo $post['nb_likes']; ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>