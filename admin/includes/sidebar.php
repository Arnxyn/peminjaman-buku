    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-book"></i> PerpusAdmin</h4>
        </div>
        <ul class="list-unstyled components">
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : '' ?>">
                <a href="books.php"><i class="bi bi-book-half"></i> Books</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                <a href="users.php"><i class="bi bi-people"></i> Users</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'borrowings.php' ? 'active' : '' ?>">
                <a href="borrowings.php"><i class="bi bi-arrow-left-right"></i> Borrowings</a>
            </li>
        </ul>
    </nav>
    <!-- Page Content -->
    <div id="content">
        <!-- Top Navigation -->
        <nav class="navbar navbar-expand-lg rounded">
            <div class="container-fluid">
                <span class="navbar-brand">Admin Panel</span>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 fw-bold text-secondary"><?= h($_SESSION['user_name']) ?></span>
                    <a href="../logout.php" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>
        </nav>
