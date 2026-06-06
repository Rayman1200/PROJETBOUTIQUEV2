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

$idutilisateur = (int)$_GET['id'] ?? null;
if (!$idutilisateur) {
  
    exit;
}

// Requête pour récupérer le utilisateur existant
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE idutilisateur = :id");
$stmt->execute(['id' => $idutilisateur]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

$role=$utilisateur['role'];

if (!$utilisateur) {
    echo "utilisateur introuvable";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role = $_POST['role'];
    if($role=='livreur'){

        $stmt = $pdo->prepare("INSERT INTO livreur (nom, email, motdepasse) VALUES (:pseudo, :email, :motdepasse)");
        $success = $stmt->execute([
        'pseudo' => $utilisateur['pseudo'],
        'email' => $utilisateur['email'],
        'motdepasse' => $utilisateur['motdepasse'],
        ]);
    }else{
    $stmt = $pdo->prepare("UPDATE utilisateurs SET role = :role WHERE idutilisateur = :id");
    $stmt->execute([
        'role' => $role,
        'id' => $idutilisateur
    ]);
    exit;
}
}
?>

<h1>Modifier le utilisateur</h1>
<form method="post">
    pseudo : <input type="text" name="pseudo" value="<?= htmlspecialchars($utilisateur['pseudo']) ?>" disabled><br>
    role :

            <select name="role">
            <option value="client" <?= $role == 'client' ? 'selected' : '' ?> >client</option>
            <option value="vendeur" <?= $role == 'vendeur' ? 'selected' : '' ?>>vendeur</option>
            <option value="livreur">livreur</option>18880
            </select>
                <button type="submit">Mettre à jour</button>
    </form>
<a href=".php">Retour</a>