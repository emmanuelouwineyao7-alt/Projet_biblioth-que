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
    $livre_id = null;
    if (isset($_GET['livre'])) {
        $livre_id = intval($_GET['livre']);
    } elseif (isset($_GET['id'])) {
        $livre_id = intval($_GET['id']);
    }

    if (empty($livre_id)) {
        header('Location: ./../pages/wishlist.php');
        exit;
    }

    $sqli_livres = "SELECT * FROM livres WHERE id = '$livre_id'";
    $mysqli_result = mysqli_query($connexion, $sqli_livres);
    $livre = mysqli_fetch_assoc($mysqli_result);
    // var_dump($livre);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
    <link rel="stylesheet" href="./../CSS/det.css">
    <link rel="stylesheet" href="./../CSS/bootstrap.css">
</head>

<header class="header">
        <div class="log">
            <img src="./../images/Create a clean logo .png" alt="" width="40px" height="40px">
            <h1>LiveLivres</h1>
        </div>

        <div class="links">
            <a href="./../index.php"><b class="l1">Accueil</b></a>
            <a href="./../pages/wishlist.php"><b class="l2">Ma Liste de Lecture</b></a>
        </div>
        
</header>
<body class="bodyCat">
    <div class="headCat">
        <img src="./../images/details-svgrepo-com.svg" alt="" width="40px" >
        <h2>Details</h2>
    </div>
    

<section class="detail">

    <div class="card mb-3 mx-auto" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="./../images/symboles-educatifs-dessines-main-pour-amateurs-livres_87946-6752.png" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="detail-title">Titre :<?= $livre['titre'] ?></h5>
                    <p class="card-text"><b>Auteur : </b><?= $livre['auteur'] ?></p>
                    <p class="card-text"><b>Genre : </b><?= $livre['genre'] ?></p>
                    <p class="card-text"><b>Description : </b><?= $livre['description'] ?></p>
                    <p class="card-text"><b>Langue : </b><?= $livre['langue'] ?></p>
                    <p class="card-text"><b>Maison d'édition : </b><?= $livre['maison_edition'] ?></p>
                    <p class="card-text"><b>Nombres d'exemplaire : </b><?= $livre['nombre_exemplair'] ?></p>
                </div>
            </div>
        </div>
    </div>   

    <button class="btn2"><a href="./../pages/catalogue.php">Retour</a></button>
</section>

<section class="footer1">
    <div class="f3">
        <div class="ssf3">
            <img src="./../images/mail-svgrepo-com (1).jpg" alt="" width="30px" height="30px"> 
            <a href="mailto:livelivres@gmail.com">livelivres@gmail.com</a>
        </div>
        <img src="./../images/linkedin-161-svgrepo-com.svg" alt="" width="20px" height="20px">
        <img src="./../images/instagram-167-svgrepo-com.svg" alt="" width="20px" height="20px">
        <img src="./../images/facebook-176-svgrepo-com.svg" alt="" width="20px" height="20px">
    </div>
</section>
</body>
</html>