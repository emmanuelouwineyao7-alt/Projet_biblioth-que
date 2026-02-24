<?php

require './../config/database.php';

$connexion = connecterBD();

$email = $_POST['email'];

$sql_lecteurs = "SELECT * FROM lecteurs WHERE email = '$email'";
$mysqli_result = mysqli_query($connexion, $sql_lecteurs);


$user = mysqli_fetch_assoc($mysqli_result);

if($user["email"] == $_POST['email']){
    // utilisateur trouvé, démarrer la session
    $_SESSION['lecteur_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];

    header('Location:./../index.php');
} else {
    // utilisateur non trouvé, rediriger vers la page de connexion avec un message d'erreur
    header('Location:./../account/login.php');
}


// echo "<pres>";
// print_r($_POST);
// echo "</pres>";