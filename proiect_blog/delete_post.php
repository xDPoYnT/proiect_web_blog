<?php
session_start();
include 'db.php';

// 1. Verificăm dacă utilizatorul este logat și dacă este ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Acces refuzat! Nu ai permisiunea de a șterge articole.");
}

// 2. Verificăm dacă am primit ID-ul articolului în URL (ex: delete_post?id=5)
if (isset($_GET['id'])) {
    $id_articol = $_GET['id'];

    // 3. Ștergem articolul din baza de date
    $sql = "DELETE FROM posts WHERE id = $id_articol";

    if (mysqli_query($conn, $sql)) {
        // Redirecționăm înapoi la pagina principală după ștergere
        header("Location: index?mesaj=sters");
        exit();
    } else {
        echo "Eroare la ștergere: " . mysqli_error($conn);
    }
} else {
    die("ID-ul articolului lipsește.");
}
?>