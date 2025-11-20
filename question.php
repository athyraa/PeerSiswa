<?php
require 'db.php';

$question_id = intval($_GET['id']); // question id
$uploaded_by = "Anonymous"; // ganti nanti ikut login session

// insert answer
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['answer'])) {
    $answer = $conn->real_escape_string($_POST['answer']);
    $sql = "INSERT INTO answer (question_id, user, answer, likes, stars, teacher_approved, created_at) 
            VALUES ('$question_id', '$uploaded_by', '$answer', 0, 0, 0, NOW())";
    $conn->query($sql);
    header("Location: answer.php?id=$question_id");
    exit;
}

// like
if (isset($_GET['like'])) {
    $aid = intval($_GET['like']);
    $conn->query("UPDATE answer SET likes = likes + 1 WHERE id=$aid");
    header("Location: answer.php?id=$question_id");
    exit;
}

// star
if (isset($_GET['star'])) {
    $aid = intval($_GET['star']);
    $conn->query("UPDATE answer SET stars = stars + 1 WHERE id=$aid");
    header("Location: answer.php?id=$question_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Answer Question</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:20px; }
    .container { max-width:900px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    .question-card { margin-bottom:25px; }
    .question-title { font-size:20px; font-weight:bold; margin-bottom:8px; color:#333; }
    .question-detail { color:#555; margin-bottom:12px; }
    textarea { width:100%; min-height:120px; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:8px; }
    .btn { border:none; cursor:pointer; padding:8px 14px; border-radius:6px; font-size:14px; }
    .btn-submit { background:#4a6fa5; color:white; }
    .btn-submit:hover { background:#3a5885; }
    .card { background:#fff; padding:15px; border-radius:8px; margin-bottom:15px; border:1px solid #ddd; }
    .answer-header { display:flex; justify-content:space-between; margin-bottom:6px; }
    .answer-user { font-weight:bold; color:#4a6fa5; }
    .teacher-approved { background:#28a745; color:white; padding:2px 6px; border-radius:6px; font-size:12px; margin-left:8px; }
    .btn-like { background:#e0f2ff; color:#004080; margin-right:6px; }
    .btn-star { background:#fff3cd; color:#b38f00; }
  </style>
</head>
<body>
<div class="container">
  <?php
    // fetch question
    $q = $conn->query("SELECT * FROM question WHERE question_id=$question_id")->fetch_assoc();
    echo "<div class='question-card'>";
    echo "<div class='question-title'>".$q['title']."</div>";
    echo "<div class='question-description'>".$q['description']."</div>";
    echo "<small>Oleh ".$q['uploaded_by']." • ".$q['created_at']."</small>";
    echo "</div>";
  ?>

  <!-- Answer form -->
  <form method="post">
    <textarea name="answer" placeholder="Tulis jawapan anda..." required></textarea><br>
    <button type="submit" class="btn btn-submit">Hantar Jawapan</button>
  </form>
</div>

<div class="container">
  <!-- Jawapan lain -->
  <h3 style="margin-top:30px;">Jawapan Lain:</h3>
  <?php
    $ans = $conn->query("SELECT * FROM answer WHERE question_id=$question_id ORDER BY created_at DESC");
    if ($ans->num_rows > 0) {
      while($a = $ans->fetch_assoc()){
        echo "<div class='card'>";
        echo "<div class='answer-header'>";
        echo "<span class='answer-user'>".$a['uploaded_by']."</span>";
        echo "<div>";
        if($a['teacher_approved']==1) echo "<span class='teacher-approved'>Appoved by Teacher</span>";
        echo "</div></div>";
        echo "<p>".$a['answer']."</p>";
        echo "<button class='btn btn-like' onclick=\"location.href='answer.php?id=$question_id&like=".$a['id']."'\">👍 Like (".$a['likes'].")</button>";
        echo "<button class='btn btn-star' onclick=\"location.href='answer.php?id=$question_id&star=".$a['id']."'\">⭐ Star (".$a['stars'].")</button>";
        echo "</div>";
      }
    } else {
      echo "<p class='text-muted'>Belum ada jawapan.</p>";
    }
  ?>
</div>
</body>
</html>
