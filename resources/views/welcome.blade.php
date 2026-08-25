<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BiteWise · Discover Better Recipes & Tailored Diet Plans</title>
  
  <!-- Font & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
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
    }

    :root {
      --primary-deep: #1e4a3b;
      --primary-fresh: #3a7b5c;
      --primary-light: #e6f0ea;
      --accent-gold: #d9a84b;
      --cream: #fbf9f4;
      --charcoal: #1e2a2f;
      --gray-soft: #f0ede8;
      --shadow-card: 0 12px 30px rgba(0,0,0,0.05);
      --radius-card: 28px;
      --radius-btn: 60px;
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 28px;
    }

    /* ----- buttons & cards ----- */
    .btn-primary {
      background: var(--primary-deep);
      border: none;
      color: white;
      font-weight: 600;
      padding: 14px 36px;
      border-radius: var(--radius-btn);
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.15);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      letter-spacing: -0.01em;
      border: 1px solid transparent;
      text-decoration: none;
    }
    .btn-primary:hover {
      background: #143b2e;
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(30, 74, 59, 0.2);
      color: white;
    }
    .btn-secondary {
      background: white;
      border: 1px solid #d0d7d3;
      color: var(--charcoal);
      font-weight: 600;
      padding: 14px 36px;
      border-radius: var(--radius-btn);
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s ease;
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
    .btn-accent {
      background: var(--accent-gold);
      border: none;
      color: #1e2a2f;
      font-weight: 700;
      padding: 14px 36px;
      border-radius: var(--radius-btn);
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(217, 168, 75, 0.25);
      text-decoration: none;
    }
    .btn-accent:hover {
      background: #cd9d3e;
      transform: translateY(-2px);
    }

    .card-soft {
      background: white;
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
      padding: 32px 28px;
      transition: 0.2s;
      border: 1px solid rgba(0,0,0,0.02);
    }

    /* ----- NAVIGATION ----- */
    .navbar {
      padding: 20px 0;
      background: rgba(251, 249, 244, 0.9);
      backdrop-filter: blur(6px);
      border-bottom: 1px solid rgba(0,0,0,0.03);
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .navbar .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .logo {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    .logo i {
      color: var(--accent-gold);
      font-size: 1.6rem;
    }
    .nav-links {
      display: flex;
      align-items: center;
      gap: 32px;
      font-weight: 500;
    }
    .nav-links a {
      text-decoration: none;
      color: var(--charcoal);
      font-size: 0.95rem;
      transition: 0.15s;
      border-bottom: 2px solid transparent;
      padding-bottom: 4px;
    }
    .nav-links a:hover {
      color: var(--primary-deep);
      border-bottom-color: var(--primary-fresh);
    }
    .nav-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .nav-actions .btn-primary {
      padding: 10px 24px;
      font-size: 0.9rem;
    }
    .hamburger {
      display: none;
      font-size: 1.8rem;
      background: none;
      border: none;
      color: var(--charcoal);
      cursor: pointer;
    }

    /* ----- HERO ----- */
    .hero {
      padding: 60px 0 70px;
      text-align: center;
    }
    .hero h1 {
      font-size: clamp(2.8rem, 7vw, 4.8rem);
      font-weight: 800;
      letter-spacing: -0.02em;
      line-height: 1.1;
      color: var(--charcoal);
      max-width: 900px;
      margin: 0 auto 24px;
    }
    .hero h1 span {
      background: linear-gradient(145deg, var(--primary-deep), var(--primary-fresh));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero p {
      font-size: 1.3rem;
      color: #3f4e54;
      max-width: 640px;
      margin: 0 auto 40px;
      font-weight: 400;
    }
    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 16px 20px;
    }
    .hero-actions .btn-primary {
      font-size: 1.1rem;
      padding: 16px 44px;
    }

    /* ----- role selection (get started modal) ----- */
    .role-overlay {
      background: rgba(0,0,0,0.35);
      backdrop-filter: blur(5px);
      position: fixed;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 999;
      padding: 24px;
      visibility: hidden;
      opacity: 0;
      transition: 0.25s ease;
    }
    .role-overlay.active {
      visibility: visible;
      opacity: 1;
    }
    .role-modal {
      background: white;
      max-width: 760px;
      width: 100%;
      border-radius: 40px;
      padding: 48px 40px;
      box-shadow: 0 40px 80px rgba(0,0,0,0.2);
      position: relative;
      transform: scale(0.95);
      transition: transform 0.25s ease;
    }
    .role-overlay.active .role-modal {
      transform: scale(1);
    }
    .role-modal h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 6px;
    }
    .role-modal .sub {
      color: #4f5f65;
      margin-bottom: 32px;
      font-size: 1.05rem;
    }
    .role-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    .role-card {
      background: var(--cream);
      border-radius: 28px;
      padding: 28px 24px;
      border: 2px solid transparent;
      transition: 0.15s;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .role-card:hover {
      border-color: var(--primary-fresh);
      background: white;
      box-shadow: var(--shadow-card);
    }
    .role-card h3 {
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .role-card p {
      color: #3f4e54;
      font-size: 0.95rem;
      margin-bottom: 20px;
      line-height: 1.45;
    }
    .role-card .btn-primary, .role-card .btn-secondary {
      width: 100%;
      justify-content: center;
    }
    .role-footer {
      margin-top: 28px;
      text-align: center;
      font-size: 0.95rem;
    }
    .role-footer a {
      color: var(--primary-deep);
      font-weight: 600;
      text-decoration: none;
      border-bottom: 1px dotted;
    }
    .close-modal {
      position: absolute;
      top: 20px;
      right: 28px;
      font-size: 1.8rem;
      background: none;
      border: none;
      cursor: pointer;
      color: #6a7c82;
    }

    /* ----- recipe/diet cards ----- */
    .discovery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 28px;
      margin: 32px 0 20px;
    }
    .food-card {
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: var(--shadow-card);
      transition: 0.2s;
      border: 1px solid rgba(0,0,0,0.03);
    }
    .food-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 36px rgba(0,0,0,0.08);
    }
    .food-card .mock-img {
      width: 100%;
      height: 180px;
      background: #e6eee8;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
    }
    .food-card .content {
      padding: 20px 22px 24px;
    }
    .food-card h4 {
      font-weight: 700;
      font-size: 1.15rem;
      margin-bottom: 4px;
    }
    .food-card .meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.85rem;
      color: #4f5f65;
      margin: 6px 0 12px;
    }
    .food-card .rating i {
      color: var(--accent-gold);
    }

    /* ----- feature grid ----- */
    .section-title {
      font-size: 2.2rem;
      font-weight: 700;
      margin: 60px 0 10px;
      text-align: center;
    }
    .section-sub {
      text-align: center;
      color: #4f5f65;
      font-size: 1.05rem;
      margin-bottom: 24px;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 28px;
      margin: 30px 0;
    }
    .feature-item {
      background: white;
      padding: 32px 24px;
      border-radius: 28px;
      text-align: center;
      box-shadow: var(--shadow-card);
      border: 1px solid rgba(0,0,0,0.02);
      transition: 0.2s;
    }
    .feature-item:hover {
      transform: translateY(-4px);
    }
    .feature-item i {
      font-size: 2.4rem;
      color: var(--primary-fresh);
      margin-bottom: 14px;
    }
    .feature-item h4 {
      font-size: 1.2rem;
      font-weight: 700;
      margin-bottom: 6px;
    }

    /* ----- footer ----- */
    .footer {
      background: #1e2a2f;
      color: #cbd5d0;
      padding: 60px 0 30px;
      margin-top: 80px;
    }
    .footer .container {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 40px;
    }
    .footer a {
      color: #cbd5d0;
      text-decoration: none;
      display: block;
      margin: 8px 0;
      transition: 0.15s;
    }
    .footer a:hover { color: white; }
    .footer .logo {
      color: white;
      margin-bottom: 12px;
    }

    /* Mobile Nav Drawer */
    .mobile-menu {
      display: none;
      width: 100%;
      padding-top: 16px;
      flex-direction: column;
      gap: 12px;
    }
    .mobile-menu.active {
      display: flex;
    }
    .mobile-menu a {
      text-decoration: none;
      color: var(--charcoal);
      font-weight: 500;
      padding: 8px 0;
    }

    /* ----- responsive ----- */
    @media (max-width: 900px) {
      .role-grid { grid-template-columns: 1fr; }
      .footer .container { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 700px) {
      .nav-links { display: none; }
      .nav-actions .btn-primary { display: none; }
      .hamburger { display: block; }
      .hero h1 { font-size: 2.4rem; }
      .role-modal { padding: 32px 20px; }
      .footer .container { grid-template-columns: 1fr; gap: 30px; }
    }
  </style>
</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar">
  <div class="container">
    <a href="{{ url('/') }}" class="logo">
      <i class="fas fa-leaf"></i> BiteWise
    </a>
    
    <div class="nav-links">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ route('recipes') }}">Recipes</a>
      <a href="{{ route('diet-plans') }}">Diet Plans</a>
      <a href="{{ route('about') }}">About</a>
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

