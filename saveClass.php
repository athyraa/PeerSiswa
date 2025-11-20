<?php
session_start();
require 'db.php';
include 'logActivity.php';

if (!isset($_SESSION['student_id'])) {
    $_SESSION['msg'] = "Please login first to create a class.";
    header("Location: login.html");
    exit;
}

$student_id = $_SESSION['student_id'];  //  ambil dari session

$class_name = trim($_POST['class_name'] ?? '');
$subject_name = trim($_POST['subject_name'] ?? '');
$class_date = $_POST['class_date'] ?? '';
$class_time = $_POST['class_time'] ?? '';
$tutor = trim($_POST['tutor'] ?? '');
$gmeet_link = trim($_POST['gmeet_link'] ?? '');

$stmt = $conn->prepare("INSERT INTO class (student_id, class_name, subject_name, class_date, class_time, tutor, gmeet_link, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("issssss", $student_id, $class_name, $subject_name, $class_date, $class_time, $tutor, $gmeet_link);


if ($stmt->execute()) {
    $class_id = $conn->insert_id;
    $_SESSION['msg'] = "Class created successfully!";
    logActivity($conn, $student_id, $class_id, "Create Class", "Created a new class: $class_name");
} else {
    $_SESSION['msg'] = "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: dashboard.php");
exit;


?>
