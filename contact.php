<?php
session_start();
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<meta name="keywords" content="Ishtehar AI, political data, political research, civic technology, AI in politics, Bangladesh politics" />
<meta name="description" content="Ishtehar AI is a student-run research project exploring how AI can strengthen governance and support political stakeholders" />
<meta name="author" content="Ishtehar AI Team" />
<meta name="copyright" content="© 2026 Ishtehar AI. All rights reserved." />

<title>Contact | Ishtehar AI</title>
<link rel="icon" href="favicon.png">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<!-- Materialize CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link href="style.css" rel="stylesheet">

<style>

.section-title {
  font-size: 2.2rem;
  font-weight: 700;
  margin-bottom: 20px;
}

.card {
  background: #1e1e1e;
  border-radius: 16px;
  padding: 30px 25px;
}

input, textarea {
  background: #1e1e1e !important;
  color: #e0e0e0 !important;
  border: 1px solid #333 !important;
  border-radius: 8px !important;
}

input:focus, textarea:focus {
  border-color: #90caf9 !important;
  box-shadow: 0 0 5px #90caf9 !important;
}

label {
  color: #b0b0b0 !important;
}

textarea {
  min-height: 150px;
  
}

.btn-submit {
  background: #90caf9;
  color: #121212;
  font-weight: 600;
  border-radius: 12px;
  padding: 0 30px;
}


</style>
</head>

<body>

<nav>
  <div class="nav-wrapper container">
    <a href="https://ishteharai.org/" class="brand-logo">
      <img src="assets/ishteharailogo.svg" alt="Ishtehar AI Logo">
    </a>

    <ul class="right">
      <li><a href="https://ishteharai.org/">Home</a></li>
      <li><a href="people">People</a></li>
      <li><a href="contact">Contact</a></li>

      <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <li><a href="contribute">Contribute</a></li>
        <li><a href="logout">Logout</a></li>
      <?php else: ?>
        <li><a href="login">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<section class="section">
  <div class="container" style="max-width:700px;">
    <h2 class="section-title center">Contact Us</h2>

    <div class="card">
      <form action="https://formspree.io/f/mjgknlgn" method="POST">
        <div class="input-field">
          <input id="name" type="text" name="name" required>
          <label for="name">Full Name</label>
        </div>

        <div class="input-field">
          <input id="email" type="email" name="email" required>
          <label for="email">Email Address</label>
        </div>

        <div class="input-field">
          <input id="subject" type="text" name="subject">
          <label for="subject">Subject</label>
        </div>

        <div class="input-field">
          <textarea id="message" name="message"></textarea>
          <label for="message">Message</label>
        </div>

        <div class="center" style="margin-top:20px;">
          <button type="submit" class="btn btn-submit">Send Message</button>
        </div>
      </form>
    </div>
  </div>
</section>

<footer>
  <div class="footer-wrapper">
    <div class="container center">
      <p class="footer-note">
        We are a team of university students working on this project with full-time commitment. Any support is greatly appreciated.
      </p>
      <p class="grey-text">&copy; 2026 Ishtehar AI</p>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
