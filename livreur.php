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

// Commandes en attente
$commandes = $pdo->query("SELECT * FROM commandes WHERE statut='attente'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Livraison - Admin</title>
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
                    <li><a class="btn-compte" href="http://localhost/projetboutiqueV2/accepter.php">Livraison en cours</a></li>
                    <li><a class="btn-favories" href="http://localhost/projetboutiqueV2/codephp/deconnexioncompte/deconnexionlivreur.php">Déconnexion</a></li>
                </ul>
        </div>
    </nav>






<main>
    <section>
        <h2 class="product-category">Commandes en attente</h2>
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
                <th>Action</th>
            </tr>
            <?php foreach ($commandes as $c): ?>
            <tr>
                <td><?= $c['idcommande'] ?></td>
                <td><?= htmlspecialchars($c['idclient']) ?></td>
                <td><?= htmlspecialchars($c['idproduit']) ?></td>
                <td><?= htmlspecialchars($c['quantite']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['adresse']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['date']) ?></td>
                <td><?= htmlspecialchars($c['prix']) ?> Frcs</td>
                <td><?= htmlspecialchars($c['statut']) ?></td>
                <td><?= htmlspecialchars($c['statutpaimement']) ?></td>
                <?php $a = $c['idcommande']; ?>
                <td>
                    <button class="btn-valider" onclick="window.location.href = 'http://localhost/projetboutiqueV2/accepter.php?id=<?= $a ?>'">livrer commande</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section>
    <h2 class="product-category">Recommandations</h2>
    <?php
        // Vérifie si le livreur est connecté
        if (isset($_SESSION['livreur_id'])) {
            $idlivreur = $_SESSION['livreur_id'];

            // Récupère les adresses des commandes en cours du livreur
            $stmt = $pdo->prepare("SELECT DISTINCT adresse FROM commandes WHERE idlivreur = :id AND statut = 'livraisonencour'");
            $stmt->execute(['id' => $idlivreur]);
            $adresses = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if ($adresses) {
                // Récupère toutes les commandes en attente pour ces adresses
                $placeholders = implode(',', array_fill(0, count($adresses), '?'));
                $stmt = $pdo->prepare("SELECT * FROM commandes WHERE statut = 'attente' AND adresse IN ($placeholders)");
                $stmt->execute($adresses);
                $recommandations = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($recommandations) {
                    echo '<table>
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
                            <th>Action</th>
                        </tr>';

                    foreach ($recommandations as $r) {
                        echo '<tr>
                            <td>' . $r['idcommande'] . '</td>
                            <td>' . htmlspecialchars($r['idclient']) . '</td>
                            <td>' . htmlspecialchars($r['idproduit']) . '</td>
                            <td>' . htmlspecialchars($r['quantite']) . '</td>
                            <td class="scrollable">' . htmlspecialchars($r['adresse']) . '</td>
                            <td class="scrollable">' . htmlspecialchars($r['date']) . '</td>
                            <td>' . htmlspecialchars($r['prix']) . ' Frcs</td>
                            <td>' . htmlspecialchars($r['statut']) . '</td>
                            <td>' . htmlspecialchars($r['statutpaimement']) . '</td>
                            <td>
                                <a href="livraison/accepter.php?id=' . $r['idcommande'] . '" onclick="return confirm(\'Accepter la commande ?\');" class="btn-action">✔</a>
                            </td>
                        </tr>';
                    }

                    echo '</table>';
                } else {
                    echo '<p>Aucune recommandation pour le moment.</p>';
                }
            } else {
                echo '<p>Pas de commandes en cours pour générer des recommandations.</p>';
            }
        }
    ?>
</section>

</main>
<footer>
    © 2025 Al-Ummah Shopping — Tous droits réservés
</footer>
</body>
</html>
