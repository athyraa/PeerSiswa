<?php
session_start();
$pageTitle = "Create Class";
include 'header.php';
require 'db.php';

// --- Pastikan student login ---
if (!isset($_SESSION['student_id'])) {
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];

// --- Ambil senarai subject dari DB ---
$subject_query = "SELECT subject_name FROM teacher ORDER BY subject_name ASC";
$subject_result = $conn->query($subject_query);

if (!$subject_result) {
    die("Error fetching subjects: " . $conn->error);
}
?>


<div class="container py-4">
    <h1 class="mb-4 fw-bold text-primary">Create New Class</h1>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="saveClass.php" method="POST">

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

                <div class="mb-3">
                    <label class="form-label fw-bold">Class Name</label>
                    <input type="text" name="class_name" class="form-control" placeholder="Enter class name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Date</label>
                    <input type="date" name="class_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Time</label>
                    <input type="time" name="class_time" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tutor Name</label>
                    <input type="text" name="tutor" class="form-control" placeholder="Enter tutor name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Google Meet Link</label>
                    <input type="url" name="gmeet_link" class="form-control" placeholder="https://meet.google.com/xxx-xxxx-xxx" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="dashboard.php" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-bold">Save Class</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
