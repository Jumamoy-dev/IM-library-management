<?php
// --- Enable errors for debugging ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "db_connection.php";
include "layout.php";

$today = date('Y-m-d');
$late_fee_per_day = 10;

// --- Step 1: Calculate overdue fines ---
$overdueStmt = $pdo->prepare("
    SELECT br.record_id, br.due_date, br.return_date
    FROM BorrowRecord br
    WHERE (br.return_date > br.due_date)
       OR (br.return_date IS NULL AND br.due_date < ?)
");

$overdueStmt->execute([$today]);

foreach ($overdueStmt as $record) {
    $due = new DateTime($record['due_date']);
    $return = $record['return_date'] ? new DateTime($record['return_date']) : new DateTime($today);

    if ($return > $due) {
        $days_late = $due->diff($return)->days;
        $amount = $days_late * $late_fee_per_day;

        // --- Check if fine already exists ---
        $check = $pdo->prepare("SELECT fine_id, amount FROM Fine WHERE record_id = ?");
        $check->execute([$record['record_id']]);
        $existing = $check->fetch();

        if (!$existing) {
            // --- Insert new fine ---
            $insert = $pdo->prepare("
                INSERT INTO Fine (record_id, amount, status, fine_date)
                VALUES (?, ?, 'unpaid', ?)
            ");
            $insert->execute([$record['record_id'], $amount, $today]);
        } else {
            // --- Update fine if amount changed ---
            if ($existing['amount'] != $amount) {
                $update = $pdo->prepare("UPDATE Fine SET amount = ? WHERE fine_id = ?");
                $update->execute([$amount, $existing['fine_id']]);
            }
        }
    }
}

// --- Step 2: Handle paying fines ---
if (isset($_POST['pay_fine'], $_POST['fine_id'])) {
    $stmt = $pdo->prepare("UPDATE Fine SET status='paid' WHERE fine_id=?");
    $stmt->execute([$_POST['fine_id']]);
}

// --- Step 3: Fetch all fines ---
$fines = $pdo->query("
    SELECT f.fine_id, f.amount, f.fine_date, f.status,
           br.record_id, m.full_name, b.title
    FROM Fine f
    JOIN BorrowRecord br ON f.record_id = br.record_id
    JOIN Member m ON br.member_id = m.member_id
    JOIN Book b ON br.book_id = b.book_id
    ORDER BY f.fine_date DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark mb-0">Financial Records</h2>
    <span class="badge bg-white text-dark border shadow-sm px-3 py-2">
        Rate: ₱<?= number_format($late_fee_per_day, 2) ?> / day
    </span>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Member / Book</th>
                    <th>Fine Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($fines) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No fines found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($fines as $f): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($f['full_name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($f['title']) ?></div>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($f['fine_date']) ?></td>
                            <td class="fw-bold">₱<?= number_format($f['amount'], 2) ?></td>
                            <td>
                                <?php if ($f['status'] === 'paid'): ?>
                                    <span class="badge bg-success-subtle text-success border px-3">Paid</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border px-3">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($f['status'] === 'unpaid'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="fine_id" value="<?= $f['fine_id'] ?>">
                                        <button type="submit" name="pay_fine"
                                            class="btn btn-sm rounded-pill px-3 shadow-sm"
                                            style="background: var(--lib-navy); color: white;">
                                            Settle Fine
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <i class="bi bi-check2-circle text-success fs-5"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "layout_footer.php"; ?>