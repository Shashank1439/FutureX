<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Correct logo path
$logoPath = "assets/images/future-logo.png";

// Load student profile image if logged in
$profilePic = "assets/images/default-user.png";

if (!empty($_SESSION['student_id'])) {
    require_once __DIR__ . '/db.php';
    $stmt = $pdo->prepare("SELECT profile_image FROM futurex_students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $data = $stmt->fetch();

    if (!empty($data['profile_image']) && file_exists(__DIR__ . "/../../uploads/" . $data['profile_image'])) {
        $profilePic = "uploads/" . $data['profile_image'];
    }
}
?>
<header class="site-header">
  <div class="container header-inner">

    <!-- Logo -->
    <a class="brand" href="index.php">
      <img src="<?= $logoPath ?>" style="width:50px;height:50px;border-radius:12px;object-fit:cover">
      <div class="brand-text">
        <span class="name">FutureX</span>
        <span class="sub">Training Center</span>
      </div>
    </a>

    <!-- Navigation -->
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="courses.php">Courses</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>

      <?php if (empty($_SESSION['student_id'])): ?>
          <a href="login.php" class="btn-ghost">Login</a>
          <a href="register.php" class="cta">Register</a>
      <?php else: ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="edit-profile.php">Edit Profile</a>
          <a href="certificates.php">Certificates</a>
          <a href="attendance.php">Attendance</a>
          <a href="change-password.php">Change Password</a>
          <a href="logout.php" class="btn-ghost">Logout</a>

          <img src="<?= $profilePic ?>" 
            style="width:45px;height:45px;border-radius:50%;object-fit:cover;border:2px solid #7C5CFF;">
      <?php endif; ?>
    </nav>

  </div>
</header>
