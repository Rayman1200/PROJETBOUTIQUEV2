<?php
session_start();

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: http://localhost/projetboutiqueV2/connexion.php");
    exit();
}

?>
<?php
try {
    // Connexion à la base PostgreSQL
    $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupère l'ID produit depuis l'URL
$IDproduit = $_GET['id'] ?? null;
$quantite = $_GET['quantite'] ?? null;
$adresse = $_GET['adresse'];

if (!$IDproduit) {
    header("Location: admin.php");
    exit;
}

$idclient = $_SESSION['utilisateur_id'];

// Exemple d'ID client (à remplacer par l'ID réel de l'utilisateur connecté)

    $check = $conn->prepare("SELECT 1 FROM panier WHERE idclient = :idclient AND idproduit = :idproduit");
    $check->execute(['idclient' => $idclient, 'idproduit' => $IDproduit]);
if ($check->fetch()) {
        echo '<div style="padding: 15px; margin: 20px auto; border: 2px solid red; color: red; background-color: #fdeaea; width: 60%; text-align: center; border-radius: 8px;">
                ⚠️ Ce produit est déjà dans votre panier.
            </div>';
} else {

    $check = $conn->prepare("SELECT prix FROM produits WHERE idproduit = :idproduit");
    $check->execute(['idproduit' => $IDproduit]);
    $result = $check->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        $prix = $result['prix'];
    } else {
        echo "Produit introuvable.";
    }


    // Prépare et exécute l'insertion
    $stmt = $conn->prepare("INSERT INTO panier (idclient, idproduit, quantite,prix) VALUES (:idclient, :idproduit,:quantite,:prix )");
    $success = $stmt->execute([
        'idclient' => $idclient,
        'idproduit' => $IDproduit,
        'quantite' => $quantite,
        'prix' => $prix
    ]);

    // Affichage du résultat
    if ($success) {
        echo '<div style="padding: 15px; margin: 20px auto; border: 2px solid green; color: green; background-color: #eaf8ea; width: 60%; text-align: center; border-radius: 8px;">
                ✅ produit enregistre dans le panier!
            </div>';
    } else {
        echo '<div style="padding: 15px; margin: 20px auto; border: 2px solid red; color: red; background-color: #fdeaea; width: 60%; text-align: center; border-radius: 8px;">
                ❌ Une erreur s\'est produite lors de l\'ajout.
            </div>';
    }

}
            echo '<script>
                setTimeout(function() {
                    window.location.href = "' . $adresse . '";
                }, 3000);
              </script>';
?>