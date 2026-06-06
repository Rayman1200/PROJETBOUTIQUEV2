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

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "id du utilisateur non spécifié.";
    exit;
}




$stmt = $pdo->prepare("DELETE FROM panier WHERE id = :id");
$stmt->execute(['id' => $id]);
        echo '<script>
             
                    window.location.href = "http://localhost/projetboutiqueV2/panier.php";

              </script>';
        exit();


?>