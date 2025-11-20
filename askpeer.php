<?php
session_start();
$pageTitle = "PeerSiswa - AskPeer";
include 'header.php';
require 'db.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
<style> 
  .card-login { 
    position: relative; 
    min-width: 340px; 
    padding-top: 2rem; 
  } 

  .note-card { 
    border: 1px solid #ddd; 
    padding: 15px; margin: 15px; 
    border-radius: 8px; display: 
    inline-block; width: 250px; 
    vertical-align: top; 
  } 
  .note-card h3 { 
    margin-top: 0; 
  } 
  .note-card small { 
    color: gray; 
  } 
  .question-card { 
    border-bottom: 1px solid #e0e0e0; 
    padding: 15px 0; 
  } 
  .user-icon { 
    width: 40px; height: 40px;
    border-radius: 50%; 
    background-color: #d8d8d8; 
    display: inline-flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 20px; color: #555; 
  } 
  .answer-btn { 
    border: 2px solid #000; 
    border-radius: 20px; padding: 5px 15px; 
    font-weight: bold; 
    background: transparent; 
    text-decoration: none; /* buang underline */
    color: #000; /* pastikan warna text hitam */
  } 
  .answer-btn:hover { 
    background: #000;
    color: #fff;
    text-decoration: none;
  } 
  .dropdown button {
  border: none;
  background: transparent;
}
.dropdown-item {
  font-size: 14px;
}


</style>
</head>

<div class="container mt-5">
  <h1 class="mb-4 fw-bold text-center"><i class="bi bi-patch-question"></i> AskPeer</h1>

  <!-- Alert kalau ada msg -->
  <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['msg']); ?></div>
    <?php unset($_SESSION['msg']); ?>
  <?php endif; ?>

  <!-- Top bar: search + add -->
  <div class="d-flex justify-content-between mb-4">
      <!-- Search form -->
      <form class="d-flex" method="get" action="askpeer.php">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Search questions..." 
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button class="btn btn-outline-primary" type="submit">Search</button>
      </form>

      <!-- Add Question button -->
      <a class="btn btn-primary px-4 fw-bold" href="addQuestion.php">Add Question</a>
  </div>

  <!-- Tabs -->
  <ul class="nav nav-tabs mb-4">
    <li class="nav-item">
      <a class="nav-link active" href="#">New Questions</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="askPeer.php">Popular Questions</a>
    </li>
  </ul>

  <!-- Questions from DB -->
  <?php
  $search = "";
  if (isset($_GET['search']) && !empty($_GET['search'])) {
      $search = $conn->real_escape_string($_GET['search']);
      $sql = "SELECT * FROM question 
              WHERE subject_name LIKE '%$search%' OR description LIKE '%$search%' 
              ORDER BY created_at DESC";
  } else {
      $sql = "SELECT * FROM question ORDER BY created_at DESC";
  }

  $result = $conn->query($sql);
  if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
    echo '<div class="question-card position-relative">';
    echo '<div class="d-flex align-items-start justify-content-between">';

    // Kiri: user icon dan content
    echo '<div class="d-flex align-items-start">';
    echo '<div class="me-3"><div class="user-icon">👤</div></div>';
    echo '<div>';
    echo '<small class="fw-semibold">'.$row['subject_name'].' • '.$row['created_at'].'</small>';
    echo '<p class="mt-2 mb-2">'.htmlspecialchars($row['title']).'</p>';
    echo '<a href="answer.php?id='.$row['question_id'].'" class="answer-btn">ANSWER</a>';
    echo '</div>';
    echo '</div>';

    // Kanan: tiga titik dropdown
    echo '
    <div class="dropdown">
      <button class="btn btn-link text-dark p-0" type="button" id="dropdownMenu'.$row['question_id'].'" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-three-dots-vertical fs-5"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu'.$row['question_id'].'">
        <li><a class="dropdown-item text-danger" href="report.php?id='.$row['question_id'].'" onclick="return confirm(\'Are you sure to report this question?\')">🚩 Report</a></li>
      </ul>
    </div>';
    
    echo '</div></div>';
}

  } else {
      echo "<p class='text-muted'>No questions found.</p>";
  }
  ?>
</div>

<?php include 'footer.php'; ?>
