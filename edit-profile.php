<?php
session_start();
if (empty($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/assets/php/db.php";

$studentId = $_SESSION['student_id'];
$msg = "";

// Fetch current data
$stmt = $pdo->prepare("SELECT name, phone, profile_image FROM futurex_students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

// Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    // Handle image upload
    if (!empty($_FILES['profile_image']['name'])) {
        $fileName = time() . "_" . basename($_FILES['profile_image']['name']);
        $targetPath = "uploads/" . $fileName;

        $allowed = ['image/png','image/jpeg','image/jpg','image/webp'];

        if (in_array($_FILES['profile_image']['type'], $allowed)) {
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {

                $update = $pdo->prepare("UPDATE futurex_students SET profile_image = ? WHERE id = ?");
                $update->execute([$fileName, $studentId]);

            } else {
                $msg = "Failed to upload image.";
            }
        } else {
            $msg = "Only PNG, JPG, JPEG, WEBP allowed.";
        }
    }

    // Update name & phone
    $u = $pdo->prepare("UPDATE futurex_students SET name = ?, phone = ? WHERE id = ?");
    $u->execute([$name, $phone, $studentId]);

    header("Location: edit-profile.php?updated=1");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Profile — FutureX</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="theme-dark">

<?php include __DIR__."/assets/php/header_snippet.php"; ?>

<main class="container" style="padding-top:30px">
  <section class="card" style="max-width:900px;margin:auto">

    <h1>Edit Profile</h1>

    <?php if (!empty($_GET['updated'])): ?>
      <div class="notice success">Profile updated successfully!</div>
    <?php endif; ?>

    <!-- Current Photo -->
    <div style="text-align:center;margin-bottom:20px">
      <?php
      $profilePhoto = $student['profile_image']
          ? "uploads/".$student['profile_image']
          : "assets/images/default-user.png";
      ?>
      <img src="<?=htmlspecialchars($profilePhoto)?>"
           style="width:130px;height:130px;border-radius:50%;object-fit:cover;border:3px solid #22D3EE;margin-bottom:12px;">
      <p class="muted">Your current profile photo</p>
    </div>

    <!-- Edit form -->
    <form method="post" enctype="multipart/form-data" class="contact-form">

      <div class="form-grid">
        <label>Name
          <input type="text" name="name" value="<?=htmlspecialchars($student['name'])?>" required>
        </label>

        <label>Phone
          <input type="text" name="phone" value="<?=htmlspecialchars($student['phone'])?>">
        </label>

        <label class="full">Upload New Profile Photo
          <input type="file" name="profile_image" accept="image/*">
        </label>
      </div>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Save Changes</button>
      </div>

    </form>

  </section>
</main>

</body>
</html>
