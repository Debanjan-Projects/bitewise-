<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Recipes Collection · BiteWise</title>
  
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
    .recipes-hero {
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

    /* ----- recipes grid ----- */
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
      background: #f0f4f1;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .card-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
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

    /* ----- recipe detail modal ----- */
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
      height: 220px;
      width: 100%;
      object-fit: cover;
      position: relative;
      background: var(--primary-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 5rem;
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
      grid-template-columns: repeat(4, 1fr);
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
    .modal-section-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--primary-deep);
      margin: 20px 0 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .ingredients-list, .instructions-list {
      list-style: none;
    }
    .ingredients-list li, .instructions-list li {
      padding: 8px 0;
      border-bottom: 1px solid var(--cream-dark);
      font-size: 0.95rem;
      display: flex;
      gap: 10px;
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
        <a href="{{ route('recipes') }}" class="active">Recipes</a>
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

  <!-- PAGE HERO -->
  <header class="recipes-hero">
    <div class="container">
      <h1 class="page-title">Explore Chef-Crafted Recipes</h1>
      <p class="page-subtitle">Discover nutritionally calibrated, whole-food recipes with full macronutrient transparency published by BiteWise accredited culinary contributors.</p>
      
      <div class="hero-stats">
        <div class="hero-stat-pill">
          <i class="fas fa-mortar-pestle" style="color:var(--accent-gold);"></i> 500+ Verified Recipes
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-shield-halved" style="color:var(--primary-fresh);"></i> Accredited Authors
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-chart-pie" style="color:var(--primary-deep);"></i> 100% Macro Transparency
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
          <input type="text" id="recipeSearchInput" class="search-input" placeholder="Search recipes by name, ingredient, or author..." oninput="filterRecipes()" />
        </div>

        <select id="recipeSortSelect" class="select-dropdown" onchange="filterRecipes()">
          <option value="featured">Sort: Featured</option>
          <option value="rating">Highest Rated ★</option>
          <option value="cal-low">Calories: Low to High</option>
          <option value="cal-high">Calories: High to Low</option>
          <option value="time">Prep Time: Quickest</option>
        </select>
      </div>

      <!-- Category Filter Pills -->
      <div class="filter-pills" id="filterPillsContainer">
        <button class="filter-pill active" data-cat="all" onclick="selectCategory('all', this)">All Recipes</button>
        <button class="filter-pill" data-cat="Breakfast" onclick="selectCategory('Breakfast', this)">Breakfast</button>
        <button class="filter-pill" data-cat="Lunch" onclick="selectCategory('Lunch', this)">Lunch</button>
        <button class="filter-pill" data-cat="Dinner" onclick="selectCategory('Dinner', this)">Dinner</button>
        <button class="filter-pill" data-cat="Snack" onclick="selectCategory('Snack', this)">Healthy Snacks</button>
        <button class="filter-pill" data-cat="High Protein" onclick="selectCategory('High Protein', this)">High Protein</button>
        <button class="filter-pill" data-cat="Vegan" onclick="selectCategory('Vegan', this)">Vegan / Plant-Based</button>
        <button class="filter-pill" data-cat="Keto" onclick="selectCategory('Keto', this)">Low Carb / Keto</button>
      </div>
    </div>

    <!-- RECIPES GRID -->
    <div class="discovery-grid" id="recipesGrid">
      <!-- Dynamically injected via JavaScript -->
    </div>

  </main>

  <!-- RECIPE DETAIL MODAL -->
  <div class="modal-overlay" id="recipeDetailModal">
    <div class="modal-card">
      <div class="modal-header-img" id="modalRecipeImg">
        🥗
      </div>
      <button class="modal-close-btn" onclick="closeModal('recipeDetailModal')">&times;</button>
      
      <div class="modal-body">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
          <div>
            <h2 class="modal-title" id="modalRecipeTitle">Recipe Title</h2>
            <div class="modal-author" id="modalRecipeAuthor">By Author</div>
          </div>
          <button class="btn-secondary" style="padding:6px 14px; font-size:0.8rem;" onclick="printModalRecipe()">
            <i class="fas fa-print"></i> Print
          </button>
        </div>

        <div class="nutrition-grid">
          <div class="nutrition-item">
            <div class="val" id="modalCalories">340</div>
            <div class="lbl">Calories</div>
          </div>
          <div class="nutrition-item">
            <div class="val" id="modalProtein">14g</div>
            <div class="lbl">Protein</div>
          </div>
          <div class="nutrition-item">
            <div class="val" id="modalCarbs">42g</div>
            <div class="lbl">Carbs</div>
          </div>
          <div class="nutrition-item">
            <div class="val" id="modalFat">12g</div>
            <div class="lbl">Fat</div>
          </div>
        </div>

        <div class="modal-section-title">
          <i class="fas fa-carrot" style="color:var(--primary-fresh);"></i> Key Ingredients
        </div>
        <ul class="ingredients-list" id="modalIngredients">
          <!-- Injected via JS -->
        </ul>

        <div class="modal-section-title">
          <i class="fas fa-list-check" style="color:var(--accent-gold);"></i> Step-by-Step Instructions
        </div>
        <ol class="instructions-list" id="modalInstructions">
          <!-- Injected via JS -->
        </ol>

        <div style="margin-top:28px; display:flex; gap:12px; justify-content:flex-end;">
          <button class="btn-secondary" onclick="closeModal('recipeDetailModal')">Close</button>
          @auth
            <a href="{{ url('/dashboard') }}" class="btn-primary">
              <i class="fas fa-bookmark"></i> Save to Seeker Studio
            </a>
          @else
            <button class="btn-primary get-started-btn">
              <i class="fas fa-heart"></i> Save & Rate Recipe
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
        <a href="{{ url('/#diet-plans') }}">Diet Plans</a>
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
    /* ========== RECIPES SEED DATA (LANDING PAGE + EXTENDED) ========== */
    const ALL_RECIPES = [
      {
        id: 1,
        title: "Mediterranean Quinoa Bowl",
        category: "Breakfast",
        tags: ["Vegan", "High Protein"],
        calories: 340,
        protein: 14,
        carbs: 42,
        fat: 12,
        prepTime: 15,
        rating: 4.8,
        reviewsCount: 42,
        author: "Anna K. (Dietitian)",
        emoji: "🥗",
        imageUrl: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&auto=format&fit=crop&q=80",
        description: "Fluffy organic quinoa tossed with fresh cucumbers, cherry tomatoes, Kalamata olives, chickpeas, and a bright lemon-tahini dressing.",
        ingredients: [
          "1 cup cooked organic white & red quinoa",
          "1/2 cup diced Persian cucumbers",
          "1/2 cup halved cherry tomatoes",
          "1/4 cup Kalamata olives, pitted and halved",
          "1/2 cup rinsed chickpeas",
          "2 tbsp extra virgin olive oil & fresh lemon juice"
        ],
        instructions: [
          "Cook quinoa according to package instructions and leave to cool to room temperature.",
          "In a large serving bowl, combine cucumbers, cherry tomatoes, olives, and chickpeas.",
          "Whisk olive oil, lemon juice, sea salt, and black pepper together.",
          "Pour dressing over the quinoa and vegetables, gently toss, and garnish with fresh parsley."
        ]
      },
      {
        id: 2,
        title: "Ginger Tofu Stir-Fry",
        category: "Lunch",
        tags: ["Vegan"],
        calories: 280,
        protein: 18,
        carbs: 26,
        fat: 10,
        prepTime: 20,
        rating: 4.5,
        reviewsCount: 27,
        author: "Marcus R. (Chef)",
        emoji: "🍲",
        imageUrl: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80",
        description: "Crispy pan-seared organic tofu and crisp seasonal vegetables tossed in a tangy fresh ginger, garlic, and low-sodium tamari reduction.",
        ingredients: [
          "200g extra firm organic tofu, pressed and cubed",
          "1 cup broccoli florets & sliced red bell peppers",
          "1 tbsp grated fresh ginger root & 2 minced garlic cloves",
          "2 tbsp low-sodium tamari or coconut aminos",
          "1 tsp toasted sesame oil & sesame seeds"
        ],
        instructions: [
          "Press tofu with paper towels and cut into 1-inch cubes.",
          "Heat sesame oil in a wok or skillet over medium-high heat. Sear tofu until golden on all sides.",
          "Add garlic, ginger, broccoli, and peppers. Stir-fry for 4–5 minutes until tender-crisp.",
          "Drizzle with tamari sauce, toss well to glaze, and sprinkle toasted sesame seeds before serving."
        ]
      },
      {
        id: 3,
        title: "Avocado Toast Deluxe",
        category: "Breakfast",
        tags: ["Keto", "Low Carb"],
        calories: 210,
        protein: 8,
        carbs: 24,
        fat: 11,
        prepTime: 10,
        rating: 4.9,
        reviewsCount: 63,
        author: "Elena V. (Nutritionist)",
        emoji: "🥑",
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=600&auto=format&fit=crop&q=80",
        description: "Toasted artisan sourdough topped with creamy mashed Haas avocado, heirloom radish, chili flakes, and organic microgreens.",
        ingredients: [
          "2 slices toasted whole grain artisan sourdough",
          "1 ripe Haas avocado, mashed with lime juice",
          "3 thin slices heirloom red radish",
          "Pinch of pink Himalayan sea salt & red chili flakes",
          "1 tbsp fresh sunflower microgreens"
        ],
        instructions: [
          "Toast sourdough slices until crispy and warm.",
          "Mash ripe avocado with fresh lime juice, salt, and pepper.",
          "Spread generously onto toasted bread, top with radish slices, chili flakes, and microgreens."
        ]
      },
      {
        id: 4,
        title: "Berry Antioxidant Bowl",
        category: "Snack",
        tags: ["Vegan"],
        calories: 195,
        protein: 6,
        carbs: 38,
        fat: 3,
        prepTime: 8,
        rating: 4.9,
        reviewsCount: 51,
        author: "Chef David",
        emoji: "🫐",
        imageUrl: "https://images.unsplash.com/photo-1590301157890-4810ed352733?w=600&auto=format&fit=crop&q=80",
        description: "Antioxidant-packed smoothie bowl blended with wild blueberries, acai berry puree, almond milk, chia seeds, and cacao nibs.",
        ingredients: [
          "1 cup frozen wild blueberries & frozen banana",
          "1 unsweetened acai berry packet",
          "1/2 cup unsweetened almond milk",
          "1 tbsp organic chia seeds & raw cacao nibs"
        ],
        instructions: [
          "Blend berries, acai, banana, and almond milk until thick and smooth.",
          "Pour into a chilled bowl and arrange fresh berries, chia seeds, and cacao nibs on top."
        ]
      },
      {
        id: 5,
        title: "Avocado Sourdough Toast with Soft Poached Egg",
        category: "Breakfast",
        tags: ["High Protein"],
        calories: 360,
        protein: 16,
        carbs: 28,
        fat: 20,
        prepTime: 15,
        rating: 4.9,
        reviewsCount: 78,
        author: "Sarah Johnson (Culinary Author)",
        emoji: "🍳",
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=600&auto=format&fit=crop&q=80",
        description: "Crispy artisan sourdough bread crowned with creamy Haas avocado, seasoned poached organic egg, and radish microgreens.",
        ingredients: [
          "2 slices artisanal sourdough bread",
          "1 ripe Haas avocado, lightly mashed",
          "2 organic pasture-raised eggs",
          "1 tbsp extra virgin olive oil",
          "Flaky sea salt, crushed black pepper, and microgreens"
        ],
        instructions: [
          "Toast sourdough in a skillet with olive oil until golden.",
          "Poach eggs in simmering water for 3 minutes for silky yolks.",
          "Layer mashed avocado onto toast, top with poached eggs, sea salt, and microgreens."
        ]
      },
      {
        id: 6,
        title: "Honey Glazed Salmon with Roasted Asparagus",
        category: "Dinner",
        tags: ["High Protein", "Keto"],
        calories: 450,
        protein: 38,
        carbs: 14,
        fat: 22,
        prepTime: 25,
        rating: 4.9,
        reviewsCount: 94,
        author: "Chef David",
        emoji: "🐟",
        imageUrl: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=600&auto=format&fit=crop&q=80",
        description: "Wild-caught Atlantic salmon fillet glazed with raw honey, Dijon mustard, garlic, served beside tender roasted asparagus spears.",
        ingredients: [
          "2 Atlantic salmon fillets (6 oz each)",
          "1 bunch tender asparagus, trimmed",
          "1 tbsp raw honey & 1 tsp Dijon mustard",
          "2 tbsp olive oil & fresh lemon slices"
        ],
        instructions: [
          "Preheat oven to 400°F (200°C). Arrange salmon and asparagus on a parchment-lined sheet.",
          "Whisk honey, Dijon mustard, minced garlic, and olive oil. Brush generously over salmon.",
          "Roast for 12–15 minutes until salmon flakes easily with a fork."
        ]
      },
      {
        id: 7,
        title: "Tuscan Chickpea & Spinach Stew",
        category: "Dinner",
        tags: ["Vegan"],
        calories: 310,
        protein: 14,
        carbs: 48,
        fat: 6,
        prepTime: 30,
        rating: 4.7,
        reviewsCount: 36,
        author: "Anna K. (Dietitian)",
        emoji: "🍲",
        imageUrl: "https://images.unsplash.com/photo-1547592166-23ac45744acd?w=600&auto=format&fit=crop&q=80",
        description: "Hearty Italian stew featuring organic chickpeas, sweet San Marzano tomatoes, baby spinach, rosemary, and extra virgin olive oil.",
        ingredients: [
          "2 cans organic chickpeas, rinsed",
          "1 can crushed San Marzano tomatoes",
          "2 cups fresh baby spinach leaves",
          "1 small yellow onion & 3 garlic cloves",
          "1 tsp fresh rosemary & sprig of thyme"
        ],
        instructions: [
          "Sauté onion and garlic in olive oil until translucent.",
          "Add crushed tomatoes, chickpeas, rosemary, and vegetable broth. Simmer for 20 minutes.",
          "Stir in baby spinach until wilted, season with sea salt, and serve warm with crusty bread."
        ]
      },
      {
        id: 8,
        title: "Keto Grilled Chicken Caesar Salad",
        category: "Lunch",
        tags: ["High Protein", "Keto"],
        calories: 420,
        protein: 42,
        carbs: 6,
        fat: 26,
        prepTime: 20,
        rating: 4.8,
        reviewsCount: 55,
        author: "Marcus R. (Chef)",
        emoji: "🥗",
        imageUrl: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&auto=format&fit=crop&q=80",
        description: "Herb-marinated grilled chicken breast sliced over crisp Romaine lettuce, shaved Parmesan cheese, and house-made avocado oil Caesar dressing.",
        ingredients: [
          "1 large organic chicken breast, grilled and sliced",
          "3 cups chopped crisp Romaine lettuce hearts",
          "2 tbsp shaved Aged Parmesan cheese",
          "2 tbsp avocado-oil based Caesar dressing"
        ],
        instructions: [
          "Season chicken breast with garlic powder, oregano, salt, and pepper. Grill for 6 minutes per side.",
          "Toss Romaine lettuce with Caesar dressing.",
          "Top with warm sliced chicken breast and shaved Parmesan."
        ]
      }
    ];

    /* ========== STATE ========== */
    let currentCategory = 'all';
    let userBookmarks = JSON.parse(localStorage.getItem('bitewise_public_recipe_bookmarks') || '[]');

    /* ========== RENDER & FILTER LOGIC ========== */
    function filterRecipes() {
      const search = (document.getElementById('recipeSearchInput').value || '').toLowerCase().trim();
      const sort = document.getElementById('recipeSortSelect').value;

      let list = ALL_RECIPES.filter(r => {
        const matchesCat = currentCategory === 'all' || 
                           r.category === currentCategory || 
                           (r.tags && r.tags.includes(currentCategory));
        const matchesSearch = r.title.toLowerCase().includes(search) || 
                              r.author.toLowerCase().includes(search) ||
                              r.description.toLowerCase().includes(search) ||
                              (r.ingredients && r.ingredients.some(i => i.toLowerCase().includes(search)));
        return matchesCat && matchesSearch;
      });

      // Sorting
      if (sort === 'rating') {
        list.sort((a, b) => b.rating - a.rating);
      } else if (sort === 'cal-low') {
        list.sort((a, b) => a.calories - b.calories);
      } else if (sort === 'cal-high') {
        list.sort((a, b) => b.calories - a.calories);
      } else if (sort === 'time') {
        list.sort((a, b) => a.prepTime - b.prepTime);
      }

      renderRecipesGrid(list);
    }

    function selectCategory(cat, btnEl) {
      currentCategory = cat;
      document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      filterRecipes();
    }

    function renderRecipesGrid(items) {
      const grid = document.getElementById('recipesGrid');

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-utensils"></i>
            <h3 style="font-size:1.3rem; color:var(--primary-deep); margin-bottom:6px;">No recipes match your criteria</h3>
            <p style="color:var(--gray-muted);">Try adjusting your search query or category filters.</p>
          </div>
        `;
        return;
      }

      grid.innerHTML = items.map(r => {
        const isBookmarked = userBookmarks.includes(r.id);
        return `
          <div class="food-card">
            <div class="card-img-wrapper">
              <span class="card-category-badge">${r.category}</span>
              <button class="card-bookmark-btn ${isBookmarked ? 'active' : ''}" onclick="toggleBookmark(${r.id}, event)" title="${isBookmarked ? 'Remove Bookmark' : 'Bookmark Recipe'}">
                <i class="${isBookmarked ? 'fas' : 'far'} fa-bookmark"></i>
              </button>
              ${r.imageUrl ? `<img src="${r.imageUrl}" alt="${r.title}" />` : `<div class="card-img-placeholder">${r.emoji}</div>`}
            </div>

            <div class="content">
              <h4>${r.title}</h4>
              <div class="meta">
                <span><i class="fas fa-fire" style="color:var(--accent-gold);"></i> ${r.calories} kcal</span>
                <span><i class="fas fa-clock"></i> ${r.prepTime}m prep</span>
                <span class="rating"><i class="fas fa-star"></i> ${r.rating} (${r.reviewsCount})</span>
              </div>

              <div class="macro-pills">
                <span class="macro-pill">${r.protein}g Protein</span>
                <span class="macro-pill">${r.carbs}g Carbs</span>
                <span class="macro-pill">${r.fat}g Fat</span>
              </div>

              <p style="font-size:0.85rem; color:var(--gray-muted); margin-bottom: 16px;">By <strong>${r.author}</strong></p>

              <button class="btn-secondary" style="padding:10px 20px; font-size:0.88rem; width:100%; justify-content:center; margin-top:auto;" onclick="openRecipeModal(${r.id})">
                <i class="fas fa-eye"></i> View Full Recipe
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    function toggleBookmark(id, e) {
      if (e) e.stopPropagation();
      const idx = userBookmarks.indexOf(id);
      if (idx !== -1) {
        userBookmarks.splice(idx, 1);
        showToast('Recipe removed from bookmarks', 'info');
      } else {
        userBookmarks.push(id);
        showToast('Recipe saved to bookmarks!', 'success');
      }
      localStorage.setItem('bitewise_public_recipe_bookmarks', JSON.stringify(userBookmarks));
      filterRecipes();
    }

    /* ========== MODAL LOGIC ========== */
    function openRecipeModal(id) {
      const r = ALL_RECIPES.find(item => item.id === id);
      if (!r) return;

      document.getElementById('modalRecipeTitle').textContent = r.title;
      document.getElementById('modalRecipeAuthor').textContent = `Published by ${r.author}`;
      document.getElementById('modalCalories').textContent = `${r.calories}`;
      document.getElementById('modalProtein').textContent = `${r.protein}g`;
      document.getElementById('modalCarbs').textContent = `${r.carbs}g`;
      document.getElementById('modalFat').textContent = `${r.fat}g`;

      const imgEl = document.getElementById('modalRecipeImg');
      if (r.imageUrl) {
        imgEl.innerHTML = `<img src="${r.imageUrl}" style="width:100%;height:100%;object-fit:cover;" alt="${r.title}" />`;
      } else {
        imgEl.innerHTML = r.emoji || '🥗';
      }

      document.getElementById('modalIngredients').innerHTML = (r.ingredients || []).map(i => `
        <li><i class="fas fa-check-circle" style="color:var(--primary-fresh); margin-top:3px;"></i> <span>${i}</span></li>
      `).join('');

      document.getElementById('modalInstructions').innerHTML = (r.instructions || []).map((step, idx) => `
        <li><strong style="color:var(--primary-deep); font-size:0.9rem;">${idx + 1}.</strong> <span>${step}</span></li>
      `).join('');

      document.getElementById('recipeDetailModal').classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    function printModalRecipe() {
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
      filterRecipes();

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
