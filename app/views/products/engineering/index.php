<?php
// Set page title & meta variables (you can change these per page)
$pageTitle = "Engineering Solutions";
$metaDescription = "Precision components & engineering solutions by Sinvictus. CNC turning, grinding, milling, VMC, drilling and full lifecycle manufacturing from raw material to finished parts for defence, aerospace, automotive and industrial customers.";
$metaKeywords = "precision components, CNC turning, grinding, milling, VMC, precision manufacturing, engineering solutions, sinvictus, precision parts, aerospace components, defence manufacturing, industrial machining";
$canonical = "https://www.sinvictus.com/engineering-solutions";
$ogImage = "https://www.sinvictus.com/assets/images/hero-eng.png";
$siteName = "Sinvictus";
$companyName = "S Invictus";
$phone = "+91 96549 56890";
$email = "info@sinvictus.com";
$address = "C-5, Ashok Vihar, Phase-I, New Delhi - 110052";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Dynamic title -->
  <title><?= !empty($pageTitle) ? htmlspecialchars($pageTitle) . " | " . htmlspecialchars($siteName) : htmlspecialchars($siteName) ?></title>

  <!-- Primary SEO -->
  <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>" />
  <meta name="keywords" content="<?= htmlspecialchars($metaKeywords) ?>" />
  <meta name="author" content="<?= htmlspecialchars($companyName) ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>" />

  <!-- Social / Open Graph -->
  <meta property="og:locale" content="en_US" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="<?= htmlspecialchars($siteName) ?>" />
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle . ' | ' . $siteName) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>" />
  <meta property="og:url" content="<?= htmlspecialchars($canonical) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>" />
  <meta property="og:image:alt" content="Sinvictus Engineering Solutions - precision component manufacturing" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle . ' | ' . $siteName) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription) ?>" />
  <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>" />

  <!-- Mobile -->
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="format-detection" content="telephone=no" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="./assets/images/favicon.png">

  <!-- JSON-LD structured data: Organization + Service + BreadcrumbList -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [{
          "@type": "Organization",
          "@id": "https://www.sinvictus.com/#organization",
          "name": "<?= htmlspecialchars($companyName) ?>",
          "url": "https://www.sinvictus.com/",
          "logo": "https://www.sinvictus.com/assets/images/logo.png",
          "email": "<?= htmlspecialchars($email) ?>",
          "telephone": "<?= htmlspecialchars($phone) ?>",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "C-5, Ashok Vihar, Phase-I",
            "addressLocality": "New Delhi",
            "postalCode": "110052",
            "addressCountry": "IN"
          }
        },
        {
          "@type": "Service",
          "@id": "https://www.sinvictus.com/engineering-solutions#service",
          "name": "Precision Components Manufacturing",
          "serviceType": "Precision machining, CNC turning, grinding, milling, VMC",
          "provider": {
            "@id": "https://www.sinvictus.com/#organization"
          },
          "areaServed": "IN",
          "description": "End-to-end precision components manufacturing including CNC turning, grinding, milling, and finishing for aerospace, defence, automotive and industrial customers."
        },
        {
          "@type": "BreadcrumbList",
          "itemListElement": [{
              "@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "https://www.sinvictus.com/"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "Engineering Solutions",
              "item": "<?= htmlspecialchars($canonical) ?>"
            }
          ]
        }
      ]
    }
  </script>

  <!-- Styles & icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="./assets/css/eng-style.css" />
</head>

