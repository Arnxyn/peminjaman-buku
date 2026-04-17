<?php
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Get active borrowings
$stmt = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE user_id = ? AND status = 'borrowed'");
$stmt->execute([$user_id]);
$activeCount = $stmt->fetchColumn();

// Get late returns
$stmt = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE user_id = ? AND status = 'late'");
$stmt->execute([$user_id]);
$lateCount = $stmt->fetchColumn();

?>

<div class="hero-user">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Welcome back, <?= h($_SESSION['user_name']) ?>!</h1>
        <p class="lead">Ready to find your next great read?</p>
        <a href="books.php" class="btn btn-light rounded-pill px-4 py-2 text-primary fw-bold shadow">Browse Collections</a>
    </div>
</div>

<div class="container mt-5">
    <div class="row text-center mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-primary text-white">
                <div class="card-body py-4">
                    <h1 class="display-4"><i class="bi bi-journal-bookmark-fill"></i> <?= $activeCount ?></h1>
                    <h4>Active Borrowings</h4>
                    <p class="mb-0">Books you are currently reading.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-danger text-white">
                <div class="card-body py-4">
                    <h1 class="display-4"><i class="bi bi-exclamation-triangle-fill"></i> <?= $lateCount ?></h1>
                    <h4>Late Returns</h4>
                    <p class="mb-0">Books past their due date.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
