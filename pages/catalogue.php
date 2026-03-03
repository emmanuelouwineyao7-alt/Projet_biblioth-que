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
$sql_livres = "SELECT * FROM livres";
// etape3:exécuter la requete
$query_livres = mysqli_query($connexion, $sql_livres);
// var_dump($resultat); : permmet de voir le resultat

// etape4: initialiser le tableau de contact
$livres = mysqli_fetch_all($query_livres, MYSQLI_ASSOC);
// mysqli_fetch_all permet de
// var_dump($livres)


 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>catalogue</title>
    <link rel="stylesheet" href="./../CSS/cat.css">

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
<body>
    <div class="headCat">
        <img src="./../images/books-svgrepo-com.svg" alt="" width="40px" height="40px">
        <h2>Notre Catalogue de livres</h2>
    </div>

<div class="catalogue-wrapper">

  <div class="catalogue-header">
    <h3>Découvrez notre <em>collection</em></h3>
    <div class="header-rule"><span>✦</span></div>
  </div>

  <div class="ajout">
    <button class="ajout_btn"><a href="./add.php">＋ Ajouter un livre</a></button>
  </div>

  <div class="table-container">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Titre</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($livres as $livre) : ?>
        <tr>
          <td><span class="book-title"><?= htmlspecialchars($livre['titre']) ?></span></td>
          <td>
            <a href="./detail.php?livre=<?= $livre['id'] ?>" class="btn-detail">Voir détails</a>
            <a href="./../traitement-wish/wish.php?livre=<?= $livre['id'] ?>" class="btn-wish">Ajouter a ma liste</a>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>

</div>


    
</body>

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
</html>