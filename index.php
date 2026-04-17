<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Library System</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="hero shadow-sm">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Welcome to PerpusOnline</h1>
        <p class="lead mb-4">Discover, borrow, and read your favorite books entirely online.</p>
        <a href="login.php" class="btn btn-light btn-lg px-5 py-3 fw-bold rounded-pill text-primary shadow">Access Portal</a>
    </div>
</div>

<div class="container mt-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body py-5">
                    <h3 class="fw-bold text-primary">Discover</h3>
                    <p class="text-muted">Browse our huge collection of books ranging from technology to fantasy.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body py-5">
                    <h3 class="fw-bold text-primary">Borrow</h3>
                    <p class="text-muted">Effortlessly borrow books right from your device, anytime, anywhere.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body py-5">
                    <h3 class="fw-bold text-primary">Manage</h3>
                    <p class="text-muted">Track your reading history and return dates in one clean dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
