<?php
session_start();
$pageTitle = "Add Question";
include 'header.php';
require 'db.php';

// Kalau user tak login, redirect
if (!isset($_SESSION['student_id'])) {
    $_SESSION['msg'] = "Please login first to add a question.";
    header("Location: login.html");
    exit;
}

// Ambil student_id daripada session
$student_id = $_SESSION['student_id'] ?? null;

if (!$student_id) {
    die("Error: student_id not found in session.");
}

// Dapatkan student_name dari table student
$stmt = $conn->prepare("SELECT student_name FROM student WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $student_name = $row['student_name'];
} else {
    die("Error: Student name not found in database.");
}
$stmt->close();

$subject_result = $conn->query("SELECT DISTINCT subject_name FROM teacher");

// Bila user submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $subject_name = $conn->real_escape_string($_POST['subject_name']); 

    // ✅ Insert data termasuk uploaded_by (student_name)
    $stmt = $conn->prepare("INSERT INTO question (student_id, uploaded_by, title, description, subject_name) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $student_id, $student_name, $title, $description, $subject_name);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Your question has been posted!";
        header("Location: askpeer.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?> 

<div class="container py-4">
    <h1 class="mb-4 fw-bold text-primary">Create Question</h1>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['msg']); ?></div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter question title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Explain your question" ></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Subject Name</label>
                    <select name="subject_name" class="form-select" required>
                        <option value="" disabled selected>-- Select Subject --</option>
                        <?php while ($row = $subject_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['subject_name']) ?>">
                                <?= htmlspecialchars($row['subject_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="askpeer.php" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-bold">Post Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
