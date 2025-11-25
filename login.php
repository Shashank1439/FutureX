<?php
// login.php
session_start();
require_once __DIR__ . '/assets/php/db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $err = 'Please fill both fields.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password, status FROM futurex_students WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            $err = 'Invalid email or password.';
        } elseif ($user['status'] !== 'active') {
            $err = 'Account inactive. Contact admin.';
        } else {
            $_SESSION['student_id'] = (int)$user['id'];
            $_SESSION['student_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/><title>Login — FutureX</title><link rel="stylesheet" href="assets/css/styles.css"></head>
<body class="theme-dark">
<?php include __DIR__ . '/assets/php/header_snippet.php'; ?>
<main class="container" style="padding-top:28px">
  <section class="card animate-up" style="max-width:700px;margin:0 auto">
    <h1>Student Login</h1>
    <?php if ($err): ?><div class="notice error"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post" class="contact-form" novalidate>
      <div class="form-grid">
        <label>Email*<input type="email" name="email" required></label>
        <label class="full">Password*<input type="password" name="password" required></label>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Login</button>
        <a class="btn btn-ghost" href="register.php">Create account</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>
