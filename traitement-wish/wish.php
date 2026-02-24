<?php
require './../config/database.php';

$connection = connecterBD();

if (!isset($_SESSION['email'])) {
    header('location:./../account/login.php');
    exit;
}

$email = $_SESSION['email'];
$lecteur_id = $_SESSION['lecteur_id'];

// Suppression depuis la wishlist (via POST pour sécurité)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['livre'])) {
    $livre_id = intval($_POST['livre']);
    $sql_delete = "DELETE FROM liste_lecture WHERE id_livre = '$livre_id' AND id_lecteur = '$lecteur_id'";
    mysqli_query($connection, $sql_delete);
    header('location:./../pages/wishlist.php');
    exit;
}

// Ajout à la wishlist (comportement existant)
if (isset($_GET['livre'])) {
    $livres_id = intval($_GET['livre']);
    $date_emprun = date('Y-m-d');
    $date_retour = date('Y-m-d', strtotime('+7 days'));

    $sqli_livres = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES ('$livres_id', '$lecteur_id', '$date_emprun','$date_retour')";
    mysqli_query($connection, $sqli_livres);
}

header('location:./../pages/wishlist.php');
exit;
?>
