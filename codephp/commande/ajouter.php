<?php
session_start();

try {
    $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$idclient = $_SESSION['utilisateur_id'];

// Récupération du panier
$stmt = $conn->prepare("SELECT * FROM panier WHERE idclient = :idclient");
$stmt->execute(['idclient' => $idclient]);
$paniers = $stmt->fetchAll(PDO::FETCH_ASSOC);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = $_POST['adresse'];
}



// Insertion de chaque produit du panier dans commandes
$success = true;
foreach ($paniers as $panier) {
    $prix = $panier['prix'] * $panier['quantite'];

    // 🔹 Insertion de la commande
    $stmt = $conn->prepare("INSERT INTO commandes (idclient, idproduit, quantite, prix, adresse)
                            VALUES (:idclient, :idproduit, :quantite, :prix, :adresse)");
    $success = $success && $stmt->execute([
        'idclient'  => $idclient,
        'idproduit' => $panier['idproduit'],
        'quantite'  => $panier['quantite'],
        'prix'      => $prix,
        'adresse'   => $adresse
    ]);

    // 🔹 Sélection des infos produit
    $stmt = $conn->prepare("SELECT stock, vente FROM produits WHERE idproduit = :idproduit");
    $stmt->execute(['idproduit' => $panier['idproduit']]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    // 🔹 Vérification du stock disponible
    if ($produit && $produit['stock'] >= $panier['quantite']) {
        $nouveauStock = $produit['stock'] - $panier['quantite'];
        $nouvelleVente = $produit['vente'] + $panier['quantite'];

        // 🔹 Mise à jour du stock et des ventes
        $stmt = $conn->prepare("UPDATE produits SET stock = :stock, vente = :vente WHERE idproduit = :id");
        $stmt->execute([
            'stock' => $nouveauStock,
            'vente' => $nouvelleVente,
            'id'    => $panier['idproduit']
        ]);
    } else {
        // ⛔ Stock insuffisant : traitement alternatif (log, message, exception, etc.)
        echo "Stock insuffisant pour le produit ID " . $panier['idproduit'] . "\n";
    }
}
$stmt = $conn->prepare("DELETE FROM panier WHERE idclient = :idclient");
$stmt->execute(['idclient' => $idclient]);

// Affichage du résultat
if ($success) {
    echo '<div style="padding: 15px; margin: 20px auto; border: 2px solid green; color: green; background-color: #eaf8ea; width: 60%; text-align: center; border-radius: 8px;">
            ✅ COMMANDE PASSEE
          </div>';
} else {
    echo '<div style="padding: 15px; margin: 20px auto; border: 2px solid red; color: red; background-color: #fdeaea; width: 60%; text-align: center; border-radius: 8px;">
            ❌ Une erreur s\'est produite lors de l\'ajout.
          </div>';
}
        echo '<script>
                setTimeout(function() {
                    window.location.href = "http://localhost/projetboutiqueV2/client.php";
                }, 3000);
              </script>';
?>