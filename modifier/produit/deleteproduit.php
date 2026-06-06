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

$idproduit = $_GET['id'] ?? null;
if (!$idproduit) {
    echo "id du produit non spécifié.";
    exit;
}

// Vérifier si le produit existe
$stmt = $pdo->prepare("SELECT * FROM produits WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {                                                        
    echo "Produit introuvable.";
    exit;
}

// Supprimer le produit
$stmt = $pdo->prepare("DELETE FROM commandes WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM favoris WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM panier WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM produits WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

?>