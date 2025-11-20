<?php
session_start();
require 'db.php';

// --- Pastikan teacher login ---
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
}

$teacher_id = (int)$_SESSION['teacher_id'];

// --- Dapatkan subject cikgu ---
$get_subject = $conn->prepare("SELECT subject_name FROM teacher WHERE teacher_id = ?");
$get_subject->bind_param("i", $teacher_id);
$get_subject->execute();
$subject_result = $get_subject->get_result();
$subject_row = $subject_result->fetch_assoc();
$get_subject->close();

if (!$subject_row) {
    $_SESSION['msg'] = "No subject found for this teacher.";
    header("Location: trackQuestion.php");
    exit();
}
$teacher_subject = $subject_row['subject_name'];

// --- Dapatkan ID soalan dari query string ---
$question_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($question_id <= 0) {
    echo "Invalid question id.";
    exit();
}

// ---------- Handle REPORT (delete) ----------
if (isset($_GET['report']) && isset($_GET['type']) && isset($_GET['target_id'])) {
    $type = $_GET['type'];
    $target_id = (int)$_GET['target_id'];

    $conn->begin_transaction();
    try {
        if ($type === 'question') {
            $chk = $conn->prepare("SELECT subject_name FROM question WHERE question_id = ?");
            $chk->bind_param("i", $target_id);
            $chk->execute();
            $r = $chk->get_result()->fetch_assoc();
            $chk->close();

            if (!$r || $r['subject_name'] !== $teacher_subject) {
                throw new Exception("You are not authorized to remove this question.");
            }

            $conn->query("DELETE FROM answer WHERE question_id = $target_id");
            $conn->query("DELETE FROM question WHERE question_id = $target_id");

        } elseif ($type === 'answer') {
            $chk = $conn->prepare("
                SELECT q.subject_name 
                FROM answer a
                JOIN question q ON a.question_id = q.question_id
                WHERE a.answer_id = ?
            ");
            $chk->bind_param("i", $target_id);
            $chk->execute();
            $rr = $chk->get_result()->fetch_assoc();
            $chk->close();

            if (!$rr || $rr['subject_name'] !== $teacher_subject) {
                throw new Exception("You are not authorized to remove this answer.");
            }

            $conn->query("DELETE FROM answer WHERE answer_id = $target_id");
        } else {
            throw new Exception("Invalid report type.");
        }

        $conn->commit();
        $_SESSION['success_message'] = "✅ Report processed — content removed.";
        header("Location: trackQuestion.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['msg'] = "Error: " . $e->getMessage();
        header("Location: trackQuestion.php");
        exit();
    }
}

// ---------- Handle APPROVE ----------
if (isset($_GET['approve']) && isset($_GET['answer_id'])) {
    $approve_id = (int)$_GET['answer_id'];

    // Pastikan teacher subject match
    $chk = $conn->prepare("
        SELECT q.subject_name 
        FROM answer a
        JOIN question q ON a.question_id = q.question_id
        WHERE a.answer_id = ?
    ");
    $chk->bind_param("i", $approve_id);
    $chk->execute();
    $r = $chk->get_result()->fetch_assoc();
    $chk->close();

    if (!$r || $r['subject_name'] !== $teacher_subject) {
        $_SESSION['msg'] = "You are not authorized to approve this answer.";
        header("Location: teacherAnswer.php?id=$question_id");
        exit();
    }

    $conn->query("UPDATE answer SET approved=1 WHERE answer_id=$approve_id");
    $_SESSION['success_message'] = "✅ Answer approved successfully.";
    header("Location: teacherAnswer.php?id=$question_id");
    exit();
}

// ---------- Ambil data soalan ----------
$q_stmt = $conn->prepare("
    SELECT q.*, s.username AS student_name 
    FROM question q 
    JOIN student s ON q.student_id = s.student_id 
    WHERE q.question_id = ?
");
$q_stmt->bind_param("i", $question_id);
$q_stmt->execute();
$question = $q_stmt->get_result()->fetch_assoc();
$q_stmt->close();

if (!$question) {
    echo "Question not found.";
    exit();
}
if ($question['subject_name'] !== $teacher_subject) {
    echo "You are not authorized to view this question.";
    exit();
}

// ---------- Ambil jawapan ----------
$a_stmt = $conn->prepare("
    SELECT a.answer_id, a.answer AS answer_text, a.created_at, a.approved, s.username AS student_name
    FROM answer a
    JOIN student s ON a.student_id = s.student_id
    WHERE a.question_id = ?
    ORDER BY a.created_at ASC
");
$a_stmt->bind_param("i", $question_id);
$a_stmt->execute();
$answers = $a_stmt->get_result();
$a_stmt->close();

include 'teacherHeader.php';
?>

<div class="container mt-4">
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <h3 class="fw-bold text-primary"><i class="bi bi-chat-square-text"></i> Manage Question</h3>

    <!-- Soalan -->
    <div class="card mb-3 position-relative">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <h5 class="card-title mb-1"><?= htmlspecialchars($question['title']); ?></h5>
                    <p class="card-text mb-2"><?= nl2br(htmlspecialchars($question['description'])); ?></p>
                    <p class="text-muted small mb-0">
                        Posted by <?= htmlspecialchars($question['student_name']); ?> • <?= htmlspecialchars($question['created_at']); ?>
                    </p>
                </div>

                <!-- Dropdown tiga titik -->
                <div class="dropdown">
                    <button class="btn btn-light btn-sm border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item text-danger"
                               href="teacherAnswer.php?id=<?= $question_id; ?>&report=1&type=question&target_id=<?= $question['question_id']; ?>"
                               onclick="return confirm('Report & remove this question? This will also remove its answers.');">
                                <i class="bi bi-flag-fill text-danger me-2"></i>Report Question
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Jawapan -->
    <h5 class="fw-semibold mb-3">Student Answers</h5>

    <?php if ($answers->num_rows > 0): ?>
        <?php while ($row = $answers->fetch_assoc()): ?>
            <div class="card mb-2">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-1"><?= nl2br(htmlspecialchars($row['answer_text'])); ?></p>
                        <p class="text-muted small mb-1">
                            — <?= htmlspecialchars($row['student_name']); ?>,
                            <?= htmlspecialchars($row['created_at']); ?>
                        </p>
                        <?php if ($row['approved'] == 1): ?>
                            <span class="badge bg-success">Approved by Teacher</span>
                        <?php endif; ?>
                    </div>

                    <!-- Dropdown tiga titik untuk setiap jawapan -->
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <?php if ($row['approved'] == 0): ?>
                                <li>
                                    <a class="dropdown-item text-success"
                                       href="teacherAnswer.php?id=<?= $question_id; ?>&approve=1&answer_id=<?= $row['answer_id']; ?>"
                                       onclick="return confirm('Approve this answer?');">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>Approve Answer
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item text-danger"
                                   href="teacherAnswer.php?id=<?= $question_id; ?>&report=1&type=answer&target_id=<?= $row['answer_id']; ?>"
                                   onclick="return confirm('Report & remove this answer?');">
                                    <i class="bi bi-flag-fill text-danger me-2"></i>Report Answer
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-muted">No answers yet for this question.</p>
    <?php endif; ?>

    <!-- Back Button -->
    <div class="d-flex justify-content-end mt-4">
        <a href="trackQuestion.php" class="btn btn-secondary btn-sm">Back</a>
    </div>
</div>

<?php include 'footer.php'; ?>
