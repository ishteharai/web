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
<meta name="author" content="Ishtehar I Team" />
<meta name="copyright" content="© 2026 IshteharAI. All rights reserved." />

<title>People | Ishtehar AI</title>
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
/* TEAM / PEOPLE SECTION */
#people {
  background: #121212;
  padding-bottom: 60px;
}

.team-row {
  margin-top: 40px;
}


.team-row .col {
  padding-left: 12px;
  padding-right: 12px;
  margin-bottom: 24px;
}

.team-card {
  position: relative;
  background: #1e1e1e;
  border-radius: 18px;
  overflow: hidden;
  transition: transform 0.35s ease, box-shadow 0.35s ease;
  border: 1px solid rgba(255,255,255,0.05);
  text-align: center;
}

.team-card::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 18px;
  background: linear-gradient(120deg, #90caf9, #ffffff, #90caf9);
  opacity: 0;
  filter: blur(20px);
  transform: scale(1.1);
  transition: opacity 0.35s ease;
  pointer-events: none;
  z-index: 0;
}

.team-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.team-card:hover::before {
  opacity: 0.3;
}

.team-photo {
  width: 100%;
  border-radius: 50%;
  max-width: 150px;
  margin: 20px auto 10px auto;
  display: block;
  transition: transform 0.35s ease, filter 0.35s ease;
  position: relative;
  z-index: 1;
}

.team-card:hover .team-photo {
  transform: scale(1.08) translateY(-4px);
  filter: brightness(1.1);
}

.team-name {
  font-weight: 600;
  color: #e0e0e0;
  margin-bottom: 6px;
  position: relative;
  z-index: 1;
}

.team-role {
  font-size: 0.9rem;
  color: #b0b0b0;
  margin-bottom: 6px;
  position: relative;
  z-index: 1;
}

.team-university {
  font-size: 0.85rem;
  color: #909090;
  position: relative;
  z-index: 1;
}

/* Mobile refinement */
@media (max-width: 600px) {
  .team-card {
    padding: 20px 12px;
  }

  .team-photo {
    max-width: 120px;
  }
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

<section class="section" id="people">
  <div class="container">
    <h2 class="section-title center">Meet the Team</h2>

    <div class="row team-row">

      <!-- Sakhawat -->
      <div class="col s12 m6 l6">
        <div class="team-card">
          <img src="assets/people/sakhawath.jpg" alt="Sakhawat Hossain" class="team-photo">
          <div class="p-4">
            <h5 class="team-name mb-1">Sakhawat Hossain</h5>
            <p class="team-role mb-1">
              Undergraduate Student<br>
              Politics &amp; Governance
            </p>
            <p class="team-university mb-0">
              Gono Bishwabidyalay
            </p>
          </div>
        </div>
      </div>

      <!-- Nazat -->
     <div class="col s12 m6 l6">
        <div class="team-card">
          <img src="assets/people/nazat.jpg" alt="Nazat" class="team-photo">
          <div class="p-4">
            <h5 class="team-name mb-1">Nazat</h5>
            <p class="team-role mb-1">
              Undergraduate Student<br>
              Computer Science &amp; Engineering
            </p>
            <p class="team-university mb-0">
              Mawlana Bhasani Science and Technology University
            </p>
          </div>
        </div>
      </div>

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
