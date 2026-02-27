


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../CSS/search.css">
    <link rel="stylesheet" href="./../CSS/bootstrap.css">
    <title>Search</title>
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

    <div class="search-page">

  <h2 class="search-title">Rechercher un <em>ouvrage</em></h2>
  <div class="search-rule"><span>✦</span></div>

  <form action="./../traitement/traitemen_search.php" method="get">
    <div class="barre_search">
      <input type="text" name="search" id="search" placeholder="Titre, auteur, genre…" class="search">
      <button class="recherche"><span>Rechercher</span></button>
    </div>
  </form>

  <p class="search-hint">Parcourez notre collection de livres disponibles</p>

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