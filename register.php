<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pseudo = $_POST['pseudo'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $nom_complet = $_POST['nom_complet'];
    
    if($password != $confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        $check = $pdo->prepare("SELECT * FROM utilisateurs WHERE pseudo = ? OR email = ?");
        $check->execute([$pseudo, $email]);
        
        if($check->rowCount() > 0) {
            $error = "Ce pseudo ou email existe déjà";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = $pdo->prepare("INSERT INTO utilisateurs (pseudo, email, mot_de_passe, nom_complet) VALUES (?, ?, ?, ?)");
            $sql->execute([$pseudo, $email, $hash, $nom_complet]);
            $success = "Inscription réussie! Vous pouvez vous connecter";
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Inscription</h3>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pseudo</label>
                        <input type="text" name="pseudo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="nom_complet" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmer mot de passe</label>
                        <input type="password" name="confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </form>
                <p class="mt-3">Déjà un compte? <a href="login.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
