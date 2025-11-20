<?php
session_start();
require 'db.php';

// ambil semua notes
$sql = "SELECT * FROM notes ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Notes</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4 text-center">📚 Student Notes</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($note = $result->fetch_assoc()): ?>
        <div class="col-md-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($note['title']) ?></h5>
              <p class="card-text text-muted mb-1">Description: <?= htmlspecialchars($note['description']) ?></p>
              <p class="card-text text-muted mb-1">Uploaded by: <?= htmlspecialchars($note['uploaded_by']) ?></p>
              <p class="card-text"><small class="text-muted">📅 <?= date("d M Y, H:i", strtotime($note['created_at'])) ?></small></p>

              <?php if (!empty($note['file_path'])): ?>
                <a href="<?= htmlspecialchars($note['file_path']) ?>" class="btn btn-primary btn-sm" target="_blank">📂 View File</a>
              <?php endif; ?>

              <?php if ($_SESSION['user'] === $note['uploaded_by']): ?>
                <a href="editNotes.php?id=<?= $note['notes_id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="deleteNotes.php?id=<?= $note['notes_id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this note?');">
                   🗑 Delete
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">No notes uploaded yet.</div>
  <?php endif; ?>
</div>

</body>
</html>
