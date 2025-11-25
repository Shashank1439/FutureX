<?php
session_start();
require_once __DIR__ . '/assets/php/db.php';
if (empty($_SESSION['student_id'])) { header('Location: login.php'); exit; }

$studentId = (int)$_SESSION['student_id'];
$msg = '';

// Handle punch (in / out)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['punch'])) {
    $type = ($_POST['punch'] === 'in') ? 'in' : 'out';
    $note = trim($_POST['note'] ?? null);
    $stm = $pdo->prepare("INSERT INTO attendance (student_id,type,note) VALUES (?, ?, ?)");
    $stm->execute([$studentId, $type, $note]);
    $msg = 'Punch recorded: ' . ($type === 'in' ? 'IN' : 'OUT');
}

// Fetch last 10 records
$stm = $pdo->prepare("SELECT type, ts, note FROM attendance WHERE student_id = ? ORDER BY ts DESC LIMIT 20");
$stm->execute([$studentId]);
$records = $stm->fetchAll();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Attendance — FutureX</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body class="theme-dark">
<?php include __DIR__.'/assets/php/header_snippet.php'; ?>
<main class="container" style="padding-top:28px">
  <section class="card" style="max-width:900px;margin:auto">
    <h1>Attendance — Punch In / Out</h1>
    <?php if ($msg): ?><div class="notice success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

    <form method="post" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <input type="text" name="note" placeholder="Optional note (e.g. 'Lab session')" style="flex:1;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04)">
      <button class="btn btn-primary" name="punch" value="in" type="submit">Punch In</button>
      <button class="btn btn-ghost" name="punch" value="out" type="submit">Punch Out</button>
    </form>

    <h3 style="margin-top:18px">Recent activity</h3>
    <table style="width:100%;border-collapse:collapse">
      <thead>
        <tr style="text-align:left;color:var(--muted)"><th>Type</th><th>Time</th><th>Note</th></tr>
      </thead>
      <tbody>
        <?php foreach($records as $r): ?>
          <tr>
            <td><?=htmlspecialchars(strtoupper($r['type']))?></td>
            <td><?=htmlspecialchars($r['ts'])?></td>
            <td><?=htmlspecialchars($r['note'])?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>
</body></html>
