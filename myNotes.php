<?php
session_start();
require 'db.php';
include 'mypageHeader.php';

$student_id = $_SESSION['student_id'];

// ===============================
// 📝 Query Notes Created by User
// ===============================
$notes_query = "SELECT * FROM notes WHERE student_id = ?";
$stmt_notes = $conn->prepare($notes_query);
$stmt_notes->bind_param("i", $student_id);
$stmt_notes->execute();
$notes_result = $stmt_notes->get_result();
?>

<div class="content" style="padding:30px; font-family:Arial;">
   <h1 class="mb-4 fw-bold text-center"> My Notes</h1>

  <div style="display:flex; gap:40px; flex-wrap:wrap;">
    <div style="flex:1; min-width:300px;">
      <h3 class="mb-4 fw-bold">Notes You Created</h3>
      <?php if ($notes_result->num_rows > 0): ?>
        <ul style="list-style:none; padding:0;">
          <?php while($row = $notes_result->fetch_assoc()): ?>
            <li style="background:#f9f9f9; margin:8px 0; padding:12px 15px; border-radius:8px; border:1px solid #ddd;">
              
              <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
              <small>Created on: <?php echo date("d M Y", strtotime($row['created_at'])); ?></small><br>
              
              <p style="margin-top:6px; color:#333;">
                <?php 
                  $desc = strip_tags($row['description']);
                  echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc;
                ?>
              </p>

              <!-- File View -->
              <?php if (!empty($row['file_path'])): ?>
                <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-primary btn-sm">📂 View File</a>
              <?php else: ?>
                <p style="color:gray; font-style:italic;">No file uploaded</p>
              <?php endif; ?>

              <!-- Edit/Delete Button (Owner only) -->
              <?php if (isset($_SESSION['student']) && $_SESSION['student'] === $row['uploaded_by']): ?>
<a href="editNotes.php?id=<?= $row['notes_id'] ?>&return=myNotes.php" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="deleteNotes.php?id=<?= $row['notes_id'] ?>&return=myNotes.php" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this note?');">
   🗑 Delete
</a>

              <?php endif; ?>

            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p><em>You haven’t created any notes yet.</em></p>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
