<?php
session_start();
require_once __DIR__.'/assets/php/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }

// fetch students
$stm = $pdo->query("SELECT id,name,email,phone,course_enrolled,status,created_at FROM futurex_students ORDER BY created_at DESC");
$students = $stm->fetchAll();

// attendance summary (last 24 hrs)
$att = $pdo->query("SELECT student_id, type, ts FROM attendance ORDER BY ts DESC LIMIT 100")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin — FutureX</title><link rel="stylesheet" href="assets/css/styles.css"></head><body class="theme-dark">
<header class="site-header"><div class="container header-inner">
  <div style="display:flex;align-items:center;gap:14px">
    <img src="/mnt/data/A_logo_for_&quot;FutureX_Training_Center&quot;_is_set_agains.png" style="width:48px;height:48px">
    <div><strong>Admin Panel</strong></div>
  </div>
  <nav style="display:flex;gap:12px"><a href="admin_dashboard.php">Students</a><a href="logout.php">Logout</a></nav>
</div></header>
<main class="container" style="padding-top:28px">
  <section class="card">
    <h1>Students (<?=count($students)?>)</h1>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr style="text-align:left;color:var(--muted)"><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?=htmlspecialchars($s['id'])?></td>
            <td><?=htmlspecialchars($s['name'])?></td>
            <td><?=htmlspecialchars($s['email'])?></td>
            <td><?=htmlspecialchars($s['course_enrolled'] ?: '-')?></td>
            <td><?=htmlspecialchars($s['status'])?></td>
            <td><?=htmlspecialchars($s['created_at'])?></td>
            <td>
              <form method="post" action="admin_actions.php" style="display:inline">
                <input type="hidden" name="student_id" value="<?=htmlspecialchars($s['id'])?>">
                <?php if ($s['status'] === 'active'): ?>
                  <button class="btn-sm" name="action" value="deactivate">Deactivate</button>
                <?php else: ?>
                  <button class="btn-sm" name="action" value="activate">Activate</button>
                <?php endif; ?>
                <button class="btn-sm" name="action" value="delete" onclick="return confirm('Delete student?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section class="card" style="margin-top:18px">
    <h2>Recent Attendance</h2>
    <table style="width:100%"><thead><tr style="color:var(--muted)"><th>Student ID</th><th>Type</th><th>Time</th></tr></thead><tbody>
    <?php foreach($att as $a): ?>
      <tr><td><?=htmlspecialchars($a['student_id'])?></td><td><?=htmlspecialchars($a['type'])?></td><td><?=htmlspecialchars($a['ts'])?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
  </section>
</main>
</body></html>
