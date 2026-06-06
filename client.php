<!DOCTYPE html>
<html lang="fr">

<?php
 require "codephp\connexionBD.php";
?>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CLIENT - Al-Ummah Shopping</title>

    <link rel="stylesheet" href="codecss\css.css">
            
 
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
                echo '<li><a class="btn-favories" href="connexion.php" >Connexion</a></li>';
            } else {
                echo '<li><a class="btn-compte" href="compte.php">Mon Compte</a></li>';
                echo '<li><a class="btn-panier" href="panier.php">Panier</a></li>';
                echo '<li><a class="btn-favories" href="favorie.php">Favoris</a></li>';
            }
            ?>
        </ul>
    </div>
</nav>

<div class="container">
<?php
$categories = pg_query($conn, "SELECT idcategorie, nom FROM categories ORDER BY nom");

while ($cat = pg_fetch_assoc($categories)) {
 
    $produits = pg_query($conn, "SELECT * FROM produits WHERE idcategorie=".$cat['idcategorie']);
    if (pg_num_rows($produits) > 0) {

        echo '<h2 class="product-category">'.$cat['nom'].'</h2>';
        echo '<div class="grid">';
        while ($p = pg_fetch_assoc($produits)) {
            echo '
            <div class="card">
                <img src="'.$p['image'].'" alt="'.$p['nom'].'">
                <div class="card-body">
                    <h1 STYLE="       text-transform:uppercase;
            text-align:center;
            font-size: 30px;
            margin-bottom: 0%;">'.$p['nom'].'</h1>
                    <p class="price">'.htmlspecialchars($p['prix']) .' frcs</p>
                    <p>Stock : '.$p['stock'].'</p>
                    <a class="buy-btn" href="achat.php?id='.$p['idproduit'].'">Acheter</a>
                </div>
            </div>';
        }
        echo '</div>';
    } 
}
pg_close($conn);
?>
</div>

<footer>
    © 2025 Al-Ummah Shopping — Tous droits réservés
</footer>

</body>
</html>
