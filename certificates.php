<?php
session_start();
require_once __DIR__ . '/assets/php/db.php';
if (empty($_SESSION['student_id'])) { header('Location: login.php'); exit; }

$studentId = (int)$_SESSION['student_id'];
$msg = '';

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['certfile'])) {
    if ($_FILES['certfile']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['application/pdf','image/png','image/jpeg','image/webp'];
        $type = $_FILES['certfile']['type'];
        if (!in_array($type, $allowed)) {
            $msg = "Only PDF/JPG/PNG/WEBP files allowed.";
        } else {
            $fn = time() . '_' . basename($_FILES['certfile']['name']);
            $target = __DIR__ . "/uploads/" . $fn;
            if (move_uploaded_file($_FILES['certfile']['tmp_name'], $target)) {
                $title = trim($_POST['title'] ?? '');
                $ins = $pdo->prepare("INSERT INTO certificates (student_id,filename,title) VALUES (?, ?, ?)");
                $ins->execute([$studentId, $fn, $title ?: null]);
                $msg = "Certificate uploaded.";
            } else $msg = "Upload failed.";
        }
    } else {
        $msg = "Upload error.";
    }
}

// Fetch student's certificates
$stm = $pdo->prepare("SELECT id,filename,title,uploaded_at FROM certificates WHERE student_id = ? ORDER BY uploaded_at DESC");
$stm->execute([$studentId]);
$certs = $stm->fetchAll();
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Certificates — FutureX</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body class="theme-dark">
<?php include __DIR__.'/assets/php/header_snippet.php'; ?>
<main class="container" style="padding-top:28px">
  <section class="card" style="max-width:900px;margin:auto">
    <h1>Your Certificates</h1>
    <?php if ($msg): ?><div class="notice success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" style="display:flex;gap:12px;align-items:center">
      <input type="text" name="title" placeholder="Title (e.g. DevOps Capstone)" style="flex:1;padding:8px;border-radius:8px">
      <input type="file" name="certfile" required>
      <button class="btn btn-primary" type="submit">Upload</button>
    </form>

    <h3 style="margin-top:18px">Your uploads</h3>
    <ul>
      <?php foreach($certs as $c): ?>
        <li>
          <?=htmlspecialchars($c['title'] ?: $c['filename'])?> —
          <a href="uploads/<?=rawurlencode($c['filename'])?>" target="_blank">Download</a>
          <span class="muted"> (<?=htmlspecialchars($c['uploaded_at'])?>)</span>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</main>
</body></html>
