<?php
function logActivity($conn, $student_id, $class_id, $action_type, $description) {
    $stmt = $conn->prepare("INSERT INTO activity (student_id, class_id, action_type, description, activity_time) VALUES (?, ?, ?, ?, NOW())");
    if (!$stmt) {
        die("SQL Error in logActivity: " . $conn->error);
    }
    $stmt->bind_param("iiss", $student_id, $class_id, $action_type, $description);
    $stmt->execute();
    $stmt->close();
}
?>
