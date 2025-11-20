<?php
session_start();
include 'notification.php';
require 'db.php';

$pageTitle = "PeerSiswa - Dashboard";
include 'header.php';

// ✅ Check login status (bukan redirect keras)
$isLoggedIn = isset($_SESSION['student_id']);

// Pagination setup
$limit = 4;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter setup
$filter = $_GET['filter'] ?? 'upcoming';

// Base query
$sql = "SELECT * FROM class";

// Apply filter
if ($filter === 'upcoming') {
    $sql .= " WHERE class_date >= CURDATE() ORDER BY class_date, class_time ASC";
} elseif ($filter === 'last_week') {
    $sql .= " WHERE class_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE() ORDER BY class_date DESC";
} elseif ($filter === 'past') {
    $sql .= " WHERE class_date < CURDATE() ORDER BY class_date DESC";
} else {
    $sql .= " ORDER BY class_date, class_time ASC";
}

// Pagination count
$total_query = str_replace("SELECT *", "SELECT COUNT(*) AS total", $sql);
$total_result = $conn->query($total_query);
$total_row = $total_result->fetch_assoc();
$total_classes = $total_row['total'];
$total_pages = ceil($total_classes / $limit);

// Add limit
$sql .= " LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$classes = [];
date_default_timezone_set('Asia/Kuala_Lumpur');
$now = date('Y-m-d H:i:s');

while ($row = $result->fetch_assoc()) {
    $row_start = $row['class_date'].' '.$row['class_time'];
    $row['status'] = ($now >= $row_start) ? 'ongoing' : 'upcoming';
    $classes[] = $row;
}

// Helper functions
function format_time($time) { return date('H:i', strtotime($time)); }
function format_date($date) { return date('d M Y', strtotime($date)); }
?>

<div class="container py-4">
    <h1 class="mb-4 fw-bold text-primary">Dashboard</h1>

    <!-- ✅ Logout success message -->
    <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
        <div class="alert alert-success text-center">
            You have successfully logged out.
        </div>
    <?php endif; ?>

    <!-- Filter -->
    <form method="get" class="mb-4">
        <div class="d-flex justify-content-end">
            <select name="filter" class="form-select w-auto" onchange="this.form.submit()">
                <option value="upcoming" <?= $filter==='upcoming'?'selected':'' ?>>Upcoming Classes</option>
                <option value="last_week" <?= $filter==='last_week'?'selected':'' ?>>Last Week</option>
                <option value="past" <?= $filter==='past'?'selected':'' ?>>Past Classes</option>
                <option value="all" <?= $filter==='all'?'selected':'' ?>>All</option>
            </select>
        </div>
    </form>

    <div class="d-flex justify-content-end mb-4">
        <?php if($isLoggedIn): ?>
            <a class="btn btn-primary px-4 fw-bold" href="createClass.php">Create Class</a>
        <?php else: ?>
            <button class="btn btn-primary px-4 fw-bold" id="createBtn">Create Class</button>
        <?php endif; ?>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success text-center position-fixed top-0 start-50 translate-middle-x mt-3" 
             style="z-index: 1050; width: fit-content; padding: 10px 20px; border-radius: 8px;">
            <?= htmlspecialchars($_SESSION['msg']); ?>
        </div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <div class="row mb-5">
        <?php if (!empty($classes)): ?>
            <?php foreach($classes as $class): ?>
                <?php
                // ✅ Check if student already joined (only if logged in)
                $joined = false;
                if ($isLoggedIn) {
                    $check = $conn->prepare("SELECT * FROM enrollement WHERE student_id = ? AND class_id = ?");
                    $check->bind_param("ii", $_SESSION['student_id'], $class['class_id']);
                    $check->execute();
                    $joined = $check->get_result()->num_rows > 0;
                    $check->close();
                }

                // Determine if past
                $isPast = ($class['class_date'] < date('Y-m-d'));
                ?>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header <?= $isPast ? 'bg-secondary' : ($class['status']=='ongoing' ? 'bg-success' : 'bg-info') ?> text-white">
                            <h5 class="mb-0"><?= htmlspecialchars($class['class_name']) ?></h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Subject:</strong> <?= htmlspecialchars($class['subject_name']) ?></p>
                            <p><strong>Tutor:</strong> <?= htmlspecialchars($class['tutor']) ?></p>
                            <p><strong>Date:</strong> <?= format_date($class['class_date']) ?></p>
                            <p><strong>Time:</strong> <?= format_time($class['class_time']) ?></p>

                            <?php if ($isPast): ?>
                                <button class="btn btn-secondary" disabled>Ended</button>
                            <?php elseif ($joined): ?>
                                <button class="btn btn-outline-success" disabled>Joined</button>
                            <?php elseif ($class['status'] == 'ongoing'): ?>
                                <?php if($isLoggedIn): ?>
                                    <form action="joinClass.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
                                        <input type="hidden" name="gmeet_link" value="<?= htmlspecialchars($class['gmeet_link']) ?>">
                                        <button type="submit" class="btn btn-success">Join</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-warning" id="loginToJoin">Login to Join</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>Not Started</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">No classes found for this filter.</div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?filter=<?= $filter ?>&page=<?= $page-1 ?>">Previous</a>
                </li>
            <?php endif; ?>

            <?php for($i=1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i==$page) ? 'active' : '' ?>">
                    <a class="page-link" href="?filter=<?= $filter ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?filter=<?= $filter ?>&page=<?= $page+1 ?>">Next</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById("createBtn")?.addEventListener("click", function() {
    Swal.fire({
        icon: "warning",
        title: "Please login first",
        text: "You need to login before creating a class.",
        confirmButtonText: "Login Now"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "login.html";
        }
    });
});

document.getElementById("loginToJoin")?.addEventListener("click", function() {
    Swal.fire({
        icon: "info",
        title: "Login Required",
        text: "You need to login before joining a class.",
        confirmButtonText: "Login Now"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "login.html";
        }
    });
});
</script>

<?php include 'footer.php'; ?>
