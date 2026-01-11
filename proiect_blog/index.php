<?php 
session_start(); 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogul Meu Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.2s; border: none; }
        .card:hover { transform: translateY(-5px); }
        .card-img-top { height: 200px; object-fit: cover; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .post-link { text-decoration: none; color: inherit; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand" href="index">MY BLOG</a>
        <div class="navbar-nav ms-auto">
            <?php if(isset($_SESSION['username'])): ?>
                <span class="nav-link text-light me-3">Salut, <strong><?php echo $_SESSION['username']; ?></strong>!</span>
                
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link btn btn-primary btn-sm text-white px-3 me-2" href="add_post">+ Postează</a>
                <?php endif; ?>
                
                <a class="nav-link btn btn-outline-light btn-sm" href="logout">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="login">Login</a>
                <a class="nav-link" href="register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4 text-center fw-bold">Articole Recente</h2>
    
    <div class="row">
        <?php
        // Citim articolele din baza de date
        $query = "SELECT * FROM posts ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        
                        <a href="post?id=<?php echo $row['id']; ?>" class="post-link">
                            <?php if(!empty($row['image'])): ?>
                                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="Imagine Articol">
                            <?php endif; ?>
                        </a>

                        <div class="card-body">
                            <a href="post?id=<?php echo $row['id']; ?>" class="post-link">
                                <h5 class="card-title fw-bold text-primary"><?php echo $row['title']; ?></h5>
                            </a>
                            <p class="card-text text-muted">
                                <?php echo substr($row['content'], 0, 100) . '...'; ?>
                            </p>
                        </div>
                        
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center pb-3">
                            <small class="text-muted"><?php echo date('d.m.Y', strtotime($row['created_at'])); ?></small>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="delete_post?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm shadow-sm" 
                                   onclick="return confirm('Ești sigur că vrei să ștergi acest articol?')">
                                   Șterge
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; 
        } else {
            echo "<div class='col-12 text-center'><p class='text-muted'>Momentan nu există articole pe blog.</p></div>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>