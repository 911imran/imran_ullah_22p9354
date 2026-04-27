<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('super_admin');

$success = '';
$error = '';

// Delete Request completely
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_request'])) {
    $request_id = $_POST['request_id'];
    $stmt = $pdo->prepare("DELETE FROM requests WHERE id = ?");
    if ($stmt->execute([$request_id])) {
        $success = "Request deleted permanently.";
    } else {
        $error = "Error deleting request.";
    }
}

// Edit Request Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_status'])) {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status'];
    $allowed_statuses = ['Pending', 'In Progress', 'Completed', 'Rejected'];
    
    if (in_array($new_status, $allowed_statuses)) {
        $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $request_id])) {
            $success = "Request status updated.";
        }
    }
}

// Fetch all requests
$stmt = $pdo->query("
    SELECT r.id as request_id, r.status, r.created_at, b.title, u.username 
    FROM requests r
    JOIN books b ON r.book_id = b.id
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
");
$requests = $stmt->fetchAll();
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Full Request Control</h2>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Req ID</th>
                            <th>User</th>
                            <th>Book Title</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($requests)): ?>
                            <tr><td colspan="5" class="text-center">No requests found.</td></tr>
                        <?php else: ?>
                            <?php foreach($requests as $req): ?>
                                <tr>
                                    <td><?php echo $req['request_id']; ?></td>
                                    <td><?php echo htmlspecialchars($req['username']); ?></td>
                                    <td><?php echo htmlspecialchars($req['title']); ?></td>
                                    <td>
                                        <form method="POST" action="super_manage_requests.php" class="d-flex align-items-center">
                                            <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                            <select name="status" class="form-select form-select-sm me-2" style="width: auto;">
                                                <option value="Pending" <?php if($req['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                                <option value="In Progress" <?php if($req['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                                <option value="Completed" <?php if($req['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                                <option value="Rejected" <?php if($req['status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
                                            </select>
                                            <button type="submit" name="edit_status" class="btn btn-primary btn-sm">Save</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form method="POST" action="super_manage_requests.php" onsubmit="return confirm('WARNING: This will permanently delete the request!');">
                                            <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                            <button type="submit" name="delete_request" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
