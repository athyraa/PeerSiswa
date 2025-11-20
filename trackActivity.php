<?php
session_start();
include 'db.php';


if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// --- Dapatkan semua kelas yang diajar oleh teacher ---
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

// --- Query  (activity) ---
$query = "
    SELECT 
        a.activity_id,
        s.username AS student_name,
        c.class_name,
        a.action_type,
        a.description,
        a.activity_time
    FROM activity a
    JOIN student s ON a.student_id = s.student_id
    JOIN class c ON a.class_id = c.class_id
    JOIN teacher t ON c.subject_name = t.subject_name
    WHERE t.teacher_id = ?
";

$params = [$teacher_id];
$types  = "i";

if (!empty($class_filter)) {
    $query .= " AND a.class_id = ?";
    $params[] = $class_filter;
    $types .= "i";
}
if (!empty($date_filter)) {
    $query .= " AND DATE(a.activity_time) = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$query .= " ORDER BY a.activity_time DESC";

$stmt2 = $conn->prepare($query);

// --- Check kalau SQL error ---
if (!$stmt2) {
    die("<b>SQL Error (Activity Query):</b> " . $conn->error . "<br><b>Query:</b> " . htmlspecialchars($query));
}

// --- Dynamic bind param ---
$stmt2->bind_param($types, ...$params);
$stmt2->execute();
$activities = $stmt2->get_result();

$pageTitle = "Track Activity";
include 'teacherHeader.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary"><i class="bi bi-graph-up"></i> Track Student Activity</h3>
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
            <a href="trackActivity.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
        </div>
    </form>

    <!-- Activity Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if ($activities->num_rows > 0): ?>
                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Activity</th>
                                <th>Description</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = $activities->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['student_name']); ?></td>
                                    <td><?= htmlspecialchars($row['class_name'] ?? '—'); ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['action_type']); ?></span></td>
                                    <td><?= htmlspecialchars($row['description']); ?></td>
                                    <td><?= date("d M Y, h:i A", strtotime($row['activity_time'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">No activity records found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
