<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact — FutureX Training Center</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="theme-dark">

<?php include "assets/php/header_snippet.php"; ?>

<main class="container">

  <h1 class="section-title">Book Free Counselling</h1>
  <p class="section-lead">We will reach out to you within 24 hours.</p>

  <form class="contact-form card" method="post" action="send_message.php">
    <div class="form-grid">
      <label>Name
        <input type="text" name="name" required>
      </label>

      <label>Email
        <input type="email" name="email" required>
      </label>

      <label>Phone
        <input type="text" name="phone">
      </label>

      <label class="full">Message
        <textarea name="message" rows="5"></textarea>
      </label>
    </div>

    <button class="btn btn-primary" style="margin-top:10px;">Submit</button>
  </form>

</main>

</body>
</html>
