
<?php


$server="localhost";
$username="root";
$dbname="gestion_immoblieres";
$password="";


$connexion=mysqli_connect($server,$username,$password,$dbname);

if(!$connexion){
    echo"verfier les parametres";
}


?>