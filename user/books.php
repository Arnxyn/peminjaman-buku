<?php
require_once 'includes/header.php';

$search = $_GET['search'] ?? '';

// Handle Borrow
if (isset($_GET['borrow'])) {
    $book_id = (int)$_GET['borrow'];
    
    // Check stock
    $stmt = $pdo->prepare("SELECT stock FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    
    if ($book && $book['stock'] > 0) {
        $user_id = $_SESSION['user_id'];
        $borrow_date = date('Y-m-d');
        // Default return date is 14 days from now
        $return_date = date('Y-m-d', strtotime('+14 days'));
        
        // Check if user already borrowed this book and hasn't returned it
        $checkStmt = $pdo->prepare("SELECT id FROM borrowings WHERE user_id = ? AND book_id = ? AND status = 'borrowed'");
        $checkStmt->execute([$user_id, $book_id]);
        
        if ($checkStmt->rowCount() > 0) {
            $_SESSION['error'] = "You are already borrowing this book.";
        } else {
            // Transaction
            $pdo->beginTransaction();
            try {
                // Insert borrowing
                $stmt = $pdo->prepare("INSERT INTO borrowings (user_id, book_id, borrow_date, return_date, status) VALUES (?, ?, ?, ?, 'borrowed')");
                $stmt->execute([$user_id, $book_id, $borrow_date, $return_date]);
                
                // Reduce stock
                $stmt = $pdo->prepare("UPDATE books SET stock = stock - 1 WHERE id = ?");
                $stmt->execute([$book_id]);
                
                $pdo->commit();
                $_SESSION['success'] = "Book borrowed successfully! Please return by " . $return_date;
            } catch (Exception $e) {
                $pdo->rollBack();
                $_SESSION['error'] = "Failed to borrow book.";
            }
        }
    } else {
        $_SESSION['error'] = "Book is out of stock.";
    }
    
    redirect('books.php');
}

// Fetch books
$sql = "SELECT * FROM books";
$params = [];
if ($search) {
    $sql .= " WHERE title LIKE ? OR author LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Handle messages
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>

<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold">Library Collection</h2>
        </div>
        <div class="col-md-6">
            <form action="books.php" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search by title or author..." value="<?= h($search) ?>">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <?php if($success): ?><div class="alert alert-success"><?= h($success) ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

    <div class="row">
        <?php foreach($books as $book): ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100 card-book shadow-sm border-0">
                <img src="../assets/uploads/<?= h($book['cover_image']) ?>" class="card-img-top" alt="Cover" style="height: 300px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-truncate" title="<?= h($book['title']) ?>"><?= h($book['title']) ?></h5>
                    <p class="text-muted small mb-2"><i class="bi bi-person"></i> <?= h($book['author']) ?></p>
                    <p class="text-muted small mb-3"><i class="bi bi-building"></i> <?= h($book['publisher']) ?> (<?= h($book['year']) ?>)</p>
                    
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="badge <?= $book['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                            Stock: <?= h($book['stock']) ?>
                        </span>
                        
                        <?php if($book['stock'] > 0): ?>
                            <a href="books.php?borrow=<?= $book['id'] ?>" class="btn btn-sm btn-primary" onclick="return confirm('Do you want to borrow this book?')">Borrow</a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>Unavailable</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(!$books): ?>
        <div class="col-12 text-center text-muted my-5">
            <i class="bi bi-search display-1 pt-4"></i>
            <h4 class="mt-3">No books found</h4>
            <p>Try adjusting your search criteria.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