<!-- HERO -->
<section class="hero container">
  <h1>Discover Better Recipes.<br><span>Build Better Eating Habits.</span></h1>
  <p>BiteWise lets you explore recipes & diet plans created by trusted contributors. Join a community that values real food.</p>
  <div class="hero-actions">
    <button class="btn-primary get-started-btn"><i class="fas fa-rocket"></i> Get Started</button>
    <a href="#recipes" class="btn-secondary"><i class="fas fa-utensils"></i> Explore Recipes</a>
  </div>
</section>

<!-- ROLE SELECTION MODAL (Get Started) -->
<div class="role-overlay" id="roleModal">
  <div class="role-modal">
    <button class="close-modal" id="closeRoleModal"><i class="fas fa-times"></i></button>
    <h2>Choose your path</h2>
    <p class="sub">How do you want to use BiteWise?</p>
    <div class="role-grid">
      <!-- Seeker Card -->
      <a href="{{ route('register', ['role' => 'seeker']) }}" class="role-card">
        <div>
          <h3><i class="fas fa-user" style="color:var(--primary-fresh);"></i> Seeker</h3>
          <p>Browse recipes & diet plans, rate and review content. Register instantly with zero waiting time.</p>
        </div>
        <span class="btn-primary">Join as Seeker &rarr;</span>
      </a>

      <!-- Contributor Card -->
      <a href="{{ route('register', ['role' => 'contributor']) }}" class="role-card">
        <div>
          <h3><i class="fas fa-pen-fancy" style="color:var(--accent-gold);"></i> Contributor</h3>
          <p>Create and publish your own recipes & diet plans. Submit your access request for administrator review.</p>
        </div>
        <span class="btn-secondary">Request Contributor Access &rarr;</span>
      </a>
    </div>
    <div class="role-footer">
      Already have an account? <a href="{{ route('login') }}" id="loginFromRole">Login here</a>
    </div>
  </div>
