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
            <a class="btn-compte" href="connexioncompte/connexion.php">Connexion</a>
        <?php else: ?>
            <a class="btn-compte" href="compte.php">Mon Compte</a>
            <a class="btn-panier" href="panier.php">Panier</a>
        <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container">
<h1>Mes Favoris</h1>

<?php if (count($favories) === 0): ?>
    <div class="alert">Vous n’avez aucun produit en favoris.</div>
<?php else: ?>

<table>
<thead>
<tr>
    <th>Nom</th>
    <th>Prix</th>
    <th>Image</th>
    <th>Supprimer</th>
    <th>Voir</th>
</tr>
</thead>
<tbody>

<?php foreach ($favories as $f):
$stmtProd = $pdo->prepare("SELECT nom, prix, image FROM produits WHERE idproduit = :id");
$stmtProd->execute(['id' => $f['idproduit']]);
$produit = $stmtProd->fetch(PDO::FETCH_ASSOC);
if (!$produit) continue;
?>

<tr>
<td><?= htmlspecialchars($produit['nom']) ?></td>
<td><?= htmlspecialchars($produit['prix']) ?> €</td>
<td><img src="<?= htmlspecialchars($produit['image']) ?>" class="product-img"></td>
<td>
<a class="btn-supprimer" href="codephp\favorie\supprimer.php?id=<?= $f['id'] ?>" onclick="return confirm('Supprimer ce produit des favoris ?')">
Supprimer
</a>
</td>
<td>
<a class="btn-voir" href="achat.php?id=<?= $f['idproduit'] ?>">
Voir
</a>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

<?php endif; ?>
</main>

<footer>
© 2025 Al-Ummah Shopping — Tous droits réservés
</footer>

</body>
</html>
