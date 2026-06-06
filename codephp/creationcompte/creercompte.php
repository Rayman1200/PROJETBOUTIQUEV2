<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Créer un compte - Sixteen Clothing</title>
  
  <!-- Bootstrap 4 CSS -->
  <link
    href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    rel="stylesheet"
  />
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Arial', sans-serif;
      color: #333;
    }
    h1 {
      margin-top: 50px;
      margin-bottom: 30px;
      font-weight: 700;
      text-align: center;
      color: #333;
      text-transform: uppercase;
      letter-spacing: 2px;
    }
    .form-container {
      max-width: 400px;
      margin: 0 auto 50px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    label {
      font-weight: 600;
    }
    input[type="submit"], input[type="reset"] {
      width: 48%;
      margin-top: 15px;
    }
    input[type="submit"] {
      background-color: #007bff;
      color: white;
      border: none;
    }
    input[type="submit"]:hover {
      background-color: #0056b3;
    }
    input[type="reset"] {
      background-color: #6c757d;
      color: white;
      border: none;
    }
    input[type="reset"]:hover {
      background-color: #5a6268;
    }
  </style>
</head>
<body>

  <h1>Créer un compte</h1>

  <section>
    <form action="ajouter.php" method="POST" class="form-container">
      <div class="form-group">
        <label for="pseudo">Pseudo</label>
        <input type="text" class="form-control" id="pseudo" name="pseudo" required />
      </div>
      
      <div class="form-group">
        <label for="email">Email</label>
        <input
          type="email"
          class="form-control"
          id="email"
          name="email"
          required
        />
      </div>
      
      <div class="form-group">
        <label for="motdepasse">Mot de passe</label>
        <input
          type="password"
          class="form-control"
          id="motdepasse"
          name="motdepasse"
          required
        />
      </div>
      
      <div class="d-flex justify-content-between">
        <input type="submit" value="Envoyer" class="btn btn-primary" />
        <input type="reset" value="Réinitialiser" class="btn btn-secondary" />
      </div>

      <div class="links">
          <a href="http://localhost/projetboutique1/connexioncompte/connexion.php">client</a>
          <a href="http://localhost/projetboutique1/connexioncompte/connexion.php">client</a>
      </div>
    </form>
  </section>

  <!-- Bootstrap 4 JS dependencies -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
  ></script>
  <script
    src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
  ></script>

</body>
</html>
