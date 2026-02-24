<?php

// Adresse du serveur MySQL
define('DB_HOST', 'localhost');
// Noms d'utilisateur mySQL  
define('DB_USER', 'root');
// mot de passe mySQL
define('DB_PASS', '');
// nom de la base de donnée
define('DB_NAME', 'bibliotheque');

// comment connecter php et sa base
// 1_ definir les constantes ( c'est ça que j'ai fait au debut avec les defines)
// 2_ crer une connection avec mysqli

function connecterBD(){
    // etape1: crer la connexion
    $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    // etape2: verifier si la connexion a echoué
    if (mysqli_connect_error()) {
        die("Erreur de connexion à la base de données : " . mysqli_connect_error());
    }

    // etape4: definir l'encodage UTF-8 pour les caractere speciaux
    mysqli_set_charset($connexion, "utf8");
    // on retourne la connexion pour l'utiliser dans les requetes
    return $connexion;
}


$connexion = connecterBD();


$titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
$auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
$genre = isset($_POST['genre']) ? trim($_POST['genre']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$langue = isset($_POST['langue']) ? trim($_POST['langue']) : '';
$maison_edition = isset($_POST['maison_edition']) ? trim($_POST['maison_edition']) : '';
$nombre_exemplair = isset($_POST['nombre_exemplair']) ? intval($_POST['nombre_exemplair']) : 0;

// Utiliser une requête préparée pour éviter les erreurs avec les apostrophes
$stmt = $connexion->prepare("INSERT INTO livres (titre, auteur, genre, description, langue, maison_edition, nombre_exemplair) VALUES (?, ?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    die('Erreur prepare: ' . $connexion->error);
}

$bind = $stmt->bind_param('ssssssi', $titre, $auteur, $genre, $description, $langue, $maison_edition, $nombre_exemplair);
if ($bind === false) {
    die('Erreur bind_param: ' . $stmt->error);
}

$exec = $stmt->execute();
if ($exec === false) {
    die('Erreur execute: ' . $stmt->error);
}

$stmt->close();





header('Location:./../pages/catalogue.php');

// echo "<pres>";
// print_r($_POST);
// echo "</pres>";