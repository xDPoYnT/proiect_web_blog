<?php
include 'db.php';

$mesaj = "";
$tip_mesaj = "";

if (isset($_POST['register_btn'])) {
    // Curățăm datele de intrare (Securitate: Anti-SQL Injection)
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Verificăm dacă userul există deja
    $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
    
    if (mysqli_num_rows($check_user) > 0) {
        $mesaj = "Acest nume de utilizator este deja luat!";
        $tip_mesaj = "danger";
    } else {
        // Criptăm parola
        $pass_hashed = password_hash($pass, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass_hashed', 'user')";
        
        if (mysqli_query($conn, $sql)) {
            $mesaj = "Cont creat cu succes! Te poți loga.";
            $tip_mesaj = "success";
        } else {
            $mesaj = "Eroare la înregistrare: " . mysqli_error($conn);
            $tip_mesaj = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare - MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { margin-top: 80px; max-width: 450px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card shadow register-container w-100">
        <div class="card-body p-5">
            <h3 class="text-center mb-4">Cont Nou</h3>
            
            <?php if($mesaj != ""): ?>
                <div class="alert alert-<?php echo $tip_mesaj; ?> p-2 small text-center"><?php echo $mesaj; ?></div>
            <?php endif; ?>

            <form action="register" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nume Utilizator</label>
                    <input type="text" name="username" class="form-control" placeholder="Alege un username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Parolă</label>
                    <input type="password" name="password" class="form-control" placeholder="Minim 6 caractere" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="register_btn" class="btn btn-success">Creează Contul</button>
                </div>
            </form>
            
            <hr>
            <p class="text-center mb-0">Ai deja cont? <a href="login">Loghează-te aici</a></p>
            <p class="text-center mt-2"><a href="index" class="text-muted small">Înapoi la site</a></p>
        </div>
    </div>
</div>

</body>
</html>