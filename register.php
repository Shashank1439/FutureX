<?php
// register.php
session_start();
require_once __DIR__ . '/assets/php/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!$name || !$email || !$password) {
        $errors[] = 'Please fill name, email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM futurex_students WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered. Please login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO futurex_students (name,email,password,phone,course_enrolled) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $phone ?: null, $course ?: null]);
            $success = true;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Register — FutureX</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="theme-dark">
<?php include __DIR__ . '/assets/php/header_snippet.php'; ?>
<main class="container" style="padding-top:28px">
  <section class="card animate-up" style="max-width:900px;margin:0 auto">
    <h1>Student Register</h1>

    <?php if ($success): ?>
      <div class="notice success">Account created. <a href="login.php">Login here</a>.</div>
    <?php endif; ?>

    <?php if ($errors): foreach($errors as $err): ?>
      <div class="notice error"><?=htmlspecialchars($err)?></div>
    <?php endforeach; endif; ?>

    <form method="post" class="contact-form" novalidate>
      <div class="form-grid">
        <label>Name*<input type="text" name="name" required></label>
        <label>Email*<input type="email" name="email" required></label>
        <label>Phone<input type="text" name="phone"></label>
        <label>Course
          <select name="course">
            <option value="">-- choose --</option>
            <option>DevOps Engineer Track</option>
            <option>Full-Stack Web Development</option>
            <option>VFX & Motion Design</option>
          </select>
        </label>
        <label class="full">Password*<input type="password" name="password" minlength="6" required></label>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Register</button>
        <a class="btn btn-ghost" href="login.php">Already have an account? Login</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>
