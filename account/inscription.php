<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinscrire</title>
    <link rel="stylesheet" href="./../CSS/inscript.css">
</head>
<body>
    
    <form action="./../traitement/inscription.php" method="post">
        <h3>Inscrivez-Vous</h3>
        <div class="input-box">
            <label for="nom">Noms</label>
            <input type="text" name="nom" placeholder="Votre nom">    
        </div>

        <div class="input-box">
            <label for="prenom">Prenoms</label>
            <input type="text" name="prenom" placeholder="Votre prenom">
        </div>

        <div class="input-box">
            <label for="email">E-mail</label>
            <input type="email" name="email" placeholder="test@gmail.com">
        </div>
        <div class="inscript-btn">
            <button>S'inscrire</button>
        </div>
        <div class="connect">
           <p>Vous avez un compte ?</p> <a href="./login.php">Se Connecter</a>
        </div>
    </form>
    
</body>
</html>