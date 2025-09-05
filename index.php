<?php
require_once("db.php");

// Démarrer la session
session_start();
include_once("header.php");

if (!empty($_SESSION)) {
    include_once("navbar.php");

    // Vérifier si 'page' est défini dans l'URL, sinon utiliser 'home' par défaut
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';

    switch ($page) {
        case 'home':
            include_once("home.php");
            break;

        case 'deconnexion':
            // Déconnexion de l'utilisateur
            session_unset();
            session_destroy();
            header("Location: index.php"); // Rediriger vers la page d'accueil
            exit();

        case 'proprietaire':
            
            include_once("proprietaires/proprietaire_liste.php");
            break;
            

        case 'proprietaire':
            include_once("proprietaires/proprietaire_ajouter.php");
            break;
            case 'proprietaire_modifier':
            include_once("proprietaires/proprietaire_modifier.php");
            break;
            case 'proprietaire_supprimer':
            include_once("proprietaires/proprietaire_supprimer.php");
            break;

             case 'proprietes':
            
            include_once("proprietes/propriete_liste.php");
            break;
            case 'proprietes':
            include_once("proprietes/propriete_ajouter.php");
            break;
            case 'proprietaire_modifier':
            include_once("proprietes/propriete_modifier.php");
            break;
             case 'proprietes':
            // $id=$_GET["id"];

            // $sql="DELETE FROM proprietes where id=$id";
            // $d=mysqli_query($connexion,$sql);
            include_once("proprites/propriete_supprimer.php");
            break;
            

             case 'locataire':
            include_once("locataires/locataire_liste.php");
            break;
            case 'locataire_modifier':
            include_once("locataires/locataire_modifier.php");
            break;
            case 'locataire_supprimer':
            include_once("locataires/locataire_supprimer.php");
            break;


            case 'contrat':
            include_once("contrats/contrat_liste.php");
            break;
            case 'locataire_contrat':
            include_once("contrats/contrat_modifier.php");
            break;
            case 'locataire_supprimer':
            include_once("locataires/locataire_supprimer.php");
            break;
            

        default:
            echo "<p style='text-align:center;'>Page non trouvée. Retour à <a href='index.php'>l'accueil</a>.</p>";
            break;
    }
} else {
    // Si la session n'existe pas, inclure la page de connexion
    include_once("config.php");
}
?>
