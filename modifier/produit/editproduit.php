<?php
$host = "localhost";
$user = "postgres";
$pass = "raymond2008";
$dbname = "sitedevente";
$port = "5432"; // Port par défaut de PostgreSQL

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion PostgreSQL : " . $e->getMessage());
}

$IDproduit = $_GET['id'] ?? null;
if (!$IDproduit) {
    header("Location: admin.php");
    exit;
}

// Requête pour récupérer le produit existant
$stmt = $pdo->prepare("SELECT * FROM produits WHERE IDproduit = :id");
$stmt->execute(['id' => $IDproduit]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    echo "Produit introuvable";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    $image = "imagedesproduits/".$_POST['image'];

    $stmt = $pdo->prepare("UPDATE produits SET nom = :nom, prix = :prix, stock = :stock, image= :image WHERE IDproduit = :id");
    $stmt->execute([
        'nom'   => $nom,
        'prix'  => $prix,
        'stock' => $stock,
        'id'    => $IDproduit,
        'image' => $image
    ]);

        echo '<script>
               
                    window.location.href = "http://localhost/projetboutiqueV2/admin.php#produit";
            
              </script>';
        exit();
}
?>

<h1>Modifier le produit</h1>
<form method="post">
    Nom : <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required><br>
    Prix : <input type="number" step="0.01" name="prix" value="<?= $produit['prix'] ?>" required><br>
    Quantité : <input type="number" name="stock" value="<?= $produit['stock'] ?>" required><br>
    Image : <input type="file" name="image" value="<?= $produit['image'] ?>" required><br>
    <button type="submit">Mettre à jour</button>
</form>
<a href=".php">Retour</a>