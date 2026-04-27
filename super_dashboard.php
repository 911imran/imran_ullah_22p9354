<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('super_admin');

// Fetch Stats
$stats = [
    'admins' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'total_requests' => $pdo->query("SELECT COUNT(*) FROM requests")->fetchColumn(),
    'books' => $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn()
];
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Super Admin Dashboard</h2>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Admins</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['admins']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['users']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Requests</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['total_requests']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Books</h5>
                    <h2 class="mb-0"><?php echo htmlspecialchars($stats['books']); ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-users-cog fa-3x text-secondary mb-3"></i>
                    <h4>Manage Users & Admins</h4>
                    <p class="text-muted">Add/delete admins, reset user passwords, and remove users completely.</p>
                    <a href="super_manage_users.php" class="btn btn-outline-danger mt-auto">Go to User Management</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-tasks fa-3x text-secondary mb-3"></i>
                    <h4>Full Request Control</h4>
                    <p class="text-muted">Edit or delete any book request permanently from the system.</p>
                    <a href="super_manage_requests.php" class="btn btn-outline-danger mt-auto">Go to Request Control</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
