<?php
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT b.*, bk.title as book_title, bk.author 
    FROM borrowings b
    JOIN books bk ON b.book_id = bk.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->execute([$user_id]);
$borrowings = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2 class="fw-bold mb-4">My Borrowing History</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($borrowings as $b): ?>
                        <tr>
                            <td><strong><?= h($b['book_title']) ?></strong></td>
                            <td><?= h($b['author']) ?></td>
                            <td><?= h($b['borrow_date']) ?></td>
                            <td>
                                <?= h($b['return_date']) ?>
                                <?php
                                    $today = date('Y-m-d');
                                    if ($b['status'] == 'borrowed' && $b['return_date'] < $today) {
                                        echo ' <span class="badge bg-danger rounded-pill">Overdue</span>';
                                        
                                        // Auto update to late if needed - ideally done via cron or middleware
                                        $updateStmt = $pdo->prepare("UPDATE borrowings SET status = 'late' WHERE id = ?");
                                        $updateStmt->execute([$b['id']]);
                                        $b['status'] = 'late';
                                    }
                                ?>
                            </td>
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
                        
                        <?php if(!$borrowings): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">You have not borrowed any books yet.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
