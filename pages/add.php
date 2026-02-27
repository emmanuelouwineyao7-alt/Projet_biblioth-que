<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="./../CSS/add.css">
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
    <!-- <form action="./../traitement/traitement-add.php" accept-charset="utf-8" method="post">
        <div class="input_box">
          <label for="titre">Titre</label><br>
          <input type="text" name="titre" placeholder="titre du livre">
        </div>
        <div class="input_box">
            <label for="auter">Auteur</label><br>
            <input type="text" name="auteur" placeholder="auteur">  
        </div>
        <div class="input_box">
            <label for="genre">Genre</label><br>
            <input type="text" name="genre" placeholder="genre">  
        </div>
        <div class="input_box">
            <label for="description">Description</label><br>
            <textarea name="description"  id="" placeholder="description" ></textarea>
        </div>
        <div class="input_box">
            <label for="langue">Langue</label><br>
            <input type="text" name="langue" placeholder="langue">  
        </div>
        <div class="input_box">
            <label for="maison_edition">Maison d'edition</label><br>
            <input type="text" name="maison_edition" placeholder="edition">
        </div>
        <div class="input_box">
            <label for="nbre-exemplaire">Nombre exemplaire</label> <br>
            <input type="nombre" name="nombre_exemplair" placeholder="exemplaire">
        </div>
        <button>Ajouter</button>
    </form> -->

    <div class="add-page">

  <div class="add-heading">
    <h2>Ajouter un <em>livre</em></h2>
    <div class="add-rule"><span>❧</span></div>
  </div>

  <form action="./../traitement/traitement-add.php" accept-charset="utf-8" method="post">

    <div class="input_box">
      <label for="titre">Titre</label>
      <input type="text" name="titre" id="titre" placeholder="Titre du livre…">
    </div>

    <div class="input_box">
      <label for="auteur">Auteur</label>
      <input type="text" name="auteur" id="auteur" placeholder="Nom de l'auteur…">
    </div>

    <div class="input_box">
      <label for="genre">Genre</label>
      <input type="text" name="genre" id="genre" placeholder="Roman, Essai, Poésie…">
    </div>

    <div class="input_box">
      <label for="description">Description</label>
      <textarea name="description" id="description" placeholder="Résumé ou présentation du livre…"></textarea>
    </div>

    <div class="input_row">
      <div class="input_box">
        <label for="langue">Langue</label>
        <input type="text" name="langue" id="langue" placeholder="Français…">
      </div>
      <div class="input_box">
        <label for="nombre_exemplair">Nombre d'exemplaires</label>
        <input type="number" name="nombre_exemplair" id="nombre_exemplair" placeholder="1">
      </div>
    </div>

    <div class="input_box">
      <label for="maison_edition">Maison d'édition</label>
      <input type="text" name="maison_edition" id="maison_edition" placeholder="Gallimard, Seuil…">
    </div>

    <div class="form-divider"><span>✦</span></div>

    <button type="submit"><span>＋ Ajouter le livre</span></button>

  </form>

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