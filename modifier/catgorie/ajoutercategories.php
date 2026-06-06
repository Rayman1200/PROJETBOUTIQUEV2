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

// Vérifie si l'email ou le pseudo existe déjà
$stmt = $conn->prepare("SELECT * FROM categories WHERE nom = :nom ");
$stmt->execute(['nom' => $nom]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
        echo '<div style="...">⚠️ NOM est déjà utilisé. Choisissez-en un autre.</div>';
} else {
 

    // Insertion
    $stmt = $conn->prepare("INSERT INTO categories (nom) VALUES (:nom)");
    $success = $stmt->execute([
        'nom' => $nom
    ]);

    if ($success) {
        echo '<div style="...">✅ Produit ajouté avec succès !</div>';
    } else {
        echo '<div style="...">❌ Une erreur s\'est produite lors de l\'ajout.</div>';
    }
}
?>