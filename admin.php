<!DOCTYPE html>
<html lang="fr">
<head>
       <?php
session_start();
?>
 <?php
$host = "localhost";
$user = "postgres";
$pass = "raymond2008";
$dbname = "sitedevente";
$port = "5432"; // port par défaut PostgreSQL

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion PostgreSQL : " . $e->getMessage());
}

// Requêtes PostgreSQL avec PDO
$produits = $pdo->query("SELECT * FROM produits")->fetchAll(PDO::FETCH_ASSOC);
$utilisateurs = $pdo->query("SELECT * FROM utilisateurs")->fetchAll(PDO::FETCH_ASSOC);
$livreurs = $pdo->query("SELECT * FROM livreur")->fetchAll(PDO::FETCH_ASSOC);

$commandesA = $pdo->query("SELECT * FROM commandes WHERE statut='attente'")->fetchAll(PDO::FETCH_ASSOC);
$commandesL = $pdo->query("SELECT * FROM commandes WHERE statut='livraisonencour'")->fetchAll(PDO::FETCH_ASSOC);
$commandesE = $pdo->query("SELECT * FROM commandes WHERE statut='effectue'")->fetchAll(PDO::FETCH_ASSOC);

?>
 

    <meta charset="UTF-8" />
    <title>ADMIN</title>
    <link rel="stylesheet" href="css.css">
    <style>
        h1{
            font-weight: bolder;           
            text-align: center;
        }
        h3{
            font-weight: bolder;           
            text-align: center;
        }        
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: bisque;
            z-index: 10;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            background-color: #333;
            display: flex;
            justify-content: space-evenly;
            align-items: center;
        }

        nav li {
            flex: 1;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 14px 16px;
            display: block;
        }

        nav a:hover {
            color: bisque;
            cursor: pointer;
            background-color: #666;
        }
        td.scrollable {
            max-width: 400px;
            overflow-x: auto;
            white-space: nowrap;
        }
        td::-webkit-scrollbar {
            height: 6px;
            
        }
        td::-webkit-scrollbar-thumb {
            background-color: #AAA;
            border-radius: 4px;
        }


    </style>
</head>
<body>

    <nav>
        <ul>
            <li><a href="#utilisateur">utilisateur</a></li>
            <li><a href="#produit">produit</a></li>
            <li><a href="#livreur">livreur</a></li>
            <li><a href="#commande">commande</a></li>
        </ul>
    </nav>

<br>
        


