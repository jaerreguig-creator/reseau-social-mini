<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$results = [];

if(isset($_GET['q']) && !empty($_GET['q'])) {
    $search = '%' . $_GET['q'] . '%';
    $sql = $pdo->prepare("SELECT * FROM utilisateurs WHERE (pseudo LIKE ? OR nom_complet LIKE ?) AND id != ?");
    $sql->execute([$search, $search, $user_id]);
    $results = $sql->fetchAll();
}

include 'includes/header.php';
?>

<h2>Rechercher des utilisateurs</h2>

<div class="row">
    <div class="col-md-8">
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Rechercher par pseudo ou nom..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
        
        <?php if(isset($_GET['q'])): ?>
            <?php if(count($results) == 0): ?>
            <div class="alert alert-info">Aucun résultat trouvé</div>
            <?php endif; ?>
            
            <?php foreach($results as $user): ?>
            <div class="card mb-2">
                <div class="card-body d-flex align-items-center">
                    <?php if($user['photo_profil']): ?>
                    <img src="uploads/<?php echo $user['photo_profil']; ?>" class="small-avatar me-3">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/40" class="small-avatar me-3">
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <h5 class="mb-0"><?php echo $user['pseudo']; ?></h5>
                        <small class="text-muted"><?php echo $user['nom_complet']; ?></small>
                    </div>
                    <a href="profil.php?id=<?php echo $user['id']; ?>" class="btn btn-primary btn-sm">Voir profil</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
