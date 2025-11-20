<?php
session_start();
require 'db.php';

// --- Check login ---
if (!isset($_SESSION['student_id'])) {
    die("Please login first.");
}

// --- Ambil data dari session ---
$student_id   = $_SESSION['student_id'] ?? null;
$student_name = $_SESSION['student'] ?? "Unknown Student";

if (!$student_id) {
    die("Error: student_id not found in session.");
}

// --- Ambil data dari form ---
$title         = trim($_POST['title']);
$subject_name  = trim($_POST['subject_name']);
$desc          = trim($_POST['description']);
$filePath      = null;

// --- Upload file ---
if (!empty($_FILES['file']['name'])) {
    $allowed = ['jpg','jpeg','png','gif','pdf','mp4','doc','docx','ppt','pptx','xls','xlsx','txt'];
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $newName = time() . "_" . basename($_FILES['file']['name']);
        $filePath = $uploadDir . $newName;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
            $_SESSION['msg'] = "Failed to upload file.";
            header("Location: notes.php");
            exit;
        }
    } else {
        $_SESSION['msg'] = "Invalid file type. Allowed: " . implode(", ", $allowed);
        header("Location: notes.php");
        exit;
    }
}

// --- SQL Insert statement (desc → `description`) ---
$sql = "INSERT INTO notes (student_id, subject_name, title, `description`, file_path, uploaded_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

// --- Debug check ---
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL ERROR: " . $conn->error . "<br><b>Query:</b> " . htmlspecialchars($sql));
}

$stmt->bind_param("isssss", $student_id, $subject_name, $title, $desc, $filePath, $student_name);

// --- Execute and feedback ---
if ($stmt->execute()) {
    $_SESSION['msg'] = "Notes added successfully!";
} else {
    $_SESSION['msg'] = "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: notes.php");
exit;
?>
