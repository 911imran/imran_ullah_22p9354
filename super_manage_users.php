<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('super_admin');

$success = '';
$error = '';

// Add Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = "Username or email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Admin added successfully.";
            } else {
                $error = "Failed to add admin.";
            }
        }
    } else {
        $error = "Please fill all fields to add an admin.";
    }
}

// Reset Password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];
    
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ? AND role != 'super_admin'");
        if ($stmt->execute([$hashed_password, $user_id])) {
            $success = "Password reset successfully.";
        } else {
            $error = "Failed to reset password.";
        }
    }
}

// Delete User/Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'super_admin'");
    if ($stmt->execute([$user_id])) {
        $success = "User deleted successfully.";
    } else {
        $error = "Failed to delete user.";
    }
}

$stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users WHERE role != 'super_admin' ORDER BY role ASC, created_at DESC");
$users = $stmt->fetchAll();
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Manage Users & Admins</h2>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Add New Admin</h5>
                    <form method="POST" action="super_manage_users.php">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="add_admin" class="btn btn-danger w-100">Add Admin</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <?php if($user['role'] == 'admin'): ?>
                                                <span class="badge bg-danger">Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- Reset Password Form -->
                                            <form method="POST" action="super_manage_users.php" class="d-inline-block">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <div class="input-group input-group-sm mb-1" style="width: 200px;">
                                                    <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
                                                    <button type="submit" name="reset_password" class="btn btn-outline-secondary">Reset</button>
                                                </div>
                                            </form>
                                            
                                            <!-- Delete User Form -->
                                            <form method="POST" action="super_manage_users.php" class="d-inline-block mt-1" onsubmit="return confirm('Are you sure you want to completely delete this user?');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="delete_user" class="btn btn-outline-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