</div>

<!-- EXPLORE RECIPES -->
<section class="container" id="recipes">
  <h2 class="section-title">Explore Recipes</h2>
  <p class="section-sub">Discover chef-crafted, nutritionally balanced meals for every lifestyle</p>
  <div class="discovery-grid">
    <div class="food-card">
      <div class="mock-img">🥗</div>
      <div class="content">
        <h4>Mediterranean Quinoa Bowl</h4>
        <div class="meta">
          <span>340 kcal</span>
          <span class="rating"><i class="fas fa-star"></i> 4.8 (42)</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">By <strong>Anna K.</strong> (Dietitian)</p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Recipe</a>
      </div>
    </div>

    <div class="food-card">
      <div class="mock-img">🍲</div>
      <div class="content">
        <h4>Ginger Tofu Stir-Fry</h4>
        <div class="meta">
          <span>280 kcal</span>
          <span class="rating"><i class="fas fa-star"></i> 4.5 (27)</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">By <strong>Marcus R.</strong> (Chef)</p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Recipe</a>
      </div>
    </div>

    <div class="food-card">
      <div class="mock-img">🥑</div>
      <div class="content">
        <h4>Avocado Toast Deluxe</h4>
        <div class="meta">
          <span>210 kcal</span>
          <span class="rating"><i class="fas fa-star"></i> 4.9 (63)</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">By <strong>Elena V.</strong> (Nutritionist)</p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Recipe</a>
      </div>
    </div>

    <div class="food-card">
      <div class="mock-img">🫐</div>
      <div class="content">
        <h4>Berry Antioxidant Bowl</h4>
        <div class="meta">
          <span>195 kcal</span>
          <span class="rating"><i class="fas fa-star"></i> 4.9 (51)</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">By <strong>Chef David</strong></p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Recipe</a>
      </div>
    </div>
  </div>
</section>

<!-- DIET PLANS -->
<section class="container" id="diet-plans">
  <h2 class="section-title">Explore Diet Plans</h2>
  <p class="section-sub">Structured meal-wise diet plans designed for your wellness goals</p>
  <div class="discovery-grid">
    <div class="food-card">
      <div class="mock-img">📋</div>
      <div class="content">
        <h4>Keto Reset Plan</h4>
        <div class="meta">
          <span>Target: Low Carb</span>
          <span>1,800 kcal/day</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">5 meals/day · <span class="rating"><i class="fas fa-star"></i> 4.6</span></p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Plan</a>
      </div>
    </div>

    <div class="food-card">
      <div class="mock-img">🌱</div>
      <div class="content">
        <h4>Plant-Based 7-Day Cleanse</h4>
        <div class="meta">
          <span>Target: Vegan</span>
          <span>2,000 kcal/day</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">3 meals + snacks · <span class="rating"><i class="fas fa-star"></i> 4.8</span></p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Plan</a>
      </div>
    </div>

    <div class="food-card">
      <div class="mock-img">⚡</div>
      <div class="content">
        <h4>High Protein Muscle Fuel</h4>
        <div class="meta">
          <span>Target: Fitness</span>
          <span>2,400 kcal/day</span>
        </div>
        <p style="font-size:0.9rem; color:#3f4e54; margin-bottom: 14px;">4 power meals · <span class="rating"><i class="fas fa-star"></i> 4.9</span></p>
        <a href="{{ route('login') }}" class="btn-secondary" style="padding:8px 20px; font-size:0.85rem; width:100%; justify-content:center;">View Plan</a>
      </div>
    </div>
  </div>
