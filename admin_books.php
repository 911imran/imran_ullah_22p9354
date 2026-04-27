<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('admin');

// Fetch all books
$stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll();
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Book Database</h2>
    <p class="text-muted">Books fetched and stored from Google Books API.</p>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Authors</th>
                            <th>Google API ID</th>
                            <th>Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($books)): ?>
                            <tr><td colspan="5" class="text-center">No books found in database.</td></tr>
                        <?php else: ?>
                            <?php foreach($books as $book): ?>
                                <tr>
                                    <td>
                                        <?php if($book['thumbnail_url']): ?>
                                            <img src="<?php echo htmlspecialchars($book['thumbnail_url']); ?>" alt="Cover" style="height: 50px; width: auto;">
                                        <?php else: ?>
                                            <i class="fas fa-book fa-2x text-secondary"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['authors']); ?></td>
                                    <td><?php echo htmlspecialchars($book['api_id']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($book['created_at'])); ?></td>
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
