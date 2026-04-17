<?php
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Handle Return
if (isset($_GET['return'])) {
    $borrow_id = (int)$_GET['return'];
    
    // Get the borrowing record to find the book_id
    $stmt = $pdo->prepare("SELECT * FROM borrowings WHERE id = ?");
    $stmt->execute([$borrow_id]);
    $borrow = $stmt->fetch();
    
    if ($borrow && $borrow['status'] == 'borrowed') {
        // Update status
        $stmt = $pdo->prepare("UPDATE borrowings SET status = 'returned' WHERE id = ?");
        $stmt->execute([$borrow_id]);
        
        // Increase stock back
        $stmt = $pdo->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
        $stmt->execute([$borrow['book_id']]);
    }
    redirect('borrowings.php');
}

$stmt = $pdo->query("
    SELECT b.*, u.name as user_name, bk.title as book_title 
    FROM borrowings b
    JOIN users u ON b.user_id = u.id
    JOIN books bk ON b.book_id = bk.id
    ORDER BY b.id DESC
");
$borrowings = $stmt->fetchAll();
?>

<div class="container-fluid">
    <h2 class="mb-4">Borrowing Transactions</h2>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Return Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($borrowings as $b): ?>
                        <tr>
                            <td><?= h($b['id']) ?></td>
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
                            <td>
                                <?php if($b['status'] == 'borrowed'): ?>
                                <a href="borrowings.php?return=<?= $b['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Mark this book as returned?')"><i class="bi bi-check-circle"></i> Mark Returned</a>
                                <?php else: ?>
                                <button class="btn btn-sm btn-secondary" disabled>Already Returned</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
