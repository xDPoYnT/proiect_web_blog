<?php
session_start();
include 'db.php';

// Protecție Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index");
    exit();
}

$mesaj = "";
$tip_mesaj = "";

if (isset($_POST['add_post_btn'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    // Gestiune Upload Poză
    $image_name = time() . "_" . $_FILES['image']['name']; // Adăugăm timestamp ca să nu se suprapună numele
    $target = "uploads/" . basename($image_name);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO posts (title, content, image) VALUES ('$title', '$content', '$image_name')";
        if(mysqli_query($conn, $sql)) {
            $mesaj = "Articolul a fost publicat cu succes!";
            $tip_mesaj = "success";
        }
    } else {
        $mesaj = "Eroare la încărcarea pozei.";
        $tip_mesaj = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Postare Nouă - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .form-container { max-width: 700px; margin-top: 50px; }
        .preview-box { border: 2px dashed #ddd; padding: 20px; text-align: center; color: #888; border-radius: 10px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="form-container w-100">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white p-4">
                <h4 class="mb-0">Creează un Articol Nou</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if($mesaj != ""): ?>
                    <div class="alert alert-<?php echo $tip_mesaj; ?> alert-dismissible fade show">
                        <?php echo $mesaj; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="add_post" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titlu Articol</label>
                        <input type="text" name="title" class="form-control" placeholder="Ex: Noutăți despre Web Design" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Conținut</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="Scrie aici textul articolului..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Imagine Copertă</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <div class="form-text text-muted small">Recomandat: format .jpg sau .png (max 2MB)</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="index" class="text-decoration-none text-muted">← Înapoi la Blog</a>
                        <button type="submit" name="add_post_btn" class="btn btn-primary px-5 shadow">Publică Articolul</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>