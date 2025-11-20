<?php
function logAttendance($conn, $attendance_id, $class_id, $student_id, $attendance_date, $status) {
    $stmt = $conn->prepare("INSERT INTO activity (attendance_id, class_id, student_id, attendance_date, status) VALUES (?, ?, ?, ?, ?, NOW())");
    if (!$stmt) {
        die("SQL Error in logAttendance: " . $conn->error);
    }
    $stmt->bind_param("iiiss", $attendance_id, $class_id, $student_id, $attendance_date, $status);
    $stmt->execute();
    $stmt->close();
}
?>
