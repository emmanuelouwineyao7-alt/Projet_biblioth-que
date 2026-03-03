<?php       
 require './../config/database.php';

 $connection=connecterBD(); 
$email = $_SESSION['email'];
//  var_dump($_SESSION);
  $lecteur_id = $_SESSION['lecteur_id'];
  // $livres_id = $_GET['id'];

 
 $sql_liste="SELECT * FROM livres INNER JOIN liste_lecture ON livres.id = liste_lecture.id_livre WHERE liste_lecture.id_lecteur = '$lecteur_id'";

 $sql_result = mysqli_query($connection, $sql_liste);
 $liste_livres = mysqli_fetch_all($sql_result, MYSQLI_ASSOC);

?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos livres Favoris</title>
    <link rel="stylesheet" href="./../CSS/wish.css">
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
<body>
    <div class="headCat">
        <img src="./../images/love-svgrepo-com.svg" alt="" width="40px" height="40px">
        <h2>wishlist</h2>
    </div>


<div class="wishlist-heading">
  <h2>Ma liste de <em>lecture</em></h2>
  <div class="wishlist-rule"><span>✦</span></div>
</div>

<div class="container my-4">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach($liste_livres as $livres) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <strong>Titre :</strong> <?php echo $livres['titre']; ?>
                        </h5>
                        <p class="card-text">
                            <strong>Auteur :</strong> <?php echo $livres['auteur']; ?>
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <a href="./detail.php?id=<?php echo $livres['id']; ?>" class="btn btn-success btn-sm">
                            <img src="./../images/detail-page-svgrepo-com.png" width="20" alt=""> Détails
                        </a>
                        <form method="post" action="./../traitement-wish/wish.php" class="d-inline" 
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce livre de votre liste de lecture ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="livre" value="<?php echo $livres['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <img src="./../images/delete-svgrepo-com.png" width="20" alt=""> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="btn2"><a href="./../pages/catalogue.php">Retour</a></button>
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