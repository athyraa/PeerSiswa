<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : "PeerSiswa - My Page"; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-primary" href="dashboard.php">
            <i class="bi bi-mortarboard-fill"></i> PeerSiswa
        </a>

        <ul class="navbar-nav ms-auto align-items-center">
            <?php if (isset($_SESSION['student'])): ?>
                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-primary" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['student']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="myClass.php"><i class="bi bi-collection-play me-2"></i> My Classes</a></li>
                        <li><a class="dropdown-item" href="myNotes.php"><i class="bi bi-journal-text me-2"></i> My Notes</a></li>
                        <li><a class="dropdown-item" href="myQuestion.php"><i class="bi bi-question-circle me-2"></i> My AskPeer</a></li>
                    </ul>
                </li>

                <!-- Logout Button -->
                <li class="nav-item ms-2">
                    <a class="nav-link btn btn-outline-primary px-4 fw-bold" href="logout.php">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-primary px-4 fw-bold" href="login.html">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Page Layout -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 sidebar d-none d-md-block bg-light border-end">
            <div class="position-sticky pt-4">
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'myClass.php' ? ' active' : ''; ?>" href="myClass.php">
                            <i class="bi bi-mortarboard-fill"></i> My Classes
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'myNotes.php' ? ' active' : ''; ?>" href="myNotes.php">
                            <i class="bi bi-journal-text me-2"></i> My Notes
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'myQuestion.php' ? ' active' : ''; ?>" href="myQuestion.php">
                            <i class="bi bi-question-circle me-2"></i> My AskPeer
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="col-md-10 ms-sm-auto main-content">
            <div class="container py-4">