</section>

<!-- WHY BITEWISE -->
<section class="container" id="about">
  <h2 class="section-title">Why BiteWise?</h2>
  <p class="section-sub">A community built for authentic recipes, nutritional transparency, and verified contributors</p>
  <div class="feature-grid">
    <div class="feature-item">
      <i class="fas fa-search"></i>
      <h4>Discover Recipes</h4>
      <p style="color:#3f4e54; font-size:0.95rem;">From passionate home cooks and culinary masters.</p>
    </div>
    <div class="feature-item">
      <i class="fas fa-clipboard-list"></i>
      <h4>Tailored Diet Plans</h4>
      <p style="color:#3f4e54; font-size:0.95rem;">Calorie targets and meal-wise breakdowns for your goals.</p>
    </div>
    <div class="feature-item">
      <i class="fas fa-user-check"></i>
      <h4>Trusted Contributors</h4>
      <p style="color:#3f4e54; font-size:0.95rem;">Admin-approved authors to guarantee recipe quality.</p>
    </div>
    <div class="feature-item">
      <i class="fas fa-star"></i>
      <h4>Rate & Review</h4>
      <p style="color:#3f4e54; font-size:0.95rem;">Honest ratings from registered food seekers.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="container" style="text-align:center; padding: 60px 0 30px;">
  <h2 style="font-size:2.4rem; font-weight:700;">Ready to discover better food choices?</h2>
  <p style="color:#3f4e54; font-size:1.1rem; margin-top:8px;">Join thousands of food seekers and contributors on BiteWise today.</p>
  <div style="display:flex; justify-content:center; gap:16px; margin-top:28px; flex-wrap:wrap;">
    <button class="btn-primary get-started-btn"><i class="fas fa-rocket"></i> Get Started</button>
    <a href="{{ route('login') }}" class="btn-secondary"><i class="fas fa-sign-in-alt"></i> Sign In</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div>
      <a href="{{ url('/') }}" class="logo" style="color:white;">
        <i class="fas fa-leaf"></i> BiteWise
      </a>
      <p style="margin-top:8px; font-size:0.95rem;">Better food, better habits. The admin-approved recipe & diet platform.</p>
    </div>
    <div>
      <strong style="color:white; display:block; margin-bottom:10px;">Explore</strong>
      <a href="#recipes">Recipes</a>
      <a href="#diet-plans">Diet Plans</a>
      <a href="#about">About</a>
    </div>
    <div>
      <strong style="color:white; display:block; margin-bottom:10px;">Account</strong>
      <a href="{{ route('login') }}">Login</a>
      <a href="{{ route('register') }}">Register as Seeker</a>
      <a href="{{ route('register', ['role' => 'contributor']) }}">Become a Contributor</a>
    </div>
    <div>
      <strong style="color:white; display:block; margin-bottom:10px;">Platform</strong>
      <a href="{{ route('login', ['portal' => 'admin']) }}">Admin Portal</a>
      <a href="{{ route('login', ['portal' => 'contributor']) }}">Contributor Portal</a>
    </div>
  </div>
  <div class="container" style="border-top:1px solid #2f3d42; margin-top:40px; padding-top:20px; text-align:center; font-size:0.9rem;">
    &copy; {{ date('Y') }} BiteWise. All rights reserved. Version 2.0
  </div>
</footer>

<script>
  (function() {
    // Modal controls
    const roleModal = document.getElementById('roleModal');
    const openBtns = document.querySelectorAll('.get-started-btn');
    const closeBtn = document.getElementById('closeRoleModal');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    function openModal() { roleModal.classList.add('active'); }
    function closeModal() { roleModal.classList.remove('active'); }

    openBtns.forEach(btn => btn.addEventListener('click', openModal));
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (roleModal) {
      roleModal.addEventListener('click', (e) => {
        if (e.target === roleModal) closeModal();
      });
    }

    if (mobileBtn && mobileMenu) {
      mobileBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
      });
    }
  })();
</script>
</body>
</html>
