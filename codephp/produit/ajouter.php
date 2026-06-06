<?php
// Connexion à la base PostgreSQL
try {
    $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupère les données du formulaire
$nom = $_POST['name'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';
$prix = $_POST['prix'] ?? '';
$stock = $_POST['stock'] ?? '';
$image = $_POST['fileInput'] ?? '';
$image = "imagedesproduits/" . $image;

// Vérifie si l'email ou le pseudo existe déjà
$stmt = $conn->prepare("SELECT * FROM produits WHERE nom = :nom ");
$stmt->execute(['nom' => $nom]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {

        echo '<div style="...">⚠️ NOM est déjà utilisé. Choisissez-en un autre.</div>';
    
} else {
 

    // Insertion
    $stmt = $conn->prepare("INSERT INTO produits (nom, description, idcategorie, stock, prix, image) VALUES (:nom, :description, :idcategorie, :stock, :prix, :image)");
    $success = $stmt->execute([
        'nom' => $nom,
        'description' => $description,
        'idcategorie' => $category,
        'stock' => $stock,
        'prix' => $prix,
        'image' => $image
    ]);

    if ($success) {
        echo '<div style="...">✅ Produit ajouté avec succès !</div>';
        echo $image;
    } else {
        echo '<div style="...">❌ Une erreur s\'est produite lors de l\'ajout.</div>';
    }
}
    echo '<script>
               
                    window.location.href = "http://localhost/projetboutiqueV2/admin.php#produit";
            
              </script>';
        exit();
?>