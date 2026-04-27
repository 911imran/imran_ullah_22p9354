<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('user');

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle cancel request
if (isset($_POST['cancel_request_id'])) {
    $request_id = $_POST['cancel_request_id'];
    // Only allow cancelling if it's Pending and belongs to the user
    $stmt = $pdo->prepare("DELETE FROM requests WHERE id = ? AND user_id = ? AND status = 'Pending'");
    if ($stmt->execute([$request_id, $user_id])) {
        if ($stmt->rowCount() > 0) {
            $success = "Request cancelled successfully.";
        } else {
            $error = "Could not cancel request. It might have already been processed.";
        }
    } else {
        $error = "Error cancelling request.";
    }
}

// Fetch user's requests
$stmt = $pdo->prepare("
    SELECT r.id as request_id, r.status, r.created_at, b.title, b.authors, b.thumbnail_url 
    FROM requests r
    JOIN books b ON r.book_id = b.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>My Book Requests</h2>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row mt-4">
        <?php if (empty($requests)): ?>
            <div class="col-12">
                <div class="alert alert-info">You haven't requested any books yet. <a href="search_books.php">Search for a book</a> to get started.</div>
            </div>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if ($req['thumbnail_url']): ?>
                            <img src="<?php echo htmlspecialchars($req['thumbnail_url']); ?>" class="card-img-top" alt="Book Cover" style="height: 250px; object-fit: contain; padding: 10px; background: #eee;">
                        <?php else: ?>
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 250px; background: #eee;">
                                <i class="fas fa-book fa-4x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($req['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($req['authors']); ?></p>
                            <p class="card-text">
                                Status: 
                                <?php 
                                    $badgeClass = 'bg-secondary';
                                    if($req['status'] == 'Pending') $badgeClass = 'bg-warning text-dark';
                                    elseif($req['status'] == 'In Progress') $badgeClass = 'bg-info text-dark';
                                    elseif($req['status'] == 'Completed') $badgeClass = 'bg-success';
                                    elseif($req['status'] == 'Rejected') $badgeClass = 'bg-danger';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($req['status']); ?></span>
                            </p>
                            <p class="card-text"><small class="text-muted">Requested on: <?php echo date('M d, Y', strtotime($req['created_at'])); ?></small></p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <?php if ($req['status'] === 'Pending'): ?>
                                <form method="POST" action="user_dashboard.php" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                    <input type="hidden" name="cancel_request_id" value="<?php echo $req['request_id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Cancel Request</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>Cannot Cancel</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
