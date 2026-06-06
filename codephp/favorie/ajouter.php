   <?php
session_start();

try {
    // Connexion à la base PostgreSQL
    $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: http://localhost/projetboutiqueV2/connexion.php");
    exit();
}

// Récupère l'ID produit depuis l'URL
$IDproduit = $_GET['id'] ?? null;
if (!$IDproduit) {
    header("Location: ". $adresse);
    exit;
}
$idclient = $_SESSION['utilisateur_id'];
$adresse = $_GET['adresse'];

// Exemple d'ID client (à remplacer par l'ID réel de l'utilisateur connecté)

    $check = $conn->prepare("SELECT 1 FROM favoris WHERE idclient = :idclient AND idproduit = :idproduit");
    $check->execute(['idclient' => $idclient, 'idproduit' => $IDproduit]);
if ($check->fetch()) {
    echo "⚠️ Ce produit est déjà un favories.";
} else {

// Prépare et exécute l'insertion
$stmt = $conn->prepare("INSERT INTO favoris (idclient, idproduit) VALUES (:idclient, :idproduit)");
$success = $stmt->execute([
    'idclient' => $idclient,
    'idproduit' => $IDproduit
]);

// Affichage du résultat
if ($success) {
    echo '<div style="
        max-width: 600px; 
        margin: 20px auto; 
        padding: 15px 20px; 
        border-radius: 8px; 
        text-align: center; 
        font-family: Arial, sans-serif; 
        font-size: 18px; 
        border: 2px solid #28a745; 
        color: #155724; 
        background-color: #d4edda;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    ">
        ✅ Favori ajouté avec succès !
    </div>';
} else {
    echo '<div style="
        max-width: 600px; 
        margin: 20px auto; 
        padding: 15px 20px; 
        border-radius: 8px; 
        text-align: center; 
        font-family: Arial, sans-serif; 
        font-size: 18px; 
        border: 2px solid #dc3545; 
        color: #721c24; 
        background-color: #f8d7da;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    ">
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