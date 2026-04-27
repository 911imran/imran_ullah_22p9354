<?php
require_once 'config.php';
require_once 'auth_helpers.php';

requireRole('user');

$success = '';
$error = '';
$search_results = [];

// Handle book request
if (isset($_POST['request_book'])) {
    $api_id = $_POST['api_id'];
    $title = $_POST['title'];
    $authors = $_POST['authors'];
    $description = $_POST['description'];
    $thumbnail = $_POST['thumbnail'];
    $user_id = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        // Check if book exists in db
        $stmt = $pdo->prepare("SELECT id FROM books WHERE api_id = ?");
        $stmt->execute([$api_id]);
        $book = $stmt->fetch();

        if (!$book) {
            // Insert book
            $stmt = $pdo->prepare("INSERT INTO books (api_id, title, authors, description, thumbnail_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$api_id, $title, $authors, $description, $thumbnail]);
            $book_id = $pdo->lastInsertId();
        } else {
            $book_id = $book['id'];
        }

        // Check if user already requested this book and it's not rejected/completed
        $stmt = $pdo->prepare("SELECT id FROM requests WHERE user_id = ? AND book_id = ? AND status IN ('Pending', 'In Progress')");
        $stmt->execute([$user_id, $book_id]);
        if ($stmt->fetch()) {
            throw new Exception("You already have an active request for this book.");
        }

        // Create request
        $stmt = $pdo->prepare("INSERT INTO requests (user_id, book_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $book_id]);

        $pdo->commit();
        $success = "Book requested successfully!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Handle search
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $query = urlencode(trim($_GET['q']));
    $api_url = "https://www.googleapis.com/books/v1/volumes?q=" . $query . "&maxResults=12";
    
    // Use file_get_contents or cURL
    $response = @file_get_contents($api_url);
    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['items'])) {
            $search_results = $data['items'];
        }
    } else {
        $error = "Failed to fetch data from Google Books API.";
    }
}
?>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Search Google Books</h2>
    
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <form method="GET" action="search_books.php" class="d-flex">
                <input type="text" name="q" class="form-control me-2" placeholder="Search by title, author, or keyword..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" required>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
    </div>

    <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($search_results as $item): 
            $volInfo = $item['volumeInfo'];
            $api_id = $item['id'];
            $title = isset($volInfo['title']) ? $volInfo['title'] : 'No Title';
            $authors = isset($volInfo['authors']) ? implode(', ', $volInfo['authors']) : 'Unknown Author';
            $description = isset($volInfo['description']) ? substr($volInfo['description'], 0, 200) . '...' : 'No description available.';
            $thumbnail = isset($volInfo['imageLinks']['thumbnail']) ? $volInfo['imageLinks']['thumbnail'] : '';
        ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <?php if ($thumbnail): ?>
                        <img src="<?php echo htmlspecialchars($thumbnail); ?>" class="card-img-top mt-3" alt="Book Cover" style="height: 200px; object-fit: contain;">
                    <?php else: ?>
                        <div class="card-img-top mt-3 d-flex align-items-center justify-content-center" style="height: 200px; background: #eee;">
                            <i class="fas fa-book fa-3x text-secondary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title"><?php echo htmlspecialchars($title); ?></h6>
                        <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars($authors); ?></p>
                        
                        <div class="mt-auto">
                            <form method="POST" action="search_books.php">
                                <input type="hidden" name="api_id" value="<?php echo htmlspecialchars($api_id); ?>">
                                <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
                                <input type="hidden" name="authors" value="<?php echo htmlspecialchars($authors); ?>">
                                <input type="hidden" name="description" value="<?php echo htmlspecialchars($description); ?>">
                                <input type="hidden" name="thumbnail" value="<?php echo htmlspecialchars($thumbnail); ?>">
                                <input type="hidden" name="request_book" value="1">
                                <button type="submit" class="btn btn-success btn-sm w-100">Request Book</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (isset($_GET['q']) && empty($search_results) && !$error): ?>
            <div class="col-12">
                <div class="alert alert-warning">No books found for your search query.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
