<?php
session_start();
require 'db.php';
include 'teacherHeader.php';
$pageTitle = "Teacher Dashboard";

// --- Check login ---
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// --- Total Students (student dalam class yang diajar oleh teacher ni) ---
$total_students_query = "
    SELECT COUNT(DISTINCT e.student_id) AS total
    FROM enrollement e
    JOIN class c ON e.class_id = c.class_id
    JOIN teacher t ON c.subject_name = t.subject_name
    WHERE t.teacher_id = ?
";
$stmt = $conn->prepare($total_students_query);
if (!$stmt) die("SQL Error: " . $conn->error);

$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$total_students_result = $stmt->get_result()->fetch_assoc();
$total_students = $total_students_result['total'] ?? 0;

// --- Total Teachers (keseluruhan dalam sistem) ---
$total_teachers_query = "SELECT COUNT(*) AS total FROM teacher";
$total_teachers_result = $conn->query($total_teachers_query);
$total_teachers = $total_teachers_result->fetch_assoc()['total'] ?? 0;

// --- Enrolled Subjects (subjek yang diajar oleh teacher tu) ---
$subject_query = "SELECT COUNT(DISTINCT subject_name) AS total FROM teacher WHERE teacher_id = ?";
$stmt = $conn->prepare($subject_query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$subject_result = $stmt->get_result()->fetch_assoc();
$total_subjects = $subject_result['total'] ?? 0;

// --- Student Activity (Class Created, Notes Uploaded, Forum Posts) ---
$class_created = $conn->query("SELECT COUNT(*) AS total_class FROM class")->fetch_assoc()['total_class'] ?? 0;
$notes_uploaded = $conn->query("SELECT COUNT(*) AS total_notes FROM notes")->fetch_assoc()['total_notes'] ?? 0;
$forum_posts = $conn->query("SELECT COUNT(*) AS total_forum FROM question")->fetch_assoc()['total_forum'] ?? 0;

$student_activity = [
    'Class Created' => $class_created,
    'Notes Uploaded' => $notes_uploaded,
    'Forum Posts' => $forum_posts
];


// --- Class Participation (Weekly Attendance) ---
// Ambil bilangan kehadiran pelajar yang status = 'Present' by week
$attendance_query = "
    SELECT WEEK(attendance_date) AS week_number, COUNT(*) AS total_present
    FROM attendance
    WHERE status = 'Present'
    GROUP BY WEEK(attendance_date)
    ORDER BY WEEK(attendance_date)
";
$attendance_result = $conn->query($attendance_query);

$weeks = ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'];
$totals = [0, 0, 0, 0, 0];

// Update total attendance 
if ($attendance_result && $attendance_result->num_rows > 0) {
    while ($row = $attendance_result->fetch_assoc()) {
        $weekIndex = ($row['week_number'] % 5) - 1; // pastikan range 1-5
        if ($weekIndex >= 0 && $weekIndex < 5) {
            $totals[$weekIndex] = (int)$row['total_present'];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background-color: #f9fafc;
        font-family: 'Poppins', sans-serif;
    }
    .dashboard-title {
        font-weight: 700;
        color: #2d2f31;
        margin-bottom: 20px;
    }
    .card-box {
        border-radius: 20px;
        padding: 20px;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform 0.2s ease;
    }
    .card-box:hover { transform: translateY(-5px); }
    .card-box i {
        font-size: 45px;
        opacity: 0.2;
    }
    .card-1 { background-color: #ffe5ec; }
    .card-2 { background-color: #e2f2ff; }
    .card-3 { background-color: #e7ffe8; }
    .card-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .card-number {
        font-size: 26px;
        font-weight: 700;
    }
    .chart-section {
        margin-top: 40px;
    }
    .chart-box {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    .chart-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: #2d2f31;
    }
</style>
</head>
<body>

<div class="container py-4">
    <h1 class="dashboard-title">Teacher Dashboard</h1>

    <!-- Top cards -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-box card-1 shadow-sm">
                <div>
                    <div class="card-title">Total Students</div>
                    <div class="card-number"><?= $total_students ?></div>
                </div>
                <i class="bi bi-people-fill"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box card-2 shadow-sm">
                <div>
                    <div class="card-title">Total Teachers</div>
                    <div class="card-number"><?= $total_teachers ?></div>
                </div>
                <i class="bi bi-person-badge-fill"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box card-3 shadow-sm text-center">
                <div>
                    <div class="card-title">Enrolled Subjects</div>
                    <div class="card-number"><?= $total_subjects ?></div>
                </div>
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row chart-section g-4">
        <div class="col-md-6">
            <div class="chart-box">
                <h5 class="chart-title">Student Activity</h5>
                <canvas id="studentActivityChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="chart-box">
                <h5 class="chart-title">Class Participation (Weekly Attendance)</h5>
                <canvas id="classParticipationChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const studentActivityCtx = document.getElementById('studentActivityChart').getContext('2d');
new Chart(studentActivityCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($student_activity)) ?>,
        datasets: [{
            label: 'Activity Count',
            data: <?= json_encode(array_values($student_activity)) ?>,
            backgroundColor: ['#f78da7', '#6ec1e4', '#7bdcb5'],
            borderRadius: 10
        }]
    },
    options: { 
        responsive: true, 
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

const classParticipationCtx = document.getElementById('classParticipationChart').getContext('2d');
new Chart(classParticipationCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($weeks) ?>,
        datasets: [{
            label: 'Students Present',
            data: <?= json_encode($totals) ?>,
            borderColor: '#6a67ce',
            backgroundColor: 'rgba(106,103,206,0.2)',
            tension: 0.4,
            fill: true,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>
