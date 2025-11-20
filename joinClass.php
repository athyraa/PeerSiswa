<?php 
session_start();
require 'db.php';



if (!isset($_SESSION['student_id'])) {
    header("Location: login.html");
    exit();
}

// Pastikan guna session yang betul
$student_id = $_SESSION['student_id']; 
$class_id = $_POST['class_id'];
$gmeet_link = $_POST['gmeet_link'];

// Cek kalau dah join
$check = $conn->prepare("SELECT * FROM enrollement WHERE student_id = ? AND class_id = ?");
$check->bind_param("ii", $student_id, $class_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    // Insert ke enrollment
    $insert = $conn->prepare("INSERT INTO enrollement (student_id, class_id) VALUES (?, ?)");
    $insert->bind_param("ii", $student_id, $class_id);
    $insert->execute();

    // Insert ke attendance
    $status = 'Present';
    $attendance_date = date('Y-m-d H:i:s');
    $insert_att = $conn->prepare("INSERT INTO attendance (class_id, student_id, attendance_date, status) VALUES (?, ?, ?, ?)");
    $insert_att->bind_param("iiss", $class_id, $student_id, $attendance_date, $status);

    if (!$insert_att->execute()) {
        echo "Error inserting attendance: " . $insert_att->error;
        exit;
    }
}

header("Location: $gmeet_link");
exit();
?>
