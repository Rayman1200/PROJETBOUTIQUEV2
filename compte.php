<!DOCTYPE html>
<html lang="fr">
<?php
session_start();

$host = "localhost";
$user = "postgres";
$pass = "raymond2008";
$dbname = "sitedevente";
$port = "5432";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion PostgreSQL : " . $e->getMessage());
}

$idclient = $_SESSION['utilisateur_id'] ?? null;
if (!$idclient) {
    header('Location: connexioncompte/connexion.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM favoris WHERE idclient = :idclient");
$stmt->execute(['idclient' => $idclient]);
$favories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mes Favoris - Al-Ummah Shopping</title>

<link rel="stylesheet" href="codecss\css.css">
<style>

    
</style>

</head>

<body>

<nav>
    <div class="nav-container">
        <a href="http://localhost/projetboutiqueV2/client.php">
            <img src="image\téléchargement.png" alt="Accueil">
            <a class="brand" href="client.php">Al-Ummah Shopping</a>
        </a>
        
        <div class="nav-links">
        <?php if (!isset($_SESSION['utilisateur_id'])): ?>
            <a class="btn-primary" href="connexioncompte/connexion.php">Connexion</a>
        <?php else: ?>
            <a class="btn-success" href="panier.php">Panier</a>
            <a class="btn-danger" href="favorie.php">Favoris</a>
        <?php endif; ?>
        </div>
    </div>
</nav><main>
 <div class="tm-bg-primary-dark tm-block tm-block-settings">
              <h2 class="tm-block-title">Account Settings</h2>
              <form action="" class="tm-signup-form row">
                <div class="form-group col-lg-6">
                  <label for="name">Account Name</label>
                  <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-control validate"
                  />
                </div>
                <div class="form-group col-lg-6">
                  <label for="email">Account Email</label>
                  <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-control validate"
                  />
                </div>
                <div class="form-group col-lg-6">
                  <label for="password">Password</label>
                  <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-control validate"
                  />
                </div>
                <div class="form-group col-lg-6">
                  <label for="password2">Re-enter Password</label>
                  <input
                    id="password2"
                    name="password2"
                    type="password"
                    class="form-control validate"
                  />
                </div>
                <div class="form-group col-lg-6">
                  <label for="phone">Phone</label>
                  <input
                    id="phone"
                    name="phone"
                    type="tel"
                    class="form-control validate"
                  />
                </div>
                <div class="form-group col-lg-6">
                  <label class="tm-hide-sm">&nbsp;</label>
                  <button
                    type="submit"
                    class="btn btn-primary btn-block text-uppercase"
                  >
                    Update Your Profile
                  </button>
                </div>
                <div class="col-12">
                  <button
                    type="submit"
                    class="btn btn-primary btn-block text-uppercase"
                  >
                    Delete Your Account
                  </button>
                  <input type="button" value="🔓 Se déconnecter" onclick="window.location.href='http://localhost/projetboutiqueV2/codephp/deconnexioncompte/deconnexion.php'">

                </div></main>