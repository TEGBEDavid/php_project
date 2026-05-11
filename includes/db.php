<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "logement_platform";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Erreur connexion base de données : " . mysqli_connect_error());
}

?>