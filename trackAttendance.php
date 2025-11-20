<?php
session_start();
include 'db.php';

// --- teacher login ---
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
}

// Simpan ID cikgu
$teacher_id = $_SESSION['teacher_id'];


// --- Ambil semua class yang diajar cikgu tu ---
$class_query = "
    SELECT DISTINCT c.class_id, c.class_name
    FROM class c
    JOIN teacher t ON c.subject_name = t.subject_name
    WHERE t.teacher_id = ?
";
$stmt = $conn->prepare($class_query);
if (!$stmt) {
    die("SQL Error (Class Query): " . $conn->error);
}
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$class_result = $stmt->get_result();

// --- Filter ikut class / date ---
$class_filter = $_GET['class_id'] ?? '';
$date_filter  = $_GET['date'] ?? '';

// --- Query  (attendance) ---
$query = "
    SELECT 
        att.attendance_id,
        s.username AS student_name,
        c.class_name,
        c.tutor,
        att.status,
        att.attendance_date
    FROM attendance att
    JOIN student s ON att.student_id = s.student_id
    JOIN class c ON att.class_id = c.class_id
    JOIN teacher t ON c.subject_name = t.subject_name
    WHERE t.teacher_id = ?
";

$params = [$teacher_id];
$types  = "i";

// --- filter search by class ---
if (!empty($class_filter)) {
    $query .= " AND c.class_id = ?";
    $params[] = $class_filter;
    $types .= "i";
}
if (!empty($date_filter)) {
    $query .= " AND DATE(att.attendance_date) = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$query .= " ORDER BY att.attendance_date DESC, s.username ASC";

$stmt2 = $conn->prepare($query);
if (!$stmt2) {
    die("<b>SQL Error (Attendance Query):</b> " . $conn->error . "<br><b>Query:</b> " . htmlspecialchars($query));
}

$stmt2->bind_param($types, ...$params);
$stmt2->execute();
$attendance_result = $stmt2->get_result();

$pageTitle = "Track Attendance";

include 'teacherHeader.php';
?>


<style>
@media print {

    body * {
        visibility: hidden;
    }

    
    .card, .card * {
        visibility: visible;
    }

    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    /* Hilangkan butang, navbar, footer, form, dan lain-lain */
    nav, form, .btn, footer, .navbar, .sidebar {
        display: none !important;
    }

    /* Gaya table bila print */
    table {
        border: 1px solid #000;
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
    }
    .table-responsive {
        max-height: none !important;
        overflow: visible !important;
    }

    th, td {
        border: 1px solid #000;
        padding: 6px;
    }

    h3 {
        color: black !important;
        text-align: center;
        margin-bottom: 10px;
    }

}
    .table-responsive::-webkit-scrollbar {
    width: 8px;
    }

.table-responsive::-webkit-scrollbar-thumb {
    background-color: #adb5bd;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background-color: #6c757d;
}



</style>




<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary"><i class="bi bi-clipboard-check"></i> Track Student Attendance</h3>
    </div>

    <!-- Filter Section -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Select Class:</label>
            <select name="class_id" class="form-select">
                <option value="">All Classes</option>
                <?php while ($row = $class_result->fetch_assoc()): ?>
                    <option value="<?= $row['class_id']; ?>" <?= $class_filter == $row['class_id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($row['class_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Date:</label>
            <input type="date" name="date" value="<?= htmlspecialchars($date_filter); ?>" class="form-control">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Filter</button>
            <a href="trackAttendance.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
        </div>

        <div class="col-md-2 d-flex align-items-end">
    <button type="button" class="btn btn-success w-100" onclick="window.print()">
        <i class="bi bi-printer"></i> Print
    </button>
</div>

    </form>

    <!-- Attendance Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if ($attendance_result->num_rows > 0): ?>
                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
    <table class="table table-bordered align-middle mb-0">

                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Tutor</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = $attendance_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['student_name']); ?></td>
                                    <td><?= htmlspecialchars($row['class_name']); ?></td>
                                    <td><?= htmlspecialchars($row['tutor']); ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['status'] == 'Present' ? 'success' : 'danger'; ?>">
                                            <?= htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?= date("d M Y", strtotime($row['attendance_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">No attendance records found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
