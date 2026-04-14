<?php require_once "db_connection.php"; include "layout.php"; ?>

<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Library Overview</h2>
        <p class="text-muted mb-0">System status as of <?= date('F d, Y') ?></p>
    </div>
</div>

<div class="row g-4">
    <?php
    $stats = [
        ['Books', "SELECT COUNT(*) FROM Book", 'bi-book', 'bg-white'],
        ['Members', "SELECT COUNT(*) FROM Member", 'bi-people', 'bg-white'],
        ['On Loan', "SELECT COUNT(*) FROM BorrowRecord WHERE return_date IS NULL", 'bi-journal-check', 'bg-white'],
        ['Unpaid Fines', "SELECT COUNT(*) FROM Fine WHERE status='unpaid'", 'bi-exclamation-triangle', 'bg-white']
    ];

    foreach ($stats as $s): 
        $count = $pdo->query($s[1])->fetchColumn();
    ?>
    <div class="col-md-3">
        <div class="card p-3 border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="rounded-circle p-3 me-3" style="background: rgba(26, 42, 58, 0.05); color: var(--lib-navy);">
                    <i class="<?= $s[2] ?> fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0"><?= $s[0] ?></h6>
                    <h3 class="fw-bold mb-0"><?= $count ?></h3>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include "layout_footer.php"; ?>