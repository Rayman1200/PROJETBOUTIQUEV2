<?php
// Connexion à la base PostgreSQL
try {
    $conn = new PDO("pgsql:host=localhost;dbname=sitedevente", "postgres", "raymond2008");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupère les données du formulaire
$pseudo = $_POST['pseudo'] ?? '';
$email = $_POST['email'] ?? '';
$motdepasse = $_POST['mot_de_passe'] ?? '';
$role = $_POST['role'] ?? '';

// Vérifie si l'email ou le pseudo existe déjà
$stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE email = :email OR pseudo = :pseudo");
$stmt->execute(['email' => $email, 'pseudo' => $pseudo]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    if ($row['email'] === $email) {
        echo '<div style="...">⚠️ Cet email est déjà enregistré. Veuillez en utiliser un autre.</div>';
    } elseif ($row['pseudo'] === $pseudo) {
        echo '<div style="...">⚠️ Ce pseudo est déjà utilisé. Choisissez-en un autre.</div>';
    }
} else {
    // Hachage du mot de passe
    $motdepasse_hache = password_hash($motdepasse, PASSWORD_DEFAULT);

    // Insertion
    $stmt = $conn->prepare("INSERT INTO utilisateurs (pseudo, email, motdepasse, role) VALUES (:pseudo, :email, :motdepasse, :role)");
    $success = $stmt->execute([
        'pseudo' => $pseudo,
        'email' => $email,
        'motdepasse' => $motdepasse_hache,
        'role' => $role
    ]);

    if ($success) {
        echo '<div style="...">✅ Utilisateur ajouté avec succès !</div>';
    } else {
        echo '<div style="...">❌ Une erreur s\'est produite lors de l\'ajout.</div>';
    }
}
?>