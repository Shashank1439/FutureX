<?php
session_start();
require_once __DIR__.'/assets/php/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if (!$user || !$pass) $err = 'Fill both fields';
    else {
        $stm = $pdo->prepare("SELECT id,username,password FROM admin_users WHERE username = ?");
        $stm->execute([$user]);
        $a = $stm->fetch();
        if (!$a) $err = 'Invalid credentials';
        else {
            // The seeded admin password is plain 'adminpass'. If you changed to hashed, adjust here.
            $valid = ($a['password'] === $pass) || password_verify($pass, $a['password']);
            if (!$valid) $err = 'Invalid credentials';
            else {
                $_SESSION['admin_id'] = $a['id'];
                $_SESSION['admin_user'] = $a['username'];
                header('Location: admin_dashboard.php'); exit;
            }
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login — FutureX</title><link rel="stylesheet" href="assets/css/styles.css"></head><body class="theme-dark">
<main class="container" style="padding-top:60px">
  <section class="card" style="max-width:480px;margin:auto">
    <h1>Admin Login</h1>
    <?php if ($err): ?><div class="notice error"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post">
      <label>Username<input type="text" name="username"></label>
      <label class="full">Password<input type="password" name="password"></label>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Login</button>
      </div>
    </form>
  </section>
</main>
</body></html>
