<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = $pdo->prepare("
    SELECT u.*, a.statut, a.utilisateur_id as demandeur 
    FROM amis a 
    JOIN utilisateurs u ON (u.id = a.ami_id OR u.id = a.utilisateur_id) 
    WHERE (a.utilisateur_id = ? OR a.ami_id = ?) AND u.id != ?
    ORDER BY a.date_demande DESC
");
$sql->execute([$user_id, $user_id, $user_id]);
$amis = $sql->fetchAll();

include 'includes/header.php';
?>

<h2>Mes Amis</h2>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link text-dark active" data-bs-toggle="tab" href="#tous">Tous les amis</a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-dark" data-bs-toggle="tab" href="#demandes">Demandes reçues</a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-dark" data-bs-toggle="tab" href="#envoyees">Demandes envoyées</a>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tous">
        <div class="row">
            <?php foreach($amis as $ami): ?>
                <?php if($ami['statut'] == 'accepte'): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <?php if($ami['photo_profil']): ?>
                            <img src="uploads/<?php echo $ami['photo_profil']; ?>" class="small-avatar mb-2">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/40" class="small-avatar mb-2">
                            <?php endif; ?>
                            <h5><?php echo $ami['pseudo']; ?></h5>
                            <a href="profil.php?id=<?php echo $ami['id']; ?>" class="btn btn-sm btn-primary">Voir profil</a>
                            <a href="conversation.php?id=<?php echo $ami['id']; ?>" class="btn btn-sm btn-success">Message</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="tab-pane fade" id="demandes">
        <div class="row">
            <?php foreach($amis as $ami): ?>
                <?php if($ami['statut'] == 'en_attente' && $ami['demandeur'] != $user_id): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <?php if($ami['photo_profil']): ?>
                            <img src="uploads/<?php echo $ami['photo_profil']; ?>" class="small-avatar mb-2">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/40" class="small-avatar mb-2">
                            <?php endif; ?>
                            <h5><?php echo $ami['pseudo']; ?></h5>
                            <a href="accepter_ami.php?id=<?php echo $ami['id']; ?>" class="btn btn-sm btn-success">Accepter</a>
                            <a href="refuser_ami.php?id=<?php echo $ami['id']; ?>" class="btn btn-sm btn-danger">Refuser</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="tab-pane fade" id="envoyees">
        <div class="row">
            <?php foreach($amis as $ami): ?>
                <?php if($ami['statut'] == 'en_attente' && $ami['demandeur'] == $user_id): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <?php if($ami['photo_profil']): ?>
                            <img src="uploads/<?php echo $ami['photo_profil']; ?>" class="small-avatar mb-2">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/40" class="small-avatar mb-2">
                            <?php endif; ?>
                            <h5><?php echo $ami['pseudo']; ?></h5>
                            <span class="badge bg-warning">En attente</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
