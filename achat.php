<!DOCTYPE html>
<html lang="fr">
    <?php
 require "codephp\connexionBD.php";
?>

<?php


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

$IDproduit = $_GET['id'] ?? null;
if (!$IDproduit) die("Produit non spécifié.");

$stmt = $pdo->prepare("SELECT * FROM produits WHERE idproduit = :id");
$stmt->execute(['id' => $IDproduit]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) die("Produit introuvable.");



$redirectCompte  = "compte.php";
$redirectPanier  = "panier.php";
$redirectFavoris = "favorie.php";
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($produit['nom']) ?> - Al-Ummah Shopping</title>
  <link rel="stylesheet" href="codecss\css.css">
<style>
/* ===== PRODUCT ===== */
.product-box {
    background: white;
    max-width: 900px;
    margin: 30px auto;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}

.product-image {
    flex: 1 1 300px;
    text-align: center;
}

.product-image img {
    max-width: 100%;
    border-radius: 8px;
}

.product-details {
    flex: 1 1 300px;
}

.product-details h1 {
    text-align: center;
    margin-bottom: 15px;
}

.price {
    text-align: center;
    font-size: 2rem;
    color: #e67e22;
    font-weight: bold;
}

.stock {
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
    color: <?= $produit['stock'] > 0 ? '#28a745' : '#dc3545' ?>;
}

.description {
    text-align: justify;
    margin-bottom: 30px;
}

.add-to-cart {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.add-to-cart input[type="number"] {
    width: 70px;
    padding: 6px;
}

.add-to-cart input[type="submit"] {
    background: #e67e22;
    color: white;
    border: none;
    padding: 8px 20px;
    cursor: pointer;
    border-radius: 4px;
}

.add-to-cart input[type="submit"]:hover {
    background: #cf711c;
}

.favoris-link {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #e67e22;
    font-weight: bold;
    text-decoration: none;
}
</style>
</head>

<body>

<nav>
    <div class="nav-container">
        <div class="nav-left">
            <a href="client.php">
                <img src="image\téléchargement.png" alt="Accueil">
            </a>
            <a class="brand" href="client.php">Al-Ummah Shopping</a>
        </div>

        <form action="recherche.php" method="GET">
            <select name="categories">
                <option value="">Toutes catégories</option>
                <?php
                $res = pg_query($conn, "SELECT idcategorie, nom FROM categories ORDER BY nom");
                while ($row = pg_fetch_assoc($res)) {
                    
                    $produits = pg_query($conn, "SELECT * FROM produits WHERE idcategorie=".$row['idcategorie']);
                    if (pg_num_rows($produits) > 0) {
                        echo '<option value="'.$row['idcategorie'].'">'.$row['nom'].'</option>';
                    }
                }
                ?>
            </select>
            <input type="search" name="barre" placeholder="Rechercher...">
            <button type="submit" class="button-search">🔍</button>
        </form>

        <ul class="nav-links">
            <?php
            if (!isset($_SESSION['utilisateur_id'])) {
                echo '<li><a class="btn-favories" href="connexion.php">Connexion</a></li>';
            } else {
                echo '<li><a href="compte.php" class="btn-compte">Mon Compte</a></li>';
                echo '<li><a href="panier.php" class="btn-panier">Panier</a></li>';
                echo '<li><a href="favorie.php" class="btn-favories">Favoris</a></li>';
            }
            ?>
        </ul>
    </div>
</nav>


<div class="product-box">
    <div class="product-image">
        <img src="<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['image']) ?>">
    </div>

    <div class="product-details">
        <h1><?= htmlspecialchars($produit['nom']) ?></h1>
        <p class="price"><?= htmlspecialchars($produit['prix']) ?> frcs</p>
        <p class="stock">Stock : <?= (int)$produit['stock'] ?></p>
        <p class="description"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

        <form class="add-to-cart" method="GET"
              action="codephp\panier\ajouter.php">
            <input type="hidden" name="id" value="<?= (int)$IDproduit ?>">
            <input type="number" name="quantite" value="1" min="1"
                   max="<?= (int)$produit['stock'] ?>"
                   <?= $produit['stock'] == 0 ? 'disabled' : '' ?>>
            <input type="submit" value="Ajouter au panier"
                   <?= $produit['stock'] == 0 ? 'disabled' : '' ?>>
            <input type="text" name="adresse" value="http://localhost/projetboutiqueV2/achat.php?id=<?= (int)$IDproduit ?>" style="display:none;" >
        </form>
        <a class="favoris-link"
            href="codephp\favorie\ajouter.php?id=<?= (int)$IDproduit ?>&adresse=http://localhost/projetboutiqueV2/achat.php?id=<?= (int)$IDproduit ?>">
                Ajouter aux favoris
                    </a>;
            
    
    </div>
</div>
<?php
    $produits = pg_query($conn, "SELECT * FROM produits WHERE idcategorie=".$produit['idcategorie'] );
    $categories = pg_query($conn, "SELECT nom FROM categories WHERE idcategorie=".$produit['idcategorie']);
    if (pg_num_rows($produits) > 0) {

       while ($cat = pg_fetch_assoc($categories)) { echo '<h2 class="product-category">Recommandation pour la catégorie: '.$cat['nom'].'</h2>';}
        echo '<div class="grid">';
        while ($p = pg_fetch_assoc($produits)) {
            if($p['nom']!=$produit['nom']){
                echo '
                <div class="card">
                    <img src="'.$p['image'].'" alt="'.$p['nom'].'">
                    <div class="card-body">
                        <h4>'.$p['nom'].'</h4>
                        <p class="price">'.htmlspecialchars($p['prix']) .' frcs</p>
                        <p>Stock : '.$p['stock'].'</p>
                        <a class="buy-btn" href="achat.php?id='.$p['idproduit'].'">Acheter</a>
                    </div>
                </div>';
            }
        }
        echo '</div>';
    } 
pg_close($conn);
?>
<footer>
© 2025 Al-Ummah Shopping — Tous droits réservés
</footer>
</body>
</html>
