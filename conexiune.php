<?php
// conectare la serverul MySQL
$servername = "localhost";
$username = "root";
$password = "";
$database = "echipamente_sportive";

// Crearea conexiunii
$conn = mysqli_connect($servername, $username, $password, $database);

//Verificarea conexiunii
if (!$conn) {
    die("Eroare la conectarea la baza de date: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

// Mesaj de confirmare
//echo "Conectare reusita la baza de date!"; 
?>