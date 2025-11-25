<?php
session_start();
require_once __DIR__.'/assets/php/db.php';
if (empty($_SESSION['student_id'])) { header('Location: login.php'); exit; }
$studentId = (int)$_SESSION['student_id'];
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$current || !$new || !$confirm) $err = 'Fill all fields.';
    elseif ($new !== $confirm) $err = 'New passwords do not match.';
    elseif (strlen($new) < 6) $err = 'New password must be at least 6 chars.';
    else {
        $stm = $pdo->prepare("SELECT password FROM futurex_students WHERE id = ?");
        $stm->execute([$studentId]);
        $row = $stm->fetch();
        if (!$row || !password_verify($current, $row['password'])) {
            $err = 'Current password incorrect.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $u = $pdo->prepare("UPDATE futurex_students SET password = ? WHERE id = ?");
            $u->execute([$hash, $studentId]);
            $msg = 'Password updated.';
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Change Password — FutureX</title><link rel="stylesheet" href="assets/css/styles.css"></head><body class="theme-dark">
<?php include __DIR__.'/assets/php/header_snippet.php'; ?>
<main class="container" style="padding-top:28px">
  <section class="card" style="max-width:700px;margin:auto">
    <h1>Change Password</h1>
    <?php if ($err): ?><div class="notice error"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <?php if ($msg): ?><div class="notice success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <form method="post" class="contact-form">
      <div class="form-grid">
        <label>Current password<input type="password" name="current" required></label>
        <label class="full">New password<input type="password" name="new" required></label>
        <label class="full">Confirm new password<input type="password" name="confirm" required></label>
      </div>
      <div class="form-actions"><button class="btn btn-primary" type="submit">Change Password</button></div>
    </form>
  </section>
</main>
</body></html>
