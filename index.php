<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect('dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ExportEase — Simplify Your Export Process</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .floating-shape {
      position: absolute;
      border-radius: 50%;
      opacity: 0.06;
      animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(10deg); }
    }
    .hero-section {
      background: linear-gradient(135deg, #0a3d62 0%, #1a5276 55%, #0d6e8a 100%);
      min-height: 100vh;
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    .how-section { padding: 80px 60px; background: #fff; }
    .process-steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 0;
      max-width: 1000px;
      margin: 40px auto 0;
      position: relative;
    }
    .process-steps::before {
      content: '';
      position: absolute;
      top: 28px;
      left: 10%;
      right: 10%;
      height: 2px;
      background: linear-gradient(90deg, var(--pink), var(--teal));
    }
    .process-step { text-align: center; padding: 0 16px; }
    .process-num {
      width: 56px; height: 56px;
      border-radius: 50%;
      background: var(--navy);
      color: #fff;
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 900;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
      position: relative;
      z-index: 1;
      box-shadow: 0 0 0 6px #fff;
    }
    .process-num.pink { background: var(--pink); }
    .process-num.teal { background: var(--teal); }
    .process-num.gold { background: var(--gold); }
    .process-step h4 { font-size: 15px; color: var(--navy); margin-bottom: 6px; }
    .process-step p { font-size: 13px; color: var(--muted); }
    .cta-section {
      background: linear-gradient(135deg, var(--pink) 0%, #c2185b 100%);
      padding: 70px 60px;
      text-align: center;
      color: #fff;
    }
    .cta-section h2 { font-size: 42px; margin-bottom: 14px; }
    .cta-section p { font-size: 18px; opacity: 0.85; margin-bottom: 30px; }
    .footer-bar {
      background: var(--dark);
      color: rgba(255,255,255,0.5);
      padding: 24px 60px;
      text-align: center;
      font-size: 13px;
    }
  </style>
</head>
<body style="background:#fff;">

<!-- Hero -->
<section class="hero-section">
  <!-- Floating shapes -->
  <div class="floating-shape" style="width:400px;height:400px;background:#e84393;top:-100px;right:-100px;"></div>
  <div class="floating-shape" style="width:200px;height:200px;background:#00b4d8;bottom:50px;left:-60px;animation-delay:2s;"></div>
  <div class="floating-shape" style="width:150px;height:150px;background:#f4a261;top:30%;left:15%;animation-delay:4s;"></div>

  <!-- Nav -->
  <nav class="hero-nav" style="position:relative;z-index:10;">
    <div style="display:flex;align-items:center;gap:10px;">
      <div style="width:38px;height:38px;background:var(--pink);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;">🚢</div>
      <span style="font-family:'Syne',sans-serif;font-size:22px;font-weight:900;color:#fff;">ExportEase</span>
    </div>
    <div style="display:flex;gap:12px;align-items:center;">
      <a href="login.php" style="color:rgba(255,255,255,0.75);font-size:14px;font-weight:500;">Sign In</a>
      <a href="register.php" class="btn btn-pink btn-hero" style="padding:10px 24px;font-size:14px;">Get Started Free</a>
    </div>
  </nav>

  <!-- Hero content -->
  <div class="hero-content" style="position:relative;z-index:10;">
    <div>
      <div class="hero-badge">🌍 Pakistan's #1 Export Guidance Platform</div>
      <h1 class="hero-title">Export Anything,<br><span>Anywhere</span> — Easily</h1>
      <p class="hero-sub">Select your product and destination country. Get instant export guidance, cost calculations, and auto-generated documents in minutes.</p>
      <div class="hero-btns">
        <a href="register.php" class="btn btn-pink btn-hero">🚀 Start Free Today</a>
        <a href="login.php" class="btn btn-hero" style="background:rgba(255,255,255,0.15);color:#fff;border:1.5px solid rgba(255,255,255,0.3);">Sign In →</a>
      </div>
      <div style="margin-top:32px;display:flex;gap:28px;justify-content:center;flex-wrap:wrap;">
        <div style="text-align:center;color:rgba(255,255,255,0.8);">
          <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:900;">10+</div>
          <div style="font-size:12px;opacity:0.6;">Products</div>
        </div>
        <div style="text-align:center;color:rgba(255,255,255,0.8);">
          <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:900;">12+</div>
          <div style="font-size:12px;opacity:0.6;">Countries</div>
        </div>
        <div style="text-align:center;color:rgba(255,255,255,0.8);">
          <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:900;">3</div>
          <div style="font-size:12px;opacity:0.6;">Document Types</div>
        </div>
        <div style="text-align:center;color:rgba(255,255,255,0.8);">
          <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:900;">100%</div>
          <div style="font-size:12px;opacity:0.6;">Free to Start</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="features-section">
  <div style="text-align:center;max-width:600px;margin:0 auto 48px;">
    <h2 style="font-size:38px;color:var(--navy);margin-bottom:12px;">Everything you need to export</h2>
    <p style="color:var(--muted);font-size:16px;">Stop wasting time on paperwork and guesswork. ExportEase handles the complexity so you can focus on your business.</p>
  </div>
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon">📋</div>
      <h3>Smart Export Guide</h3>
      <p>Get a personalized, step-by-step export process based on your specific product and destination country combination.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">💰</div>
      <h3>Cost Calculator</h3>
      <p>Know exactly what you'll pay — product cost, export duties, taxes, and shipping — before you commit to any deal.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📄</div>
      <h3>Document Generator</h3>
      <p>Auto-generate Commercial Invoices, Packing Lists, and Export Declaration Forms with one click. Print-ready instantly.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">🌍</div>
      <h3>Country-Specific Rules</h3>
      <p>Know exactly which documents are mandatory for each country. Never get rejected at customs again.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📦</div>
      <h3>Product Database</h3>
      <p>10+ major Pakistani export products with HS codes, pricing, and pre-configured export rules for key markets.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📊</div>
      <h3>Export History</h3>
      <p>Track all your past export calculations, download documents anytime, and monitor your export activity.</p>
    </div>
  </div>
</section>

<!-- How it works -->
<section class="how-section">
  <div style="text-align:center;max-width:600px;margin:0 auto;">
    <h2 style="font-size:38px;color:var(--navy);margin-bottom:12px;">How It Works</h2>
    <p style="color:var(--muted);font-size:16px;">Get your complete export guide in under 2 minutes.</p>
  </div>
  <div class="process-steps">
    <div class="process-step">
      <div class="process-num">1</div>
      <h4>Select Product</h4>
      <p>Choose from our product catalog with HS codes</p>
    </div>
    <div class="process-step">
      <div class="process-num pink">2</div>
      <h4>Choose Country</h4>
      <p>Pick your destination market from 12+ countries</p>
    </div>
    <div class="process-step">
      <div class="process-num teal">3</div>
      <h4>Get Your Guide</h4>
      <p>Receive costs, steps, and required documents</p>
    </div>
    <div class="process-step">
      <div class="process-num gold">4</div>
      <h4>Download Docs</h4>
      <p>Generate and print all export documents instantly</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Ready to simplify your exports?</h2>
  <p>Join hundreds of Pakistani exporters who use ExportEase every day.</p>
  <a href="register.php" class="btn btn-hero" style="background:#fff;color:var(--pink);">Create Free Account →</a>
</section>

<div class="footer-bar">
  &copy; <?= date('Y') ?> ExportEase — Built for Pakistani Exporters &bull; Powered by PHP & MySQL
</div>

</body>
</html>
