<?php
session_start();
require 'db.php';

if (!isset($_POST['teacher_id'])) {
    header("Location: profile.php");
    exit();
}

$teacher_id = $_POST['teacher_id'];

if (!empty($_FILES['profile_pic']['name'])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES['profile_pic']['name']);
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = ['jpg','jpeg','png'];
    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $profile_pic = basename($target_file);

            // UPDATE hanya column profile_pic sahaja
            $stmt = $conn->prepare("UPDATE teacher SET profile_pic = ? WHERE teacher_id = ?");
            $stmt->bind_param("si", $profile_pic, $teacher_id);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "✅ Profile picture updated!";
                header("Location: profile.php");
                exit();
            } else {
                echo "❌ Error: " . $conn->error;
            }
        } else {
            echo "❌ Failed to upload image.";
        }
    } else {
        echo "❌ Only JPG, JPEG, PNG allowed.";
    }
} else {
    header("Location: profile.php");
}
?>
