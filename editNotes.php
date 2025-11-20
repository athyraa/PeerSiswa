<?php
session_start();
require 'db.php';
include 'mypageHeader.php';


$note_id = (int)($_GET['id'] ?? 0);
$return_page = isset($_GET['return']) ? $_GET['return'] : 'notes.php'; // default page

// --- Fetch note data ---
$sql = "SELECT * FROM notes WHERE notes_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $note_id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();

if (!$note) {
    die("Note not found.");
}

// --- Authorization check ---
if (!isset($_SESSION['student']) || $_SESSION['student'] !== $note['uploaded_by']) {
    die("You are not allowed to edit this note!");
}

$file_update_path = $note['file_path'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $update_fields = ['title=?, description=?'];
    $bind_types = 'ss';
    $bind_params = [&$title, &$desc];

    // --- File upload ---
    if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['file_upload'];
        $unique_filename = uniqid() . "-" . time() . "-" . preg_replace("/[^a-zA-Z0-9.\-_]/", "", basename($file['name']));
        $target_file = 'uploads/' . $unique_filename;
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $file_update_path = $target_file;
            $update_fields[] = 'file_path=?';
            $bind_types .= 's';
            $bind_params[] = &$file_update_path;
            // delete old file
            if (!empty($note['file_path']) && file_exists($note['file_path'])) {
                unlink($note['file_path']);
            }
        } else {
            echo "Error uploading file.";
        }
    }

    // --- Update DB ---
    $sql_set = implode(', ', $update_fields);
    $sql = "UPDATE notes SET $sql_set WHERE notes_id=?";
    $bind_types .= 'i';
    $bind_params[] = &$note_id;
    $stmt = $conn->prepare($sql);
    call_user_func_array([$stmt, 'bind_param'], array_merge([$bind_types], $bind_params));
    $stmt->execute();

    // --- Redirect ke return page ---
    header("Location: " . $return_page);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Note</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f6fa;
    margin: 0;
    padding: 0;
}

.page-wrapper {
    padding: 30px 20px;
    margin-top: 0;
}


.container-box {
    max-width: 650px;
    background: #fff;
    margin: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 35px 40px;
}

h2 {
    text-align: center;
    color: #007bff;
    margin-bottom: 25px;
    font-weight: 600;
}

label {
    font-weight: 600;
    color: #333;
    display: block;
    margin-bottom: 8px;
}

input[type="text"], textarea {
    width: 100%;
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 10px;
    font-size: 15px;
    box-sizing: border-box;
    margin-bottom: 15px;
}

textarea {
    height: 150px;
    resize: vertical;
}

/* File upload box */
.file-upload-wrapper {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 10px;
    background: #fafafa;
    margin-bottom: 20px;
}

.current-file {
    font-size: 14px;
    color: #555;
    margin-top: 5px;
    word-break: break-all;
}

.btn-container {
    display: flex;
    justify-content: space-between;
}

button, 
.cancel-btn {
    background: #007bff;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 500;
    transition: 0.3s;
    text-decoration: none;
}

button:hover {
    background: #0056b3;
}

.cancel-btn {
    background: #6c757d;
}

.cancel-btn:hover {
    background: #565e64;
}

@media (max-width: 600px) {
    .container-box {
        padding: 25px 20px;
    }
}
</style>
</head>

<body>

<div class="page-wrapper">
    <div class="container-box">
        <h2>Edit Note</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" required>

            <label>Description:</label>
            <textarea name="description" required><?= htmlspecialchars($note['description']) ?></textarea>

            <label>Change File (Optional):</label>
            <div class="file-upload-wrapper">
                <input type="file" name="file_upload" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png">
                <?php if (!empty($note['file_path'])): ?>
                    <p class="current-file">
                        Current file: <strong><?= htmlspecialchars(basename($note['file_path'])) ?></strong>
                    </p>
                <?php else: ?>
                    <p class="current-file">No file currently attached.</p>
                <?php endif; ?>
            </div>

            <div class="btn-container">
                <a href="<?= htmlspecialchars($return_page) ?>" class="cancel-btn">Cancel</a>
                <button type="submit">Update Note</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>

