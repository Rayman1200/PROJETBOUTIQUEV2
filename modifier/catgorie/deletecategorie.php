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

$idcategorie = $_GET['id'] ?? null;
if (!$idcategorie) {
    echo "id non spécifié.";
    exit;
}

// Vérifier si le produit existe
$stmt = $pdo->prepare("SELECT * FROM categories WHERE idcategorie = :id");
$stmt->execute(['id' => $idcategorie]);
$categorie = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE idcategorie = :id");
$stmt->execute(['id' => $idcategorie]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$categorie) {                                                        
    echo "categorie introuvable.";
    exit;
}

// Supprimer le produit
foreach ($produits as $p){

    $idproduit = $p['idproduit'] ;

$stmt = $pdo->prepare("DELETE FROM commandes WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM favoris WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM panier WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);

$stmt = $pdo->prepare("DELETE FROM produits WHERE idproduit = :id");
$stmt->execute(['id' => $idproduit]);
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE idcategorie = :id");
$stmt->execute(['id' => $idcategorie]);
?>