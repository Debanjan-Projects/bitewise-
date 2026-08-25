<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Diet Plans Collection · BiteWise</title>
  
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

    .btn-accent {
      background: var(--accent-gold);
      border: none;
      color: #1e2a2f;
      font-weight: 700;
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
    .btn-accent:hover {
      background: #cd9d3e;
      transform: translateY(-2px);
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
    .diet-hero {
      padding: 48px 0 32px;
      text-align: center;
      background: linear-gradient(180deg, rgba(230, 240, 234, 0.4) 0%, rgba(251, 249, 244, 0) 100%);
      border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .page-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.03em;
      margin-bottom: 10px;
    }
    .page-subtitle {
      font-size: 1.1rem;
      color: var(--gray-muted);
      max-width: 680px;
      margin: 0 auto 24px;
    }
    .hero-stats {
      display: flex;
      justify-content: center;
      gap: 24px;
      flex-wrap: wrap;
    }
    .hero-stat-pill {
      background: #ffffff;
      border: 1px solid var(--cream-dark);
      padding: 8px 18px;
      border-radius: var(--radius-btn);
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary-deep);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: var(--shadow-card);
    }

    /* ----- search & filter toolbar ----- */
    .controls-toolbar {
      padding: 32px 0 24px;
    }
    .search-sort-bar {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .search-box-wrapper {
      flex: 1;
      min-width: 280px;
      position: relative;
    }
    .search-box-wrapper i {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-muted);
      font-size: 1rem;
    }
    .search-input {
      width: 100%;
      padding: 14px 20px 14px 48px;
      border: 1px solid var(--cream-dark);
      border-radius: var(--radius-btn);
      background: #ffffff;
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--charcoal);
      outline: none;
      transition: var(--transition);
      box-shadow: var(--shadow-card);
    }
    .search-input:focus {
      border-color: var(--primary-deep);
      box-shadow: 0 0 0 4px rgba(30, 74, 59, 0.1);
    }
    .select-dropdown {
      padding: 14px 20px;
      border: 1px solid var(--cream-dark);
      border-radius: var(--radius-btn);
      background: #ffffff;
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--charcoal);
      font-weight: 600;
      cursor: pointer;
      outline: none;
      transition: var(--transition);
      box-shadow: var(--shadow-card);
    }
    .select-dropdown:focus {
      border-color: var(--primary-deep);
    }

    .filter-pills {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 8px;
      scrollbar-width: thin;
    }
    .filter-pill {
      background: #ffffff;
      border: 1px solid var(--cream-dark);
      color: var(--gray-muted);
      padding: 8px 18px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: var(--transition);
    }
    .filter-pill:hover {
      border-color: var(--primary-deep);
      color: var(--primary-deep);
    }
    .filter-pill.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
    }

    /* ----- diet plans grid ----- */
    .discovery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 28px;
      padding: 12px 0 60px;
    }

    .food-card {
      background: white;
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      border: 1px solid rgba(0,0,0,0.03);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      position: relative;
    }
    .food-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 35px rgba(0,0,0,0.08);
    }
    .card-img-wrapper {
      position: relative;
      height: 180px;
      background: linear-gradient(135deg, var(--primary-light) 0%, var(--cream-dark) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .card-img-placeholder {
      font-size: 4rem;
    }
    .card-category-badge {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(4px);
      color: var(--primary-deep);
      padding: 4px 12px;
      border-radius: var(--radius-btn);
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .card-bookmark-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255,255,255,0.92);
      border: none;
      color: var(--gray-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    .card-bookmark-btn.active,
    .card-bookmark-btn:hover {
      color: var(--accent-gold);
      background: #ffffff;
    }

    .food-card .content {
      padding: 22px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .food-card h4 {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--charcoal);
      margin-bottom: 8px;
      line-height: 1.3;
    }
    .meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.85rem;
      color: var(--gray-muted);
      margin-bottom: 12px;
    }
    .rating {
      color: var(--accent-gold);
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .macro-pills {
      display: flex;
      gap: 6px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }
    .macro-pill {
      background: var(--cream-dark);
      color: var(--charcoal);
      font-size: 0.75rem;
      font-weight: 600;
      padding: 3px 9px;
      border-radius: 6px;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px dashed var(--cream-dark);
      grid-column: 1 / -1;
    }
    .empty-state i {
      font-size: 3rem;
      color: var(--gray-muted);
      margin-bottom: 16px;
    }

    /* ----- diet detail modal ----- */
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
    .modal-card {
      background: #ffffff;
      border-radius: 28px;
      max-width: 680px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 25px 50px rgba(0,0,0,0.25);
      position: relative;
      animation: modalUp 0.3s ease-out;
    }
    @keyframes modalUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .modal-header-img {
      height: 180px;
      width: 100%;
      background: linear-gradient(135deg, var(--primary-deep) 0%, #132620 100%);
      color: #ffffff;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      text-align: center;
      position: relative;
    }
    .modal-close-btn {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.9);
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--charcoal);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .modal-body {
      padding: 28px;
    }
    .modal-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 6px;
    }
    .modal-author {
      font-size: 0.9rem;
      color: var(--gray-muted);
      margin-bottom: 20px;
    }
    .nutrition-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      background: var(--cream);
      padding: 16px;
      border-radius: 16px;
      margin-bottom: 24px;
      text-align: center;
    }
    .nutrition-item .val {
      font-size: 1.1rem;
      font-weight: 800;
      color: var(--primary-deep);
    }
    .nutrition-item .lbl {
      font-size: 0.75rem;
      color: var(--gray-muted);
      text-transform: uppercase;
    }
    .meal-block {
      background: #ffffff;
      border: 1px solid var(--cream-dark);
      border-radius: 16px;
      padding: 16px;
      margin-bottom: 12px;
    }
    .meal-block-header {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .meal-block-text {
      font-size: 0.9rem;
      color: var(--charcoal);
    }

    /* ----- role registration modal ----- */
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

    /* ----- toast notifications ----- */
    .toast-container {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .toast {
      background: var(--charcoal);
      color: #ffffff;
      padding: 12px 20px;
      border-radius: var(--radius-btn);
      font-size: 0.9rem;
      font-weight: 600;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 10px;
      animation: toastIn 0.3s ease-out;
    }
    @keyframes toastIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @media (max-width: 768px) {
      .nav-links, .nav-actions { display: none; }
      .hamburger { display: block; }
      .page-title { font-size: 2rem; }
      .footer .container { grid-template-columns: 1fr; gap: 30px; }
      .nutrition-grid { grid-template-columns: repeat(2, 1fr); }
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
        <a href="{{ route('diet-plans') }}" class="active">Diet Plans</a>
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

  <!-- PAGE HERO -->
  <header class="diet-hero">
    <div class="container">
      <h1 class="page-title">Explore Science-Backed Diet Plans</h1>
      <p class="page-subtitle">Goal-tailored wellness meal structures and daily nutritional protocols published by BiteWise accredited clinical nutritionists and dietitians.</p>
      
      <div class="hero-stats">
        <div class="hero-stat-pill">
          <i class="fas fa-calendar-check" style="color:var(--accent-gold);"></i> 100+ Goal Protocols
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-bullseye" style="color:var(--primary-fresh);"></i> 100% Calorie Calibrated
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-heart-pulse" style="color:var(--primary-deep);"></i> Accredited Nutritionists
        </div>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT CONTAINER -->
  <main class="container">
    
    <!-- SEARCH & FILTER TOOLBAR -->
    <div class="controls-toolbar">
      <div class="search-sort-bar">
        <div class="search-box-wrapper">
          <i class="fas fa-search"></i>
          <input type="text" id="dietSearchInput" class="search-input" placeholder="Search diet plans by title, goal, or author..." oninput="filterDietPlans()" />
        </div>

        <select id="dietSortSelect" class="select-dropdown" onchange="filterDietPlans()">
          <option value="featured">Sort: Featured</option>
          <option value="rating">Highest Rated ★</option>
          <option value="cal-low">Calories/Day: Low to High</option>
          <option value="cal-high">Calories/Day: High to Low</option>
          <option value="duration">Duration: Longest</option>
        </select>
      </div>

      <!-- Goal Filter Pills -->
      <div class="filter-pills" id="filterPillsContainer">
        <button class="filter-pill active" data-goal="all" onclick="selectGoal('all', this)">All Plans</button>
        <button class="filter-pill" data-goal="Keto" onclick="selectGoal('Keto', this)">Keto / Low Carb</button>
        <button class="filter-pill" data-goal="Vegan" onclick="selectGoal('Vegan', this)">Vegan / Plant-Based</button>
        <button class="filter-pill" data-goal="High Protein" onclick="selectGoal('High Protein', this)">Muscle Gain / High Protein</button>
        <button class="filter-pill" data-goal="Heart Healthy" onclick="selectGoal('Heart Healthy', this)">Heart Healthy</button>
        <button class="filter-pill" data-goal="Fasting" onclick="selectGoal('Fasting', this)">Intermittent Fasting</button>
        <button class="filter-pill" data-goal="Blood Sugar" onclick="selectGoal('Blood Sugar', this)">Low GI / Blood Sugar</button>
      </div>
    </div>

    <!-- DIET PLANS GRID -->
    <div class="discovery-grid" id="dietPlansGrid">
      <!-- Dynamically injected via JavaScript -->
    </div>

  </main>

  <!-- DIET PLAN DETAIL MODAL -->
  <div class="modal-overlay" id="dietDetailModal">
    <div class="modal-card">
      <div class="modal-header-img" id="modalDietHeader">
        <div style="font-size:3.5rem; margin-bottom:8px;" id="modalDietEmoji">📋</div>
        <h2 style="font-size:1.4rem; font-weight:800;" id="modalDietTitle">Diet Plan Title</h2>
      </div>
      <button class="modal-close-btn" onclick="closeModal('dietDetailModal')">&times;</button>
      
      <div class="modal-body">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:16px;">
          <div>
            <div class="modal-author" id="modalDietAuthor">Published by Contributor</div>
          </div>
          <button class="btn-secondary" style="padding:6px 14px; font-size:0.8rem;" onclick="printModalDiet()">
            <i class="fas fa-print"></i> Print
          </button>
        </div>

        <div class="nutrition-grid">
          <div class="nutrition-item">
            <div class="val" id="modalDietCal">1,800</div>
            <div class="lbl">Calories / Day</div>
          </div>
          <div class="nutrition-item">
            <div class="val" id="modalDietDuration">14 Days</div>
            <div class="lbl">Duration</div>
          </div>
          <div class="nutrition-item">
            <div class="val" id="modalDietMeals">4 Meals</div>
            <div class="lbl">Daily Meals</div>
          </div>
        </div>

        <div class="modal-section-title">
          <i class="fas fa-utensils" style="color:var(--primary-fresh);"></i> Daily Meal Structure
        </div>

        <div class="meal-block">
          <div class="meal-block-header"><i class="fas fa-sun" style="color:var(--accent-gold);"></i> Breakfast</div>
          <div class="meal-block-text" id="modalDietBreakfast">Avocado Sourdough Toast with Soft Poached Egg & Green Tea</div>
        </div>

        <div class="meal-block">
          <div class="meal-block-header"><i class="fas fa-cloud-sun" style="color:var(--primary-fresh);"></i> Lunch</div>
          <div class="meal-block-text" id="modalDietLunch">Grilled Chicken Breast Caesar Salad with Olive Oil Dressing</div>
        </div>

        <div class="meal-block">
          <div class="meal-block-header"><i class="fas fa-apple-whole" style="color:var(--accent-gold);"></i> Snack</div>
          <div class="meal-block-text" id="modalDietSnack">Handful of raw almonds & organic blueberries</div>
        </div>

        <div class="meal-block">
          <div class="meal-block-header"><i class="fas fa-moon" style="color:var(--primary-deep);"></i> Dinner</div>
          <div class="meal-block-text" id="modalDietDinner">Honey Glazed Salmon fillet with roasted asparagus spears</div>
        </div>

        <div class="modal-section-title">
          <i class="fas fa-lightbulb" style="color:var(--accent-gold);"></i> Expert Nutrition Guidelines
        </div>
        <p style="font-size:0.9rem; color:var(--charcoal); background:var(--cream); padding:14px 18px; border-radius:12px; line-height:1.6;" id="modalDietTips">
          Stay hydrated by drinking at least 2.5 liters of water daily. Ensure meal timings remain consistent.
        </p>

        <div style="margin-top:28px; display:flex; gap:12px; justify-content:flex-end;">
          <button class="btn-secondary" onclick="closeModal('dietDetailModal')">Close</button>
          @auth
            <a href="{{ url('/dashboard') }}" class="btn-primary">
              <i class="fas fa-bookmark"></i> Save to Seeker Studio
            </a>
          @else
            <button class="btn-primary get-started-btn">
              <i class="fas fa-heart"></i> Save & Follow Plan
            </button>
          @endauth
        </div>
      </div>
    </div>
  </div>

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

  <!-- TOAST CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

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
        <a href="{{ url('/#about') }}">About Us</a>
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
    /* ========== DIET PLANS SEED DATA (LANDING PAGE + EXTENDED) ========== */
    const ALL_DIET_PLANS = [
      {
        id: 1,
        title: "Keto Reset Plan",
        goal: "Keto",
        goalTag: "Low Carb",
        caloriesPerDay: 1800,
        duration: 14,
        mealsCount: 5,
        rating: 4.6,
        reviewsCount: 38,
        author: "Sarah Johnson (Author)",
        emoji: "📋",
        description: "Metabolic keto transition protocol designed to maximize fat oxidation through high healthy fats, moderate protein, and clean low-carb vegetables.",
        breakfast: "Avocado Sourdough Toast with Soft Poached Egg & Green Tea",
        lunch: "Keto Grilled Chicken Caesar Salad with Extra Virgin Olive Dressing",
        snack: "Handful of raw almonds & macadamia nuts",
        dinner: "Honey Glazed Salmon Fillet with Roasted Asparagus & Garlic Butter",
        tips: "Keep net carbs under 25g daily. Increase sodium and electrolyte intake during the first 3 days to avoid transition fatigue."
      },
      {
        id: 2,
        title: "Plant-Based 7-Day Cleanse",
        goal: "Vegan",
        goalTag: "Plant-Based",
        caloriesPerDay: 2000,
        duration: 7,
        mealsCount: 4,
        rating: 4.8,
        reviewsCount: 45,
        author: "Anna K. (Dietitian)",
        emoji: "🌱",
        description: "100% whole-food plant-based reset focusing on alkalizing greens, polyphenol-rich berries, sprouted grains, and gut-healthy dietary fiber.",
        breakfast: "Berry Antioxidant Smoothie Bowl topped with Chia Seeds",
        lunch: "Mediterranean Quinoa Bowl with Cucumbers, Olives & Tahini",
        snack: "Matcha Chia Pudding with Mango & Coconut Flakes",
        dinner: "Tuscan Chickpea & Spinach Stew with Fresh Rosemary",
        tips: "Ensure full hydration with 2.5L water daily. Drink warm lemon water upon waking to stimulate healthy digestion."
      },
      {
        id: 3,
        title: "High Protein Muscle Fuel",
        goal: "High Protein",
        goalTag: "Fitness",
        caloriesPerDay: 2400,
        duration: 21,
        mealsCount: 5,
        rating: 4.9,
        reviewsCount: 62,
        author: "Marcus R. (Chef)",
        emoji: "⚡",
        description: "Nutrient-dense hypertrophy meal regimen delivering 160g+ daily protein to optimize muscle recovery, strength gains, and athletic endurance.",
        breakfast: "3-Egg Omelet with Spinach, Feta & Whole Grain Toast",
        lunch: "Ginger Tofu Stir-Fry with Broccoli & Steamed Brown Rice",
        snack: "Whey or Plant Protein Shake with Frozen Banana & Peanut Butter",
        dinner: "Pan-Seared Salmon Fillet with Sweet Potato Mash & Asparagus",
        tips: "Consume protein within 45 minutes post-workout. Maintain steady water intake to support protein synthesis."
      },
      {
        id: 4,
        title: "Heart-Healthy Mediterranean Protocol",
        goal: "Heart Healthy",
        goalTag: "Longevity",
        caloriesPerDay: 1950,
        duration: 30,
        mealsCount: 5,
        rating: 4.9,
        reviewsCount: 51,
        author: "Dr. Elena V. (Nutritionist)",
        emoji: "🫒",
        description: "Clinical Mediterranean diet protocol rich in monounsaturated omega-9 fats, wild seafood, legumes, and vascular-protective antioxidants.",
        breakfast: "Greek Yogurt with Fresh Berries, Honey & Crushed Walnuts",
        lunch: "Mediterranean Quinoa Bowl with Extra Virgin Olive Oil & Lemon",
        snack: "Hummus with Celery & Carrot Sticks",
        dinner: "Grilled Seabass with Steamed Mediterranean Vegetables & Garlic",
        tips: "Use extra virgin olive oil as your primary culinary fat source. Replace refined salt with aromatic herbs."
      },
      {
        id: 5,
        title: "Intermittent Fasting 16:8 Protocol",
        goal: "Fasting",
        goalTag: "Weight Loss",
        caloriesPerDay: 1700,
        duration: 14,
        mealsCount: 3,
        rating: 4.7,
        reviewsCount: 29,
        author: "Chef David",
        emoji: "⏳",
        description: "Time-restricted eating plan with an 8-hour eating window (12 PM – 8 PM) to promote autophagy, insulin sensitivity, and natural fat loss.",
        breakfast: "Fasting Period: Black Coffee, Herbal Tea & Water",
        lunch: "Avocado Toast Deluxe with 2 Poached Eggs & Microgreens",
        snack: "Handful of Mixed Berries & Raw Pumpkin Seeds",
        dinner: "Tuscan Chickpea Stew with Grilled Turkey Breast",
        tips: "Maintain a strict 16-hour fasting window overnight. Break fast gently with light protein and healthy fats."
      },
      {
        id: 6,
        title: "Low GI Blood Sugar Reset",
        goal: "Blood Sugar",
        goalTag: "Low GI",
        caloriesPerDay: 1850,
        duration: 28,
        mealsCount: 4,
        rating: 4.8,
        reviewsCount: 41,
        author: "Anna K. (Dietitian)",
        emoji: "📉",
        description: "Low Glycemic Index protocol engineered to stabilize blood glucose curves, eliminate afternoon energy slumps, and curb sugar cravings.",
        breakfast: "Rolled Oats cooked with Cinnamon, Chia Seeds & Blueberries",
        lunch: "Ginger Tofu Stir-Fry over Cauliflower Rice",
        snack: "Apple Slices dipped in Raw Almond Butter",
        dinner: "Grilled Chicken Breast with Steamed Broccoli & Quinoa",
        tips: "Eat vegetables and protein before carbohydrates in every meal to flatten post-meal glucose spikes."
      }
    ];

    /* ========== STATE ========== */
    let currentGoal = 'all';
    let userDietBookmarks = JSON.parse(localStorage.getItem('bitewise_public_diet_bookmarks') || '[]');

    /* ========== RENDER & FILTER LOGIC ========== */
    function filterDietPlans() {
      const search = (document.getElementById('dietSearchInput').value || '').toLowerCase().trim();
      const sort = document.getElementById('dietSortSelect').value;

      let list = ALL_DIET_PLANS.filter(d => {
        const matchesGoal = currentGoal === 'all' || 
                            d.goal === currentGoal || 
                            d.goalTag === currentGoal;
        const matchesSearch = d.title.toLowerCase().includes(search) || 
                              d.author.toLowerCase().includes(search) ||
                              d.description.toLowerCase().includes(search);
        return matchesGoal && matchesSearch;
      });

      // Sorting
      if (sort === 'rating') {
        list.sort((a, b) => b.rating - a.rating);
      } else if (sort === 'cal-low') {
        list.sort((a, b) => a.caloriesPerDay - b.caloriesPerDay);
      } else if (sort === 'cal-high') {
        list.sort((a, b) => b.caloriesPerDay - a.caloriesPerDay);
      } else if (sort === 'duration') {
        list.sort((a, b) => b.duration - a.duration);
      }

      renderDietPlansGrid(list);
    }

    function selectGoal(goal, btnEl) {
      currentGoal = goal;
      document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      filterDietPlans();
    }

    function renderDietPlansGrid(items) {
      const grid = document.getElementById('dietPlansGrid');

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3 style="font-size:1.3rem; color:var(--primary-deep); margin-bottom:6px;">No diet plans match your criteria</h3>
            <p style="color:var(--gray-muted);">Try adjusting your search query or goal filters.</p>
          </div>
        `;
        return;
      }

      grid.innerHTML = items.map(d => {
        const isBookmarked = userDietBookmarks.includes(d.id);
        return `
          <div class="food-card">
            <div class="card-img-wrapper">
              <span class="card-category-badge">${d.goalTag}</span>
              <button class="card-bookmark-btn ${isBookmarked ? 'active' : ''}" onclick="toggleDietBookmark(${d.id}, event)" title="${isBookmarked ? 'Remove Bookmark' : 'Bookmark Plan'}">
                <i class="${isBookmarked ? 'fas' : 'far'} fa-bookmark"></i>
              </button>
              <div class="card-img-placeholder">${d.emoji}</div>
            </div>

            <div class="content">
              <h4>${d.title}</h4>
              <div class="meta">
                <span><i class="fas fa-bullseye" style="color:var(--accent-gold);"></i> ${d.caloriesPerDay} kcal/day</span>
                <span><i class="fas fa-calendar-day"></i> ${d.duration} Days</span>
                <span class="rating"><i class="fas fa-star"></i> ${d.rating} (${d.reviewsCount})</span>
              </div>

              <div class="macro-pills">
                <span class="macro-pill">${d.mealsCount} Meals / Day</span>
                <span class="macro-pill">${d.goal} Protocol</span>
              </div>

              <p style="font-size:0.85rem; color:var(--gray-muted); margin-bottom: 16px;">By <strong>${d.author}</strong></p>

              <button class="btn-secondary" style="padding:10px 20px; font-size:0.88rem; width:100%; justify-content:center; margin-top:auto;" onclick="openDietModal(${d.id})">
                <i class="fas fa-eye"></i> View Full Protocol
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    function toggleDietBookmark(id, e) {
      if (e) e.stopPropagation();
      const idx = userDietBookmarks.indexOf(id);
      if (idx !== -1) {
        userDietBookmarks.splice(idx, 1);
        showToast('Diet plan removed from bookmarks', 'info');
      } else {
        userDietBookmarks.push(id);
        showToast('Diet plan saved to bookmarks!', 'success');
      }
      localStorage.setItem('bitewise_public_diet_bookmarks', JSON.stringify(userDietBookmarks));
      filterDietPlans();
    }

    /* ========== MODAL LOGIC ========== */
    function openDietModal(id) {
      const d = ALL_DIET_PLANS.find(item => item.id === id);
      if (!d) return;

      document.getElementById('modalDietTitle').textContent = d.title;
      document.getElementById('modalDietEmoji').textContent = d.emoji || '📋';
      document.getElementById('modalDietAuthor').textContent = `Published by ${d.author}`;
      document.getElementById('modalDietCal').textContent = `${d.caloriesPerDay.toLocaleString()}`;
      document.getElementById('modalDietDuration').textContent = `${d.duration} Days`;
      document.getElementById('modalDietMeals').textContent = `${d.mealsCount} Meals`;

      document.getElementById('modalDietBreakfast').textContent = d.breakfast || 'N/A';
      document.getElementById('modalDietLunch').textContent = d.lunch || 'N/A';
      document.getElementById('modalDietSnack').textContent = d.snack || 'N/A';
      document.getElementById('modalDietDinner').textContent = d.dinner || 'N/A';
      document.getElementById('modalDietTips').textContent = d.tips || 'Follow consistent daily meal timing.';

      document.getElementById('dietDetailModal').classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    function printModalDiet() {
      window.print();
    }

    function showToast(msg, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = 'toast';
      toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i> <span>${msg}</span>`;
      container.appendChild(toast);
      setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
      }, 3000);
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', () => {
      filterDietPlans();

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
      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) overlay.classList.remove('active');
        });
      });
    });
  </script>
</body>
</html>
