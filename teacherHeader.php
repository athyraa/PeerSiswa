<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : "PeerSiswa"; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-primary" href="teacherDashboard.php">
            <i class="bi bi-mortarboard-fill"></i> PeerSiswa
        </a>
        <ul class="navbar-nav ms-auto align-items-center">
            <?php if (isset($_SESSION['teacher'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-primary" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['teacher']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="myClass.php"><i class="bi bi-collection-play me-2"></i> My Classes</a></li>
                        <li><a class="dropdown-item" href="myNotes.php"><i class="bi bi-journal-text me-2"></i> My Notes</a></li>
                        <li><a class="dropdown-item" href="myAskpeer.php"><i class="bi bi-question-circle me-2"></i> My AskPeer</a></li>
                    </ul>
                </li>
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

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-2 sidebar d-none d-md-block bg-light border-end vh-100">
            <div class="position-sticky pt-4 d-flex flex-column justify-content-between h-100">
                <ul class="nav flex-column">

                    <!-- Home -->
                    <li class="nav-item mb-2">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'teacherDashboard.php' ? ' active' : ''; ?>" href="teacherDashboard.php">
                            <i class="bi bi-house-door-fill me-2"></i> Home
                        </a>
                    </li>

                    <!-- Activity -->
                    <li class="nav-item mb-2">
                        <a class="nav-link collapsed<?php echo in_array(basename($_SERVER['PHP_SELF']), ['trackActivity.php', 'trackAttendance.php']) ? ' active' : ''; ?>"
                           data-bs-toggle="collapse"
                           href="#activityMenu"
                           role="button"
                           aria-expanded="<?php echo in_array(basename($_SERVER['PHP_SELF']), ['trackActivity.php', 'trackAttendance.php']) ? 'true' : 'false'; ?>"
                           aria-controls="activityMenu">
                            <i class="bi bi-journal-text me-2"></i> Activity
                            <i class="bi bi-caret-down-fill float-end"></i>
                        </a>
                        <div class="collapse <?php echo in_array(basename($_SERVER['PHP_SELF']), ['trackActivity.php', 'trackAttendance.php']) ? 'show' : ''; ?>" id="activityMenu">
                            <ul class="btn-toggle-nav list-unstyled fw-normal small ps-4">
                                <li>
                                    <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'trackActivity.php' ? ' active' : ''; ?>" href="trackActivity.php">
                                        <i class="bi bi-graph-up me-2"></i> Track Activity
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'trackAttendance.php' ? ' active' : ''; ?>" href="trackAttendance.php">
                                        <i class="bi bi-calendar-check me-2"></i> Track Attendance
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- AskPeer -->
                    <li class="nav-item mb-2">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) == 'trackQuestion.php' ? ' active' : ''; ?>" href="trackQuestion.php">
                            <i class="bi bi-question-circle me-2"></i> AskPeer
                        </a>
                    </li>
                </ul>

                <!-- My Profile (bawah sidebar) -->
                <div class="border-top mt-3 pt-3 px-3 text-center">
                    <?php
                    require_once 'db.php';

                    if (isset($_SESSION['teacher_id'])) {
                        $teacher_id = $_SESSION['teacher_id'];
                        $query = $conn->prepare("SELECT email, profile_pic FROM teacher WHERE teacher_id = ?");
                        $query->bind_param("i", $teacher_id);
                        $query->execute();
                        $result = $query->get_result();
                        $user = $result->fetch_assoc();

                        // Tentukan gambar default
                        $profile_img = !empty($user['profile_pic']) ? 'uploads/' . htmlspecialchars($user['profile_pic']) : 'uploads/default.png';
                        $user_email = !empty($user['email']) ? htmlspecialchars($user['email']) : 'Unknown';
                    } else {
                        $profile_img = 'uploads/default.png';
                        $user_email = 'Unknown';
                    }
                    ?>

                    <a href="profile.php" class="d-flex align-items-center text-decoration-none text-dark">
                        <img src="<?php echo $profile_img; ?>" 
                            alt="Profile Picture" 
                            class="rounded-circle me-2" 
                            width="40" 
                            height="40" 
                            style="object-fit: cover; border: 2px solid #0d6efd;">
                        <div class="text-start">
                            <div class="fw-semibold text-primary">My Profile</div>
                            <small class="text-muted"><?php echo $user_email; ?></small>
                        </div>
                    </a>
                </div>

        </nav>

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto main-content">
            <div class="container py-4">
