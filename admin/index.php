<?php
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Fetch statistics
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$activeBorrowings = $pdo->query("SELECT COUNT(*) FROM borrowings WHERE status='borrowed'")->fetchColumn();

// Fetch recent borrowings
$stmt = $pdo->query("
    SELECT b.*, u.name as user_name, bk.title as book_title 
    FROM borrowings b
    JOIN users u ON b.user_id = u.id
    JOIN books bk ON b.book_id = bk.id
    ORDER BY b.id DESC LIMIT 5
");
$recentBorrowings = $stmt->fetchAll();
?>

<div class="container-fluid">
    <h2 class="mb-4">Dashboard Breakdown</h2>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-book"></i> Total Books</h5>
                    <h2><?= number_format($totalBooks) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> Registered Users</h5>
                    <h2><?= number_format($totalUsers) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clock-history"></i> Active Borrowings</h5>
                    <h2><?= number_format($activeBorrowings) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
        <div class="card-header bg-white fw-bold">Recent Borrowing Activity</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentBorrowings as $b): ?>
                        <tr>
                            <td><?= h($b['user_name']) ?></td>
                            <td><?= h($b['book_title']) ?></td>
                            <td><?= h($b['borrow_date']) ?></td>
                            <td><?= h($b['return_date']) ?></td>
                            <td>
                                <?php if($b['status'] == 'borrowed'): ?>
                                    <span class="badge bg-warning text-dark">Borrowed</span>
                                <?php elseif($b['status'] == 'returned'): ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Late</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(!$recentBorrowings): ?>
                        <tr><td colspan="5" class="text-center text-muted">No recent activity.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
