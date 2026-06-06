<?php
session_start();

// Connexion à PostgreSQL
$host = "localhost";
$user = "postgres";
$pass = "raymond2008";
$dbname = "sitedevente";
$port = "5432";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion PostgreSQL : " . $e->getMessage());
}

$id = $_GET['id'] ?? null;
if($_SESSION['livreur_id']){
$idlivreur = $_SESSION['livreur_id'];
}

// Mise à jour si commande acceptée
if ($id) {
    $stmt = $pdo->prepare("UPDATE commandes SET statut = :statut, idlivreur = :idl WHERE IDcommande = :id");
    $stmt->execute([
        'statut' => "livraisonencour",
        'idl'    => $idlivreur,
        'id'     => $id
    ]);
}

// Récupération des commandes du livreur
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE idlivreur = :id");
$stmt->execute(['id' => $idlivreur]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Livraisons en cours</title>

<link rel="stylesheet" href="codecss\css.css">

</head>
<body>

     <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <a href="client.php">
                    <img src="image\téléchargement.png" alt="Accueil">
                </a>
                <a class="brand" href="client.php">Al-Ummah Shopping</a>
            </div>

            
                <ul class="nav-links">
                    <li><a class="btn-compte" href="http://localhost/projetboutiqueV2/livreur.php">Livraison disponible</a></li>
                    <li><a class="btn-favories" href="http://localhost/projetboutiqueV2/codephp/deconnexioncompte/deconnexionlivreur.php">Déconnexion</a></li>
                </ul>
        </div>
    </nav>

<main>
    <section>
        <h1>Commandes en cours</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>ID Client</th>
                <th>ID Produit</th>
                <th>Quantité</th>
                <th>Adresse</th>
                <th>Date</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Statut Paiement</th>
                <th>Durée</th>
            </tr>
            <?php foreach ($commandes as $c): ?>
            <tr>
                <td><?= $c['idcommande'] ?></td>
                <td><?= htmlspecialchars($c['idclient']) ?></td>
                <td><?= htmlspecialchars($c['idproduit']) ?></td>
                <td><?= htmlspecialchars($c['quantite']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['adresse']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['date']) ?></td>
                <td><?= htmlspecialchars($c['prix']) ?> €</td>
                <td><?= htmlspecialchars($c['statut']) ?></td>
                <td><?= htmlspecialchars($c['statutpaimement']) ?></td>
                <td>
                    <?php
                        $currentDate = new DateTime();
                        $storedDate = new DateTime($c['date']);
                        $interval = $currentDate->diff($storedDate);
                        echo $interval->format('%R%a jours %H h %I min %S s');
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</main>
<footer>
    © 2025 Al-Ummah Shopping — Tous droits réservés
</footer>
</body>
</html>
