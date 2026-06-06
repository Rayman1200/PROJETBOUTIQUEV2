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

$idutilisateur = $_GET['id'] ?? null;
if (!$idutilisateur) {
    echo "id du utilisateur non spécifié.";
    exit;
}

// Vérifier si le utilisateur existe
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE idutilisateur = :id");
$stmt->execute(['id' => $idutilisateur]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    echo "utilisateur introuvable.";
    exit;
}

// Supprimer le utilisateur
$stmt = $pdo->prepare("DELETE FROM commandes WHERE idclient = :id");
$stmt->execute(['id' => $idutilisateur]);

$stmt = $pdo->prepare("DELETE FROM panier WHERE idclient = :id");
$stmt->execute(['id' => $idutilisateur]);

$stmt = $pdo->prepare("DELETE FROM favoris WHERE idclient = :id");
$stmt->execute(['id' => $idutilisateur]);

$stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE idutilisateur = :id");
$stmt->execute(['id' => $idutilisateur]);
        echo '<script>
           
                    window.location.href = "http://localhost/projetboutiqueV2/admin.php";
         
              </script>';
?>