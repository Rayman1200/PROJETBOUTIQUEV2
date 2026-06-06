<?php
    try {
        // Connexion à la base PostgreSQL
        $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
    $IDproduit = $_GET['id'];
    $quantite = (int)$_GET['quantite'];
    if ($quantite > 0) {
        $stmtUpdate = $conn->prepare("UPDATE panier SET quantite = :q WHERE id = :id");
        $stmtUpdate->execute(['q' => $quantite, 'id' => $IDproduit]);
    };
echo '<script>

            window.location.href = "http://localhost/projetboutiqueV2/panier.php";

      </script>';
?>