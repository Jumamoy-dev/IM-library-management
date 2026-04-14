<?php
require_once "db_connection.php";


$members = $pdo->query("SELECT * FROM Member")->fetchAll(PDO::FETCH_ASSOC);
$books = $pdo->query("SELECT * FROM Book")->fetchAll(PDO::FETCH_ASSOC);

// --- Handle Borrow ---
if (isset($_POST['borrow'])) {
    $stmt = $pdo->prepare("
        INSERT INTO BorrowRecord (member_id, book_id, borrow_date, due_date) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['member'],
        $_POST['book'],
        date('Y-m-d'),
        $_POST['due_date']
    ]);
    header("Location: borrow.php");
    exit;
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM BorrowRecord WHERE record_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: borrow.php");
    exit;
}

// --- Handle Return ---
if (isset($_GET['return'])) {
    $record_id = $_GET['return'];
    $return_date = date('Y-m-d');

    // Mark book as returned
    $stmt = $pdo->prepare("
        UPDATE BorrowRecord 
        SET return_date = ? 
        WHERE record_id = ? AND return_date IS NULL
    ");
    $stmt->execute([$return_date, $record_id]);

    // --- Calculate fine for returned book ---
    $record = $pdo->prepare("SELECT due_date FROM BorrowRecord WHERE record_id=?");
    $record->execute([$record_id]);
    $due_date = $record->fetchColumn();

    $due = new DateTime($due_date);
    $return = new DateTime($return_date);
    $late_fee_per_day = 10;
    if ($return > $due) {
        $days_late = $due->diff($return)->days;
        $amount = $days_late * $late_fee_per_day;

        // Insert or update fine
        $check = $pdo->prepare("SELECT fine_id FROM Fine WHERE record_id=?");
        $check->execute([$record_id]);
        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            $insert = $pdo->prepare("INSERT INTO Fine (record_id, amount, status, fine_date) VALUES (?, ?, 'unpaid', ?)");
            $insert->execute([$record_id, $amount, $return_date]);
        } else {
            $update = $pdo->prepare("UPDATE Fine SET amount=? WHERE fine_id=?");
            $update->execute([$amount, $existing['fine_id']]);
        }
    }

    header("Location: borrow.php");
    exit;
}

// --- Fetch borrow records ---
$records = $pdo->query("
    SELECT br.*, m.full_name, b.title
    FROM BorrowRecord br
    JOIN Member m ON br.member_id = m.member_id
    JOIN Book b ON br.book_id = b.book_id
    ORDER BY br.record_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// --- Fine calculation ---
function calculateFine($due_date, $return_date = null) {
    $today = date('Y-m-d');
    $due = new DateTime($due_date);
    $return = $return_date ? new DateTime($return_date) : new DateTime($today);

    if ($return <= $due) return 0;

    $late_fee_per_day = 10;
    return $due->diff($return)->days * $late_fee_per_day;
}

include "layout.php";
?>

<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Issue New Book</h5>
            <form method="POST" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Borrowing Member</label>
                    <select name="member" class="form-select border-0 bg-light" required>
                        <option value="">Select member...</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['member_id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Book Selection</label>
                    <select name="book" class="form-select border-0 bg-light" required>
                        <option value="">Select book...</option>
                        <?php foreach ($books as $b): ?>
                            <option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Due Date</label>
                    <input type="date" name="due_date" class="form-control border-0 bg-light" required>
                </div>
                <div class="col-md-1">
                    <button name="borrow" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Transaction</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th class="text-end pe-4">Manage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): 
                    $fine = calculateFine($r['due_date'], $r['return_date'] ?? null);
                    $isOverdue = (!$r['return_date'] && date('Y-m-d') > $r['due_date']);
                ?>
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($r['title']) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($r['full_name']) ?></div>
                    </td>
                    <td>
                        <div class="small"><span class="text-muted">Out:</span> <?= $r['borrow_date'] ?></div>
                        <div class="small"><span class="text-muted">Due:</span> <?= $r['due_date'] ?></div>
                    </td>
                    <td>
                        <?php if ($r['return_date']): ?>
                            <span class="badge rounded-pill bg-success-subtle text-success px-3">Returned</span>
                        <?php elseif ($isOverdue): ?>
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Overdue</span>
                        <?php else: ?>
                            <span class="badge rounded-pill bg-primary-subtle text-primary px-3">Active</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold text-danger">
                        <?= $fine > 0 ? '₱' . number_format($fine, 2) : '-' ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="btn-group shadow-sm">
                            <?php if (!$r['return_date']): ?>
                                <a href="?return=<?= $r['record_id'] ?>" class="btn btn-sm btn-white border">Return</a>
                            <?php endif; ?>
                            <a href="borrow_edit.php?id=<?= $r['record_id'] ?>" class="btn btn-sm btn-white border"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>