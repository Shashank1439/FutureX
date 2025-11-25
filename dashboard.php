<?php
// dashboard.php
session_start();
require_once __DIR__ . '/assets/php/db.php';

if (empty($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$studentId = (int)$_SESSION['student_id'];

// Fetch student info
$stmt = $pdo->prepare("SELECT id,name,email,phone,course_enrolled,profile_image,created_at FROM futurex_students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: logout.php');
    exit;
}

// Profile picture handling
$profilePic = "assets/images/default-user.png";
if (!empty($student['profile_image']) && file_exists(__DIR__ . "/uploads/" . $student['profile_image'])) {
    $profilePic = "uploads/" . $student['profile_image'];
}

// Fetch progress data
$pstmt = $pdo->prepare("SELECT course, progress_percent FROM student_progress WHERE student_id = ?");
$pstmt->execute([$studentId]);
$progress = $pstmt->fetchAll();

$labels = [];
$values = [];

foreach ($progress as $p) {
    $labels[] = $p['course'] ?: 'Course';
    $values[] = (int)$p['progress_percent'];
}

// Fallback if no progress added
if (empty($labels)) {
    $labels = ["Course Progress"];
    $values = [0];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Dashboard — FutureX Training Center</title>
  <link rel="stylesheet" href="assets/css/styles.css">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="theme-dark">

<?php include __DIR__ . "/assets/php/header_snippet.php"; ?>

<main class="container" style="padding-top:28px">

  <section class="card animate-up" style="max-width:1100px;margin:auto;padding:25px">

    <!-- Top Section -->
    <div style="display:flex;align-items:center;gap:20px;margin-bottom:20px">
      <img src="<?=htmlspecialchars($profilePic)?>"
           style="width:80px;height:80px;border-radius:50%;object-fit:cover;
                  border:3px solid #22D3EE;box-shadow:0 4px 12px rgba(0,0,0,0.4)">
      <div>
        <h1 style="margin:0">Welcome, <?=htmlspecialchars($student['name'])?></h1>
        <p class="muted" style="margin:4px 0 0 0;">Course: <?=htmlspecialchars($student['course_enrolled'] ?: 'Not Selected')?></p>
      </div>
    </div>

    <!-- Success Banner -->
    <?php if (!empty($_GET['updated'])): ?>
      <div class="notice success">Your profile has been updated successfully!</div>
    <?php endif; ?>

    <div style="display:flex;flex-wrap:wrap;gap:25px;margin-top:20px">

      <!-- Left Panel (Profile Details) -->
      <div class="card" style="flex:1;min-width:300px">
        <h3>Your Profile</h3>
        <p><strong>Email:</strong> <?=htmlspecialchars($student['email'])?></p>
        <p><strong>Phone:</strong> <?=htmlspecialchars($student['phone'] ?: 'Not added')?></p>
        <p><strong>Enrolled Course:</strong> <?=htmlspecialchars($student['course_enrolled'] ?: 'Not selected')?></p>
        <p><strong>Joined:</strong> <?=htmlspecialchars($student['created_at'])?></p>

        <a href="edit-profile.php" class="btn btn-primary" style="margin-top:15px;display:inline-block">Edit Profile</a>
        <a href="change-password.php" class="btn btn-ghost" style="margin-top:10px;display:inline-block">Change Password</a>
        <a href="certificates.php" class="btn btn-ghost" style="margin-top:10px;display:inline-block">Certificates</a>
        <a href="attendance.php" class="btn btn-ghost" style="margin-top:10px;display:inline-block">Attendance</a>
      </div>

      <!-- Right Panel (Progress Chart) -->
      <div class="card" style="flex:1;min-width:300px">
        <h3>Your Learning Progress</h3>
        <p class="muted" style="margin-bottom:10px">Track your overall progress here.</p>

        <canvas id="progressChart" style="max-width:100%;height:260px"></canvas>

        <script>
          const ctx = document.getElementById('progressChart').getContext('2d');
          new Chart(ctx, {
              type: 'doughnut',
              data: {
                  labels: <?= json_encode($labels) ?>,
                  datasets: [{
                      label: 'Progress %',
                      data: <?= json_encode($values) ?>,
                      backgroundColor: [
                          'rgba(124,92,255,0.9)',
                          'rgba(34,211,238,0.9)',
                          'rgba(124,200,255,0.85)'
                      ],
                      borderWidth: 0
                  }]
              },
              options: {
                  plugins: {
                      legend: { position: 'bottom' }
                  },
                  cutout: '70%',
                  maintainAspectRatio: false
              }
          });
        </script>
      </div>

    </div>

  </section>

</main>

</body>
</html>
