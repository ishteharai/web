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
<meta name="copyright" content="© 2026 IshteharAI. All rights reserved." />

<title>Home | Ishtehar AI</title>
<link rel="icon" href="favicon.png">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Google Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<!-- Materialize CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link href="style.css" rel="stylesheet">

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
        <li><a href="backup/contribute">Contribute</a></li>
        <li><a href="logout">Logout</a></li>
      <?php else: ?>
        <li><a href="login">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
<div class="container" style="max-width:800px; margin:20px auto;">
  <div class="card blue-grey darken-4 white-text" style="position:relative; padding:15px 20px; border-radius:12px;">
    <span style="font-size:1.2rem; font-weight:500;">
      Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>! ðŸ‘‹
    </span>
    <button class="btn-flat white-text" style="position:absolute; top:10px; right:10px;" onclick="this.parentElement.style.display='none';">
      <i class="material-icons">close</i>
    </button>
  </div>
</div>
<?php endif; ?>



<section class="hero">
  <div class="container">
    <h5>Ishtehar AI is a student-run research project exploring how AI can strengthen governance and support political stakeholders.</h5>
    <p class="grey-text text-lighten-1">
      We experiment with political datasets, machine learning tools, and open-source methods to produce clear, transparent insights.
    </p>

    <a href="contribute" class="btn-large grey lighten-4 black-text z-depth-2">
      <i class="material-icons left">edit</i>Contribute
    </a>
  </div>
</section>

<section class="section" id="what-we-do">
  <div class="container">
    <div class="center">
      <h2 class="section-title">What We Do</h2>
      <p class="grey-text text-lighten-1" style="max-width:720px;margin:auto;">
        Our work focuses on building trustworthy political data and using AI-driven methods to support research, transparency, and evidence-based decision-making.
      </p>
    </div>

   <div class="row what-row">
  <!-- STEP 1 -->
  <div class="col s12 m4">
    <div class="what-card">
      <span class="step-number">01</span>
      <i class="material-icons">dataset</i>
      <h5>Data Collection & Validation</h5>
      <p class="grey-text">
        We collect political and electoral data, verify sources, remove inconsistencies,
        and structure datasets for reliable analysis and reuse.
      </p>
    </div>
  </div>

  <!-- STEP 2 -->
  <div class="col s12 m4">
    <div class="what-card">
      <span class="step-number">02</span>
      <i class="material-icons">analytics</i>
      <h5>Research & Computational Analysis</h5>
      <p class="grey-text">
        Using data science and machine learning techniques, we examine how AI influences political campaigns, elections, and governance outcomes.
      </p>
    </div>
  </div>

  <!-- STEP 3 -->
  <div class="col s12 m4">
    <div class="what-card">
      <span class="step-number">03</span>
      <i class="material-icons">memory</i>
      <h5>Open-Source Tools for Governance</h5>
      <p class="grey-text">
        We are developing open-source AI tools aimed at improving political research workflows and supporting informed decision-making for stakeholders.
      </p>
    </div>
  </div>
</div>


<section class="section" id="technologies">
  <div class="container center">
    <h2 class="section-title">Technologies We Use</h2>

    <div class="row tech-grid">
      <?php
      $tech = [
        "python-original.svg"=>"Python",
        "tensorflow-original.svg"=>"TensorFlow",
        "git-original.svg"=>"Git",
        "pytorch-original.svg"=>"PyTorch",
        "numpy-original.svg"=>"NumPy",
        "pandas-original.svg"=>"Pandas",
        "plotly-original.svg"=>"Plotly",
        "matplotlib-original.svg"=>"Matplotlib",
        "php-original-02.svg"=>"PHP",
        "javascript-original.svg"=>"JavaScript"
      ];
      foreach ($tech as $img=>$name):
      ?>
      <div class="col s6 m3">
        <div class="tech-card-animated">
          <span class="tech-glow"></span>
          <img src="assets/technologies/<?= $img ?>" alt="<?= $name ?>">
          <p><?= $name ?></p>
        </div>
      </div>
      <?php endforeach; ?>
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
