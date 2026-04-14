<?php
require_once "db_connection.php";
include "layout.php";

// =====================
// ADD BOOK
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO Book (title, author, category, published_year, copies_available)
            VALUES (?, ?, ?, ?, ?)
        ");

        $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
        $copies = isset($_POST['copies']) && $_POST['copies'] !== '' ? (int)$_POST['copies'] : 0;


        $stmt->execute([
            $_POST['title'],
            $_POST['author'],
            $_POST['category'] ?? null,
            $year,
            $copies
        ]);

        header("Location: books.php");
        exit;
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error adding book: ".$e->getMessage()."</div>";
    }
}

// =====================
// DELETE BOOK
// =====================
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM Book WHERE book_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: books.php");
    exit;
}

// =====================
// UPDATE BOOK
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update']) && !empty($_POST['id'])) {
    try {
        $stmt = $pdo->prepare("
            UPDATE Book 
            SET title=?, author=?, category=?, published_year=?, copies_available=?
            WHERE book_id=?
        ");

        $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
        $copies = isset($_POST['copies']) && $_POST['copies'] !== '' ? (int)$_POST['copies'] : 0;

        $stmt->execute([
            $_POST['title'],
            $_POST['author'],
            $_POST['category'],
            $year,
            $copies,
            $_POST['id']
        ]);

        header("Location: books.php");
        exit;
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error updating book: ".$e->getMessage()."</div>";
    }
}

// =====================
// FETCH BOOKS
// =====================
$books = $pdo->query("SELECT * FROM Book ORDER BY book_id DESC")->fetchAll(PDO::FETCH_ASSOC);

// =====================
// EDIT MODE
// =====================
$editBook = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Book WHERE book_id=?");
    $stmt->execute([$_GET['edit']]);
    $editBook = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-4">

    <div class="card shadow-sm mb-4">
        <div class="card-header <?= $editBook ? 'bg-primary' : 'bg-primary' ?> text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><?= $editBook ? 'Edit Book' : 'Add New Book' ?></h4>
            <?php if ($editBook): ?>
                <a href="books.php" class="btn btn-sm btn-light">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="id" value="<?= htmlspecialchars($editBook['book_id'] ?? '') ?>">

                <div class="col-md-3">
                    <label class="form-label small">Title</label>
                    <input type="text" name="title" class="form-control"
                        value="<?= htmlspecialchars($editBook['title'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small">Author</label>
                    <input type="text" name="author" class="form-control"
                        value="<?= htmlspecialchars($editBook['author'] ?? '') ?>" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Category</label>
                    <input type="text" name="category" class="form-control"
                        value="<?= htmlspecialchars($editBook['category'] ?? '') ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Year</label>
                    <input type="number" name="year" class="form-control"
                        value="<?= htmlspecialchars($editBook['published_year'] ?? '') ?>">
                </div>

                <div class="col-md-1">
                    <label class="form-label small">Qty</label>
                    <input type="number" name="copies" class="form-control"
                        value="<?= htmlspecialchars($editBook['copies_available'] ?? 0) ?>">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <?php if ($editBook): ?>
                        <button name="update" class="btn btn-primary w-100" title="Save Changes">Save</button>
                    <?php else: ?>
                        <button name="add" class="btn btn-primary w-100" title="Add Book">Add</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Book Inventory</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= $book['book_id'] ?></td>
                        <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($book['category'] ?? 'N/A') ?></span></td>
                        <td><?= htmlspecialchars($book['published_year'] ?? '-') ?></td>
                        <td><?= (int)$book['copies_available'] ?></td>
                        <td>



                            <a href="?edit=<?= $book['book_id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="?delete=<?= $book['book_id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Are you sure you want to delete this book?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Your library is empty.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "layout_footer.php"; ?>