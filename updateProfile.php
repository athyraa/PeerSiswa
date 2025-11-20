<?php
session_start();
require 'db.php';


// Pastikan teacher login
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = trim($_POST['teacher_name']);
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$profile_pic = null;

// Handle upload gambar baru (jika ada)
if (!empty($_FILES['profile_pic']['name'])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES['profile_pic']['name']); // ✅ betulkan sini
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = ['jpg', 'jpeg', 'png'];
    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $profile_pic = basename($target_file);
        } else {
            echo "❌ Error uploading image.";
            exit();
        }
    } else {
        echo "❌ Invalid file type. Only JPG, JPEG, and PNG allowed.";
        exit();
    }
}

// ==========================
// UPDATE PROFILE (teacher)
// ==========================
if (empty($password)) {
    if ($profile_pic) {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name = ?, username = ?, email = ?, profile_pic = ? 
                                 WHERE teacher_id = ?");
        $query->bind_param("ssssi", $teacher_name, $username, $email, $profile_pic, $teacher_id);
    } else {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name = ?, username = ?, email = ? 
                                 WHERE teacher_id = ?");
        $query->bind_param("sssi", $teacher_name, $username, $email, $teacher_id);
    }
} else {
    $password = trim($_POST['password'] ?? ''); // ambil password dari form

if (!empty($password)) {
    // update password terus tanpa hash
    if ($profile_pic) {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name=?, username=?, email=?, password=?, profile_pic=? 
                                 WHERE teacher_id=?");
        $query->bind_param("sssssi", $teacher_name, $username, $email, $password, $profile_pic, $teacher_id);
    } else {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name=?, username=?, email=?, password=? 
                                 WHERE teacher_id=?");
        $query->bind_param("ssssi", $teacher_name, $username, $email, $password, $teacher_id);
    }
} else {
    // password kosong → update tanpa ubah password
    if ($profile_pic) {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name=?, username=?, email=?, profile_pic=? 
                                 WHERE teacher_id=?");
        $query->bind_param("ssssi", $teacher_name, $username, $email, $profile_pic, $teacher_id);
    } else {
        $query = $conn->prepare("UPDATE teacher 
                                 SET teacher_name=?, username=?, email=? 
                                 WHERE teacher_id=?");
        $query->bind_param("sssi", $teacher_name, $username, $email, $teacher_id);
    }
}

}

// Jalankan query
if ($query->execute()) {
    $_SESSION['email'] = $email;
    $_SESSION['success_message'] = "✅ Profile updated successfully!";
    header("Location: profile.php");
    exit();
} else {
    echo "❌ Error updating profile: " . $conn->error;
}
?>
