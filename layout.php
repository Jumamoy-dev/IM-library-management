<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LuxLib | Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --lib-navy: #1a2a3a; --lib-gold: #c5a059; --lib-bg: #f4f7f6; }
        body { font-family: 'Inter', sans-serif; background-color: var(--lib-bg); color: #334155; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: var(--lib-navy); color: white; transition: all 0.3s; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .content { margin-left: 260px; padding: 40px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-primary { background-color: var(--lib-navy); border: none; }
        .btn-gold { background-color: var(--lib-gold); color: white; border: none; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <div class="px-3 py-4 text-center">
        <h4 class="fw-bold mb-0"><i class="bi bi-book-half me-2 text-warning"></i>LuxLib</h4>
        <small class="opacity-50 text-uppercase tracking-wider" style="font-size: 0.65rem;">Administrator</small>
    </div>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
        <li><a href="books.php" class="nav-link"><i class="bi bi-collection-fill"></i>Books</a></li>
        <li><a href="members.php" class="nav-link"><i class="bi bi-people-fill"></i>Members</a></li>
        <li><a href="borrow.php" class="nav-link"><i class="bi bi-journal-arrow-up"></i>Borrowing</a></li>
        <li><a href="fines.php" class="nav-link"><i class="bi bi-cash-stack"></i>Fines</a></li>
    </ul>
</div>

<div class="content">