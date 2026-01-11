<?php
session_start();
session_destroy(); // Șterge toate datele salvate
header("Location: login"); // Te trimite înapoi la login
exit();
?>