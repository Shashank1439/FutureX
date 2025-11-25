<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>FutureX Training Center — DevOps · Full-Stack · VFX</title>
  <meta name="description" content="FutureX Training Center — Shaping Skills for Tomorrow. Practical training in DevOps, Full-Stack Development and VFX with projects, mentorship and placements.">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script defer src="assets/js/scripts.js"></script>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="theme-dark">

  <!-- HEADER -->
  <header class="site-header">
    <div class="container header-inner">

      <!-- LOGO -->
      <a class="brand" href="index.php" aria-label="FutureX Training Center">
        <img src="assets/images/future-logo.png" 
             alt="FutureX Logo"
             style="width:52px;height:52px;border-radius:12px;object-fit:cover;box-shadow:0 4px 14px rgba(0,0,0,0.45)">
        <div class="brand-text">
          <span class="name">FutureX</span>
          <span class="sub">Training Center</span>
        </div>
      </a>

      <!-- NAVIGATION -->
      <nav class="nav" id="main-nav">
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="about.php">About</a>

        <?php if (empty($_SESSION['student_id'])): ?>
          <!-- NOT LOGGED IN -->
          <a href="login.php" class="btn-ghost">Login</a>
          <a href="register.php" class="cta">Register</a>
        <?php else: ?>
          <!-- LOGGED IN -->
          <a href="dashboard.php">Dashboard</a>
          <a href="logout.php" class="btn-ghost">Logout</a>
        <?php endif; ?>

        <a href="contact.php" class="cta">Enroll</a>
      </nav>

      <!-- MOBILE MENU TOGGLE -->
      <button class="nav-toggle" aria-label="Toggle menu" id="navToggle">
        <span class="hamburger"></span>
      </button>

    </div>
  </header>

  <!-- ANIMATED BACKGROUND -->
  <div id="particles"></div>

  <main>

    <!-- HERO SECTION -->
    <section class="hero">
      <div class="container hero-grid">

        <!-- LEFT HERO -->
        <div class="hero-left">
          <h1 class="eyebrow">FutureX • Shaping Skills for Tomorrow</h1>

          <h2 class="hero-title">
            Learn. Build. Launch — 
            <span class="accent">DevOps</span>, 
            <span class="accent">Full-Stack</span>, 
            <span class="accent">VFX</span>
          </h2>

          <p class="lead">
            Project-driven classes, live infra labs & portfolio-grade VFX showreels.
            Become fully job-ready with practical, industry-level skills.
          </p>

          <div class="hero-ctas">
            <a href="courses.php" class="btn btn-primary">View Courses</a>
            <a href="contact.php" class="btn btn-ghost">Book Free Counselling</a>
          </div>

          <ul class="trustline">
            <li><strong class="counter" data-target="120">0</strong> Projects</li>
            <li><strong class="counter" data-target="98">0</strong>% Placement Support</li>
            <li><strong class="counter" data-target="25">0</strong> Mentors</li>
          </ul>
        </div>

        <!-- RIGHT HERO -->
        <div class="hero-right">

          <!-- Next Batch Card -->
          <div class="card hero-card">
            <div class="card-inner">
              <h3>Next Batch</h3>
              <p><strong>Starts:</strong> <span id="nextBatchDate">Dec 1, 2025</span></p>
              <div class="progress">
                <div class="progress-bar" style="width:62%"></div>
              </div>
              <p class="muted">Seats filling fast — limited small batches.</p>
              <a href="contact.php" class="btn btn-primary mt">Reserve Spot</a>
            </div>
          </div>

          <!-- Feature Icons -->
          <div class="features-grid">
            <div class="feature card mini">
              <div class="icon">⚙️</div>
              <div>
                <h4>Hands-on Labs</h4>
                <p class="muted">Real pipelines & infra</p>
              </div>
            </div>

            <div class="feature card mini">
              <div class="icon">💼</div>
              <div>
                <h4>Placement Prep</h4>
                <p class="muted">Interviews + resume</p>
              </div>
            </div>

            <div class="feature card mini">
              <div class="icon">🎬</div>
              <div>
                <h4>Showreels</h4>
                <p class="muted">Industry-standard VFX</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- FEATURED TRACKS -->
    <section class="container cards-section">
      <h2 class="section-title">Featured Tracks</h2>
      <p class="section-lead">Choose a focused skill path with hands-on projects.</p>

      <div class="cards-grid">

        <!-- DEVOPS -->
        <article class="course-card animate-up">
          <div class="tag">DevOps</div>
          <h3>DevOps Engineer Track</h3>
          <p>Linux, Docker, Kubernetes, Terraform, CI/CD & monitoring.</p>
          <div class="card-footer">
            <a href="featured-tracks.php#devops" class="link">Details →</a>
            <a href="contact.php" class="btn-sm">Enroll</a>
          </div>
        </article>

        <!-- FULL-STACK -->
        <article class="course-card animate-up">
          <div class="tag">Full-Stack</div>
          <h3>Full-Stack Development</h3>
          <p>React, Node, APIs, databases & deployment workflows.</p>
          <div class="card-footer">
            <a href="featured-tracks.php#fullstack" class="link">Details →</a>
            <a href="contact.php" class="btn-sm">Enroll</a>
          </div>
        </article>

        <!-- VFX -->
        <article class="course-card animate-up">
          <div class="tag">VFX</div>
          <h3>VFX & Motion Graphics</h3>
          <p>Compositing, Blender, AE & showreel creation.</p>
          <div class="card-footer">
            <a href="featured-tracks.php#vfx" class="link">Details →</a>
            <a href="contact.php" class="btn-sm">Enroll</a>
          </div>
        </article>

      </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="container testimonial-section">
      <h2 class="section-title">What our learners say</h2>

      <div class="testimonials">
        <blockquote class="testimonial card">
          <p>"The DevOps track gave me real exposure — I cracked an SRE job in 2 months."</p>
          <footer>- Asha, SRE</footer>
        </blockquote>

        <blockquote class="testimonial card">
          <p>"My VFX showreel helped me land freelance gigs instantly."</p>
          <footer>- Raj, VFX Artist</footer>
        </blockquote>
      </div>
    </section>

    <!-- CTA -->
    <section class="container cta-section">
      <div class="cta-card card">
        <h3>Ready to level up?</h3>
        <p>Book a free counselling session today.</p>
        <a href="contact.php" class="btn btn-primary">Book Free Counselling</a>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <p class="muted">© <span id="year"></span> FutureX Training Center — Building Tomorrow, Today.</p>

      <nav class="footer-nav muted">
        <a href="privacy.php">Privacy</a>
        <a href="terms.php">Terms</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </footer>

</body>
</html>
