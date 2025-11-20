<?php
session_start();
require 'db.php';

// --- Pastikan teacher login ---
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// --- Dapatkan subject_name cikgu ni ---
$get_subject = $conn->prepare("SELECT subject_name FROM teacher WHERE teacher_id = ?");
$get_subject->bind_param("i", $teacher_id);
$get_subject->execute();
$subject_result = $get_subject->get_result();
$subject_row = $subject_result->fetch_assoc();

if (!$subject_row) {
    echo "<p>No subject found for this teacher.</p>";
    exit();
}

$subject_name = $subject_row['subject_name'];

// --- Dapatkan semua soalan untuk subject ni ---
$query = "
    SELECT q.question_id, q.title, q.description, q.created_at, s.student_name
    FROM question q
    JOIN student s ON q.student_id = s.student_id
    WHERE q.subject_name = ?
    ORDER BY q.created_at DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $subject_name);
$stmt->execute();
$ask_result = $stmt->get_result();

include 'teacherHeader.php';
?>

<div class="container mt-4">
    <h3 class="fw-bold text-primary"><i class="bi bi-chat-dots"></i> AskPeer - Student Questions for <?= htmlspecialchars($subject_name) ?></h3>

    <?php if ($ask_result->num_rows > 0): ?>
        <?php while ($ask = $ask_result->fetch_assoc()): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="text-dark"><?= htmlspecialchars($ask['title']) ?></h5>
                    <p><?= htmlspecialchars($ask['description']) ?></p>
                    <small class="text-muted">
                        Posted by: <?= htmlspecialchars($ask['student_name']) ?> |
                        <?= htmlspecialchars($ask['created_at']) ?>
                    </small>
                    <hr>

                    <?php
                    // --- Dapatkan semua jawapan untuk soalan ni ---
                    $ans_query = "
                        SELECT a.answer, a.created_at, s.student_name
                        FROM answer a
                        JOIN student s ON a.student_id = s.student_id
                        WHERE a.question_id = ?
                        ORDER BY a.created_at ASC
                    ";
                    $ans_stmt = $conn->prepare($ans_query);
                    if ($ans_stmt) {
                        $ans_stmt->bind_param("i", $ask['question_id']);
                        $ans_stmt->execute();
                        $ans_result = $ans_stmt->get_result();
                    } else {
                        echo "<p class='text-danger'>Error preparing answer query: " . $conn->error . "</p>";
                        $ans_result = false;
                    }
                    ?>

                    <?php if ($ans_result && $ans_result->num_rows > 0): ?>
                        <div class="mt-2">
                            <h6 class="fw-bold text-secondary">Student Answers:</h6>
                            <?php while ($ans = $ans_result->fetch_assoc()): ?>
                                <div class="border rounded p-2 mb-2">
                                    <p class="mb-1"><?= htmlspecialchars($ans['answer']) ?></p>
                                    <small class="text-muted">
                                        — <?= htmlspecialchars($ans['student_name']) ?>,
                                        <?= htmlspecialchars($ans['created_at']) ?>
                                    </small>
                                </div>
                            <?php endwhile; ?>
                             <!-- Tambah butang VIEW -->
                            <a href="teacherAnswer.php?id=<?= $ask['question_id']; ?>" class="btn btn-primary btn-sm">
                                View
                            </a>

                        </div>
                    <?php else: ?>
                        <p class="text-muted fst-italic">No answers yet for this question.</p>
                        <a href="teacherAnswer.php?id=<?= $ask['question_id']; ?>" class="btn btn-primary btn-sm">
    View
</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center text-muted">No questions posted yet for <?= htmlspecialchars($subject_name) ?>.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
