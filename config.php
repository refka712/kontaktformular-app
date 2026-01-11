<?php
$host = "localhost";
$user = "root";   
$pass = "";        
$db   = "meine_webseite_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Verbindung fehlgeschlagen: " . mysqli_connect_error());
}
?>
