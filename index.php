<?php
require_once 'config.php';
require_once 'auth_helpers.php';

if (isLoggedIn()) {
    if ($_SESSION['role'] === 'super_admin') {
        header("Location: super_dashboard.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}
?>

<?php include 'navbar.php'; ?>

<div class="row align-items-center mt-5">
    <div class="col-md-6 text-center text-md-start mb-4">
        <h1 class="display-4 fw-bold">Book Request Management System</h1>
        <p class="lead text-muted">A comprehensive platform to discover, request, and manage books seamlessly.</p>
        <div class="mt-4">
            <a href="login.php" class="btn btn-primary btn-lg me-2">Login</a>
            <a href="register.php" class="btn btn-outline-secondary btn-lg">Register</a>
        </div>
    </div>
    <div class="col-md-6">
        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Library" class="img-fluid rounded shadow">
    </div>
</div>

<?php include 'footer.php'; ?>
