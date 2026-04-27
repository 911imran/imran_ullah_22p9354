<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('admin');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status'];
    
    $allowed_statuses = ['Pending', 'In Progress', 'Completed', 'Rejected'];
    
    if (in_array($new_status, $allowed_statuses)) {
        $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $request_id])) {
            $success = "Status updated successfully.";
        } else {
            $error = "Error updating status.";
        }
    } else {
        $error = "Invalid status.";
    }
}

// Fetch all requests
$stmt = $pdo->query("
    SELECT r.id as request_id, r.status, r.created_at, b.title, u.username, u.email 
    FROM requests r
    JOIN books b ON r.book_id = b.id
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
");
$requests = $stmt->fetchAll();
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Manage Requests</h2>
    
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
                            <th>ID</th>
                            <th>User</th>
                            <th>Book Title</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($requests)): ?>
                            <tr><td colspan="6" class="text-center">No requests found.</td></tr>
                        <?php else: ?>
                            <?php foreach($requests as $req): ?>
                                <tr>
                                    <td><?php echo $req['request_id']; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($req['username']); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($req['email']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($req['title']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($req['created_at'])); ?></td>
                                    <td>
                                        <?php 
                                            $badgeClass = 'bg-secondary';
                                            if($req['status'] == 'Pending') $badgeClass = 'bg-warning text-dark';
                                            elseif($req['status'] == 'In Progress') $badgeClass = 'bg-info text-dark';
                                            elseif($req['status'] == 'Completed') $badgeClass = 'bg-success';
                                            elseif($req['status'] == 'Rejected') $badgeClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($req['status']); ?></span>
                                    </td>
                                    <td>
                                        <form method="POST" action="admin_requests.php" class="d-flex align-items-center">
                                            <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                            <select name="status" class="form-select form-select-sm me-2" style="width: auto;">
                                                <option value="Pending" <?php if($req['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                                <option value="In Progress" <?php if($req['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                                <option value="Completed" <?php if($req['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                                <option value="Rejected" <?php if($req['status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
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
