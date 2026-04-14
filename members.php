<?php
require_once "db_connection.php";
include "layout.php";

// =====================
// DELETE MEMBER
// =====================
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM Member WHERE member_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: members.php");
    exit;
}

// =====================
// GET MEMBER FOR EDIT
// =====================
$editMember = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Member WHERE member_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editMember = $stmt->fetch(PDO::FETCH_ASSOC);
}

// =====================
// ADD MEMBER
// =====================
if (isset($_POST['add_member'])) {
    $stmt = $pdo->prepare("
        INSERT INTO Member (full_name, email, phone, address, date_joined)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        date('Y-m-d')
    ]);

    header("Location: members.php");
    exit;
}

// =====================
// UPDATE MEMBER
// =====================
if (isset($_POST['update_member'])) {
    $stmt = $pdo->prepare("
        UPDATE Member 
        SET full_name = ?, email = ?, phone = ?, address = ?
        WHERE member_id = ?
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['member_id']
    ]);

    header("Location: members.php");
    exit;
}

// =====================
// FETCH ALL MEMBERS
// =====================
$members = $pdo->query("SELECT * FROM Member")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Members</h1>

<!-- ===================== -->
<!-- ADD / EDIT FORM -->
<!-- ===================== -->
<form method="POST" class="mb-4">
    <div class="row">

        <input type="hidden" name="member_id" value="<?= $editMember['member_id'] ?? '' ?>">

        <div class="col">
            <input type="text" name="name" class="form-control"
                   placeholder="Name"
                   value="<?= htmlspecialchars($editMember['full_name'] ?? '') ?>" required>
        </div>

        <div class="col">
            <input type="email" name="email" class="form-control"
                   placeholder="Email"
                   value="<?= htmlspecialchars($editMember['email'] ?? '') ?>">
        </div>

        <div class="col">
            <input type="text" name="phone" class="form-control"
                   placeholder="Phone"
                   value="<?= htmlspecialchars($editMember['phone'] ?? '') ?>">
        </div>

        <div class="col">
            <input type="text" name="address" class="form-control"
                   placeholder="Address"
                   value="<?= htmlspecialchars($editMember['address'] ?? '') ?>">
        </div>

        <div class="col">
            <?php if ($editMember): ?>
                <button type="submit" name="update_member" class="btn btn-primary">
                    Update
                </button>
                <a href="members.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_member" class="btn btn-success">
                    Add
                </button>
            <?php endif; ?>
        </div>

    </div>
</form>

<!-- ===================== -->
<!-- MEMBERS TABLE -->
<!-- ===================== -->
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Joined</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($members as $m): ?>
    <tr>
        <td><?= $m['member_id'] ?></td>
        <td><?= htmlspecialchars($m['full_name']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['phone']) ?></td>
        <td><?= htmlspecialchars($m['address']) ?></td>
        <td><?= $m['date_joined'] ?></td>
        <td>
            <a href="?edit=<?= $m['member_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="?delete=<?= $m['member_id'] ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Delete this member?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include "layout_footer.php"; ?>