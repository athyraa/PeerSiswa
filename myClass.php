<?php
session_start();
require 'db.php';
include 'mypageHeader.php';

// Ambil ID user yang login sekarang
$student_id = $_SESSION['student_id'];

//  Query Classes Created by User
$created_query = "SELECT class_name, created_at FROM class WHERE student_id = ?";
$stmt_created = $conn->prepare($created_query);
$stmt_created->bind_param("i", $student_id);
$stmt_created->execute();
$created_result = $stmt_created->get_result();

//  Query Classes Joined by User
$joined_query = "
    SELECT c.class_name, c.created_at 
    FROM enrollement m
    JOIN class c ON m.class_id = c.class_id
    WHERE m.student_id = ?
";
$stmt_joined = $conn->prepare($joined_query);
$stmt_joined->bind_param("i", $student_id);

$stmt_joined->execute();
$joined_result = $stmt_joined->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PeerSiswa - My Classes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>



<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary"><i class="bi bi-journal-bookmark-fill me-2"></i>My Classes</h1>
    
  </div>

  <div class="row g-4">
    <!--  Classes Created -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
          <h2 class="h5 mb-0"><i class="bi bi-person-video3 me-2"></i>Classes You Created</h2>
        </div>
        <ul class="list-group list-group-flush">
          <?php if ($created_result->num_rows > 0): ?>
            <?php while($row = $created_result->fetch_assoc()): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <i class="bi bi-book-fill text-primary me-2"></i>
                  <strong><?php echo htmlspecialchars($row['class_name']); ?></strong>
                </div>
                <span class="badge bg-primary-subtle text-primary">
                  Created: <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                </span>
              </li>
            <?php endwhile; ?>
          <?php else: ?>
            <li class="list-group-item text-muted text-center">You haven't created any classes yet.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <!--  Classes Joined -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
          <h2 class="h5 mb-0"><i class="bi bi-people-fill me-2"></i>Classes You Joined</h2>
        </div>
        <ul class="list-group list-group-flush">
          <?php if ($joined_result->num_rows > 0): ?>
            <?php while($row = $joined_result->fetch_assoc()): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <i class="bi bi-person-check-fill text-success me-2"></i>
                  <strong><?php echo htmlspecialchars($row['class_name']); ?></strong>
                </div>
                <span class="badge bg-success-subtle text-success">
                  Joined: <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                </span>
              </li>
            <?php endwhile; ?>
          <?php else: ?>
            <li class="list-group-item text-muted text-center">You haven't joined any classes yet.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
