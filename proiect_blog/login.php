<?php
session_start();
include 'db.php';

if (isset($_POST['login_btn'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            header("Location: index");
            exit();
        } else {
            $eroare = "Parolă incorectă!";
        }
    } else {
        $eroare = "Utilizatorul nu există!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login - MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { margin-top: 100px; max-width: 400px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card shadow login-container w-100">
        <div class="card-body p-5">
            <h3 class="text-center mb-4">Autentificare</h3>
            
            <?php if(isset($eroare)): ?>
                <div class="alert alert-danger p-2 small text-center"><?php echo $eroare; ?></div>
            <?php endif; ?>

            <form action="login" method="POST">
                <div class="mb-3">
                    <label class="form-label">Utilizator</label>
                    <input type="text" name="username" class="form-control" placeholder="Introdu username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Parolă</label>
                    <input type="password" name="password" class="form-control" placeholder="Introdu parola" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="login_btn" class="btn btn-primary">Intră în cont</button>
                </div>
            </form>
            
            <hr>
            <p class="text-center mb-0">Nu ai cont? <a href="register">Înregistrează-te</a></p>
            <p class="text-center mt-2"><a href="index" class="text-muted small">Înapoi la site</a></p>
        </div>
    </div>
</div>

</body>
</html>