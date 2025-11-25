<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About FutureX — Building Tomorrow, Today</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="theme-dark">

<?php include "assets/php/header_snippet.php"; ?>

<main class="container" style="padding-top:30px">

  <h1 class="section-title">About FutureX Training Center</h1>
  <p class="section-lead">
    We build the future of learning by combining hands-on labs, real projects, and modern teaching methods.
  </p>

  <section class="card animate-up" style="margin-top:20px;">
    <h2>🚀 Our Mission</h2>
    <p class="muted">
      FutureX is dedicated to transforming students into job-ready professionals through practical training  
      in DevOps, Full-Stack Development, and VFX.
    </p>

    <h2 style="margin-top:20px;">🎯 What Makes Us Different?</h2>
    <ul class="muted">
      <li>✔ Project-based learning — no theory-only classes</li>
      <li>✔ Real DevOps pipelines & cloud labs</li>
      <li>✔ VFX showreel guidance for studio-ready portfolios</li>
      <li>✔ Resume, mock interviews & placement support</li>
      <li>✔ Mentorship from developers & artists working in the industry</li>
      <li>✔ Batch limit to maintain 1:1 focus</li>
    </ul>

    <h2 style="margin-top:20px;">📈 Our Vision</h2>
    <p class="muted">
      To create India’s most practical tech training ecosystem where students build skills that directly  
      translate into high-paying jobs and successful freelance careers.
    </p>

  </section>

</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <p class="muted">© <span id="year"></span> FutureX Training Center — Shaping Skills for Tomorrow</p>
    <nav class="footer-nav muted">
      <a href="privacy.php">Privacy</a>
      <a href="terms.php">Terms</a>
      <a href="contact.php">Contact</a>
    </nav>
  </div>
</footer>

</body>
</html>
