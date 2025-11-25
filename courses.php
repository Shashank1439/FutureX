<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Courses — FutureX Training Center</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="theme-dark">

<?php include "assets/php/header_snippet.php"; ?>

<main class="container">
  <h1 class="section-title">Our Courses</h1>
  <p class="section-lead">Pick your learning track and start mastering real-world skills.</p>

  <div class="cards-grid">

    <article class="course-card">
      <div class="tag">DevOps</div>
      <h3>DevOps Engineer Track</h3>
      <p>Learn automation, Linux, CI/CD, Docker, Kubernetes & Terraform.</p>
      <div class="card-footer">
        <a href="featured-tracks.php#devops" class="link">Details →</a>
        <a href="contact.php" class="btn-sm">Enroll</a>
      </div>
    </article>

    <article class="course-card">
      <div class="tag">Full-Stack</div>
      <h3>Full-Stack Web Development</h3>
      <p>React, Node.js, databases, APIs, Git & cloud deployment.</p>
      <div class="card-footer">
        <a href="featured-tracks.php#fullstack" class="link">Details →</a>
        <a href="contact.php" class="btn-sm">Enroll</a>
      </div>
    </article>

    <article class="course-card">
      <div class="tag">VFX</div>
      <h3>VFX & Motion Graphics</h3>
      <p>Blender, AE, compositing & showreels.</p>
      <div class="card-footer">
        <a href="featured-tracks.php#vfx" class="link">Details →</a>
        <a href="contact.php" class="btn-sm">Enroll</a>
      </div>
    </article>

  </div>
</main>

</body>
</html>
