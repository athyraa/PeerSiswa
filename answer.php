<?php
session_start();
include 'header.php';
require 'db.php';

// --- Pastikan student login ---
if (!isset($_SESSION['student_id'])) {
    $_SESSION['msg'] = "Student must log in to answer.";
    header("Location: login.html");
    exit();
}

$question_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student_id = $_SESSION['student_id'];
$uploaded_by = $_SESSION['student']; // nama pelajar

// --- Bila student submit jawapan ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['answer'])) {
    $answer = $conn->real_escape_string($_POST['answer']);
    $sql = "INSERT INTO answer (question_id, student_id, uploaded_by, answer, likes, stars, teacher_mark, approved, created_at) 
            VALUES (?, ?, ?, ?, 0, 0, 0, 0, NOW())";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("iiss", $question_id, $student_id, $uploaded_by, $answer);
        if ($stmt->execute()) {
            $_SESSION['msg'] = "✅ Your answer has been posted!";
        } else {
            $_SESSION['msg'] = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['msg'] = "❌ Prepare failed: " . $conn->error;
    }
    header("Location: answer.php?id=$question_id");
    exit;
}

// --- Like ---
if (isset($_GET['like'])) {
    $aid = intval($_GET['like']);
    $conn->query("UPDATE answer SET likes = likes + 1 WHERE answer_id=$aid");
    header("Location: answer.php?id=$question_id");
    exit;
}

// --- Star ---
if (isset($_GET['star'])) {
    $aid = intval($_GET['star']);
    $conn->query("UPDATE answer SET stars = stars + 1 WHERE answer_id=$aid");
    header("Location: answer.php?id=$question_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Answer Question</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .question-card {
      margin-bottom: 25px;
      padding-bottom: 10px;
      border-bottom: 1px solid #ddd;
    }
    .question-title {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #222;
    }
    textarea {
      width: 100%;
      min-height: 120px;
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .btn-submit {
      background: #0d6efd;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 500;
    }
    .btn-submit:hover {
      background: #0b5ed7;
    }
    .answer-card {
      background: #fafafa;
      border-radius: 10px;
      padding: 15px 18px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      transition: 0.3s;
    }
    .answer-card:hover {
      background: #fdfdfd;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .answer-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }
    .answer-user {
      font-weight: 600;
      color: #4a6fa5;
    }
    .teacher-approved {
      background: #28a745;
      color: white;
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 12px;
    }
    .answer-footer {
      display: flex;
      justify-content: flex-end;
      margin-top: 10px;
    }
    .btn-like, .btn-star {
      font-size: 12px;
      padding: 4px 8px;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      margin-left: 6px;
    }
    .btn-like {
      background: #e0f2ff;
      color: #004080;
    }
    .btn-star {
      background: #fff3cd;
      color: #b38f00;
    }
    .alert {
      border-radius: 6px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div class="container">
  <?php
  // --- Mesej feedback ---
  if (isset($_SESSION['msg'])) {
      $msg = $_SESSION['msg'];
      $class = strpos($msg, "✅") !== false ? "alert-success" : "alert-danger";
      echo "<div class='alert $class'>$msg</div>";
      unset($_SESSION['msg']);
  }

  // --- Papar soalan ---
  $res = $conn->query("SELECT * FROM question WHERE question_id=$question_id");
  if(!$res){ die("Error: ".$conn->error); }
  $q = $res->fetch_assoc();
  ?>
  <div class="question-card">
    <div class="question-title"><?= htmlspecialchars($q['title']) ?></div>
    <div class="question-description"><?= htmlspecialchars($q['description']) ?></div>
    <small>Asked by <?= htmlspecialchars($q['uploaded_by']) ?> • <?= $q['created_at'] ?></small>
  </div>

  <!-- Answer form -->
  <form method="post">
    <textarea name="answer" placeholder="Write your answer..." required></textarea><br>
    <button type="submit" class="btn-submit"> Share Answer</button>
  </form>
</div>

<div class="container mt-4">
  <h4 class="fw-bold mb-3">Community Answers</h4>
  <?php
  $ans = $conn->query("SELECT * FROM answer WHERE question_id=$question_id ORDER BY created_at DESC");
  if ($ans && $ans->num_rows > 0) {
     while($a = $ans->fetch_assoc()){
  echo "<div class='answer-card'>";
    echo "<div class='answer-header'>";
      echo "<span class='answer-user'>".htmlspecialchars($a['uploaded_by'])."</span>";

      // 🔽 Dropdown tiga titik untuk report
      echo '<div class="dropdown">
              <button class="btn btn-link text-dark p-0" type="button" id="dropdownMenu'.$a['answer_id'].'" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-three-dots-vertical fs-5"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu'.$a['answer_id'].'">
                <li><a class="dropdown-item text-danger" href="report.php?answer_id='.$a['answer_id'].'" onclick="return confirm(\'Report this answer?\')">🚩 Report</a></li>
              </ul>
            </div>';
    echo "</div>";

    echo "<p>".htmlspecialchars($a['answer'])."</p>";
    echo "<div class='answer-footer'>";
          if ($a['approved'] == 1) echo "<span class='teacher-approved'>Approved by Teacher</span>";

      echo "<button class='btn-like' onclick=\"location.href='answer.php?id=$question_id&like=".$a['answer_id']."'\">👍 Like (".$a['likes'].")</button>";
      echo "<button class='btn-star' onclick=\"location.href='answer.php?id=$question_id&star=".$a['answer_id']."'\">⭐ Star (".$a['stars'].")</button>";
    echo "</div>";
  echo "</div>";
}

  } else {
      echo "<p class='text-muted'>No answers yet. Be the first to reply!</p>";
  }
  ?>
</div>

</body>
</html>
