<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>About Us · BiteWise</title>
  
  <!-- Font & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, sans-serif;
      background: #fbf9f4;
      color: #1e2a2f;
      line-height: 1.5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    :root {
      --primary-deep: #1e4a3b;
      --primary-fresh: #3a7b5c;
      --primary-light: #e6f0ea;
      --accent-gold: #d9a84b;
      --accent-gold-light: #fef9ee;
      --cream: #fbf9f4;
      --cream-dark: #f0ede6;
      --charcoal: #1e2a2f;
      --gray-muted: #5e7178;
      --gray-soft: #f0ede8;
      --shadow-card: 0 12px 30px rgba(0,0,0,0.05);
      --radius-card: 24px;
      --radius-btn: 60px;
      --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 28px;
      width: 100%;
    }

    /* ----- buttons ----- */
    .btn-primary {
      background: var(--primary-deep);
      border: 1px solid transparent;
      color: white;
      font-weight: 600;
      padding: 12px 28px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.15);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    .btn-primary:hover {
      background: #143b2e;
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(30, 74, 59, 0.22);
      color: white;
    }

    .btn-secondary {
      background: white;
      border: 1px solid #d0d7d3;
      color: var(--charcoal);
      font-weight: 600;
      padding: 12px 28px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    .btn-secondary:hover {
      background: var(--gray-soft);
      border-color: #b0bbb5;
      color: var(--charcoal);
    }

    /* ----- navigation bar ----- */
    .navbar {
      background: rgba(251, 249, 244, 0.95);
      backdrop-filter: blur(10px);
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      padding: 16px 0;
    }
    .navbar .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .logo {
      font-weight: 800;
      font-size: 1.5rem;
      color: var(--primary-deep);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      letter-spacing: -0.02em;
    }
    .logo i {
      color: var(--accent-gold);
    }
    .nav-links {
      display: flex;
      gap: 32px;
      align-items: center;
    }
    .nav-links a {
      text-decoration: none;
      color: var(--charcoal);
      font-weight: 500;
      font-size: 0.95rem;
      transition: color 0.2s;
    }
    .nav-links a:hover,
    .nav-links a.active {
      color: var(--primary-deep);
      font-weight: 700;
    }
    .nav-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .hamburger {
      display: none;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: var(--primary-deep);
      cursor: pointer;
    }

    .mobile-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0; right: 0;
      background: #fbf9f4;
      border-bottom: 1px solid rgba(0,0,0,0.08);
      padding: 20px 28px;
      flex-direction: column;
      gap: 16px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .mobile-menu.active { display: flex; }

    /* ----- page header hero ----- */
    .about-hero {
      padding: 56px 0 40px;
      text-align: center;
      background: linear-gradient(180deg, rgba(230, 240, 234, 0.4) 0%, rgba(251, 249, 244, 0) 100%);
      border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .page-title {
      font-size: 2.6rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.03em;
      margin-bottom: 12px;
    }
    .page-subtitle {
      font-size: 1.15rem;
      color: var(--gray-muted);
      max-width: 720px;
      margin: 0 auto 28px;
      line-height: 1.6;
    }

    /* ----- why bitewise feature grid ----- */
    .section-title {
      font-size: 2rem;
      font-weight: 800;
      color: var(--primary-deep);
      text-align: center;
      margin-bottom: 8px;
      letter-spacing: -0.02em;
    }
    .section-sub {
      text-align: center;
      color: var(--gray-muted);
      font-size: 1.05rem;
      margin-bottom: 40px;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 28px;
      margin-bottom: 60px;
    }
    .feature-item {
      background: white;
      border-radius: var(--radius-card);
      padding: 32px 24px;
      box-shadow: var(--shadow-card);
      border: 1px solid rgba(0,0,0,0.03);
      transition: var(--transition);
      text-align: left;
    }
    .feature-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 35px rgba(0,0,0,0.08);
    }
    .feature-item i {
      font-size: 2.2rem;
      color: var(--primary-deep);
      background: var(--primary-light);
      width: 58px;
      height: 58px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }
    .feature-item h4 {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--charcoal);
      margin-bottom: 8px;
    }
    .feature-item p {
      color: var(--gray-muted);
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /* ----- interactive role ecosystem tabs ----- */
    .ecosystem-section {
      background: #ffffff;
      border-radius: var(--radius-card);
      padding: 40px;
      box-shadow: var(--shadow-card);
      border: 1px solid var(--cream-dark);
      margin-bottom: 60px;
    }
    .role-tabs {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-bottom: 32px;
      flex-wrap: wrap;
    }
    .role-tab-btn {
      background: var(--cream);
      border: 1px solid var(--cream-dark);
      padding: 10px 24px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--gray-muted);
      cursor: pointer;
      transition: var(--transition);
    }
    .role-tab-btn.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
    }
    .role-content-panel {
      display: none;
      animation: fadeIn 0.3s ease;
    }
    .role-content-panel.active {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      align-items: center;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .role-info h3 {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 12px;
    }
    .role-info p {
      color: var(--gray-muted);
      font-size: 0.98rem;
      line-height: 1.6;
      margin-bottom: 20px;
    }
    .role-list {
      list-style: none;
    }
    .role-list li {
      padding: 8px 0;
      font-size: 0.95rem;
      color: var(--charcoal);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .role-badge-box {
      background: var(--cream);
      border-radius: 20px;
      padding: 32px;
      text-align: center;
      border: 1px solid var(--cream-dark);
    }
    .role-badge-box i {
      font-size: 3.5rem;
      color: var(--accent-gold);
      margin-bottom: 14px;
    }

    /* ----- interactive FAQ accordion ----- */
    .faq-section {
      max-width: 840px;
      margin: 0 auto 60px;
    }
    .faq-item {
      background: #ffffff;
      border: 1px solid var(--cream-dark);
      border-radius: 16px;
      margin-bottom: 14px;
      overflow: hidden;
      box-shadow: var(--shadow-card);
      transition: var(--transition);
    }
    .faq-question {
      padding: 20px 24px;
      font-weight: 700;
      font-size: 1.05rem;
      color: var(--primary-deep);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      user-select: none;
    }
    .faq-question i {
      transition: transform 0.3s ease;
      color: var(--accent-gold);
    }
    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
      padding: 0 24px;
      color: var(--gray-muted);
      font-size: 0.95rem;
      line-height: 1.6;
    }
    .faq-item.open .faq-answer {
      max-height: 200px;
      padding: 0 24px 20px;
    }
    .faq-item.open .faq-question i {
      transform: rotate(180deg);
    }

    /* ----- CTA section ----- */
    .cta-section {
      text-align: center;
      background: linear-gradient(135deg, var(--primary-deep) 0%, #123026 100%);
      color: white;
      padding: 60px 28px;
      border-radius: var(--radius-card);
      margin-bottom: 60px;
      box-shadow: 0 20px 40px rgba(30,74,59,0.2);
    }
    .cta-section h2 {
      font-size: 2.2rem;
      font-weight: 800;
      margin-bottom: 12px;
    }
    .cta-section p {
      color: rgba(255,255,255,0.85);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto 28px;
    }

    /* ----- role registration modal ----- */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(30, 42, 47, 0.65);
      z-index: 200;
      backdrop-filter: blur(6px);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-overlay.active { display: flex; }
    .role-modal {
      background: white;
      padding: 40px;
      border-radius: var(--radius-card);
      max-width: 480px;
      width: 100%;
      text-align: center;
    }

    /* ----- footer ----- */
    .footer {
      background: #1e2a2f;
      color: #e4ebe7;
      padding: 50px 0 30px;
      margin-top: auto;
    }
    .footer .container {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr;
      gap: 40px;
    }
    .footer-logo {
      font-weight: 800;
      font-size: 1.5rem;
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
    }
    .footer-col h4 {
      color: white;
      margin-bottom: 16px;
      font-weight: 700;
    }
    .footer-col a {
      color: #a4b4ac;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      transition: color 0.2s;
    }
    .footer-col a:hover { color: white; }
    .footer-bottom {
      text-align: center;
      border-top: 1px solid #2d3b41;
      padding-top: 24px;
      margin-top: 40px;
      font-size: 0.85rem;
      color: #7b8e85;
    }

    @media (max-width: 768px) {
      .nav-links, .nav-actions { display: none; }
      .hamburger { display: block; }
      .page-title { font-size: 2rem; }
      .role-content-panel.active { grid-template-columns: 1fr; }
      .footer .container { grid-template-columns: 1fr; gap: 30px; }
    }
  </style>
</head>
<body>

  <!-- NAVIGATION BAR -->
  <nav class="navbar">
    <div class="container">
      <a href="{{ url('/') }}" class="logo">
        <i class="fas fa-leaf"></i> BiteWise
      </a>
      
      <div class="nav-links">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('recipes') }}">Recipes</a>
        <a href="{{ route('diet-plans') }}">Diet Plans</a>
        <a href="{{ route('about') }}" class="active">About</a>
      </div>

      <div class="nav-actions">
        @auth
          <a href="{{ url('/dashboard') }}" class="btn-secondary" style="padding:10px 24px; font-size:0.9rem;">
            <i class="fas fa-user-circle"></i> Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" style="font-weight:600; text-decoration:none; color:var(--charcoal); padding: 8px 12px;">Login</a>
          <button class="btn-primary get-started-btn" style="padding: 10px 24px; font-size: 0.9rem;">Get Started</button>
        @endauth
      </div>

      <button class="hamburger" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>

      <!-- Mobile Drawer -->
      <div class="mobile-menu" id="mobileMenu">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('recipes') }}">Recipes</a>
        <a href="{{ route('diet-plans') }}">Diet Plans</a>
        <a href="{{ route('about') }}">About</a>
        @auth
          <a href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}" style="color:var(--primary-deep); font-weight:700;">Get Started</a>
        @endauth
      </div>
    </div>
  </nav>

  <!-- PAGE HERO -->
  <header class="about-hero">
    <div class="container">
      <h1 class="page-title">Nourish with Purpose</h1>
      <p class="page-subtitle">BiteWise is the accredited culinary platform uniting health-conscious food explorers, registered dietitians, and master chefs under one transparent ecosystem.</p>
    </div>
  </header>

  <!-- MAIN CONTENT CONTAINER -->
  <main class="container" style="padding-top:40px;">
    
    <!-- WHY BITEWISE CORE PILLARS -->
    <section id="why-bitewise">
      <h2 class="section-title">Why BiteWise?</h2>
      <p class="section-sub">A community built for authentic recipes, nutritional transparency, and verified contributors</p>
      
      <div class="feature-grid">
        <div class="feature-item">
          <i class="fas fa-search"></i>
          <h4>Discover Recipes</h4>
          <p>From passionate home cooks and accredited culinary masters with full macro breakdowns.</p>
        </div>

        <div class="feature-item">
          <i class="fas fa-clipboard-list"></i>
          <h4>Tailored Diet Plans</h4>
          <p>Calorie targets and meal-wise breakdowns calibrated for your personal wellness goals.</p>
        </div>

        <div class="feature-item">
          <i class="fas fa-user-check"></i>
          <h4>Trusted Contributors</h4>
          <p>Admin-approved authors, clinical nutritionists, and certified chefs guaranteeing recipe quality.</p>
        </div>

        <div class="feature-item">
          <i class="fas fa-star"></i>
          <h4>Rate & Review</h4>
          <p>Honest ratings, culinary notes, and community feedback from registered food seekers.</p>
        </div>

        <div class="feature-item">
          <i class="fas fa-chart-pie"></i>
          <h4>100% Macro Transparency</h4>
          <p>Accurate protein, carbohydrate, fat, and calorie tracking for every single protocol.</p>
        </div>

        <div class="feature-item">
          <i class="fas fa-shield-halved"></i>
          <h4>Admin Verification & Security</h4>
          <p>Multi-level administrative oversight guaranteeing platform safety and quality assurance.</p>
        </div>
      </div>
    </section>

    <!-- INTERACTIVE ROLE ECOSYSTEM TABS -->
    <section class="ecosystem-section">
      <h2 class="section-title">The BiteWise Ecosystem</h2>
      <p class="section-sub">Empowering three distinct user roles with specialized tools and workflows</p>

      <div class="role-tabs">
        <button class="role-tab-btn active" onclick="switchRoleTab('seeker', this)">
          <i class="fas fa-heart"></i> Food Seekers
        </button>
        <button class="role-tab-btn" onclick="switchRoleTab('contributor', this)">
          <i class="fas fa-pen-nib"></i> Contributors
        </button>
        <button class="role-tab-btn" onclick="switchRoleTab('admin', this)">
          <i class="fas fa-user-shield"></i> Administrators
        </button>
      </div>

      <!-- SEEKER PANEL -->
      <div class="role-content-panel active" id="role-seeker">
        <div class="role-info">
          <h3>Empowering Food Explorers</h3>
          <p>Seekers enjoy instant, zero-friction access to explore accredited culinary creations, customize daily calorie targets, and track nutrition goals.</p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Instant self-registration with zero waiting period</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Save favorite recipes & meal protocols</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Submit ratings and reviews on dishes</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Personalize daily target calories & macros</li>
          </ul>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-utensils"></i>
          <h4 style="font-size:1.2rem; color:var(--primary-deep);">Food Explorer Access</h4>
          <p style="color:var(--gray-muted); font-size:0.9rem; margin-top:6px;">Instant registration for all food enthusiasts.</p>
        </div>
      </div>

      <!-- CONTRIBUTOR PANEL -->
      <div class="role-content-panel" id="role-contributor">
        <div class="role-info">
          <h3>Accredited Creators & Chefs</h3>
          <p>Contributors are vetted culinary professionals and certified dietitians authorized to publish recipes, diet plans, and health protocols.</p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Request contributor access via simple form</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Publish recipes & meal plans with full macro data</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Contributor Studio dashboard for content management</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Build reputation through community ratings</li>
          </ul>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-award"></i>
          <h4 style="font-size:1.2rem; color:var(--primary-deep);">Verified Creator Studio</h4>
          <p style="color:var(--gray-muted); font-size:0.9rem; margin-top:6px;">Subject to administrative request review.</p>
        </div>
      </div>

      <!-- ADMIN PANEL -->
      <div class="role-content-panel" id="role-admin">
        <div class="role-info">
          <h3>Platform Quality & Governance</h3>
          <p>Administrators govern the platform, verify contributor credentials, oversee public content quality, and enforce security policies.</p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Approve or reject pending contributor applications</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Suspend or reactivate contributor accounts</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Monitor platform activity with export functionality</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Full security and user management controls</li>
          </ul>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-shield-alt"></i>
          <h4 style="font-size:1.2rem; color:var(--primary-deep);">Administrator Governance</h4>
          <p style="color:var(--gray-muted); font-size:0.9rem; margin-top:6px;">Ensures maximum trust and recipe safety.</p>
        </div>
      </div>
    </section>

    <!-- INTERACTIVE FAQ ACCORDION -->
    <section class="faq-section">
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p class="section-sub">Got questions about BiteWise? We've got answers.</p>

      <div class="faq-item open">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>How are BiteWise contributors verified?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          When an author requests contributor access, BiteWise administrators evaluate their qualifications, culinary experience, and submitted credentials before granting publishing permissions.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>Are recipe macronutrients accurate?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes! Every recipe published on BiteWise undergoes macro verification against standardized ingredient nutritional databases to guarantee reliable calorie, protein, carb, and fat breakdowns.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>Is BiteWise free for Food Seekers?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Absolutely. Food Seekers can register instantly at zero cost to browse recipes, save favorites, follow diet plans, and submit community ratings.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>How do I request Contributor access?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Simply select "Request Contributor Access" during registration. Fill in your culinary credentials and experience, and an administrator will review your application.
        </div>
      </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
      <h2>Ready to discover better food choices?</h2>
      <p>Join thousands of food seekers and accredited contributors on BiteWise today.</p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <button class="btn-accent get-started-btn"><i class="fas fa-rocket"></i> Get Started</button>
        <a href="{{ route('login') }}" class="btn-secondary" style="background:transparent; color:white; border-color:rgba(255,255,255,0.4);"><i class="fas fa-sign-in-alt"></i> Sign In</a>
      </div>
    </section>

  </main>

  <!-- ROLE SELECTION MODAL -->
  <div class="modal-overlay" id="roleModalOverlay">
    <div class="role-modal">
      <h3 style="font-size:1.6rem; color:var(--primary-deep); margin-bottom:12px;">Join BiteWise</h3>
      <p style="color:#5e7178; margin-bottom:28px; font-size:0.95rem;">Choose how you want to use BiteWise today.</p>
      
      <div style="display:flex; flex-direction:column; gap:16px;">
        <a href="{{ route('register') }}" class="btn-primary" style="justify-content:center;">
          <i class="fas fa-user-plus"></i> Join as Seeker (Instant Access)
        </a>
        <a href="{{ route('register') }}?role=contributor" class="btn-secondary" style="justify-content:center;">
          <i class="fas fa-pen-nib"></i> Request Contributor Access
        </a>
        <a href="{{ route('login') }}" style="color:var(--gray-muted); font-weight:600; font-size:0.88rem; text-decoration:underline; margin-top:8px;">
          Already have an account? Log In
        </a>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div>
        <a href="{{ url('/') }}" class="footer-logo">
          <i class="fas fa-leaf" style="color:var(--accent-gold);"></i> BiteWise
        </a>
        <p style="color:#a4b4ac; font-size:0.9rem; max-width:320px;">Better food, better habits. The accredited recipe & diet plan platform.</p>
      </div>

      <div class="footer-col">
        <h4>Navigation</h4>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('recipes') }}">Explore Recipes</a>
        <a href="{{ route('diet-plans') }}">Diet Plans</a>
        <a href="{{ route('about') }}">About Us</a>
      </div>

      <div class="footer-col">
        <h4>Account</h4>
        @auth
          <a href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Register</a>
        @endauth
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        &copy; {{ date('Y') }} BiteWise Inc. All rights reserved.
      </div>
    </div>
  </footer>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    function switchRoleTab(role, btnEl) {
      document.querySelectorAll('.role-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.role-content-panel').forEach(p => p.classList.remove('active'));
      
      if (btnEl) btnEl.classList.add('active');
      const panel = document.getElementById(`role-${role}`);
      if (panel) panel.classList.add('active');
    }

    function toggleFaq(el) {
      const item = el.closest('.faq-item');
      item.classList.toggle('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Mobile Menu
      const mobileBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('active');
        });
      }

      // Get Started buttons
      document.querySelectorAll('.get-started-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          document.getElementById('roleModalOverlay').classList.add('active');
        });
      });

      // Overlay clicks
      const overlay = document.getElementById('roleModalOverlay');
      if (overlay) {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) overlay.classList.remove('active');
        });
      }
    });
  </script>
</body>
</html>
