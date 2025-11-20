<?php
session_start();
$pageTitle = "Notes";
include 'header.php';
require 'db.php';

// --- Pastikan user login ---
if (!isset($_SESSION['student_id'])) {
    $_SESSION['msg'] = "Please login first to add notes.";
    header("Location: login.html");
    exit;
}

// --- Dapatkan senarai subject untuk dropdown ---
$subject_result = $conn->query("SELECT DISTINCT subject_name FROM teacher");


// --- Semak kalau query gagal ---
if (!$subject_result) {
    die("SQL Error: " . $conn->error);
}
?>

<div class="container py-4">
    <h1 class="mb-4 fw-bold text-primary">Create Notes</h1>

    <?php
    if (isset($_SESSION['msg'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['msg']) . '</div>';
        unset($_SESSION['msg']);
    }
    ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="saveNotes.php" method="POST" enctype="multipart/form-data">
                
                <!-- Subject Dropdown -->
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

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write your notes description..." ></textarea>
                </div>

                <!-- Upload File -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Your Material</label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.png,.jpeg,.mp4,.docx,.pptx">
                    <small class="text-muted">PDF, Image, Video, Word, PowerPoint</small>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end">
                    <a href="notes.php" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-bold">Post Note</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