<body>

  <?php include __DIR__ . "/includes/header.php"; ?>

  <main class="main">

    <section class="hero">
      <div class="wrapper blr">
        <div class="left">
          <h1>Best precision components manufacturer</h1>
          <p>Advancing precision mechanics through our innovative technology</p>
          <button class="animated-button">Get quote now</button>
        </div>
        <div class="right"></div>
      </div>
    </section>

    <section class="trust-section btb">
      <div class="trusted">
        <h1 class="section-title">TRUSTED BY THE COMPANIES</h1>
        <div class="logo-container">
          <div class="logos" aria-hidden="true">a</div>
          <div class="logos" aria-hidden="true">b</div>
          <div class="logos" aria-hidden="true">c</div>
          <div class="logos" aria-hidden="true">d</div>
        </div>
      </div>
    </section>

    <section class="btb" id="components">
      <div class="components-container">
        <div class="components-content">
          <h1 class="section-title">Precision Components Manufacturing</h1>
          <p class="section-description">Engineered with accuracy and consistency</p>
        </div>
        <div class="components">
          <div class="components-img"><img src="./assets/images/part1.png" alt="Precision turned part example" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part2.png" alt="High-precision milled component" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part3.png" alt="Finished assembly component" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part4.png" alt="Grinding process part" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part5.png" alt="CNC machined component" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part6.png" alt="Close-up of precision machining" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part7.png" alt="Aerospace component example" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part8.png" alt="Defense industry component" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part9.png" alt="Quality inspection of part" loading="lazy"></div>
          <div class="components-img"><img src="./assets/images/part10.png" alt="Finished precision part" loading="lazy"></div>
        </div>
        <button class="animated-button">Get quote now</button>
      </div>
    </section>

    <section id="capabilities">
      <div class="machine-container blr btb">
        <!-- Main Heading -->
        <h1 class="section-title">Our Machine Capabilities</h1>
        <p class="section-description">Precision Meets Power</p>

        <div class="content-section">
          <!-- Left Side: Text and Buttons -->
          <div class="left-panel">
            <div class="intro-text">
              <h2>Raw material to refined masterpiece</h2>
              <p>
                Our workshop is a symphony of high-performance machines and masterful hands. Each cut, turn and grind is a testament to decades of know-how and relentless innovation. Here’s what fuels our unmatched quality.
              </p>
            </div>

            <!-- Buttons Grid -->
            <div id="button-grid" class="button-grid">
              <button class="capability-button active-button">CNC Turning</button>
              <button class="capability-button">Grinding</button>
              <button class="capability-button">VMC Roughing</button>
              <button class="capability-button">Milling</button>
              <button class="capability-button">Drilling</button>
              <button class="capability-button">Cutting</button>
            </div>
          </div>

          <!-- Right Side: Image Box -->
          <div class="right-panel">
            <div class="image-box">
              <img id="display-image" src="./assets/images/milling.jpg" alt="Vertical milling machine in operation" class="display-image" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="hww-container" id="hww">
      <div class="hww"></div>
    </section>

    <section id="contact" class="blr btb">
      <div class="contact-section">
        <div class="contact-content">
          <!-- Left side: Form -->
          <div class="contact-form-panel">
            <div class="contact-text">
              <h2>Let Us Assist You...</h2>
              <p>Please help us with the information below; our expert will reach you shortly.</p>
            </div>

            <form class="contact-form" action="./contact/submit" method="POST" aria-labelledby="contact-form-heading">
              <input type="text" name="name" placeholder="Name" required aria-required="true" />
              <input type="text" name="contact" placeholder="Email/Phone" required aria-required="true" />
              <textarea name="project" placeholder="Message" rows="4" style="grid-column: span 2;" required aria-required="true"></textarea>
              <button type="submit" class="contact-submit-btn">Submit</button>
            </form>
          </div>

          <!-- Right side: Image -->
          <div class="contact-image-panel">
            <img src="./assets/images/eng-contact.jpg" alt="Contact our engineering team for quotes" loading="lazy" />
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
      <div class="container blr">
        <div class="footer-grid">
          <!-- Company Info / Logo -->
          <div class="footer-section">
            <h4><?= htmlspecialchars($companyName) ?></h4>
            <p>Crafting precision parts with excellence and innovation since 2000.</p>
          </div>

          <!-- Quick Links -->
          <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="./">Home</a></li>
              <li><a href="#components">Components</a></li>
              <li><a href="#capabilities">Capabilities</a></li>
              <li><a href="#hww">How we work</a></li>
            </ul>
          </div>

          <!-- Contact Us -->
          <div class="footer-section">
            <h4>Contact Us</h4>
            <p><i class="ri-map-pin-fill" aria-hidden="true"></i> <?= htmlspecialchars($address) ?></p>
            <p><i class="ri-mail-fill" aria-hidden="true"></i> <a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></p>
            <p><i class="ri-phone-fill" aria-hidden="true"></i> <a href="tel:<?= htmlspecialchars($phone) ?>"><?= htmlspecialchars($phone) ?></a></p>
          </div>
        </div>

        <!-- Social Media and Copyright -->
        <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #56998fff;">
          <div class="social-links" aria-label="Social links">
            <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
          <div style="font-size: 0.75rem; color: #b6fff4; margin-top: 1rem;">
            © <?= date('Y') ?> <?= htmlspecialchars($companyName) ?>. All Rights Reserved.
          </div>
        </div>
      </div>
    </footer>
  </main>

  <script src="./assets/js/eng.js"></script>

</body>

</html>
