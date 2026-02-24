<?php
require './../config/database.php';

 
$connexion=connecterBD();

$email = "";

if (isset($_POST['email'])){
   $sql = "SELECT * FROM lecteurs WHERE email = '$email' ";
   $resultat = mysqli_query($connexion, $sql); 
   $lecteur = mysqli_fetch_assoc($resultat);

   $_SESSION['email'] = $lecteur['email'];
   $_SESSION['nom'] = $lecteur['nom'];
   $_SESSION['prenom'] = $lecteur['prenom'];
   $_SESSION['id'] = $lecteur['id'];

   header('Location: ./../index.php');

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="./../CSS/login.css">
</head>
<body>
    <form action="./../traitement/traitement_login.php" method="post">
        <h2>Connexion</h2>
        <label for="">e-mail</label>
        <div class="input_box">
            <input type="email" name="email" placeholder="email">
        </div>
        <div class="connect">
            <button>Se Connecter</button>
        </div>
        <div class="inscript">
            <p>Vous n'avez pas de Compte?</p>
            <a href="./inscription.php">S'inscrire</a>
        </div>
    </form>
</body>
</html>