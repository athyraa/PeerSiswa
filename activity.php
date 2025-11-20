<?php
session_start();
require 'db.php';
$pageTitle = "Track Student Activity";
include 'teacherHeader.php'; // pastikan file header yang kau guna ni betul

// Confirm user ialah teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil semua student + aktiviti dia
$query = "
    SELECT 
        u.username AS student_name,
        u.email,
        c.subject_name,
        COALESCE(COUNT(DISTINCT n.notes_id), 0) AS notes_uploaded,
        COALESCE(COUNT(DISTINCT f.question_id), 0) AS forum_posts
    FROM enrollement e
    JOIN user u ON e.user_id = u.user_id
    JOIN class c ON e.class_id = c.class_id
    JOIN teacher t ON c.subject_name = t.subject_name
    LEFT JOIN notes n ON u.user_id = n.user_id
    LEFT JOIN question f ON u.user_id = f.user_id
    LEFT JOIN attendance a ON u.user_id = a.student_id
    WHERE t.user_id = ?
    GROUP BY u.user_id, u.username, u.email, c.subject_name
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("SQL Error (Track Activity): " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-graph-up me-2 text-primary"></i>Track Student Activity</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Notes Uploaded</th>
                        <th>Forum Posts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;
                    if ($result && $result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                        <td><span class="badge bg-info"><?php echo $row['notes_uploaded']; ?></span></td>
                        <td><span class="badge bg-success"><?php echo $row['forum_posts']; ?></span></td>
                    </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No student activity found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
