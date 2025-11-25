<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Featured Tracks — FutureX</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="theme-dark">

<?php include "assets/php/header_snippet.php"; ?>

<main class="container">

  <h1 class="section-title">Featured Tracks</h1>

  <section id="devops" class="card" style="margin-top:20px;">
    <h2>DevOps Engineer Track</h2>
    <p>Linux, Shell Scripting, Git, Docker, Kubernetes, Terraform, Jenkins, Monitoring.</p>
  </section>

  <section id="fullstack" class="card" style="margin-top:20px;">
    <h2>Full-Stack Web Development</h2>
    <p>React, Node.js, MongoDB, REST, GraphQL, Unit Testing and Deployment.</p>
  </section>

  <section id="vfx" class="card" style="margin-top:20px;">
    <h2>VFX & Motion Design</h2>
    <p>After Effects, Blender, Compositing and Showreel Production.</p>
  </section>

</main>

</body>
</html>
