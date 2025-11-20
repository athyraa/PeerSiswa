<?php
session_start();
require 'db.php';
include 'mypageHeader.php';

// =============================================
// Check if user logged in
// =============================================
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// =============================================
//  Get questions created by this user
// =============================================
$question_query = "
    SELECT question_id, title, description, subject_name, created_at 
    FROM question 
    WHERE student_id = ?
    ORDER BY created_at DESC
";
$stmt_question = $conn->prepare($question_query);
$stmt_question->bind_param("i", $student_id);
$stmt_question->execute();
$question_result = $stmt_question->get_result();
?>

<!-- ============================================= -->
<!--  HTML UI Section -->
<!-- ============================================= -->
<div class="content" style="padding:30px; font-family:Arial;">

 <h1 class="mb-4 fw-bold text-center">My Ask Peer</h1>
 
  <div style="display:flex; gap:40px; flex-wrap:wrap;">
    <div style="flex:1; min-width:300px;">
      <h3 class = "mb-4 fw-bold">My Questions</h3>

      <?php if ($question_result->num_rows > 0): ?>
        <ul style="list-style:none; padding:0; margin:0;">
          <?php while ($q = $question_result->fetch_assoc()): ?>
            <li style="background:#f9f9f9; margin:10px 0; padding:15px; border-radius:10px; border:1px solid #ddd;">
              <strong style="font-size:18px;"><?php echo htmlspecialchars($q['title']); ?></strong><br>
              <small style="color:#555;">
                Subject: <?php echo htmlspecialchars($q['subject_name']); ?> |
                Asked on: <?php echo date("d M Y", strtotime($q['created_at'])); ?>
              </small>

              <p style="margin-top:10px; color:#333; line-height:1.5;">
                <?php 
                  $desc = strip_tags($q['description']);
                  echo strlen($desc) > 150 ? substr($desc, 0, 150) . '...' : $desc;
                ?>
              </p>

              <!-- ============================================= -->
              <!-- Answers Section -->
              <!-- ============================================= -->
              <?php
              $answer_query = "
                  SELECT answer, uploaded_by, created_at 
                  FROM answer 
                  WHERE question_id = ?
                  ORDER BY created_at ASC
              ";
              $stmt_answer = $conn->prepare($answer_query);
              $stmt_answer->bind_param("i", $q['question_id']);
              $stmt_answer->execute();
              $answer_result = $stmt_answer->get_result();
              ?>

              <?php if ($answer_result->num_rows > 0): ?>
                <div style="margin-top:15px; background:#eef8f1; padding:12px 15px; border-radius:8px;">
                  <h4 style="margin:0 0 10px 0; color:#2b7a0b;font-family:cursive;" >💬 Answers</h4>
                  <ul style="list-style:none; margin:0; padding:0;">
                    <?php while ($a = $answer_result->fetch_assoc()): ?>
                      <li style="margin-bottom:15px; border-bottom:1px solid #cde0d1; padding-bottom:10px;">
                        <small style="color:#666; display:block; margin-bottom:5px;">
                          Uploaded by <strong><?php echo htmlspecialchars($a['uploaded_by']); ?></strong> 
                          on <?php echo date("d M Y", strtotime($a['created_at'])); ?>
                        </small>
                        <p style="margin:0; color:#333; line-height:1.4;">
                          <?php echo nl2br(htmlspecialchars($a['answer'])); ?>
                        </p>
                      </li>
                    <?php endwhile; ?>
                  </ul>
                </div>
              <?php else: ?>
                <p style="color:gray; font-style:italic;">No answers yet.</p>
              <?php endif; ?>

            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p><em>You haven’t asked any questions yet.</em></p>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
