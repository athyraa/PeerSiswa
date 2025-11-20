<?php
session_start();
require 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];


// Student Login
$check_student = $conn->prepare("SELECT * FROM student WHERE email = ? AND password = ?");
$check_student->bind_param("ss", $email, $password);
$check_student->execute();
$student_result = $check_student->get_result();

if ($student_result->num_rows > 0) {
    $student = $student_result->fetch_assoc();

    // Simpan semua info penting
    $_SESSION['student_id'] = $student['student_id'];
    $_SESSION['student'] = $student['username']; // untuk header
    $_SESSION['role'] = 'student';

    // --- ADD WELCOME MESSAGE ---
    $_SESSION['welcome'] = "Welcome, " . $student['username'] . "!";

    header("Location: dashboard.php");
    exit;
}


// Teacher Login
$check_teacher = $conn->prepare("SELECT * FROM teacher WHERE email = ? AND password = ?");
$check_teacher->bind_param("ss", $email, $password);
$check_teacher->execute();
$teacher_result = $check_teacher->get_result();

if ($teacher_result->num_rows > 0) {
    $teacher = $teacher_result->fetch_assoc();

    $_SESSION['teacher_id'] = $teacher['teacher_id'];
    $_SESSION['teacher'] = $teacher['username']; // untuk paparan nama
    $_SESSION['role'] = 'teacher';

    // --- ADD WELCOME MESSAGE ---
    $_SESSION['welcome'] = "Welcome, " . $teacher['username'] . "!";

    header("Location: teacherDashboard.php");
    exit;
}


// If Login Failed
$_SESSION['msg'] = "Invalid email or password";
header("Location: login.html");
exit;
?>
