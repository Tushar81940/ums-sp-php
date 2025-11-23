<!DOCTYPE html>
<!--
  File: index.php
  Purpose: Public landing page / marketing page for the UMS-SP application.
  Notes: Includes vendor CSS (Bootstrap, Font Awesome) and simple frontend
  styles. This file is primarily presentational — server-side logic belongs
  in separate include files or controllers.
-->
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Modern User Management System with Advanced Features">
  <meta name="author" content="UMS-SP Team">

  <title>UMS-SP | Modern User Management System</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="css/scrolling-nav.css" rel="stylesheet">
  
  <!-- Custom Enhanced Styles -->
  <style>
    :root {
      --primary-color: #667eea;
      --secondary-color: #764ba2;
      --accent-color: #f093fb;
      --dark-color: #2c3e50;
      --light-color: #ecf0f1;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }
    
    .hero-section {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="1000,100 1000,0 0,100"/></svg>');
      background-size: cover;
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
    }
    
    .hero-content {
      position: relative;
      z-index: 2;
    }
    
    .hero-title {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      animation: fadeInUp 1s ease-out;
    }
    
    .hero-subtitle {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      opacity: 0.9;
      animation: fadeInUp 1s ease-out 0.2s both;
    }
    
    .feature-card {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 2rem;
      animation: fadeInUp 1s ease-out 0.4s both;
    }
    
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .feature-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      color: white;
      font-size: 2rem;
    }
    
    .btn-modern {
      background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
      border: none;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .btn-modern:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    
    .stats-section {
      background: var(--dark-color);
      color: white;
      padding: 4rem 0;
    }
    
    .stat-item {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      color: var(--accent-color);
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .floating-shapes {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }
    
    .shape {
      position: absolute;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
    }
    
    .shape:nth-child(1) { width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s; }
    .shape:nth-child(2) { width: 60px; height: 60px; top: 60%; left: 80%; animation-delay: 2s; }
    .shape:nth-child(3) { width: 100px; height: 100px; top: 80%; left: 20%; animation-delay: 4s; }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
  </style>

</head>

<body id="page-top">

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav" style="background: rgba(0,0,0,0.1); backdrop-filter: blur(10px);">
    <div class="container">
      <a class="navbar-brand js-scroll-trigger" href="#page-top">
        <i class="fas fa-users-cog mr-2"></i>UMS-SP
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#features"><i class="fas fa-star mr-1"></i>Features</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="#about"><i class="fas fa-info-circle mr-1"></i>About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="signup.php"><i class="fas fa-user-plus mr-1"></i>Sign Up</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="login.php"><i class="fas fa-sign-in-alt mr-1"></i>Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll-trigger" href="admin/"><i class="fas fa-shield-alt mr-1"></i>Admin</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section" id="page-top">
    <div class="floating-shapes">
      <div class="shape"></div>
      <div class="shape"></div>
      <div class="shape"></div>
    </div>
    <div class="container hero-content">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="hero-title text-white">Modern User Management System</h1>
          <p class="hero-subtitle text-white">Streamline your user management with our advanced, secure, and feature-rich platform built with PHP and modern web technologies.</p>
          <div class="mt-4">
            <a href="signup.php" class="btn btn-modern btn-lg text-white mr-3">
              <i class="fas fa-rocket mr-2"></i>Get Started
            </a>
            <a href="#features" class="btn btn-outline-light btn-lg js-scroll-trigger">
              <i class="fas fa-play mr-2"></i>Learn More
            </a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="text-center">
            <i class="fas fa-users-cog" style="font-size: 15rem; color: rgba(255,255,255,0.2);"></i>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center mb-5">
          <h2 class="display-4 font-weight-bold">Powerful Features</h2>
          <p class="lead text-muted">Everything you need to manage users effectively</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h4>Secure Authentication</h4>
            <p class="text-muted">Advanced security with encrypted passwords, session management, and secure login protocols.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-chart-line"></i>
            </div>
            <h4>Analytics Dashboard</h4>
            <p class="text-muted">Real-time user statistics, registration trends, and comprehensive reporting tools.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-users"></i>
            </div>
            <h4>User Management</h4>
            <p class="text-muted">Complete user lifecycle management with profiles, roles, and permission controls.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <h4>Responsive Design</h4>
            <p class="text-muted">Fully responsive interface that works perfectly on all devices and screen sizes.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-bell"></i>
            </div>
            <h4>Notifications</h4>
            <p class="text-muted">Real-time notifications and email alerts for important user activities and system events.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card text-center">
            <div class="feature-icon">
              <i class="fas fa-cogs"></i>
            </div>
            <h4>Easy Configuration</h4>
            <p class="text-muted">Simple setup and configuration with customizable settings and preferences.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-6">
          <div class="stat-item">
            <div class="stat-number">1000+</div>
            <h5>Active Users</h5>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="stat-item">
            <div class="stat-number">99.9%</div>
            <h5>Uptime</h5>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <h5>Support</h5>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="stat-item">
            <div class="stat-number">100%</div>
            <h5>Secure</h5>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-5 bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h2 class="display-4 font-weight-bold">About UMS-SP</h2>
          <p class="lead">Our User Management System with Student Portal is a comprehensive solution designed for educational institutions and organizations.</p>
          <div class="row mt-4">
            <div class="col-md-6">
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle text-success mr-3" style="font-size: 1.5rem;"></i>
                <span>Secure user authentication</span>
              </div>
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle text-success mr-3" style="font-size: 1.5rem;"></i>
                <span>Role-based access control</span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle text-success mr-3" style="font-size: 1.5rem;"></i>
                <span>Real-time analytics</span>
              </div>
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle text-success mr-3" style="font-size: 1.5rem;"></i>
                <span>Mobile responsive design</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="text-center">
            <img src="img/undraw_rocket.svg" alt="About UMS-SP" class="img-fluid" style="max-height: 400px;">
          </div>
        </div>
      </div>
    </div>
  </section>

  



  <!-- Footer -->
  <footer class="py-5 bg-dark">
    <div class="container">
      <!-- <p class="m-0 text-center text-white">Copyright &copy; PHPGurukul 2021</p> -->
    </div>
    <!-- /.container -->
  </footer>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Plugin JavaScript -->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom JavaScript for this theme -->
  <script src="js/scrolling-nav.js"></script>

</body>

</html>
