<?php

session_start();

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