<?php

require './../config/database.php';

$connexion = connecterBD();

$nom =$_POST['nom'];
$prenom =$_POST['prenom'];
$email =$_POST['email'];


$sql_lecteurs = "INSERT INTO lecteurs (id, nom, prenom, email) VALUES (NULL, '$nom', '$prenom', '$email')";

$resultat = $connexion->query($sql_lecteurs);

header('Location:./../index.php');


// echo "<pres>";
// print_r($_POST);
// echo "</pres>";