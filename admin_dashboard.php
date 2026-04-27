<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('admin');

// Fetch Stats
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'requests' => $pdo->query("SELECT COUNT(*) FROM requests")->fetchColumn(),
    'in_progress' => $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'In Progress'")->fetchColumn(),
    'completed' => $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Completed'")->fetchColumn()
];
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['users']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Requests</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['requests']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <h5 class="card-title">In Progress</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['in_progress']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['completed']); ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-list-alt fa-3x text-secondary mb-3"></i>
                    <h4>Manage Requests</h4>
                    <p class="text-muted">Review, approve, and change the status of book requests submitted by users.</p>
                    <a href="admin_requests.php" class="btn btn-outline-primary mt-auto">Go to Requests</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-book fa-3x text-secondary mb-3"></i>
                    <h4>Manage Books</h4>
                    <p class="text-muted">View all the books that have been fetched and stored in the database.</p>
                    <a href="admin_books.php" class="btn btn-outline-primary mt-auto">Go to Books</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
