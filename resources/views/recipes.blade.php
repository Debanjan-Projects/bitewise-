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
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    /* ============================================================
       BITEWISE DESIGN SYSTEM & THEME TOKENS
       Exact colors preserved: Deep Forest, Fresh Emerald, Soft Mint,
       Warm Gold, Organic Cream, Slate Charcoal.
       ============================================================ */
    :root {
      --primary-deep: #1e4a3b;
      --primary-dark: #143b2e;
      --primary-fresh: #3a7b5c;
      --primary-light: #e6f0ea;
      --primary-lighter: #f2f7f4;
      --accent-gold: #d9a84b;
      --accent-gold-hover: #c49439;
      --accent-gold-light: #fef7e9;
      --cream: #fbf9f4;
      --cream-dark: #f0ede6;
      --charcoal: #1e2a2f;
      --charcoal-soft: #38464d;
      --gray-muted: #5e7178;
      --gray-soft: #f0ede8;
      --gray-border: #e6e1d8;
      --white: #ffffff;
      
      --shadow-sm: 0 2px 8px rgba(30, 74, 59, 0.04);
      --shadow-card: 0 12px 30px rgba(30, 42, 47, 0.05);
      --shadow-card-hover: 0 20px 42px rgba(30, 74, 59, 0.12);
      --shadow-modal: 0 30px 70px rgba(0, 0, 0, 0.25);
      
      --radius-xs: 8px;
      --radius-sm: 14px;
      --radius-card: 22px;
      --radius-lg: 32px;
      --radius-btn: 60px;
      --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--cream);
      color: var(--charcoal);
      line-height: 1.55;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      -webkit-font-smoothing: antialiased;
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 28px;
      width: 100%;
    }

    /* ----- BUTTONS ----- */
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
      box-shadow: 0 4px 14px rgba(30, 74, 59, 0.18);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      letter-spacing: -0.01em;
    }
    .btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 22px rgba(30, 74, 59, 0.26);
      color: white;
    }

    .btn-secondary {
      background: white;
      border: 1px solid var(--gray-border);
      color: var(--charcoal);
      font-weight: 600;
      padding: 12px 26px;
      border-radius: var(--radius-btn);
      font-size: 0.92rem;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }
    .btn-secondary:hover {
      background: var(--gray-soft);
      border-color: #c9c3b8;
      color: var(--charcoal);
      transform: translateY(-2px);
    }

    .btn-accent {
      background: var(--accent-gold);
      border: 1px solid transparent;
      color: #1a2327;
      font-weight: 700;
      padding: 12px 28px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 14px rgba(217, 168, 75, 0.28);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    .btn-accent:hover {
      background: var(--accent-gold-hover);
      transform: translateY(-2px);
      box-shadow: 0 8px 22px rgba(217, 168, 75, 0.35);
      color: #1a2327;
    }

    .eyebrow-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--primary-light);
      color: var(--primary-deep);
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: 6px 14px;
      border-radius: 40px;
      margin-bottom: 12px;
      border: 1px solid rgba(58, 123, 92, 0.15);
    }

    /* ----- NAVBAR ----- */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 100;
      background: rgba(251, 249, 244, 0.9);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(30, 74, 59, 0.08);
      transition: var(--transition);
      padding: 16px 0;
    }
    .navbar .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .brand-wrap {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }
    .logo-badge {
      width: 42px;
      height: 42px;
      background: linear-gradient(135deg, var(--primary-deep), var(--primary-fresh));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.25rem;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.22);
      position: relative;
    }
    .logo-badge::after {
      content: '';
      position: absolute;
      top: -2px;
      right: -2px;
      width: 8px;
      height: 8px;
      background: var(--accent-gold);
      border-radius: 50%;
      border: 2px solid var(--cream);
    }
    .brand-title {
      font-size: 1.55rem;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--primary-deep);
      line-height: 1.1;
    }
    .brand-title span {
      color: var(--primary-fresh);
    }
    .brand-subtitle {
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--gray-muted);
      display: block;
      margin-top: 1px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.7);
      padding: 6px 12px;
      border-radius: 60px;
      border: 1px solid rgba(30, 74, 59, 0.06);
    }
    .nav-link-item {
      text-decoration: none;
      color: var(--charcoal-soft);
      font-size: 0.93rem;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 40px;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .nav-link-item:hover {
      color: var(--primary-deep);
      background: rgba(58, 123, 92, 0.08);
    }
    .nav-link-item.active {
      color: var(--primary-deep);
      background: var(--primary-light);
    }
    .nav-link-item.active::before {
      content: '';
      width: 6px;
      height: 6px;
      background: var(--primary-fresh);
      border-radius: 50%;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .btn-login {
      text-decoration: none;
      color: var(--charcoal);
      font-weight: 700;
      font-size: 0.93rem;
      padding: 8px 16px;
      border-radius: var(--radius-btn);
      transition: var(--transition);
    }
    .btn-login:hover {
      color: var(--primary-deep);
      background: rgba(30, 74, 59, 0.05);
    }
    .hamburger {
      display: none;
      background: white;
      border: 1px solid var(--gray-border);
      width: 42px;
      height: 42px;
      border-radius: 12px;
      font-size: 1.15rem;
      color: var(--charcoal);
      cursor: pointer;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    .hamburger:hover {
      background: var(--gray-soft);
    }

    /* Mobile Drawer */
    .mobile-menu {
      display: none;
      flex-direction: column;
      gap: 8px;
      background: white;
      padding: 20px 24px 26px;
      border-radius: 20px;
      box-shadow: 0 16px 36px rgba(0,0,0,0.08);
      margin-top: 14px;
      border: 1px solid var(--gray-border);
    }
    .mobile-menu.active {
      display: flex;
    }
    .mobile-menu a {
      text-decoration: none;
      color: var(--charcoal);
      font-weight: 600;
      padding: 10px 14px;
      border-radius: 10px;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .mobile-menu a:hover {
      background: var(--primary-lighter);
      color: var(--primary-deep);
    }
    .mobile-menu .divider {
      height: 1px;
      background: var(--gray-border);
      margin: 8px 0;
    }

    /* ============================================================
       PAGE HEADER HERO
       ============================================================ */
    .recipes-hero {
      padding: 56px 0 42px;
      text-align: center;
      background: linear-gradient(180deg, rgba(230, 240, 234, 0.5) 0%, rgba(251, 249, 244, 0) 100%);
      border-bottom: 1px solid rgba(30, 74, 59, 0.05);
      position: relative;
    }
    .page-title {
      font-size: clamp(2.4rem, 4.4vw, 3.4rem);
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.03em;
      line-height: 1.15;
      margin-bottom: 14px;
    }
    .page-title .highlight-text {
      background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-fresh) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .page-subtitle {
      font-size: 1.12rem;
      color: var(--charcoal-soft);
      max-width: 680px;
      margin: 0 auto 28px;
      line-height: 1.6;
    }
    .hero-stats {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .hero-stat-pill {
      background: #ffffff;
      border: 1px solid var(--gray-border);
      padding: 8px 20px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--primary-deep);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.04);
    }

    /* ============================================================
       INTERACTIVE SEARCH & FILTER CONSOLE
       ============================================================ */
    .controls-toolbar {
      padding: 36px 0 24px;
    }
    .filter-card-console {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 24px 28px;
      margin-bottom: 30px;
    }
    .search-sort-bar {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
      flex-wrap: wrap;
      align-items: center;
    }
    .search-box-wrapper {
      flex: 1;
      min-width: 280px;
      position: relative;
    }
    .search-box-wrapper .search-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-muted);
      font-size: 1rem;
      pointer-events: none;
    }
    .search-input {
      width: 100%;
      padding: 14px 44px 14px 48px;
      border: 1px solid var(--gray-border);
      border-radius: var(--radius-btn);
      background: var(--cream);
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--charcoal);
      outline: none;
      transition: var(--transition);
    }
    .search-input:focus {
      border-color: var(--primary-deep);
      background: white;
      box-shadow: 0 0 0 4px rgba(30, 74, 59, 0.1);
    }
    .clear-search-btn {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--gray-muted);
      cursor: pointer;
      display: none;
      font-size: 0.95rem;
      padding: 4px;
    }
    .clear-search-btn:hover {
      color: var(--charcoal);
    }

    .select-dropdown {
      padding: 13px 20px;
      border: 1px solid var(--gray-border);
      border-radius: var(--radius-btn);
      background: var(--cream);
      font-size: 0.92rem;
      font-family: inherit;
      color: var(--charcoal);
      font-weight: 600;
      cursor: pointer;
      outline: none;
      transition: var(--transition);
    }
    .select-dropdown:focus {
      border-color: var(--primary-deep);
      background: white;
    }

    /* Category Filter Pills */
    .filter-pills-wrap {
      display: flex;
      align-items: center;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 6px;
      scrollbar-width: none;
    }
    .filter-pills-wrap::-webkit-scrollbar {
      display: none;
    }
    .filter-pill {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      color: var(--charcoal-soft);
      padding: 8px 18px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .filter-pill:hover {
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
      background: var(--primary-lighter);
    }
    .filter-pill.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.18);
    }
    .filter-pill .pill-badge {
      background: rgba(255, 255, 255, 0.25);
      font-size: 0.72rem;
      padding: 2px 7px;
      border-radius: 20px;
      font-weight: 700;
    }
    .filter-pill:not(.active) .pill-badge {
      background: rgba(30, 74, 59, 0.08);
      color: var(--primary-deep);
    }

    /* Sub-filters row: Calories, Prep Time & Results count */
    .filter-sub-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 18px;
      padding-top: 16px;
      border-top: 1px solid var(--gray-soft);
      flex-wrap: wrap;
      gap: 16px;
    }
    .results-count-text {
      font-size: 0.92rem;
      color: var(--gray-muted);
      font-weight: 600;
    }
    .results-count-text strong {
      color: var(--primary-deep);
    }
    .sub-filter-chips {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .sub-chip-label {
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--gray-muted);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .calorie-chip {
      background: white;
      border: 1px solid var(--gray-border);
      padding: 5px 14px;
      border-radius: 30px;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--charcoal-soft);
      cursor: pointer;
      transition: var(--transition);
    }
    .calorie-chip:hover {
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
    }
    .calorie-chip.active {
      background: var(--primary-fresh);
      color: white;
      border-color: var(--primary-fresh);
    }
    .reset-filters-btn {
      background: none;
      border: none;
      color: #b54949;
      font-size: 0.85rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 8px;
    }
    .reset-filters-btn:hover {
      text-decoration: underline;
    }

    /* ============================================================
       RECIPES DISCOVERY GRID
       ============================================================ */
    .discovery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
      gap: 30px;
      padding: 10px 0 60px;
    }

    .food-card {
      background: white;
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-border);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      position: relative;
    }
    .food-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.28);
    }
    .card-img-wrapper {
      position: relative;
      height: 205px;
      background: #e8eee9;
      overflow: hidden;
    }
    .card-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .food-card:hover .card-img-wrapper img {
      transform: scale(1.06);
    }
    .card-category-badge {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(30, 74, 59, 0.92);
      backdrop-filter: blur(6px);
      color: white;
      padding: 4px 12px;
      border-radius: var(--radius-btn);
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .card-time-badge {
      position: absolute;
      bottom: 12px;
      left: 14px;
      background: rgba(30, 42, 47, 0.85);
      backdrop-filter: blur(4px);
      color: white;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .card-bookmark-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(4px);
      border: none;
      color: var(--charcoal);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
      font-size: 0.95rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card-bookmark-btn:hover {
      background: white;
      color: #e04b4b;
      transform: scale(1.1);
    }
    .card-bookmark-btn.active {
      color: #e04b4b;
      background: white;
    }

    .food-card .content {
      padding: 22px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .food-card h4 {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--charcoal);
      margin-bottom: 8px;
      line-height: 1.32;
      letter-spacing: -0.015em;
    }
    .food-card .meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.86rem;
      color: var(--gray-muted);
      margin-bottom: 14px;
    }
    .card-cal-pill {
      font-weight: 800;
      color: var(--primary-deep);
      background: var(--primary-light);
      padding: 4px 12px;
      border-radius: 30px;
      font-size: 0.82rem;
    }
    .rating {
      color: var(--charcoal);
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .rating i {
      color: var(--accent-gold);
    }

    /* Macro indicators */
    .macro-preview-bar {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      background: var(--cream);
      padding: 8px 10px;
      border-radius: var(--radius-sm);
      margin-bottom: 14px;
      border: 1px solid var(--gray-border);
      text-align: center;
    }
    .macro-preview-item {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--charcoal-soft);
    }
    .macro-preview-item span {
      display: block;
      font-size: 0.68rem;
      color: var(--gray-muted);
      text-transform: uppercase;
    }

    .card-author-row {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 0;
      border-top: 1px solid var(--gray-soft);
      margin-bottom: 16px;
      font-size: 0.84rem;
      color: var(--charcoal-soft);
    }
    .card-author-row strong {
      color: var(--charcoal);
    }
    .author-mini-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 800;
    }

    .food-card .btn-secondary {
      width: 100%;
      padding: 11px 20px;
      font-size: 0.9rem;
      margin-top: auto;
      justify-content: center;
    }
    .food-card .btn-secondary:hover {
      background: var(--primary-deep);
      border-color: var(--primary-deep);
      color: white;
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 70px 24px;
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 2px dashed var(--gray-border);
      grid-column: 1 / -1;
    }
    .empty-state i {
      font-size: 3.2rem;
      color: var(--primary-fresh);
      margin-bottom: 16px;
    }
    .empty-state h3 {
      font-size: 1.4rem;
      color: var(--charcoal);
      margin-bottom: 8px;
      font-weight: 800;
    }
    .empty-state p {
      color: var(--gray-muted);
      font-size: 1rem;
      max-width: 440px;
      margin: 0 auto 20px;
    }

    /* ============================================================
       RECIPE DETAIL MODAL (Elevated Gourmet Presentation)
       ============================================================ */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(22, 38, 31, 0.65);
      z-index: 200;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      align-items: center;
      justify-content: center;
      padding: 24px;
      opacity: 0;
      transition: opacity 0.25s ease;
    }
    .modal-overlay.active {
      display: flex;
      opacity: 1;
    }
    .modal-card {
      background: #ffffff;
      border-radius: var(--radius-lg);
      max-width: 720px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow-modal);
      position: relative;
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      border: 1px solid var(--gray-border);
    }
    @keyframes modalSlideUp {
      from { transform: translateY(24px) scale(0.97); opacity: 0; }
      to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .modal-header-img {
      height: 240px;
      width: 100%;
      position: relative;
      background: var(--primary-light);
      overflow: hidden;
    }
    .modal-header-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .modal-header-badge {
      position: absolute;
      bottom: 18px;
      left: 20px;
      background: rgba(30, 74, 59, 0.92);
      backdrop-filter: blur(6px);
      color: white;
      font-size: 0.8rem;
      font-weight: 700;
      padding: 5px 14px;
      border-radius: 40px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .modal-close-btn {
      position: absolute;
      top: 18px;
      right: 18px;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(6px);
      border: none;
      font-size: 1.15rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--charcoal);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      transition: var(--transition);
      z-index: 10;
    }
    .modal-close-btn:hover {
      background: white;
      transform: scale(1.08);
      color: #b54949;
    }

    .modal-body {
      padding: 32px 34px;
    }
    .modal-top-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 20px;
    }
    .modal-title {
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.025em;
      line-height: 1.25;
      margin-bottom: 6px;
    }
    .modal-author {
      font-size: 0.95rem;
      color: var(--gray-muted);
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .modal-author i {
      color: var(--primary-fresh);
    }
    .modal-quick-actions {
      display: flex;
      gap: 8px;
    }

    /* Nutritional Macro Dashboard in modal */
    .nutrition-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      background: var(--cream);
      padding: 18px 20px;
      border-radius: var(--radius-card);
      margin-bottom: 26px;
      border: 1px solid var(--gray-border);
      text-align: center;
    }
    .nutrition-item .val {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--primary-deep);
      line-height: 1.1;
    }
    .nutrition-item .lbl {
      font-size: 0.72rem;
      color: var(--gray-muted);
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: 0.05em;
      margin-top: 4px;
    }

    /* Servings adjuster */
    .servings-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--primary-lighter);
      padding: 10px 18px;
      border-radius: var(--radius-sm);
      margin-bottom: 20px;
      border: 1px solid var(--primary-light);
    }
    .servings-control {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .servings-btn {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: white;
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-weight: 800;
      color: var(--primary-deep);
      transition: var(--transition);
    }
    .servings-btn:hover {
      background: var(--primary-deep);
      color: white;
      border-color: var(--primary-deep);
    }
    .servings-count {
      font-weight: 800;
      color: var(--charcoal);
      font-size: 0.95rem;
    }

    .modal-section-title {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin: 24px 0 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      letter-spacing: -0.01em;
    }
    .ingredients-list, .instructions-list {
      list-style: none;
    }
    .ingredients-list li {
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      transition: background 0.15s ease;
      color: var(--charcoal);
    }
    .ingredients-list li:hover {
      background: var(--cream);
    }
    .ingredients-list li.checked {
      text-decoration: line-through;
      color: var(--gray-muted);
    }
    .ingredient-checkbox {
      width: 18px;
      height: 18px;
      border-radius: 4px;
      border: 2px solid var(--primary-fresh);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: var(--transition);
    }
    .ingredients-list li.checked .ingredient-checkbox {
      background: var(--primary-fresh);
      color: white;
    }
    .ingredient-checkbox i {
      font-size: 0.65rem;
      display: none;
    }
    .ingredients-list li.checked .ingredient-checkbox i {
      display: block;
    }

    .instructions-list li {
      padding: 12px 14px;
      border-radius: 12px;
      background: var(--cream);
      border: 1px solid var(--gray-border);
      margin-bottom: 10px;
      font-size: 0.95rem;
      display: flex;
      gap: 14px;
      align-items: flex-start;
      line-height: 1.55;
    }
    .step-number {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: var(--primary-deep);
      color: white;
      font-size: 0.8rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }

    /* Modal action footer */
    .modal-action-footer {
      margin-top: 32px;
      padding-top: 20px;
      border-top: 1px solid var(--gray-soft);
      display: flex;
      gap: 14px;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    /* ============================================================
       ROLE SELECTION MODAL
       ============================================================ */
    .role-modal {
      background: white;
      padding: 44px 40px;
      border-radius: var(--radius-lg);
      max-width: 500px;
      width: 100%;
      text-align: center;
      box-shadow: var(--shadow-modal);
      border: 1px solid var(--gray-border);
      position: relative;
    }
    .role-modal h3 {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 8px;
    }
    .role-modal p {
      color: var(--gray-muted);
      margin-bottom: 28px;
      font-size: 0.98rem;
    }

    /* ============================================================
       TOAST NOTIFICATIONS
       ============================================================ */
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
      padding: 14px 22px;
      border-radius: var(--radius-btn);
      font-size: 0.92rem;
      font-weight: 600;
      box-shadow: 0 10px 30px rgba(0,0,0,0.22);
      display: flex;
      align-items: center;
      gap: 10px;
      animation: toastIn 0.3s ease-out;
    }
    .toast i.fa-check-circle {
      color: #4ade80;
    }
    .toast i.fa-info-circle {
      color: var(--accent-gold);
    }
    @keyframes toastIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    /* ============================================================
       FOOTER
       ============================================================ */
    .footer {
      background: #17242a;
      color: #bcc9cf;
      padding: 70px 0 34px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      margin-top: auto;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 2.2fr 1fr 1.2fr 1.2fr;
      gap: 48px;
      margin-bottom: 50px;
    }
    .footer-brand .brand-wrap {
      margin-bottom: 14px;
    }
    .footer-brand .brand-title {
      color: white;
    }
    .footer-brand p {
      color: #9cb0b8;
      font-size: 0.95rem;
      line-height: 1.6;
      max-width: 360px;
      margin-bottom: 22px;
    }
    .footer-socials {
      display: flex;
      gap: 12px;
    }
    .social-btn {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #bcc9cf;
      text-decoration: none;
      transition: var(--transition);
      font-size: 0.95rem;
    }
    .social-btn:hover {
      background: var(--primary-fresh);
      color: white;
      transform: translateY(-2px);
    }

    .footer h4 {
      color: white;
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 18px;
      letter-spacing: -0.01em;
    }
    .footer-links-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .footer-links-list a {
      color: #9cb0b8;
      text-decoration: none;
      font-size: 0.92rem;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .footer-links-list a:hover {
      color: white;
      transform: translateX(3px);
    }
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding-top: 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      font-size: 0.88rem;
      color: #798e96;
    }

    /* ============================================================
       RESPONSIVE BREAKPOINTS
       ============================================================ */
    @media (max-width: 840px) {
      .nav-links { display: none; }
      .nav-actions .btn-primary { display: none; }
      .hamburger { display: flex; }
      .page-title { font-size: 2.1rem; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
      .nutrition-grid { grid-template-columns: repeat(2, 1fr); }
      .filter-card-console { padding: 20px; }
    }
    @media (max-width: 600px) {
      .container { padding: 0 20px; }
      .footer-grid { grid-template-columns: 1fr; gap: 30px; }
      .modal-body { padding: 24px 20px; }
      .modal-top-row { flex-direction: column; }
      .modal-action-footer { flex-direction: column-reverse; }
      .modal-action-footer button, .modal-action-footer a { width: 100%; justify-content: center; }
      .footer-bottom { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

  <!-- ============================================================
       STICKY NAVIGATION BAR (Consistent Brand Navbar)
       ============================================================ -->
  <nav class="navbar">
    <div class="container">
      <a href="{{ url('/') }}" class="brand-wrap">
        <div class="logo-badge">
          <i class="fas fa-leaf"></i>
        </div>
        <div>
          <div class="brand-title">Bite<span>Wise</span></div>
          <span class="brand-subtitle">Nutrition & Culinary Hub</span>
        </div>
      </a>
      
      <!-- Desktop Navigation Links -->
      <div class="nav-links">
        <a href="{{ url('/') }}" class="nav-link-item">Home</a>
        <a href="{{ route('recipes') }}" class="nav-link-item active">Recipes</a>
        <a href="{{ route('diet-plans') }}" class="nav-link-item">Diet Plans</a>
        <a href="{{ route('about') }}" class="nav-link-item">About</a>
      </div>

      <!-- Desktop Nav Actions -->
      <div class="nav-actions">
        @auth
          <a href="{{ url('/dashboard') }}" class="btn-primary" style="padding: 10px 22px; font-size: 0.9rem;">
            <i class="fas fa-user-circle"></i> Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" class="btn-login">Log In</a>
          <button class="btn-primary get-started-btn" style="padding: 10px 24px; font-size: 0.9rem;">
            Get Started <i class="fas fa-arrow-right" style="font-size:0.8rem;"></i>
          </button>
        @endauth
        
        <!-- Mobile Hamburger Button -->
        <button class="hamburger" id="mobileMenuBtn" aria-label="Toggle Navigation Menu">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Dropdown Drawer -->
    <div class="container">
      <div class="mobile-menu" id="mobileMenu">
        <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
        <a href="{{ route('recipes') }}"><i class="fas fa-utensils"></i> Recipes</a>
        <a href="{{ route('diet-plans') }}"><i class="fas fa-calendar-alt"></i> Diet Plans</a>
        <a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> About Us</a>
        <div class="divider"></div>
        @auth
          <a href="{{ url('/dashboard') }}" style="color:var(--primary-deep); font-weight:700;">
            <i class="fas fa-columns"></i> Go to Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Log In</a>
          <a href="javascript:void(0)" class="get-started-btn" style="background:var(--primary-deep); color:white; justify-content:center;">
            Get Started Free &rarr;
          </a>
        @endauth
      </div>
    </div>
  </nav>

  <!-- ============================================================
       PAGE HERO
       ============================================================ -->
  <header class="recipes-hero">
    <div class="container">
      <div class="eyebrow-badge">
        <i class="fas fa-mortar-pestle"></i> Culinary Catalog
      </div>
      <h1 class="page-title">
        Explore Chef-Crafted Recipes.<br>
        <span class="highlight-text">Calibrated for Your Health.</span>
      </h1>
      <p class="page-subtitle">
        Discover nutritionally calibrated, whole-food recipes with full macronutrient transparency published by BiteWise accredited culinary contributors.
      </p>
      
      <div class="hero-stats">
        <div class="hero-stat-pill">
          <i class="fas fa-utensils" style="color:var(--accent-gold);"></i> 500+ Verified Dishes
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-user-check" style="color:var(--primary-fresh);"></i> Accredited Authors
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-chart-pie" style="color:var(--primary-deep);"></i> 100% Macro Transparency
        </div>
        <div class="hero-stat-pill">
          <i class="fas fa-heart" style="color:#d9534f;"></i> Dietitian Approved
        </div>
      </div>
    </div>
  </header>

  <!-- ============================================================
       MAIN CONTENT CONTAINER
       ============================================================ -->
  <main class="container">
    
    <!-- INTERACTIVE SEARCH & FILTER CONSOLE -->
    <div class="controls-toolbar">
      <div class="filter-card-console">
        
        <!-- Top Search & Sort Row -->
        <div class="search-sort-bar">
          <div class="search-box-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input 
              type="text" 
              id="recipeSearchInput" 
              class="search-input" 
              placeholder="Search by dish name, ingredient (e.g. salmon, quinoa), or author..." 
              oninput="handleSearchInput()" 
            />
            <button class="clear-search-btn" id="clearSearchBtn" onclick="clearSearch()" aria-label="Clear Search">
              <i class="fas fa-times-circle"></i>
            </button>
          </div>

          <select id="recipeSortSelect" class="select-dropdown" onchange="filterRecipes()">
            <option value="featured">Sort: Featured Collection</option>
            <option value="rating">Highest Rated ★</option>
            <option value="cal-low">Calories: Low to High</option>
            <option value="cal-high">Calories: High to Low</option>
            <option value="time">Prep Time: Quickest</option>
            <option value="protein-high">Protein: High to Low</option>
          </select>

          <button type="button" class="btn-accent" style="padding:12px 20px; white-space:nowrap;" onclick="openBiteWiseAi('find')">
            <i class="fas fa-wand-magic-sparkles"></i> Ask Dietora
          </button>
        </div>

        <!-- Category Filter Pills -->
        <div class="filter-pills-wrap" id="filterPillsContainer">
          <button class="filter-pill active" data-cat="all" onclick="selectCategory('all', this)">
            <i class="fas fa-border-all"></i> All Recipes <span class="pill-badge" id="count-all">12</span>
          </button>
          <button class="filter-pill" data-cat="Breakfast" onclick="selectCategory('Breakfast', this)">
            <i class="fas fa-sun"></i> Breakfast <span class="pill-badge" id="count-breakfast">3</span>
          </button>
          <button class="filter-pill" data-cat="Lunch" onclick="selectCategory('Lunch', this)">
            <i class="fas fa-bowl-rice"></i> Lunch <span class="pill-badge" id="count-lunch">3</span>
          </button>
          <button class="filter-pill" data-cat="Dinner" onclick="selectCategory('Dinner', this)">
            <i class="fas fa-moon"></i> Dinner <span class="pill-badge" id="count-dinner">4</span>
          </button>
          <button class="filter-pill" data-cat="Snack" onclick="selectCategory('Snack', this)">
            <i class="fas fa-apple-whole"></i> Healthy Snacks <span class="pill-badge" id="count-snack">2</span>
          </button>
          <button class="filter-pill" data-cat="High Protein" onclick="selectCategory('High Protein', this)">
            <i class="fas fa-dumbbell"></i> High Protein
          </button>
          <button class="filter-pill" data-cat="Vegan" onclick="selectCategory('Vegan', this)">
            <i class="fas fa-leaf"></i> Vegan / Plant-Based
          </button>
          <button class="filter-pill" data-cat="Keto" onclick="selectCategory('Keto', this)">
            <i class="fas fa-seedling"></i> Low Carb / Keto
          </button>
        </div>

        <!-- Sub-filter row: Calories & Results Count -->
        <div class="filter-sub-bar">
          <div class="sub-filter-chips">
            <span class="sub-chip-label"><i class="fas fa-fire-alt"></i> Calorie Budget:</span>
            <button class="calorie-chip active" data-cal="all" onclick="selectCalorieBudget('all', this)">Any</button>
            <button class="calorie-chip" data-cal="under300" onclick="selectCalorieBudget('under300', this)">&lt; 300 kcal</button>
            <button class="calorie-chip" data-cal="300-450" onclick="selectCalorieBudget('300-450', this)">300 - 450 kcal</button>
            <button class="calorie-chip" data-cal="over450" onclick="selectCalorieBudget('over450', this)">450+ kcal</button>
          </div>

          <div style="display:flex; align-items:center; gap:14px;">
            <div class="results-count-text" id="resultsCount">
              Showing <strong id="displayedCount">12</strong> verified recipes
            </div>
            <button class="reset-filters-btn" id="resetFiltersBtn" onclick="resetAllFilters()" style="display:none;">
              <i class="fas fa-rotate-left"></i> Reset
            </button>
          </div>
        </div>

      </div>
    </div>

    <!-- RECIPES DISCOVERY GRID -->
    <div class="discovery-grid" id="recipesGrid">
      <!-- Dynamically injected via JavaScript -->
    </div>

  </main>

  <!-- ============================================================
       RECIPE DETAIL MODAL (Luxury Culinary Presentation Card)
       ============================================================ -->
  <div class="modal-overlay" id="recipeDetailModal">
    <div class="modal-card">
      <div class="modal-header-img" id="modalRecipeImg">
        🥗
      </div>
      <button class="modal-close-btn" onclick="closeModal('recipeDetailModal')" aria-label="Close modal">
        <i class="fas fa-times"></i>
      </button>
      
      <div class="modal-body">
        <div class="modal-top-row">
          <div>
            <h2 class="modal-title" id="modalRecipeTitle">Recipe Title</h2>
            <div class="modal-author" id="modalRecipeAuthor">
              <i class="fas fa-check-circle"></i> Published by Author
            </div>
          </div>
          <div class="modal-quick-actions">
            <button class="btn-secondary" style="padding:8px 16px; font-size:0.85rem;" onclick="shareRecipe()">
              <i class="fas fa-share-alt"></i> Share
            </button>
            <button class="btn-secondary" style="padding:8px 16px; font-size:0.85rem;" onclick="printModalRecipe()">
              <i class="fas fa-print"></i> Print
            </button>
          </div>
        </div>

        <!-- Calorie & Macro Dashboard -->
        <div class="nutrition-grid">
          <div class="nutrition-item">
            <div class="val" id="modalCalories">340</div>
            <div class="lbl">Calories (kcal)</div>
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
            <div class="lbl">Healthy Fat</div>
          </div>
        </div>

        <!-- Interactive Servings Adjuster -->
        <div class="servings-toolbar">
          <span style="font-size:0.88rem; font-weight:700; color:var(--primary-deep); display:inline-flex; align-items:center; gap:8px;">
            <i class="fas fa-users"></i> Recipe Servings
          </span>
          <div class="servings-control">
            <button class="servings-btn" onclick="adjustServings(-1)" aria-label="Decrease Servings">-</button>
            <span class="servings-count" id="servingsDisplay">2 Servings</span>
            <button class="servings-btn" onclick="adjustServings(1)" aria-label="Increase Servings">+</button>
          </div>
        </div>

        <!-- Ingredients Checklist -->
        <div class="modal-section-title">
          <i class="fas fa-carrot" style="color:var(--primary-fresh);"></i>
          <span>Ingredients Checklist (Click items as you prep)</span>
        </div>
        <ul class="ingredients-list" id="modalIngredients">
          <!-- Injected via JS -->
        </ul>

        <!-- Step-by-Step Instructions -->
        <div class="modal-section-title">
          <i class="fas fa-list-check" style="color:var(--accent-gold);"></i>
          <span>Step-by-Step Instructions</span>
        </div>
        <ol class="instructions-list" id="modalInstructions">
          <!-- Injected via JS -->
        </ol>

        <!-- Modal Action Footer -->
        <div class="modal-action-footer">
          <button class="btn-secondary" onclick="closeModal('recipeDetailModal')">
            <i class="fas fa-arrow-left"></i> Back to Recipes
          </button>
          @auth
            <a href="{{ url('/dashboard') }}" class="btn-primary">
              <i class="fas fa-bookmark"></i> Save to Seeker Studio &rarr;
            </a>
          @else
            <button class="btn-primary get-started-btn">
              <i class="fas fa-heart"></i> Save & Rate Recipe &rarr;
            </button>
          @endauth
        </div>
      </div>
    </div>
  </div>

  <!-- ============================================================
       ROLE SELECTION MODAL
       ============================================================ -->
  <div class="modal-overlay" id="roleModalOverlay">
    <div class="role-modal">
      <button class="modal-close-btn" onclick="closeModal('roleModalOverlay')" aria-label="Close modal">
        <i class="fas fa-times"></i>
      </button>
      <div class="eyebrow-badge">
        <i class="fas fa-sparkles"></i> Welcome to BiteWise
      </div>
      <h3>Join BiteWise</h3>
      <p>Choose your pathway to explore or publish verified culinary recipes today.</p>
      
      <div style="display:flex; flex-direction:column; gap:16px;">
        <a href="{{ route('register') }}" class="btn-primary" style="justify-content:center; padding:14px;">
          <i class="fas fa-user-plus"></i> Join as Seeker (Instant Access)
        </a>
        <a href="{{ route('register') }}?role=contributor" class="btn-secondary" style="justify-content:center; border-color:var(--accent-gold); color:#8d651a; font-weight:700; padding:14px;">
          <i class="fas fa-pen-nib"></i> Request Contributor Access
        </a>
        <a href="{{ route('login') }}" style="color:var(--primary-deep); font-weight:700; font-size:0.9rem; text-decoration:underline; margin-top:10px;">
          Already have an account? Log In
        </a>
      </div>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ============================================================
       PROFESSIONAL FOOTER
       ============================================================ -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        
        <!-- Brand & Narrative -->
        <div class="footer-brand">
          <a href="{{ url('/') }}" class="brand-wrap">
            <div class="logo-badge">
              <i class="fas fa-leaf"></i>
            </div>
            <div>
              <div class="brand-title">Bite<span>Wise</span></div>
              <span class="brand-subtitle" style="color:#798e96;">Recipes & Diet Plans</span>
            </div>
          </a>
          <p>
            Better food, better habits. The accredited recipe & diet plan platform dedicated to nutritional transparency and authentic home cooking.
          </p>
          <div class="footer-socials">
            <a href="#" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-btn" aria-label="GitHub"><i class="fab fa-github"></i></a>
          </div>
        </div>

        <!-- Explore Navigation -->
        <div>
          <h4>Explore</h4>
          <ul class="footer-links-list">
            <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Home</a></li>
            <li><a href="{{ route('recipes') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> All Recipes</a></li>
            <li><a href="{{ route('diet-plans') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Diet Plans</a></li>
            <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> About BiteWise</a></li>
          </ul>
        </div>

        <!-- Account -->
        <div>
          <h4>Account</h4>
          <ul class="footer-links-list">
            @auth
              <li><a href="{{ url('/dashboard') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Dashboard</a></li>
            @else
              <li><a href="{{ route('login') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Log In</a></li>
              <li><a href="{{ route('register') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Register as Seeker</a></li>
              <li><a href="{{ route('register') }}?role=contributor"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Contributor Access</a></li>
            @endauth
          </ul>
        </div>

        <!-- Portals -->
        <div>
          <h4>Portals</h4>
          <ul class="footer-links-list">
            <li><a href="{{ route('login', ['portal' => 'admin']) }}"><i class="fas fa-shield-alt" style="font-size:0.75rem; color:var(--accent-gold);"></i> Admin Portal</a></li>
            <li><a href="{{ route('login', ['portal' => 'contributor']) }}"><i class="fas fa-pen-nib" style="font-size:0.75rem; color:var(--primary-fresh);"></i> Contributor Portal</a></li>
            <li><a href="{{ route('recipes') }}"><i class="fas fa-book-open" style="font-size:0.75rem;"></i> Public Directory</a></li>
          </ul>
        </div>

      </div>

      <!-- Bottom Copyright -->
      <div class="footer-bottom">
        <div>
          &copy; {{ date('Y') }} BiteWise. All rights reserved. Version 2.0
        </div>
        <div>
          <span style="color:#9cb0b8;"><i class="fas fa-heart" style="color:#d9534f;"></i> Built for authentic healthy living</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- ============================================================
       INTERACTIVE JAVASCRIPT LOGIC
       - Dynamic Filtering (Keyword, Category, Calories, Sort)
       - Servings Adjuster with Ingredient Scaling
       - Ingredient Interactive Checkboxes
       - Bookmarking synced with localStorage
       - Detail Modal & Printing
       - Toast Notifications
       ============================================================ -->
  <script>
    /* ========== RECIPES DATASET ========== */
    const ALL_RECIPES = [
      {
        id: 1,
        title: "Mediterranean Quinoa Bowl",
        category: "Breakfast",
        tags: ["Vegan", "High Protein", "Mediterranean"],
        calories: 340,
        protein: 14,
        carbs: 42,
        fat: 12,
        prepTime: 15,
        rating: 4.8,
        reviewsCount: 42,
        author: "Anna K. (Dietitian)",
        emoji: "🥗",
        imageUrl: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&auto=format&fit=crop&q=80",
        description: "Fluffy organic quinoa tossed with fresh cucumbers, cherry tomatoes, Kalamata olives, chickpeas, and a bright lemon-tahini dressing.",
        baseServings: 2,
        ingredients: [
          { amount: 1, unit: "cup", name: "cooked organic quinoa" },
          { amount: 0.5, unit: "cup", name: "diced Persian cucumbers" },
          { amount: 0.5, unit: "cup", name: "halved cherry tomatoes" },
          { amount: 0.25, unit: "cup", name: "Kalamata olives, pitted and halved" },
          { amount: 0.5, unit: "cup", name: "rinsed chickpeas" },
          { amount: 2, unit: "tbsp", name: "extra virgin olive oil & fresh lemon juice" }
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
        tags: ["Vegan", "High Protein"],
        calories: 280,
        protein: 18,
        carbs: 26,
        fat: 10,
        prepTime: 20,
        rating: 4.5,
        reviewsCount: 27,
        author: "Marcus R. (Chef)",
        emoji: "🍲",
        imageUrl: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80",
        description: "Crispy pan-seared organic tofu and crisp seasonal vegetables tossed in a tangy fresh ginger, garlic, and low-sodium tamari reduction.",
        baseServings: 2,
        ingredients: [
          { amount: 200, unit: "g", name: "extra firm organic tofu, pressed & cubed" },
          { amount: 1, unit: "cup", name: "broccoli florets & sliced red bell peppers" },
          { amount: 1, unit: "tbsp", name: "grated fresh ginger root & 2 minced garlic cloves" },
          { amount: 2, unit: "tbsp", name: "low-sodium tamari or coconut aminos" },
          { amount: 1, unit: "tsp", name: "toasted sesame oil & sesame seeds" }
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
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&auto=format&fit=crop&q=80",
        description: "Toasted artisan sourdough topped with creamy mashed Haas avocado, heirloom radish, chili flakes, and organic microgreens.",
        baseServings: 2,
        ingredients: [
          { amount: 2, unit: "slices", name: "toasted whole grain artisan sourdough" },
          { amount: 1, unit: "piece", name: "ripe Haas avocado, mashed with lime juice" },
          { amount: 3, unit: "slices", name: "heirloom red radish" },
          { amount: 1, unit: "pinch", name: "pink Himalayan sea salt & red chili flakes" },
          { amount: 1, unit: "tbsp", name: "fresh sunflower microgreens" }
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
        imageUrl: "https://images.unsplash.com/photo-1590301157890-4810ed352733?w=700&auto=format&fit=crop&q=80",
        description: "Antioxidant-packed smoothie bowl blended with wild blueberries, acai berry puree, almond milk, chia seeds, and cacao nibs.",
        baseServings: 1,
        ingredients: [
          { amount: 1, unit: "cup", name: "frozen wild blueberries & banana" },
          { amount: 1, unit: "packet", name: "unsweetened organic acai puree" },
          { amount: 0.5, unit: "cup", name: "unsweetened almond milk" },
          { amount: 1, unit: "tbsp", name: "organic chia seeds & raw cacao nibs" }
        ],
        instructions: [
          "Blend berries, acai, banana, and almond milk until thick and smooth.",
          "Pour into a chilled bowl and arrange fresh berries, chia seeds, and cacao nibs on top."
        ]
      },
      {
        id: 5,
        title: "Avocado Sourdough with Poached Egg",
        category: "Breakfast",
        tags: ["High Protein"],
        calories: 360,
        protein: 16,
        carbs: 28,
        fat: 20,
        prepTime: 15,
        rating: 4.9,
        reviewsCount: 78,
        author: "Sarah Johnson",
        emoji: "🍳",
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&auto=format&fit=crop&q=80",
        description: "Crispy artisan sourdough bread crowned with creamy Haas avocado, seasoned poached organic egg, and radish microgreens.",
        baseServings: 2,
        ingredients: [
          { amount: 2, unit: "slices", name: "artisanal sourdough bread" },
          { amount: 1, unit: "piece", name: "ripe Haas avocado, lightly mashed" },
          { amount: 2, unit: "pieces", name: "organic pasture-raised eggs" },
          { amount: 1, unit: "tbsp", name: "extra virgin olive oil" }
        ],
        instructions: [
          "Toast sourdough in a skillet with olive oil until golden.",
          "Poach eggs in simmering water for 3 minutes for silky yolks.",
          "Layer mashed avocado onto toast, top with poached eggs, sea salt, and microgreens."
        ]
      },
      {
        id: 6,
        title: "Honey Glazed Salmon & Asparagus",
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
        imageUrl: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=700&auto=format&fit=crop&q=80",
        description: "Wild-caught Atlantic salmon fillet glazed with raw honey, Dijon mustard, garlic, served beside tender roasted asparagus spears.",
        baseServings: 2,
        ingredients: [
          { amount: 2, unit: "fillets", name: "Atlantic salmon (6 oz each)" },
          { amount: 1, unit: "bunch", name: "tender asparagus, trimmed" },
          { amount: 1, unit: "tbsp", name: "raw honey & 1 tsp Dijon mustard" },
          { amount: 2, unit: "tbsp", name: "olive oil & fresh lemon slices" }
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
        imageUrl: "https://images.unsplash.com/photo-1547592166-23ac45744acd?w=700&auto=format&fit=crop&q=80",
        description: "Hearty Italian stew featuring organic chickpeas, sweet San Marzano tomatoes, baby spinach, rosemary, and extra virgin olive oil.",
        baseServings: 3,
        ingredients: [
          { amount: 2, unit: "cans", name: "organic chickpeas, rinsed" },
          { amount: 1, unit: "can", name: "crushed San Marzano tomatoes" },
          { amount: 2, unit: "cups", name: "fresh baby spinach leaves" },
          { amount: 1, unit: "small", name: "yellow onion & 3 garlic cloves" }
        ],
        instructions: [
          "Sauté onion and garlic in olive oil until translucent.",
          "Add crushed tomatoes, chickpeas, rosemary, and vegetable broth. Simmer for 20 minutes.",
          "Stir in baby spinach until wilted, season with sea salt, and serve warm with crusty bread."
        ]
      },
      {
        id: 8,
        title: "Grilled Chicken Caesar Salad",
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
        imageUrl: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&auto=format&fit=crop&q=80",
        description: "Herb-marinated grilled chicken breast sliced over crisp Romaine lettuce, shaved Parmesan cheese, and house-made avocado oil Caesar dressing.",
        baseServings: 2,
        ingredients: [
          { amount: 1, unit: "large", name: "organic chicken breast, grilled & sliced" },
          { amount: 3, unit: "cups", name: "chopped Romaine lettuce hearts" },
          { amount: 2, unit: "tbsp", name: "shaved Aged Parmesan cheese" },
          { amount: 2, unit: "tbsp", name: "avocado-oil based Caesar dressing" }
        ],
        instructions: [
          "Season chicken breast with garlic powder, oregano, salt, and pepper. Grill for 6 minutes per side.",
          "Toss Romaine lettuce with Caesar dressing.",
          "Top with warm sliced chicken breast and shaved Parmesan."
        ]
      },
      {
        id: 9,
        title: "Greek Lemon Herb Chicken Bowl",
        category: "Dinner",
        tags: ["High Protein", "Mediterranean"],
        calories: 460,
        protein: 44,
        carbs: 22,
        fat: 20,
        prepTime: 25,
        rating: 4.9,
        reviewsCount: 68,
        author: "Chef Chloe",
        emoji: "🍗",
        imageUrl: "https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=700&auto=format&fit=crop&q=80",
        description: "Tender grilled chicken skewers seasoned with oregano and garlic, served with tzatziki, cucumber salad, and brown rice.",
        baseServings: 2,
        ingredients: [
          { amount: 300, unit: "g", name: "free-range chicken breast cubes" },
          { amount: 1, unit: "cup", name: "cooked brown basmati rice" },
          { amount: 3, unit: "tbsp", name: "authentic Greek tzatziki" },
          { amount: 1, unit: "cup", name: "diced cucumber and red onion" }
        ],
        instructions: [
          "Marinate chicken in lemon juice, oregano, olive oil, and salt for 15 minutes.",
          "Sear in skillet or grill pan for 8-10 minutes until internal temp reaches 165°F.",
          "Assemble bowl with rice base, cucumber salad, chicken skewers, and tzatziki."
        ]
      },
      {
        id: 10,
        title: "Golden Turmeric Scrambled Tofu",
        category: "Breakfast",
        tags: ["Vegan", "Low Carb"],
        calories: 230,
        protein: 16,
        carbs: 12,
        fat: 14,
        prepTime: 12,
        rating: 4.7,
        reviewsCount: 31,
        author: "Elena V. (Nutritionist)",
        emoji: "🌱",
        imageUrl: "https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80",
        description: "Scrambled high-protein tofu infused with turmeric, nutritional yeast, baby spinach, and roasted red pepper.",
        baseServings: 2,
        ingredients: [
          { amount: 250, unit: "g", name: "firm organic tofu, crumbled" },
          { amount: 1, unit: "tsp", name: "ground turmeric & cumin" },
          { amount: 1, unit: "tbsp", name: "nutritional yeast (B12 rich)" },
          { amount: 1, unit: "cup", name: "fresh baby spinach" }
        ],
        instructions: [
          "Heat olive oil in a skillet. Add crumbled tofu with turmeric, salt, and nutritional yeast.",
          "Sauté for 5 minutes until warm and fragrant. Fold in baby spinach until wilted.",
          "Serve with avocado slices or whole grain toast."
        ]
      },
      {
        id: 11,
        title: "Dark Cocoa Protein Energy Bites",
        category: "Snack",
        tags: ["High Protein", "Vegan"],
        calories: 140,
        protein: 7,
        carbs: 16,
        fat: 6,
        prepTime: 10,
        rating: 4.9,
        reviewsCount: 82,
        author: "Chef David",
        emoji: "🍫",
        imageUrl: "https://images.unsplash.com/photo-1544025162-d76694265947?w=700&auto=format&fit=crop&q=80",
        description: "No-bake organic energy bites made with Medjool dates, plant protein, raw almond butter, and 85% dark cocoa.",
        baseServings: 6,
        ingredients: [
          { amount: 1, unit: "cup", name: "pitted Medjool dates" },
          { amount: 0.5, unit: "cup", name: "raw almond butter" },
          { amount: 2, unit: "scoops", name: "chocolate plant protein powder" },
          { amount: 2, unit: "tbsp", name: "raw cocoa powder & chia seeds" }
        ],
        instructions: [
          "Pulse dates and almond butter in a food processor until paste forms.",
          "Add protein powder and cocoa powder; blend until dough forms.",
          "Roll into 12 even balls. Chill in refrigerator for 20 minutes before serving."
        ]
      },
      {
        id: 12,
        title: "Thai Red Coconut Chickpea Curry",
        category: "Dinner",
        tags: ["Vegan", "Gluten-Free"],
        calories: 390,
        protein: 15,
        carbs: 45,
        fat: 16,
        prepTime: 25,
        rating: 4.8,
        reviewsCount: 64,
        author: "Marcus R. (Chef)",
        emoji: "🍛",
        imageUrl: "https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=700&auto=format&fit=crop&q=80",
        description: "Creamy aromatic curry simmered with organic chickpeas, coconut milk, lemongrass, sweet peppers, and Thai basil.",
        baseServings: 3,
        ingredients: [
          { amount: 2, unit: "cans", name: "organic chickpeas, drained" },
          { amount: 1, unit: "can", name: "light coconut milk" },
          { amount: 2, unit: "tbsp", name: "Thai red curry paste" },
          { amount: 1, unit: "cup", name: "sliced bell peppers & bamboo shoots" }
        ],
        instructions: [
          "Warm curry paste in skillet until fragrant. Whisk in coconut milk.",
          "Add chickpeas and peppers. Simmer gently on medium heat for 15 minutes.",
          "Stir in fresh Thai basil and lime juice. Serve over jasmine or cauliflower rice."
        ]
      }
    ];

    /* ========== STATE & CONTROLLERS ========== */
    let currentCategory = 'all';
    let currentCalorieBudget = 'all';
    let userBookmarks = JSON.parse(localStorage.getItem('bitewise_public_recipe_bookmarks') || '[]');
    let activeModalRecipe = null;
    let currentServingsMultiplier = 1;

    /* ========== FILTERING & SORTING ========== */
    function filterRecipes() {
      const search = (document.getElementById('recipeSearchInput').value || '').toLowerCase().trim();
      const sort = document.getElementById('recipeSortSelect').value;

      // Toggle clear button
      const clearBtn = document.getElementById('clearSearchBtn');
      if (clearBtn) {
        clearBtn.style.display = search ? 'block' : 'none';
      }

      // Check if any filters are active
      const resetBtn = document.getElementById('resetFiltersBtn');
      const hasActiveFilters = search !== '' || currentCategory !== 'all' || currentCalorieBudget !== 'all' || sort !== 'featured';
      if (resetBtn) {
        resetBtn.style.display = hasActiveFilters ? 'inline-flex' : 'none';
      }

      let list = ALL_RECIPES.filter(r => {
        // Category check
        const matchesCat = currentCategory === 'all' || 
                           r.category === currentCategory || 
                           (r.tags && r.tags.includes(currentCategory));

        // Calorie check
        let matchesCal = true;
        if (currentCalorieBudget === 'under300') matchesCal = r.calories < 300;
        else if (currentCalorieBudget === '300-450') matchesCal = r.calories >= 300 && r.calories <= 450;
        else if (currentCalorieBudget === 'over450') matchesCal = r.calories > 450;

        // Search query check
        const matchesSearch = !search || 
                              r.title.toLowerCase().includes(search) || 
                              r.author.toLowerCase().includes(search) ||
                              r.description.toLowerCase().includes(search) ||
                              (r.tags && r.tags.some(t => t.toLowerCase().includes(search))) ||
                              (r.ingredients && r.ingredients.some(i => i.name.toLowerCase().includes(search)));

        return matchesCat && matchesCal && matchesSearch;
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
      } else if (sort === 'protein-high') {
        list.sort((a, b) => b.protein - a.protein);
      }

      // Update counters
      const displayedCountEl = document.getElementById('displayedCount');
      if (displayedCountEl) displayedCountEl.textContent = list.length;

      renderRecipesGrid(list);
    }

    function handleSearchInput() {
      filterRecipes();
    }

    function clearSearch() {
      const input = document.getElementById('recipeSearchInput');
      if (input) input.value = '';
      filterRecipes();
    }

    function selectCategory(cat, btnEl) {
      currentCategory = cat;
      document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      filterRecipes();
    }

    function selectCalorieBudget(cal, btnEl) {
      currentCalorieBudget = cal;
      document.querySelectorAll('.calorie-chip').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      filterRecipes();
    }

    function resetAllFilters() {
      currentCategory = 'all';
      currentCalorieBudget = 'all';
      const searchInput = document.getElementById('recipeSearchInput');
      if (searchInput) searchInput.value = '';
      const sortSelect = document.getElementById('recipeSortSelect');
      if (sortSelect) sortSelect.value = 'featured';

      document.querySelectorAll('.filter-pill').forEach(b => {
        b.classList.toggle('active', b.getAttribute('data-cat') === 'all');
      });
      document.querySelectorAll('.calorie-chip').forEach(b => {
        b.classList.toggle('active', b.getAttribute('data-cal') === 'all');
      });

      filterRecipes();
      showToast('Filters reset to default', 'info');
    }

    /* ========== RENDER GRID ========== */
    function renderRecipesGrid(items) {
      const grid = document.getElementById('recipesGrid');
      if (!grid) return;

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-utensils"></i>
            <h3>No recipes match your criteria</h3>
            <p>Try clearing your calorie budget, adjusting your search keywords, or selecting a different dietary category.</p>
            <button class="btn-primary" onclick="resetAllFilters()">
              <i class="fas fa-rotate-left"></i> Reset All Filters
            </button>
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
              <span class="card-time-badge"><i class="far fa-clock"></i> ${r.prepTime}m prep</span>
              <button class="card-bookmark-btn ${isBookmarked ? 'active' : ''}" onclick="toggleBookmark(${r.id}, event)" aria-label="${isBookmarked ? 'Remove Bookmark' : 'Bookmark Recipe'}">
                <i class="${isBookmarked ? 'fas' : 'far'} fa-heart"></i>
              </button>
              <img src="${r.imageUrl}" alt="${r.title}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80';" />
            </div>

            <div class="content">
              <h4>${r.title}</h4>
              
              <div class="meta">
                <span class="card-cal-pill"><i class="fas fa-fire-alt"></i> ${r.calories} kcal</span>
                <span class="rating"><i class="fas fa-star"></i> ${r.rating} (${r.reviewsCount})</span>
              </div>

              <!-- Macro breakdown preview -->
              <div class="macro-preview-bar">
                <div class="macro-preview-item">
                  ${r.protein}g
                  <span>Protein</span>
                </div>
                <div class="macro-preview-item">
                  ${r.carbs}g
                  <span>Carbs</span>
                </div>
                <div class="macro-preview-item">
                  ${r.fat}g
                  <span>Fat</span>
                </div>
              </div>

              <div class="card-author-row">
                <div class="author-mini-avatar">
                  <i class="fas fa-user-circle"></i>
                </div>
                <div>By <strong>${r.author}</strong></div>
              </div>

              <button class="btn-secondary" onclick="openRecipeModal(${r.id})">
                <i class="fas fa-book-open"></i> View Full Recipe &rarr;
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    /* ========== BOOKMARKING ========== */
    function toggleBookmark(id, e) {
      if (e) e.stopPropagation();
      const idx = userBookmarks.indexOf(id);
      if (idx !== -1) {
        userBookmarks.splice(idx, 1);
        showToast('Recipe removed from saved bookmarks', 'info');
      } else {
        userBookmarks.push(id);
        showToast('Recipe added to your saved bookmarks!', 'success');
      }
      localStorage.setItem('bitewise_public_recipe_bookmarks', JSON.stringify(userBookmarks));
      filterRecipes();
    }

    /* ========== RECIPE DETAIL MODAL & SERVINGS ADJUSTER ========== */
    function openRecipeModal(id) {
      const r = ALL_RECIPES.find(item => item.id === id);
      if (!r) return;

      activeModalRecipe = r;
      currentServingsMultiplier = 1;

      document.getElementById('modalRecipeTitle').textContent = r.title;
      document.getElementById('modalRecipeAuthor').innerHTML = `<i class="fas fa-check-circle"></i> Published by <strong>${r.author}</strong>`;
      document.getElementById('modalCalories').textContent = `${r.calories}`;
      document.getElementById('modalProtein').textContent = `${r.protein}g`;
      document.getElementById('modalCarbs').textContent = `${r.carbs}g`;
      document.getElementById('modalFat').textContent = `${r.fat}g`;

      const imgEl = document.getElementById('modalRecipeImg');
      imgEl.innerHTML = `
        <img src="${r.imageUrl}" alt="${r.title}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80';" />
        <span class="modal-header-badge"><i class="fas fa-award"></i> ${r.category} · ${r.prepTime} Mins</span>
      `;

      updateServingsDisplay();

      document.getElementById('modalInstructions').innerHTML = (r.instructions || []).map((step, idx) => `
        <li>
          <span class="step-number">${idx + 1}</span>
          <span>${step}</span>
        </li>
      `).join('');

      document.getElementById('recipeDetailModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function adjustServings(delta) {
      if (!activeModalRecipe) return;
      const base = activeModalRecipe.baseServings || 2;
      const currentServings = Math.round(base * currentServingsMultiplier);
      const newServings = Math.max(1, Math.min(12, currentServings + delta));
      
      currentServingsMultiplier = newServings / base;
      updateServingsDisplay();
    }

    function updateServingsDisplay() {
      if (!activeModalRecipe) return;
      const base = activeModalRecipe.baseServings || 2;
      const servings = Math.round(base * currentServingsMultiplier);

      const servingsDisplay = document.getElementById('servingsDisplay');
      if (servingsDisplay) {
        servingsDisplay.textContent = `${servings} ${servings === 1 ? 'Serving' : 'Servings'}`;
      }

      // Re-render ingredients with scaled quantities
      const ingredientsList = document.getElementById('modalIngredients');
      if (ingredientsList) {
        ingredientsList.innerHTML = (activeModalRecipe.ingredients || []).map(i => {
          let scaledAmount = i.amount * currentServingsMultiplier;
          // Format clean decimals
          scaledAmount = (Math.round(scaledAmount * 10) / 10);
          return `
            <li onclick="toggleIngredientCheck(this)">
              <div class="ingredient-checkbox"><i class="fas fa-check"></i></div>
              <span><strong>${scaledAmount} ${i.unit}</strong> ${i.name}</span>
            </li>
          `;
        }).join('');
      }

      // Scale calorie and macro display
      document.getElementById('modalCalories').textContent = Math.round(activeModalRecipe.calories * currentServingsMultiplier);
      document.getElementById('modalProtein').textContent = `${Math.round(activeModalRecipe.protein * currentServingsMultiplier)}g`;
      document.getElementById('modalCarbs').textContent = `${Math.round(activeModalRecipe.carbs * currentServingsMultiplier)}g`;
      document.getElementById('modalFat').textContent = `${Math.round(activeModalRecipe.fat * currentServingsMultiplier)}g`;
    }

    function toggleIngredientCheck(liEl) {
      liEl.classList.toggle('checked');
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    function printModalRecipe() {
      window.print();
    }

    function shareRecipe() {
      if (navigator.clipboard && window.location.href) {
        navigator.clipboard.writeText(window.location.href);
        showToast('Recipe page link copied to clipboard!', 'success');
      } else {
        showToast('Link copied to clipboard!', 'success');
      }
    }

    /* ========== TOAST NOTIFICATIONS ========== */
    function showToast(msg, type = 'success') {
      const container = document.getElementById('toastContainer');
      if (!container) return;

      const toast = document.createElement('div');
      toast.className = 'toast';
      toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i> <span>${msg}</span>`;
      container.appendChild(toast);
      
      setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
      }, 3200);
    }

    /* ========== EVENT LISTENERS INITIALIZATION ========== */
    document.addEventListener('DOMContentLoaded', () => {
      filterRecipes();

      // Mobile Menu Drawer
      const mobileBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('active');
          const icon = mobileBtn.querySelector('i');
          if (icon) {
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
          }
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
          link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            const icon = mobileBtn.querySelector('i');
            if (icon) {
              icon.classList.add('fa-bars');
              icon.classList.remove('fa-times');
            }
          });
        });
      }

      // Get Started buttons (open role selection modal)
      document.querySelectorAll('.get-started-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          const modal = document.getElementById('roleModalOverlay');
          if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
          }
        });
      });

      // Overlay background click to close
      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) {
            overlay.classList.remove('active');
            document.body.style.overflow = '';
          }
        });
      });

      // ESC key to close any active modal
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            modal.classList.remove('active');
            document.body.style.overflow = '';
          });
        }
      });
    });

    /* ========== AI RECIPE AGENT HOOKS ========== */
    window.getBiteWiseRecipesContext = function () {
      return ALL_RECIPES;
    };
    window.onAiSelectRecipe = function (recipe) {
      if (recipe && recipe.id && ALL_RECIPES.some(r => r.id === recipe.id)) {
        openRecipeModal(recipe.id);
      }
    };
  </script>

  <x-ai-recipe-agent roleMode="finder" />
</body>
</html>
