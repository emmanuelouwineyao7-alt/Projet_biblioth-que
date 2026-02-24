
<?php
include("./config/database.php");

// pour que la page se connecter s'affiche en premier après avoir fait session_start dans database.php je revient dans index.php
// et je fait ceci : /
if (!isset($_SESSION['email'])){
    header('Location:./account/login.php');
}

$connexion = connecterBD();
// prepare la requete sql
$sql = "SELECT * FROM lecteurs";

// etape3:exécuter la requete
$resultat = mysqli_query($connexion,$sql);
// var_dump($resultat); : permmet de voir le resultat

// etape4: initialiser le tableau de contact
$contacts = mysqli_fetch_all($resultat, 1);
// mysqli_fetch_all permet de 

$sql_livres = "SELECT * FROM livres";
$query_livres = mysqli_query($connexion, $sql_livres);
$livres = mysqli_fetch_all($query_livres, MYSQLI_ASSOC);

// 
// 
$sql_tel = "SELECT * FROM liste_lecture";
$resultat_tel = mysqli_query($connexion,$sql_tel);

$telephones = mysqli_fetch_all($resultat_tel, 1);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LiveLivres</title>
    <!-- <link rel="stylesheet" href="./CSS/bootstrap.css"> -->
    <link rel="stylesheet" href="./CSS/style.css">
    <style>
     @import url('https://fonts.googleapis.com/css2?family=Lobster&display=swap');

     main {
         max-width: 800px; 
         margin: 40px auto; 
         background: white; 
         padding: 30px; 
         border-radius: 8px; 
         box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        } 
    main h1 { color: #4CAF50; margin-bottom: 20px; } 
    p { line-height: 1.6; margin-bottom: 15px; }
    .highlight { font-weight: bold; color: #4CAF50; } 
    footer { text-align: center; padding: 20px; background: #eee; margin-top: 40px; }
    </style>
</head>
<body>
    <header class="header">
        <div class="log">
            <img src="./images/Create a clean logo .png" alt="" width="40px" height="40px">
            <h1>LiveLivres</h1>
        </div>

        <div class="links">
            <a href="./index.php"><b class="l1">Accueil</b></a>
            <a href="./pages/wishlist.php"><b class="l2">Ma Liste de Lecture</b></a>
        </div>
        
        <div class="btn">
            <div class="chip">           
                <img src="./images/user-circle-svgrepo-com.svg" alt="Person" width="96" height="96">            
                <?php if(isset($_SESSION['nom'])): echo $_SESSION['nom']; endif; ?>
            </div>
            <?php if (isset($_SESSION['email'])) : ?>
               <button class="btn1"> <a href="./account/logout.php">Se Deconnecter</a></button>
            <?php endif; ?>

            <?php if (!isset($_SESSION['email'])) : ?>
                <button class="btn1"> <a href="./account/login.php">Se Connecter</a></button>
            <?php endif; ?>
        </div>    
        
    </header>

    <section class="body1">
        <div class="container_first">
            

            <div>
                <h2 class="cont">Bienvenue sur <br> LiveLivres</h2>
              <p class="cont1">
                Accédez au savoir en un clic et transformez votre expérience de lecture <br> en un moment fluide, pratique et enrichissant.
              </p>
            </div>
            <div class="img">
                <img src="./images/symboles-educatifs-dessines-main-pour-amateurs-livres_87946-6752.png" alt="" width="290px" height="290px">
            </div>
        </div> 
        
    </section>

    <section class="body2">
        <div class="cont2">
            <img src="./images/search-alt-1-svgrepo-com.svg" alt="" width="40px" height="40px" class="ic1">
            <h3><a href="./pages/search.php">Recherchez des livres</a></h3>
            <p>
                Trouvez votre livre
            </p>
        </div>

        <div class="cont2">
            <img src="./images/list_alt_38dp_F19E39_FILL0_wght400_GRAD0_opsz40.svg" alt="" width="40px" height="40px" class="ic1">
            <h3><a href="./pages/wishlist.php">Gérer vos lecture</a></h3>
            <p>
                Ajouter, Modifier ou Supprimer un livre de votre liste
            </p>
        </div>
    </section>
    <section class="body3">
        <div class="container_second">
            <div class="cont3">
               <h2>Découvrez notre sélection de livres</h2>
            </div>
            <div>
                <button class="btn2"><a href="./pages/catalogue.php">Tout voir</a></button>
            </div>
        </div>
        <p class="word">Livres populaire...</p>
       
    </section>

    <footer class="footer">
        <main> 
            <h1>À propos</h1> 
        <p> Chez <span class="highlight">LiveLivres</span>, nous croyons que la lecture doit être vivante, interactive et accessible. Notre plateforme vous permet
         d’explorer, gérer et enrichir votre bibliothèque numérique. 
        </p> 
        <p> Pour accéder au site et profiter de toutes nos fonctionnalités, il est indispensable de 
            <span class="highlight">se connecter</span> ou de <span class="highlight">créer un compte</span>. 
            Cela vous permet de sauvegarder vos lectures, personnaliser votre expérience et retrouver vos livres à tout moment. 
        </p> 
        <p> Que vous soyez passionné de romans, amateur d’essais ou curieux de 
            nouvelles découvertes, notre mission est de rendre la lecture plus pratique et inspirante. 
        </p> 
            
        <p> 📧 Contact : <a href="mailto:livelivres@gmail.com">livelivres@gmail.com</a> </p> 
    </main>
    </footer>
    <section class="footer1">
        <div class="f3">
            <div class="ssf3">
                <img src="./images/mail-svgrepo-com (1).jpg" alt="" width="30px" height="30px"> 
                <a href="mailto:livelivres@gmail.com">livelivres@gmail.com</a>
            </div>
            <img src="./images/linkedin-161-svgrepo-com.svg" alt="" width="20px" height="20px">
            <img src="./images/instagram-167-svgrepo-com.svg" alt="" width="20px" height="20px">
            <img src="./images/facebook-176-svgrepo-com.svg" alt="" width="20px" height="20px">
        </div>
    </section>

    
</body>
</html>