<section id="utilisateur" style="border-bottom:solid;">
        <br><br>
        <h1>utilisateur</h1>
        <table border="1" cellpadding="5">
    <tr>
        <th>id</th>
        <th>pseudo</th>
        <th>motdepasse</th>
        <th>email</th>
        <th>role</th>
        <th>Actions</th>
    </tr>
    <tr> </tr>
            <?php foreach ($utilisateurs as $u): ?>
                <?php if ($u['idutilisateur'] == 0) continue; ?>

        <tr>
            <td><?= $u['idutilisateur'] ?></td>
            <td class="scrollable" style="max-width: 150px;"><?= htmlspecialchars($u['pseudo']) ?></td>
            <td class="scrollable"><?= $u['motdepasse'] ?></td>
            <td class="scrollable"><?= $u['email'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="modifier\utilisateur\editutilisateur.php?id=<?= htmlspecialchars($u['idutilisateur']) ?>">Modifier</a> |
                <a href="modifier\utilisateur\deleteutilisateur.php?id=<?= $u['idutilisateur'] ?>" onclick="return confirm('Supprimer ce compte ?');">Supprimer</a> |
                <a href="modifier\utilisateur\creercompte.php">ajouter</a>
            </td>
        </tr>
        <?php endforeach; ?>
            </table>
            <br><br><br>
    </section>

    <br>


    <section id="produit" style="border-bottom:solid;">
        <br><br>
        <h1>produit</h1>
        <table border="1" cellpadding="5">
    <tr>
        <th>id</th>
        <th>Nom</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>ventes</th>
        <th>images</th>
        <th>Actions</th>
    </tr>
            <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= $p['idproduit'] ?></td>
            <td class="scrollable"><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= $p['prix'] ?></td>
            <td><?= $p['stock'] ?></td>
            <td><img style="            height: 180px;
            object-fit: contain;
            padding: 10px;
            background: white;scrollbar-width: 10px;" src="<?= $p['image'] ?>" alt="<?= $p['nom'] ?>"></td>
            <td><?= $p['vente'] ?></td>
            
            <td>
                <a href="modifier\produit\editproduit.php?id=<?= $p['idproduit'] ?>">Modifier</a> |
                <a href="modifier\produit\deleteproduit.php?id=<?= $p['idproduit'] ?>" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
                <a href="modifier\produit\ajouterproduit.php">Ajouter</a> 
            </td>
        </tr>
        <?php endforeach; ?>
            </table>
            <br><br><br>
    </section>

    <br>

<section id="livreur" style="border-bottom:solid;"><br><br>
<h1>livreur</h1>
<table border="1" cellpadding="5">
  <tr>
    <th>id</th>
    <th>nom</th>
    <th>email</th>
    <th>mot de passe</th>
    <th>numéro de téléphone</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($livreurs as $livreur): ?>
  <tr>
    <td><?= $livreur['id'] ?></td>
    <td class="scrollable"><?= htmlspecialchars($livreur['nom']) ?></td>
    <td class="scrollable"><?= htmlspecialchars($livreur['email']) ?></td>
    <td class="scrollable"><?= htmlspecialchars($livreur['motdepasse']) ?></td>
    <td><?= htmlspecialchars($livreur['numerotel']) ?></td>
    <td>
      <a href="modifier/livreur/editlivreur.php?id=<?= $livreur['id'] ?>">Modifier</a> |
      <a href="modifier/livreur/deletelivreur.php?id=<?= $livreur['id'] ?>" onclick="return confirm('Supprimer ce livreur ?');">Supprimer</a> |
      <a href="livreur/ajouterlivreur.php">Ajouter</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table><br><br><br>
</section>

    <br>

    <section id="commande" style="border-bottom:solid;">
    <br><br>
    <h1>commande</h1>
    <h3>attente</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>id</th>
            <th>idclient</th>
            <th>idproduit</th>
            <th>quantite</th>
            <th>adresse</th>
            <th>date</th>
            <th>prix</th>
            <th>statut</th>
            <th>statut paimement</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($commandesA as $c): ?>
            <tr>
                <td><?= $c['idcommande'] ?></td>
                <td><?= htmlspecialchars($c['idclient']) ?></td>
                <td><?= htmlspecialchars($c['idproduit']) ?></td>
                <td><?= htmlspecialchars($c['quantite']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['adresse']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['date']) ?></td>
                <td><?= htmlspecialchars($c['prix']) ?> frcs</td>
                <td><?= htmlspecialchars($c['statut']) ?></td>
                <td><?= htmlspecialchars($c['statutpaimement']) ?></td>
                <td>
                    <a href="modifier/commande/editcommande.php?id=<?= $c['idcommande'] ?>">Modifier</a> |
                    <a href="modifier/commande/deletecommande.php?id=<?= $c['idcommande'] ?>" onclick="return confirm('Supprimer cette commande ?');">Supprimer</a> |
                    <a href="commande/ajoutercommande.php">ajouter</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </table><br><br>
        <h3>effectuee</h3>
        <table border="1" cellpadding="5">
        <tr>
            <th>id</th>
            <th>idclient</th>
            <th>idproduit</th>
            <th>quantite</th>
            <th>adresse</th>
            <th>date</th>
            <th>prix</th>
            <th>statut</th>
            <th>statut paimement</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($commandesE as $c): ?>
            <tr>
                <td><?= $c['idcommande'] ?></td>
                <td><?= htmlspecialchars($c['idclient']) ?></td>
                <td><?= htmlspecialchars($c['idproduit']) ?></td>
                <td><?= htmlspecialchars($c['quantite']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['adresse']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['date']) ?></td>
                <td><?= htmlspecialchars($c['prix']) ?> frcs</td>
                <td><?= htmlspecialchars($c['statut']) ?></td>
                <td><?= htmlspecialchars($c['statutpaimement']) ?></td>
                <td>
                    <a href="modifier/commande/editcommande.php?id=<?= $c['idcommande'] ?>">Modifier</a> |
                    <a href="modifier/commande/deletecommande.php?id=<?= $c['idcommande'] ?>" onclick="return confirm('Supprimer cette commande ?');">Supprimer</a> |
                    <a href="commande/ajoutercommande.php">ajouter</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </table><br><br>
        <h3>en cour de livraison</h3>
        <table border="1" cellpadding="5">
        <tr>
            <th>id</th>
            <th>idclient</th>
            <th>idproduit</th>
            <th>quantite</th>
            <th>adresse</th>
            <th>date</th>
            <th>prix</th>
            <th>statut</th>
            <th>statut paimement</th>
            <th>Actions</th>
        </tr> 
        <?php foreach ($commandesL as $c): ?>
            <tr>
                <td><?= $c['idcommande'] ?></td>
                <td><?= htmlspecialchars($c['idclient']) ?></td>
                <td><?= htmlspecialchars($c['idproduit']) ?></td>
                <td><?= htmlspecialchars($c['quantite']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['adresse']) ?></td>
                <td class="scrollable"><?= htmlspecialchars($c['date']) ?></td>
                <td><?= htmlspecialchars($c['prix']) ?></td>
                <td><?= htmlspecialchars($c['statut']) ?></td>
                <td><?= htmlspecialchars($c['statutpaimement']) ?></td>
                <td>
                    <a href="modifier/commande/editcommande.php?id=<?= $c['idcommande'] ?>">Modifier</a> |
                    <a href="modifier/commande/deletecommande.php?id=<?= $c['idcommande'] ?>" onclick="return confirm('Supprimer cette commande ?');">Supprimer</a> |
                    <a href="commande/ajoutercommande.php">ajouter</a>
                </td>
            </tr>
        <?php endforeach; ?>               
    </table>
    <br><br><br>
</section>


</body>
</html>