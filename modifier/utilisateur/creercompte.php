<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>title</title>
</head>
<body>
    <style>
    section {
      font-family: Arial, sans-serif;
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 50px;
    }
    </style>
   <H1 style="text-align: center;"> creer un compte </H1>
    <section>
    <form action="ajoutercompte.php" method="POST" style="box-shadow: 0 0 15px rgb(0, 0, 0);borderborder-radius: 100%;border:solid;text-align: center; font-size: larger;width: 30%;padding-bottom:20px;padding-top:20px;">
        <label for="pseudo">pseudo:</label>
        <br><input type="text" name="pseudo" >
        <br>email:<br><input type="email" name="email" >
        <br>mot de passe:<br><input type="password" name="mot de passe" >
        <br>role :<select name="role">
                    <option value="client">client</option>
                    <option value="vendeur">vendeur</option>
                    </select>
            <br><input type="submit" >
        <input type="reset">
        


    </form>
    </section>
</body>
</html>