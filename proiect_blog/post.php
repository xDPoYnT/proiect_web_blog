<?php 
session_start(); 
include 'db.php'; 

// 1. Verificăm dacă avem un ID de articol în link
if (!isset($_GET['id'])) {
    header("Location: index");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. LOGICĂ: Adăugare Comentariu
if (isset($_POST['add_comment_btn'])) {
    if (isset($_SESSION['username'])) {
        $nume = $_SESSION['username'];
        $text = mysqli_real_escape_string($conn, $_POST['comment_text']);
        
        $sql_comm = "INSERT INTO comments (post_id, user_name, comment_text) VALUES ('$id', '$nume', '$text')";
        mysqli_query($conn, $sql_comm);
        header("Location: post?id=$id"); 
        exit();
    }
}

// 3. LOGICĂ: Ștergere Comentariu (Doar pentru Admin)
if (isset($_POST['delete_comment_btn']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $comment_id = $_POST['comment_id'];
    $sql_del_comm = "DELETE FROM comments WHERE id = '$comment_id'";
    mysqli_query($conn, $sql_del_comm);
    header("Location: post?id=$id");
    exit();
}

// 4. Luăm datele articolului din baza de date
$query = "SELECT * FROM posts WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    die("Articolul nu a fost găsit!");
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['title']; ?> - MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .post-container { max-width: 850px; background: white; padding: 40px; border-radius: 15px; margin: 40px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .post-image { width: 100%; height: 450px; object-fit: cover; border-radius: 12px; margin-bottom: 30px; }
        .post-content { font-size: 1.15rem; line-height: 1.8; color: #2c3e50; white-space: pre-line; }
        .comment-box { background: #f8f9fa; border-left: 4px solid #0d6efd; padding: 15px; border-radius: 8px; margin-bottom: 15px; position: relative; }
        .btn-delete-comm { color: #dc3545; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="post-container">
        <a href="index" class="btn btn-outline-primary btn-sm mb-4">← Înapoi la listă</a>
        
        <?php if(!empty($post['image'])): ?>
            <img src="uploads/<?php echo $post['image']; ?>" class="post-image shadow">
        <?php endif; ?>

        <h1 class="display-5 fw-bold mb-3"><?php echo $post['title']; ?></h1>
        <p class="text-muted small mb-4">Publicat la: <?php echo date('d.m.Y', strtotime($post['created_at'])); ?></p>

        <div class="post-content mb-5">
            <?php echo $post['content']; ?>
        </div>
        
        <hr class="my-5">

        <h4 class="mb-4 fw-bold text-dark">Comentarii</h4>

        <?php
        $comments_query = "SELECT * FROM comments WHERE post_id = '$id' ORDER BY created_at DESC";
        $comments_result = mysqli_query($conn, $comments_query);

        if (mysqli_num_rows($comments_result) > 0) {
            while ($comm = mysqli_fetch_assoc($comments_result)): ?>
                <div class="comment-box shadow-sm d-flex justify-content-between align-items-start">
                    <div>
                        <span class="fw-bold text-primary"><?php echo htmlspecialchars($comm['user_name']); ?></span>
                        <small class="text-muted ms-2"><?php echo date('d.m.Y H:i', strtotime($comm['created_at'])); ?></small>
                        <p class="mb-0 mt-2 text-dark"><?php echo htmlspecialchars($comm['comment_text']); ?></p>
                    </div>

                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <form action="" method="POST" onsubmit="return confirm('Ștergi acest comentariu?');">
                            <input type="hidden" name="comment_id" value="<?php echo $comm['id']; ?>">
                            <button type="submit" name="delete_comment_btn" class="btn btn-link p-0 btn-delete-comm">Șterge</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile;
        } else {
            echo "<p class='text-muted italic text-center'>Niciun comentariu până acum. Spune-ți părerea!</p>";
        }
        ?>

        <div class="mt-5 p-4 border rounded bg-light shadow-sm">
            <h5 class="fw-bold mb-3">Lasă un comentariu</h5>
            <?php if(isset($_SESSION['username'])): ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <textarea name="comment_text" class="form-control" rows="3" placeholder="Scrie mesajul tău aici..." required></textarea>
                    </div>
                    <button type="submit" name="add_comment_btn" class="btn btn-primary px-4">Trimite Comentariul</button>
                </form>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    Trebuie să fii <a href="login" class="fw-bold">logat</a> pentru a putea lăsa un comentariu.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>