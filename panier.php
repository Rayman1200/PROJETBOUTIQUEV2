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

$stmt = $pdo->prepare("SELECT * FROM panier WHERE idclient = :idclient ORDER BY id ASC");
$stmt->execute(['idclient' => $idclient]);
$paniers = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon Panier - Al-Ummah Shopping</title>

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
        <a class="btn-compte" href="compte.php">Mon Compte</a>
        <a class="btn-favories" href="favorie.php">Favoris</a>
    </div>
</div>
</nav>

<main class="container">
<h1>Mon Panier</h1>

<?php if (count($paniers) === 0): ?>
    <div class="alert">Votre panier est vide.</div>
<?php else: ?>

<table>
<thead>
<tr>
    <th>Produit</th>
    <th>Prix unitaire</th>
    <th>Quantité</th>
    <th>Total</th>
    <th>Image</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($paniers as $f):
$stmtProd = $pdo->prepare("SELECT * FROM produits WHERE idproduit = :id");
$stmtProd->execute(['id' => $f['idproduit']]);
$produit = $stmtProd->fetch(PDO::FETCH_ASSOC);
if (!$produit) continue;
$total = $produit['prix'] * $f['quantite'];
?>

<tr>
<td><?= htmlspecialchars($produit['nom']) ?></td>
<td><?= htmlspecialchars($produit['prix']) ?> frcs</td>
<td>
<form id="mod" method="get" action="codephp/panier/modifier.php">
<input type="hidden" name="id" value="<?= $f['id'] ?>">
<input type="number" onblur="document.getElementById('mod').submit();" name="quantite" min="1" max="<?= $produit['stock'] ?>" value="<?= $f['quantite'] ?>" required>

</form>
</td>
<td><?= number_format($total, 2, ',', ' ') ?> frcs</td>
<td><img src="<?= htmlspecialchars($produit['image']) ?>" class="product-img"></td>
<td>
<a class="btn-supprimer" href="codephp\panier\supprimer.php?id=<?= $f['id'] ?>" onclick="return confirm('Supprimer ce produit ?')">
Supprimer
</a>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

<hr>

<form method="post" action="codephp\commande\ajouter.php">
<label>Adresse de livraison :</label><br><br>
<input type="text" name="adresse" required style="width:100%;max-width:400px;">
<br><br>
<button class="btn-valider">Valider la commande</button>
</form>

<?php endif; ?>
</main>

<footer>
© 2025 Al-Ummah Shopping — Tous droits réservés
</footer>

</body>
</html>
