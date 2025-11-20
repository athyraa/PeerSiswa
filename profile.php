<?php
session_start();
require 'db.php';
include 'teacherHeader.php';

// Pastikan teacher dah login
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.html");
    exit();
    
}

if (isset($_SESSION['success_message'])) {
    echo "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:15px;'>
            {$_SESSION['success_message']}
          </div>";
    unset($_SESSION['success_message']); // buang lepas tunjuk
}


$teacher_id = $_SESSION['teacher_id'];

// Ambil maklumat user
$query = $conn->prepare("SELECT * FROM teacher WHERE teacher_id = ?");
if (!$query) {
    die("SQL error: " . $conn->error);
}
$query->bind_param("i", $teacher_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

// Tentukan path gambar profile (fallback kalau tiada)
$profile_img = !empty($user['profile_pic']) ? 'uploads/' . htmlspecialchars($user['profile_pic']) : 'uploads/default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .profile-card {
            max-width: 450px;
            margin: 50px auto;
            border-radius: 15px;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #0d6efd;
            margin-bottom: 15px;
        }
        .upload-btn {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="fw-bold text-primary text-center">My Profile</h1>

    <div class="card shadow-lg profile-card">
        
        <div class="card-body text-center">
            

            <!-- Gambar Profile -->
            <img src="<?php echo $profile_img; ?>" alt="Profile Picture" class="profile-pic" id="previewImg">

            <form action="updateProfile.php" method="POST" enctype="multipart/form-data" class="text-start mt-3">
                <input type="hidden" name="teacher_id" value="<?php echo htmlspecialchars($user['teacher_id']); ?>">

                <!-- Upload Gambar -->
                <div class="mb-3 text-center">
                    <label class="form-label d-block fw-bold">Change Profile Picture</label>
                    <input type="file" name="profile_pic" class="form-control form-control-sm upload-btn" accept="image/*" onchange="previewImage(event)">
                </div>

                <!-- Nama -->
                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="teacher_name" class="form-control"
                        value="<?php echo htmlspecialchars($user['teacher_name']); ?>" required>
                </div>

                <!-- Username -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>


                <div class="text-center">
                    <button type="submit" class="btn btn-success px-4">Update</button>
                    <a href="teacherDashboard.php" class="btn btn-secondary px-4">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('previewImg');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
<?php include 'footer.php'; ?>
