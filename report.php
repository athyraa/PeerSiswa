<?php
require 'db.php';
session_start();

// --- Kalau report QUESTION ---
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $deleteQ = $conn->query("DELETE FROM question WHERE question_id = $id");
    if ($deleteQ) {
        $_SESSION['msg'] = "✅ Question has been reported and removed.";
    } else {
        $_SESSION['msg'] = "❌ Failed to remove question: " . $conn->error;
    }

    header("Location: askpeer.php");
    exit;
}

// --- Kalau report ANSWER ---
if (isset($_GET['answer_id'])) {
    $answer_id = intval($_GET['answer_id']);

    $deleteA = $conn->query("DELETE FROM answer WHERE answer_id = $answer_id");
    if ($deleteA) {
        $_SESSION['msg'] = "✅ Answer has been reported and removed.";
    } else {
        $_SESSION['msg'] = "❌ Failed to remove answer: " . $conn->error;
    }

    // Redirect balik ke page sebelumnya (contohnya answer.php)
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// --- Kalau takde parameter langsung ---
$_SESSION['msg'] = "⚠️ Invalid report request.";
header("Location: askpeer.php");
exit;
?>
