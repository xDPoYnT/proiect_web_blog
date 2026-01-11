<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blog_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Conexiune eșuată: " . mysqli_connect_error());
}
// Dacă nu apare nimic pe ecran când îl accesezi, e de bine!
?>