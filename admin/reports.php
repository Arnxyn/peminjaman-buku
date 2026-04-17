<?php
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Fetch aggregate data
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM borrowings GROUP BY status");
$statusData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$borrowedCount = $statusData['borrowed'] ?? 0;
$returnedCount = $statusData['returned'] ?? 0;
$lateCount = $statusData['late'] ?? 0;

$totalTransactions = array_sum($statusData);
?>

<div class="container-fluid">
    <h2 class="mb-4">System Reports</h2>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">Borrowing Status Overview</div>
                <div class="card-body">
                    <!-- Chart.js Canvas -->
                    <canvas id="statusChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">Summary Metrics</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Transactions
                            <span class="badge bg-primary rounded-pill"><?= $totalTransactions ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Currently Borrowed
                            <span class="badge bg-warning text-dark rounded-pill"><?= $borrowedCount ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Successfully Returned
                            <span class="badge bg-success rounded-pill"><?= $returnedCount ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Late Returns
                            <span class="badge bg-danger rounded-pill"><?= $lateCount ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Borrowed', 'Returned', 'Late'],
            datasets: [{
                data: [<?= $borrowedCount ?>, <?= $returnedCount ?>, <?= $lateCount ?>],
                backgroundColor: ['#ffc107', '#198754', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
