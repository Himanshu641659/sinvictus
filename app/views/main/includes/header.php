<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Dynamic Title -->
  <title><?= !empty($pageTitle) ? htmlspecialchars($pageTitle) . " | Sinvictus" : "Sinvictus" ?></title>


  <!-- Primary SEO Meta Tags -->
  <meta name="title" content="SINVICUTS | Smart GIS, CCTV Analytics, Business Intelligence & Engineering Solutions">
  <meta name="description" content="SINVICUTS provides advanced GIS solutions, AI-powered CCTV analytics, business intelligence dashboards, and engineering solutions that help enterprises operate smarter, safer, and more efficiently. Trusted across defence, infrastructure, utilities, manufacturing, and smart cities.">
  <meta name="keywords" content="GIS Solutions, CCTV Analytics, Business Analytics, Engineering Solutions, Smart Technology, Smart City Solutions, Industrial Automation, Data Intelligence, AI Surveillance, Geo Mapping, Spatial Data, Predictive Analytics, Asset Monitoring, Enterprise Technology Solutions, SINVICTUS">

  <!-- Robots -->
  <meta name="robots" content="index, follow">

  <!-- Canonical URL -->
  <link rel="canonical" href="https://www.sinvictus.com/" />

  <!-- Open Graph (Social Sharing) -->
  <meta property="og:title" content="SINVICUTS | Integrated Smart Technology Solutions for a Smarter Future">
  <meta property="og:description" content="Smarter. Safer. Faster. Delivering enterprise-grade GIS, CCTV analytics, business intelligence, and engineering solutions trusted across industries.">
  <meta property="og:image" content="https://www.sinvictus.com/assets/images/logo.png">
  <meta property="og:url" content="https://www.sinvictus.com/">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="SINVICUTS">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="SINVICUTS | Integrated Solutions for a Smarter Future">
  <meta name="twitter:description" content="Delivering GIS, CCTV analytics, business intelligence & engineering solutions designed for enterprise performance.">
  <meta name="twitter:image" content="https://www.sinvictus.com/assets/images/logo.png">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="./assets/images/favicon.png">

  <!-- Remix Icon CDN -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />

  <!-- Main CSS -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- Plyr CSS -->
  <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
  
  <!-- GSAP Libraries -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
</head>

<!-- Cursor DOM -->
<div class="gx-cursor" aria-hidden="true">
    <div class="gx-tip"></div>
    <div class="gx-halo"></div>
</div>

<body>
  <header class="site-header">
    <div class="nav-wrap">
      <a href="./" class="brand" aria-label="Homepage">
        <img src="./assets/images/logo.png" alt="Sinvictus" class="brand-logo" />
      </a>

      <!-- Desktop Nav -->
      <nav class="nav-desktop only-desktop" aria-label="Primary">
        <a href="#home">Products</a>
        <a href="#about">About</a>
        <a href="#case">Case Study</a>
      </nav>

      <!-- Desktop CTA -->
      <a href="#contact" class="hbtn only-desktop">
        <i class="ri-send-plane-line" aria-hidden="true"></i> Contact Us
      </a>

      <!-- Hamburger (Mobile) -->
      <button id="navToggle" class="hamburger"
        aria-expanded="false" aria-controls="mobileMenu" aria-label="Open menu">
        <i class="ri-menu-3-line" aria-hidden="true"></i>
      </button>
    </div>

    <!-- Mobile Fullscreen Menu -->
    <div id="mobileMenu" class="mobile-menu" aria-hidden="true" hidden>
      <div class="nav-mobile-open">
        <img src="./assets/images/logo.png" alt="">
        <button id="navClose" class="close-btn" aria-label="Close menu">
            <i class="ri-close-line" aria-hidden="true"></i>
        </button>
      </div>

      <nav class="nav-mobile" aria-label="Mobile">
        <a href="#home" class="mobile-link">Products</a>
        <a href="#about" class="mobile-link">About</a>
        <a href="#case" class="mobile-link">Case Study</a>
        <a href="#contact" class="mobile-link">Contact</a>
      </nav>

      <div class="mobile-meta">
        <a href="tel:+919654956890" class="meta-item">
            <i class="ri-phone-line"></i><span>+91 96549 56890</span>
        </a>
        <a href="mailto:sales@sandeepedgetech.com" class="meta-item">
            <i class="ri-mail-line"></i><span>sales@sandeepedgetech.com</span>
        </a>
      </div>
    </div>
  </header>

  <main class="page-content">
