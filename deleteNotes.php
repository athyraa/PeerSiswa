<?php
session_start();
require 'db.php';

$note_id = (int)($_GET['id'] ?? 0);
$return_page = $_GET['return'] ?? 'notes.php'; // default ke notes.php

if ($note_id <= 0) {
    die("Invalid note ID.");
}

// ambil data note dulu (untuk check siapa upload + delete file sekali)
$sql = "SELECT * FROM notes WHERE notes_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $note_id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();

if (!$note) {
    die("Note not found.");
}

if ($_SESSION['student'] !== $note['uploaded_by']) {
    die("You are not allowed to delete this note!");
}

// delete file kalau ada
if (!empty($note['file_path']) && file_exists($note['file_path'])) {
    unlink($note['file_path']);
}

// delete record dari DB
$sql = "DELETE FROM notes WHERE notes_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $note_id);
$stmt->execute();

// redirect balik ke page asal
header("Location: $return_page");
exit;
?>
