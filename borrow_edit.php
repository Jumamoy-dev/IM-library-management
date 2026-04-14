<?php
require_once "db_connection.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: borrow.php");
    exit;
}

// Fetch record
$stmt = $pdo->prepare("SELECT * FROM BorrowRecord WHERE record_id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    header("Location: borrow.php");
    exit;
}

// Fetch members and books
$members = $pdo->query("SELECT * FROM Member")->fetchAll(PDO::FETCH_ASSOC);
$books = $pdo->query("SELECT * FROM Book")->fetchAll(PDO::FETCH_ASSOC);

// Handle Edit
if (isset($_POST['edit'])) {
    $stmt = $pdo->prepare("
        UPDATE BorrowRecord 
        SET member_id=?, book_id=?, due_date=? 
        WHERE record_id=?
    ");
    $stmt->execute([
        $_POST['member'],
        $_POST['book'],
        $_POST['due_date'],
        $id
    ]);
    header("Location: borrow.php");
    exit;
}

include "layout.php";
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Borrow Record</h4>
        </div>

        <div class="card-body">
            <form method="POST" class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Member</label>
                    <select name="member" class="form-select" required>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['member_id'] ?>" 
                                <?= $record['member_id'] == $m['member_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Book</label>
                    <select name="book" class="form-select" required>
                        <?php foreach ($books as $b): ?>
                            <option value="<?= $b['book_id'] ?>" 
                                <?= $record['book_id'] == $b['book_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control"
                           value="<?= $record['due_date'] ?>" required>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button name="edit" class="btn btn-primary">Save Changes</button>
                    <a href="borrow.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include "layout_footer.php"; ?>