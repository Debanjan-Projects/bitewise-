<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Evidence-Based Diet Plans · BiteWise Nutrition Hub</title>
  
  <!-- Font & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-deep: #1e4a3b;
      --primary-dark: #143b2e;
      --primary-fresh: #3a7b5c;
      --primary-light: #e6f0ea;
      --primary-lighter: #f2f7f4;
      --accent-gold: #d9a84b;
      --accent-gold-light: #fef7e9;
      --accent-gold-soft: #fcf4e4;
      --cream: #fbf9f4;
      --cream-dark: #f0ede6;
      --charcoal: #1e2a2f;
      --charcoal-soft: #38464d;
      --gray-muted: #5e7178;
      --gray-soft: #f0ede8;
      --gray-border: #e6e1d8;
      --shadow-subtle: 0 4px 18px rgba(30, 74, 59, 0.05);
      --shadow-card: 0 12px 30px rgba(0, 0, 0, 0.06);
      --shadow-hover: 0 20px 42px rgba(30, 74, 59, 0.12);
      --radius-card: 22px;
      --radius-btn: 60px;
      --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    body {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      background: var(--cream);
      color: var(--charcoal);
      line-height: 1.5;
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

    /* =========================================================
       BUTTON STYLES
    ========================================================= */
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
      padding: 12px 24px;
      border-radius: var(--radius-btn);
      font-size: 0.92rem;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    .btn-secondary:hover {
      background: var(--primary-lighter);
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
      transform: translateY(-1px);
    }

    .btn-accent {
      background: var(--accent-gold);
      border: 1px solid transparent;
      color: #1e2a2f;
      font-weight: 700;
      padding: 12px 28px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(217, 168, 75, 0.25);
    }
    .btn-accent:hover {
      background: #c9983d;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(217, 168, 75, 0.35);
    }

    /* =========================================================
       UNIFIED STICKY NAVBAR
    ========================================================= */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 100;
      background: rgba(251, 249, 244, 0.94);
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
      gap: 6px;
      background: rgba(255, 255, 255, 0.75);
      padding: 6px 12px;
      border-radius: 60px;
      border: 1px solid rgba(30, 74, 59, 0.07);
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

    /* =========================================================
       HERO & PROTOCOL MATCHER
    ========================================================= */
    .diet-hero {
      padding: 56px 0 36px;
      background: radial-gradient(circle at 50% 0%, rgba(230, 240, 234, 0.75) 0%, rgba(251, 249, 244, 0) 70%);
      position: relative;
    }
    .hero-badge-wrap {
      text-align: center;
      margin-bottom: 16px;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--primary-light);
      border: 1px solid rgba(58, 123, 92, 0.25);
      color: var(--primary-deep);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 6px 16px;
      border-radius: 40px;
    }
    .page-title {
      font-size: 3rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.035em;
      line-height: 1.15;
      text-align: center;
      margin-bottom: 14px;
    }
    .page-title span {
      background: linear-gradient(135deg, var(--primary-deep), var(--primary-fresh));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .page-subtitle {
      font-size: 1.15rem;
      color: var(--gray-muted);
      max-width: 720px;
      margin: 0 auto 32px;
      text-align: center;
      line-height: 1.6;
    }

    /* Hero Trust Metric Chips */
    .hero-stats {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 36px;
    }
    .hero-stat-pill {
      background: white;
      border: 1px solid var(--gray-border);
      padding: 10px 20px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--charcoal);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      box-shadow: var(--shadow-subtle);
      transition: var(--transition);
    }
    .hero-stat-pill:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-card);
      border-color: rgba(58, 123, 92, 0.3);
    }
    .hero-stat-pill i {
      font-size: 1rem;
    }

    /* Interactive Protocol Matcher Box */
    .matcher-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.12);
      box-shadow: var(--shadow-card);
      padding: 24px 28px;
      max-width: 980px;
      margin: 0 auto;
      position: relative;
      overflow: hidden;
    }
    .matcher-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-deep), var(--accent-gold), var(--primary-fresh));
    }
    .matcher-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }
    .matcher-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .matcher-title i {
      color: var(--accent-gold);
    }
    .matcher-hint {
      font-size: 0.82rem;
      color: var(--gray-muted);
      font-weight: 500;
    }
    .matcher-chips {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .matcher-chip {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      color: var(--charcoal-soft);
      padding: 8px 16px;
      border-radius: var(--radius-btn);
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .matcher-chip:hover {
      background: var(--primary-light);
      color: var(--primary-deep);
      border-color: var(--primary-fresh);
    }
    .matcher-chip.active {
      background: var(--primary-deep);
      color: white;
      border-color: var(--primary-deep);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.22);
    }
    .matcher-chip.active i {
      color: var(--accent-gold);
    }

    /* =========================================================
       SEARCH & CONTROLS TOOLBAR
    ========================================================= */
    .controls-toolbar {
      padding: 36px 0 24px;
    }
    .search-sort-bar {
      display: flex;
      gap: 16px;
      margin-bottom: 20px;
      align-items: center;
      flex-wrap: wrap;
    }
    .search-box-wrapper {
      flex: 1;
      min-width: 290px;
      position: relative;
    }
    .search-box-wrapper i.search-icon {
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
      background: white;
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--charcoal);
      outline: none;
      transition: var(--transition);
      box-shadow: var(--shadow-subtle);
    }
    .search-input:focus {
      border-color: var(--primary-deep);
      box-shadow: 0 0 0 4px rgba(30, 74, 59, 0.1);
    }
    .clear-search-btn {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--gray-muted);
      cursor: pointer;
      font-size: 0.95rem;
      display: none;
    }
    .clear-search-btn:hover {
      color: var(--charcoal);
    }

    .select-dropdown {
      padding: 14px 20px;
      border: 1px solid var(--gray-border);
      border-radius: var(--radius-btn);
      background: white;
      font-size: 0.92rem;
      font-family: inherit;
      color: var(--charcoal);
      font-weight: 600;
      cursor: pointer;
      outline: none;
      transition: var(--transition);
      box-shadow: var(--shadow-subtle);
    }
    .select-dropdown:focus {
      border-color: var(--primary-deep);
    }

    /* View Switcher */
    .view-mode-toggle {
      display: flex;
      background: white;
      border: 1px solid var(--gray-border);
      border-radius: var(--radius-btn);
      padding: 4px;
      gap: 4px;
      box-shadow: var(--shadow-subtle);
    }
    .view-btn {
      background: transparent;
      border: none;
      padding: 8px 14px;
      border-radius: 40px;
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--gray-muted);
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .view-btn.active {
      background: var(--primary-light);
      color: var(--primary-deep);
    }

    /* Filter Pills */
    .filter-pills-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }
    .filter-pills {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 6px;
      scrollbar-width: thin;
      flex: 1;
    }
    .filter-pill {
      background: white;
      border: 1px solid var(--gray-border);
      color: var(--charcoal-soft);
      padding: 8px 18px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: var(--transition);
      box-shadow: var(--shadow-subtle);
    }
    .filter-pill:hover {
      border-color: var(--primary-deep);
      color: var(--primary-deep);
      background: var(--primary-lighter);
    }
    .filter-pill.active {
      background: var(--primary-deep);
      color: white;
      border-color: var(--primary-deep);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.2);
    }

    .results-count-badge {
      font-size: 0.85rem;
      font-weight: 700;
      color: var(--gray-muted);
      white-space: nowrap;
    }
    .results-count-badge span {
      color: var(--primary-deep);
    }

    /* =========================================================
       DIET PLANS GRID VIEW
    ========================================================= */
    .discovery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 32px;
      padding: 16px 0 64px;
    }

    .diet-card {
      background: white;
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      border: 1px solid rgba(30, 74, 59, 0.08);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      position: relative;
    }
    .diet-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(58, 123, 92, 0.25);
    }

    /* Card Image Banner */
    .card-img-wrapper {
      position: relative;
      height: 200px;
      overflow: hidden;
      background: linear-gradient(135deg, var(--primary-light) 0%, var(--cream-dark) 100%);
    }
    .card-photo {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .diet-card:hover .card-photo {
      transform: scale(1.05);
    }
    .card-photo-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(20, 59, 46, 0.75) 100%);
    }

    /* Card Badges */
    .card-badge-top-left {
      position: absolute;
      top: 14px;
      left: 14px;
      display: flex;
      gap: 6px;
      z-index: 2;
    }
    .card-category-badge {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(8px);
      color: var(--primary-deep);
      padding: 5px 12px;
      border-radius: var(--radius-btn);
      font-size: 0.75rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .card-difficulty-badge {
      background: rgba(30, 42, 47, 0.85);
      backdrop-filter: blur(8px);
      color: white;
      padding: 5px 10px;
      border-radius: var(--radius-btn);
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.03em;
    }

    .card-bookmark-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(8px);
      border: none;
      color: var(--gray-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
      z-index: 2;
      box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }
    .card-bookmark-btn:hover {
      color: var(--accent-gold);
      background: white;
      transform: scale(1.08);
    }
    .card-bookmark-btn.active {
      color: var(--accent-gold);
      background: white;
    }

    .card-banner-bottom {
      position: absolute;
      bottom: 12px;
      left: 16px;
      right: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: white;
      z-index: 2;
    }
    .card-emoji-title {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card-emoji {
      font-size: 1.5rem;
    }
    .card-rating-badge {
      background: rgba(0, 0, 0, 0.45);
      backdrop-filter: blur(6px);
      padding: 4px 10px;
      border-radius: 40px;
      font-size: 0.8rem;
      font-weight: 700;
      color: #ffde7a;
      display: flex;
      align-items: center;
      gap: 4px;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Card Body */
    .diet-card .card-content {
      padding: 22px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .card-title {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 8px;
      line-height: 1.3;
      letter-spacing: -0.02em;
    }
    .card-desc {
      font-size: 0.88rem;
      color: var(--charcoal-soft);
      line-height: 1.55;
      margin-bottom: 16px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* Macro Ratio Split Bar */
    .macro-ratio-wrap {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      border-radius: 12px;
      padding: 10px 14px;
      margin-bottom: 16px;
    }
    .macro-ratio-labels {
      display: flex;
      justify-content: space-between;
      font-size: 0.75rem;
      font-weight: 700;
      margin-bottom: 6px;
    }
    .macro-tag-p { color: var(--primary-deep); }
    .macro-tag-c { color: var(--primary-fresh); }
    .macro-tag-f { color: #b88628; }
    .macro-split-bar {
      height: 6px;
      width: 100%;
      border-radius: 10px;
      overflow: hidden;
      display: flex;
      background: #e2ded5;
    }
    .split-protein { background: var(--primary-deep); }
    .split-carbs { background: var(--primary-fresh); }
    .split-fat { background: var(--accent-gold); }

    /* Core Stats Strip */
    .card-stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-bottom: 18px;
      text-align: center;
    }
    .stat-tile {
      background: var(--primary-lighter);
      padding: 8px 6px;
      border-radius: 10px;
      border: 1px solid rgba(58, 123, 92, 0.1);
    }
    .stat-tile-val {
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--primary-deep);
      display: block;
      line-height: 1.2;
    }
    .stat-tile-lbl {
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      color: var(--gray-muted);
      margin-top: 2px;
      display: block;
    }

    /* Author Footer */
    .card-author-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 1px solid var(--cream-dark);
      padding-top: 14px;
      margin-top: auto;
      margin-bottom: 16px;
      font-size: 0.82rem;
      color: var(--gray-muted);
    }
    .author-info {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .author-avatar-icon {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.78rem;
    }
    .author-name {
      font-weight: 700;
      color: var(--charcoal);
    }

    /* Card Actions */
    .card-actions-row {
      display: flex;
      gap: 10px;
    }
    .btn-view-protocol {
      flex: 1;
      background: var(--primary-deep);
      color: white;
      border: none;
      font-weight: 700;
      font-size: 0.88rem;
      padding: 11px 16px;
      border-radius: var(--radius-btn);
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.15);
    }
    .btn-view-protocol:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(30, 74, 59, 0.25);
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 64px 20px;
      background: white;
      border-radius: var(--radius-card);
      border: 2px dashed var(--gray-border);
      grid-column: 1 / -1;
      margin: 20px 0;
    }
    .empty-state i {
      font-size: 3.5rem;
      color: var(--primary-fresh);
      opacity: 0.7;
      margin-bottom: 16px;
    }

    /* =========================================================
       COMPARISON TABLE VIEW
    ========================================================= */
    .comparison-container {
      display: none;
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      overflow-x: auto;
      margin-bottom: 60px;
    }
    .comparison-container.active {
      display: block;
    }
    .comparison-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.92rem;
      min-width: 860px;
    }
    .comparison-table th {
      background: var(--primary-lighter);
      padding: 16px 20px;
      font-weight: 800;
      color: var(--primary-deep);
      border-bottom: 1px solid var(--gray-border);
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .comparison-table td {
      padding: 16px 20px;
      border-bottom: 1px solid var(--cream-dark);
      color: var(--charcoal);
      vertical-align: middle;
    }
    .comparison-table tr:hover td {
      background: var(--cream);
    }
    .table-plan-cell {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .table-plan-emoji {
      font-size: 1.8rem;
    }
    .table-plan-title {
      font-weight: 800;
      color: var(--primary-deep);
      display: block;
    }
    .table-plan-author {
      font-size: 0.78rem;
      color: var(--gray-muted);
    }

    /* =========================================================
       DIET PLAN DETAIL MODAL (ADVANCED 4-TAB INTERFACE)
    ========================================================= */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(18, 30, 26, 0.72);
      z-index: 250;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-overlay.active { display: flex; }

    .modal-card {
      background: white;
      border-radius: 28px;
      max-width: 760px;
      width: 100%;
      max-height: 92vh;
      overflow-y: auto;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
      position: relative;
      animation: modalUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      flex-direction: column;
    }
    @keyframes modalUp {
      from { transform: translateY(24px) scale(0.98); opacity: 0; }
      to { transform: translateY(0) scale(1); opacity: 1; }
    }

    .modal-hero-banner {
      position: relative;
      height: 190px;
      background: linear-gradient(135deg, var(--primary-deep), #0d281e);
      color: white;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      overflow: hidden;
    }
    .modal-hero-bg {
      position: absolute;
      inset: 0;
      object-fit: cover;
      width: 100%;
      height: 100%;
      opacity: 0.35;
    }
    .modal-hero-gradient {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(20, 59, 46, 0.95) 100%);
    }
    .modal-hero-content {
      position: relative;
      z-index: 2;
    }
    .modal-close-btn {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: rgba(255,255,255,0.92);
      border: none;
      font-size: 1.25rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--charcoal);
      box-shadow: 0 4px 12px rgba(0,0,0,0.18);
      z-index: 10;
      transition: var(--transition);
    }
    .modal-close-btn:hover {
      background: white;
      transform: rotate(90deg);
      color: var(--primary-deep);
    }

    .modal-tag-row {
      display: flex;
      gap: 8px;
      margin-bottom: 8px;
    }
    .modal-pill {
      background: rgba(255,255,255,0.25);
      backdrop-filter: blur(4px);
      padding: 4px 10px;
      border-radius: 40px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .modal-body {
      padding: 24px 28px 28px;
      flex: 1;
    }

    /* Modal Top Stats Strip */
    .nutrition-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      background: var(--cream);
      padding: 16px 20px;
      border-radius: 18px;
      margin-bottom: 24px;
      border: 1px solid var(--gray-border);
      text-align: center;
    }
    .nutrition-item .val {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--primary-deep);
      line-height: 1.2;
    }
    .nutrition-item .lbl {
      font-size: 0.75rem;
      color: var(--gray-muted);
      text-transform: uppercase;
      font-weight: 700;
      margin-top: 2px;
    }

    /* Modal Navigation Tabs */
    .modal-tabs {
      display: flex;
      gap: 8px;
      border-bottom: 1px solid var(--gray-border);
      margin-bottom: 20px;
      overflow-x: auto;
    }
    .modal-tab-btn {
      background: none;
      border: none;
      padding: 10px 16px;
      font-weight: 700;
      font-size: 0.88rem;
      color: var(--gray-muted);
      cursor: pointer;
      position: relative;
      transition: var(--transition);
      white-space: nowrap;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .modal-tab-btn:hover {
      color: var(--primary-deep);
    }
    .modal-tab-btn.active {
      color: var(--primary-deep);
    }
    .modal-tab-btn.active::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--primary-deep);
      border-radius: 3px 3px 0 0;
    }

    .modal-tab-panel {
      display: none;
    }
    .modal-tab-panel.active {
      display: block;
      animation: fadeIn 0.25s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Meal Block Timeline */
    .meal-block {
      background: white;
      border: 1px solid var(--gray-border);
      border-radius: 16px;
      padding: 16px 18px;
      margin-bottom: 14px;
      transition: var(--transition);
      position: relative;
    }
    .meal-block:hover {
      border-color: var(--primary-fresh);
      box-shadow: 0 4px 14px rgba(30, 74, 59, 0.06);
    }
    .meal-block-header {
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .meal-time-badge {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--gray-muted);
      background: var(--cream);
      padding: 3px 8px;
      border-radius: 6px;
    }
    .meal-block-text {
      font-size: 0.92rem;
      color: var(--charcoal-soft);
      line-height: 1.5;
    }

    /* Interactive Grocery Checklist */
    .grocery-checklist {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 10px;
      margin-top: 14px;
    }
    .grocery-item {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      border-radius: 12px;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      transition: var(--transition);
      user-select: none;
    }
    .grocery-item:hover {
      background: var(--primary-lighter);
    }
    .grocery-item.checked {
      background: #edf5f0;
      border-color: var(--primary-fresh);
      text-decoration: line-through;
      color: var(--gray-muted);
    }
    .grocery-checkbox {
      width: 18px;
      height: 18px;
      border-radius: 5px;
      border: 2px solid var(--gray-muted);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 0.7rem;
      transition: var(--transition);
    }
    .grocery-item.checked .grocery-checkbox {
      background: var(--primary-fresh);
      border-color: var(--primary-fresh);
    }

    /* Modal Section Title */
    .modal-section-title {
      font-size: 1.05rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Clinical Mechanism Card */
    .clinical-box {
      background: var(--accent-gold-light);
      border-left: 4px solid var(--accent-gold);
      border-radius: 0 12px 12px 0;
      padding: 14px 18px;
      font-size: 0.88rem;
      color: #553e14;
      line-height: 1.6;
      margin-bottom: 20px;
    }

    /* Modal Action Bar */
    .modal-footer {
      border-top: 1px solid var(--gray-border);
      padding: 20px 28px;
      background: var(--cream);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      border-radius: 0 0 28px 28px;
      flex-wrap: wrap;
    }

    /* =========================================================
       CLINICAL STANDARDS BENTO SECTION
    ========================================================= */
    .standards-section {
      padding: 60px 0;
      background: white;
      border-top: 1px solid var(--gray-border);
      border-bottom: 1px solid var(--gray-border);
      margin-bottom: 60px;
    }
    .section-head {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 40px;
    }
    .section-eyebrow {
      font-size: 0.8rem;
      font-weight: 800;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--primary-fresh);
      margin-bottom: 8px;
      display: block;
    }
    .section-title {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.03em;
      margin-bottom: 12px;
    }
    .section-desc {
      font-size: 1rem;
      color: var(--gray-muted);
      line-height: 1.6;
    }

    .standards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }
    .standard-card {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      border-radius: var(--radius-card);
      padding: 30px 24px;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }
    .standard-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card);
      border-color: rgba(58, 123, 92, 0.3);
    }
    .standard-icon-wrap {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: white;
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      color: var(--primary-deep);
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    }
    .standard-title {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 10px;
    }
    .standard-text {
      font-size: 0.9rem;
      color: var(--charcoal-soft);
      line-height: 1.6;
    }

    /* =========================================================
       FAQ SECTION
    ========================================================= */
    .faq-section {
      padding: 20px 0 70px;
      max-width: 860px;
      margin: 0 auto;
    }
    .faq-item {
      background: white;
      border: 1px solid var(--gray-border);
      border-radius: 16px;
      margin-bottom: 14px;
      overflow: hidden;
      transition: var(--transition);
    }
    .faq-item:hover {
      border-color: rgba(58, 123, 92, 0.4);
    }
    .faq-question {
      padding: 18px 24px;
      font-weight: 700;
      font-size: 1.05rem;
      color: var(--primary-deep);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      user-select: none;
    }
    .faq-question i {
      color: var(--primary-fresh);
      transition: transform 0.3s ease;
      font-size: 0.9rem;
    }
    .faq-item.active .faq-question i {
      transform: rotate(180deg);
    }
    .faq-answer {
      display: none;
      padding: 0 24px 20px;
      font-size: 0.92rem;
      color: var(--charcoal-soft);
      line-height: 1.65;
    }
    .faq-item.active .faq-answer {
      display: block;
    }

    /* =========================================================
       CTA BANNER
    ========================================================= */
    .cta-banner {
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-deep) 100%);
      color: white;
      border-radius: 28px;
      padding: 48px 40px;
      text-align: center;
      margin: 20px 0 80px;
      box-shadow: 0 20px 40px rgba(20, 59, 46, 0.25);
      position: relative;
      overflow: hidden;
    }
    .cta-banner::after {
      content: '';
      position: absolute;
      top: -50px;
      right: -50px;
      width: 200px;
      height: 200px;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.2) 0%, transparent 70%);
      border-radius: 50%;
    }
    .cta-title {
      font-size: 2.2rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
    }
    .cta-subtitle {
      font-size: 1.05rem;
      color: #c8ddd4;
      max-width: 620px;
      margin: 0 auto 28px;
      line-height: 1.6;
    }

    /* =========================================================
       ROLE SELECTION MODAL
    ========================================================= */
    .role-modal {
      background: white;
      padding: 40px;
      border-radius: var(--radius-card);
      max-width: 480px;
      width: 100%;
      text-align: center;
      position: relative;
      box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    }

    /* =========================================================
       FOOTER
    ========================================================= */
    .footer {
      background: #1e2a2f;
      color: #e4ebe7;
      padding: 56px 0 32px;
      margin-top: auto;
    }
    .footer .container {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr;
      gap: 40px;
    }
    .footer-logo {
      font-weight: 800;
      font-size: 1.55rem;
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
    }
    .footer-col h4 {
      color: white;
      margin-bottom: 18px;
      font-weight: 700;
      font-size: 1rem;
    }
    .footer-col a {
      color: #a4b4ac;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      font-size: 0.92rem;
      transition: color 0.2s;
    }
    .footer-col a:hover { color: white; }
    .footer-bottom {
      text-align: center;
      border-top: 1px solid #2d3b41;
      padding-top: 24px;
      margin-top: 48px;
      font-size: 0.85rem;
      color: #7b8e85;
    }

    /* =========================================================
       TOAST NOTIFICATIONS
    ========================================================= */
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

    /* =========================================================
       RESPONSIVE & PRINT MEDIA
    ========================================================= */
    @media (max-width: 960px) {
      .page-title { font-size: 2.3rem; }
      .standards-grid { grid-template-columns: 1fr; }
      .discovery-grid { grid-template-columns: 1fr; }
      .footer .container { grid-template-columns: 1fr; gap: 32px; }
    }
    @media (max-width: 840px) {
      .nav-links { display: none; }
      .nav-actions .btn-primary { display: none; }
      .hamburger { display: flex; }
      .nutrition-grid { grid-template-columns: 1fr; gap: 8px; }
      .cta-title { font-size: 1.8rem; }
      .cta-banner { padding: 36px 24px; }
    }

    @media print {
      body { background: white !important; color: black !important; }
      .navbar, .footer, .controls-toolbar, .diet-hero, .standards-section, .faq-section, .cta-banner, .toast-container, .modal-close-btn, .modal-footer button {
        display: none !important;
      }
      .modal-overlay {
        position: static !important;
        background: transparent !important;
        display: block !important;
        padding: 0 !important;
      }
      .modal-card {
        box-shadow: none !important;
        max-width: 100% !important;
        border: 1px solid #ccc !important;
      }
      .modal-tab-panel {
        display: block !important;
      }
    }
  </style>
</head>
<body>

  <!-- =========================================================
       1. NAVIGATION BAR
  ========================================================== -->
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
        <a href="{{ route('recipes') }}" class="nav-link-item">Recipes</a>
        <a href="{{ route('diet-plans') }}" class="nav-link-item active">Diet Plans</a>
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

  <!-- =========================================================
       2. PAGE HERO & INTERACTIVE PROTOCOL MATCHER
  ========================================================== -->
  <header class="diet-hero">
    <div class="container">
      
      <div class="hero-badge-wrap">
        <span class="hero-badge">
          <i class="fas fa-certificate" style="color:var(--accent-gold);"></i> Clinically Calibrated Protocols
        </span>
      </div>

      <h1 class="page-title">Evidence-Based <span>Diet Plans</span></h1>
      <p class="page-subtitle">
        Goal-tailored wellness meal structures and daily nutritional protocols published by BiteWise accredited clinical nutritionists and dietitians. Zero crash dieting — only sustainable whole-food science.
      </p>
      
      <!-- Live Trust Metric Badges -->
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
        <div class="hero-stat-pill">
          <i class="fas fa-shield-halved" style="color:var(--primary-fresh);"></i> Zero Extreme Deficits
        </div>
      </div>

      <!-- Quick Interactive Protocol Matcher -->
      <div class="matcher-card">
        <div class="matcher-header">
          <div class="matcher-title">
            <i class="fas fa-compass"></i> Instant Protocol Matcher: What is your primary wellness focus?
          </div>
          <span class="matcher-hint">Select a goal to instantly calibrate recommendations</span>
        </div>

        <div class="matcher-chips" id="matcherChips">
          <button class="matcher-chip active" data-goal="all" onclick="selectGoal('all', this, true)">
            <i class="fas fa-border-all"></i> All Protocols
          </button>
          <button class="matcher-chip" data-goal="Keto" onclick="selectGoal('Keto', this, true)">
            <i class="fas fa-fire"></i> Fat Adaptation & Keto
          </button>
          <button class="matcher-chip" data-goal="Vegan" onclick="selectGoal('Vegan', this, true)">
            <i class="fas fa-seedling"></i> Plant-Based Cleanse
          </button>
          <button class="matcher-chip" data-goal="High Protein" onclick="selectGoal('High Protein', this, true)">
            <i class="fas fa-dumbbell"></i> Muscle Hypertrophy
          </button>
          <button class="matcher-chip" data-goal="Heart Healthy" onclick="selectGoal('Heart Healthy', this, true)">
            <i class="fas fa-heart"></i> Mediterranean Longevity
          </button>
          <button class="matcher-chip" data-goal="Fasting" onclick="selectGoal('Fasting', this, true)">
            <i class="fas fa-clock"></i> Intermittent Fasting 16:8
          </button>
          <button class="matcher-chip" data-goal="Blood Sugar" onclick="selectGoal('Blood Sugar', this, true)">
            <i class="fas fa-chart-line"></i> Low GI Blood Sugar
          </button>
        </div>
      </div>

    </div>
  </header>

  <!-- =========================================================
       3. CONTROLS TOOLBAR & DISCOVERY GRID
  ========================================================== -->
  <main class="container" id="plansContainer">
    
    <!-- SEARCH & FILTER TOOLBAR -->
    <div class="controls-toolbar">
      <div class="search-sort-bar">
        
        <!-- Search Input -->
        <div class="search-box-wrapper">
          <i class="fas fa-search search-icon"></i>
          <input type="text" id="dietSearchInput" class="search-input" placeholder="Search diet plans by title, goal, macro, or author..." oninput="filterDietPlans()" />
          <button class="clear-search-btn" id="clearSearchBtn" onclick="clearSearch()" title="Clear Search">
            <i class="fas fa-times-circle"></i>
          </button>
        </div>

        <!-- Sort Select -->
        <select id="dietSortSelect" class="select-dropdown" onchange="filterDietPlans()">
          <option value="featured">Sort: Featured Protocols</option>
          <option value="rating">Highest Rated ★</option>
          <option value="cal-low">Calories/Day: Low to High</option>
          <option value="cal-high">Calories/Day: High to Low</option>
          <option value="duration">Duration: Longest</option>
          <option value="duration-low">Duration: Shortest</option>
        </select>

        <!-- View Mode Toggle -->
        <div class="view-mode-toggle">
          <button class="view-btn active" id="viewGridBtn" onclick="switchView('grid')" title="Grid View">
            <i class="fas fa-th-large"></i> Grid
          </button>
          <button class="view-btn" id="viewTableBtn" onclick="switchView('table')" title="Comparison Table">
            <i class="fas fa-table"></i> Compare
          </button>
        </div>
      </div>

      <!-- Goal Filter Pills Row -->
      <div class="filter-pills-row">
        <div class="filter-pills" id="filterPillsContainer">
          <button class="filter-pill active" data-goal="all" onclick="selectGoal('all', this)">All Plans</button>
          <button class="filter-pill" data-goal="Keto" onclick="selectGoal('Keto', this)">Keto / Low Carb</button>
          <button class="filter-pill" data-goal="Vegan" onclick="selectGoal('Vegan', this)">Vegan / Plant-Based</button>
          <button class="filter-pill" data-goal="High Protein" onclick="selectGoal('High Protein', this)">Muscle Gain / High Protein</button>
          <button class="filter-pill" data-goal="Heart Healthy" onclick="selectGoal('Heart Healthy', this)">Heart Healthy</button>
          <button class="filter-pill" data-goal="Fasting" onclick="selectGoal('Fasting', this)">Intermittent Fasting</button>
          <button class="filter-pill" data-goal="Blood Sugar" onclick="selectGoal('Blood Sugar', this)">Low GI / Blood Sugar</button>
        </div>

        <div class="results-count-badge" id="resultsCountBadge">
          Showing <span id="visiblePlansCount">6</span> verified protocols
        </div>
      </div>
    </div>

    <!-- DIET PLANS GRID -->
    <div class="discovery-grid" id="dietPlansGrid">
      <!-- Dynamically injected via JavaScript -->
    </div>

    <!-- SIDE-BY-SIDE COMPARISON TABLE -->
    <div class="comparison-container" id="comparisonContainer">
      <table class="comparison-table">
        <thead>
          <tr>
            <th>Protocol</th>
            <th>Target Objective</th>
            <th>Daily Energy</th>
            <th>Macro Ratio (P / C / F)</th>
            <th>Duration</th>
            <th>Adherence</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="comparisonTableBody">
          <!-- Injected via JS -->
        </tbody>
      </table>
    </div>

  </main>

  <!-- =========================================================
       4. CLINICAL STANDARDS BENTO SECTION
  ========================================================== -->
  <section class="standards-section">
    <div class="container">
      <div class="section-head">
        <span class="section-eyebrow">The BiteWise Scientific Standard</span>
        <h2 class="section-title">Engineered For Biology, Not Trends</h2>
        <p class="section-desc">
          Every meal protocol published in our library adheres to ISO-nutritional benchmarks to maintain endocrine health, lean muscle mass, and sustained energy.
        </p>
      </div>

      <div class="standards-grid">
        <div class="standard-card">
          <div class="standard-icon-wrap">
            <i class="fas fa-fire-flame-curved"></i>
          </div>
          <h3 class="standard-title">Zero Starvation Deficits</h3>
          <p class="standard-text">
            We never prescribe drastic calorie drops that damage metabolic rate. All plans maintain minimum Basal Metabolic Rate (BMR) energy floors to preserve thyroid and hormonal balance.
          </p>
        </div>

        <div class="standard-card">
          <div class="standard-icon-wrap">
            <i class="fas fa-cubes-stacked"></i>
          </div>
          <h3 class="standard-title">Complete Micronutrient Density</h3>
          <p class="standard-text">
            Every daily recipe combination is vetted for complete bioavailable essential amino acids, dietary fiber (25-38g+), potassium, magnesium, and polyphenol antioxidant counts.
          </p>
        </div>

        <div class="standard-card">
          <div class="standard-icon-wrap">
            <i class="fas fa-wave-square"></i>
          </div>
          <h3 class="standard-title">Flat Glycemic Response</h3>
          <p class="standard-text">
            Meals are paired strategically with soluble fiber, clean proteins, and unprocessed fats to stabilize glucose curves and eliminate post-meal sluggishness and sugar cravings.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. INTERACTIVE FAQ SECTION
  ========================================================== -->
  <section class="container">
    <div class="faq-section">
      <div class="section-head" style="margin-bottom: 28px;">
        <span class="section-eyebrow">Seeker Questions</span>
        <h2 class="section-title" style="font-size: 1.9rem;">Frequently Asked Questions</h2>
        <p class="section-desc">Have questions about following or customizing our diet plans? Here are answers from our clinical team.</p>
      </div>

      <div class="faq-item active">
        <div class="faq-question" onclick="toggleFaqItem(this)">
          <span>How are daily calories and macro ratios calibrated?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Each diet plan is calculated by accredited contributors using the Mifflin-St Jeor metabolic expenditure framework. Macro percentages are tuned to target biological adaptations (e.g. 70% fats for nutritional ketosis vs. 30% protein for muscle tissue repair).
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaqItem(this)">
          <span>Can I swap ingredients if I have allergies or food intolerances?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes! All recipes in each protocol include equal-macro substitute recommendations in the Seeker Studio. For example, dairy-based Greek yogurt can be swapped for fortified coconut yogurt or pea protein smoothies with identical amino profiles.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaqItem(this)">
          <span>How do I bookmark and sync these plans to my Seeker Dashboard?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Click the bookmark icon on any card to save it instantly in your browser. Registered Seekers can click "Save to Seeker Studio" inside the detail modal to unlock meal tracking, daily calorie logging, and automated shopping list exports.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaqItem(this)">
          <span>Are these meal protocols safe for medical conditions like Diabetes or Hypertension?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Our Heart-Healthy Mediterranean and Low GI protocols are specifically formulated around vascular and insulin wellness. However, if you take prescription medications, always consult your physician before initiating major dietary changes.
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       6. CONVERTING CTA BANNER
  ========================================================== -->
  <div class="container">
    <div class="cta-banner">
      <h2 class="cta-title">Ready to Personalize Your Daily Protocol?</h2>
      <p class="cta-subtitle">
        Join over 45,000 Health Seekers using BiteWise to automate meal planning, track macronutrients, and build lasting culinary habits.
      </p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <button class="btn-accent get-started-btn" style="padding: 14px 34px; font-size: 1rem;">
          <i class="fas fa-rocket"></i> Start Free Seeker Journey
        </button>
        <a href="{{ route('recipes') }}" class="btn-secondary" style="padding: 14px 28px; background:rgba(255,255,255,0.15); color:white; border-color:rgba(255,255,255,0.3);">
          <i class="fas fa-utensils"></i> Browse 1,200+ Recipes
        </a>
      </div>
    </div>
  </div>

  <!-- =========================================================
       7. DIET PLAN DETAIL MODAL (ADVANCED 4-TAB INTERFACE)
  ========================================================== -->
  <div class="modal-overlay" id="dietDetailModal">
    <div class="modal-card">
      
      <!-- Modal Hero Image Header -->
      <div class="modal-hero-banner" id="modalDietHeader">
        <img src="" alt="Diet Banner" class="modal-hero-bg" id="modalHeroBgImg" />
        <div class="modal-hero-gradient"></div>
        <button class="modal-close-btn" onclick="closeModal('dietDetailModal')" aria-label="Close Modal">&times;</button>
        
        <div class="modal-hero-content">
          <div class="modal-tag-row">
            <span class="modal-pill" id="modalDietCategoryBadge">Protocol</span>
            <span class="modal-pill" id="modalDietDifficultyBadge" style="background:var(--accent-gold); color:#1e2a2f;">Beginner</span>
          </div>
          <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
            <span style="font-size:2rem;" id="modalDietEmoji">📋</span>
            <h2 style="font-size:1.6rem; font-weight:800; line-height:1.2;" id="modalDietTitle">Diet Plan Title</h2>
          </div>
          <div style="font-size:0.85rem; color:#d8e5df;" id="modalDietAuthor">Published by Contributor</div>
        </div>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body">
        
        <!-- 3-Item Metric Strip (Preserved IDs) -->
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

        <!-- Clinical Mechanism Box -->
        <div class="clinical-box" id="modalDietMechanism">
          <i class="fas fa-dna" style="margin-right:6px;"></i> Protocol mechanism description loaded dynamically.
        </div>

        <!-- Interactive 4 Tabs Switcher -->
        <div class="modal-tabs">
          <button class="modal-tab-btn active" onclick="switchModalTab('schedule', this)">
            <i class="fas fa-clock"></i> Daily Meal Schedule
          </button>
          <button class="modal-tab-btn" onclick="switchModalTab('macros', this)">
            <i class="fas fa-chart-pie"></i> Macro Split
          </button>
          <button class="modal-tab-btn" onclick="switchModalTab('grocery', this)">
            <i class="fas fa-basket-shopping"></i> Grocery Staples
          </button>
          <button class="modal-tab-btn" onclick="switchModalTab('guidelines', this)">
            <i class="fas fa-stethoscope"></i> Clinical Tips
          </button>
        </div>

        <!-- Tab 1: Daily Meal Schedule (Preserved IDs: modalDietBreakfast, modalDietLunch, modalDietSnack, modalDietDinner) -->
        <div class="modal-tab-panel active" id="modalTab-schedule">
          <div class="meal-block">
            <div class="meal-block-header">
              <span><i class="fas fa-sun" style="color:var(--accent-gold); margin-right:6px;"></i> Breakfast</span>
              <span class="meal-time-badge">08:00 AM</span>
            </div>
            <div class="meal-block-text" id="modalDietBreakfast">Avocado Sourdough Toast with Soft Poached Egg & Green Tea</div>
          </div>

          <div class="meal-block">
            <div class="meal-block-header">
              <span><i class="fas fa-cloud-sun" style="color:var(--primary-fresh); margin-right:6px;"></i> Lunch</span>
              <span class="meal-time-badge">01:00 PM</span>
            </div>
            <div class="meal-block-text" id="modalDietLunch">Grilled Chicken Breast Caesar Salad with Olive Oil Dressing</div>
          </div>

          <div class="meal-block">
            <div class="meal-block-header">
              <span><i class="fas fa-apple-whole" style="color:var(--accent-gold); margin-right:6px;"></i> Snack</span>
              <span class="meal-time-badge">04:30 PM</span>
            </div>
            <div class="meal-block-text" id="modalDietSnack">Handful of raw almonds & organic blueberries</div>
          </div>

          <div class="meal-block">
            <div class="meal-block-header">
              <span><i class="fas fa-moon" style="color:var(--primary-deep); margin-right:6px;"></i> Dinner</span>
              <span class="meal-time-badge">07:30 PM</span>
            </div>
            <div class="meal-block-text" id="modalDietDinner">Honey Glazed Salmon fillet with roasted asparagus spears</div>
          </div>
        </div>

        <!-- Tab 2: Macro Split -->
        <div class="modal-tab-panel" id="modalTab-macros">
          <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; margin-bottom:18px;">
            <div style="background:var(--primary-lighter); border:1px solid rgba(30,74,59,0.1); border-radius:14px; padding:16px; text-align:center;">
              <div style="font-size:0.78rem; font-weight:800; color:var(--primary-deep); text-transform:uppercase;">Protein</div>
              <div style="font-size:1.5rem; font-weight:800; color:var(--primary-deep);" id="modalProteinG">140g</div>
              <div style="font-size:0.75rem; color:var(--gray-muted);" id="modalProteinPct">30% Caloric Share</div>
            </div>
            <div style="background:var(--primary-lighter); border:1px solid rgba(58,123,92,0.1); border-radius:14px; padding:16px; text-align:center;">
              <div style="font-size:0.78rem; font-weight:800; color:var(--primary-fresh); text-transform:uppercase;">Carbohydrates</div>
              <div style="font-size:1.5rem; font-weight:800; color:var(--primary-fresh);" id="modalCarbsG">160g</div>
              <div style="font-size:0.75rem; color:var(--gray-muted);" id="modalCarbsPct">40% Caloric Share</div>
            </div>
            <div style="background:var(--accent-gold-light); border:1px solid rgba(217,168,75,0.2); border-radius:14px; padding:16px; text-align:center;">
              <div style="font-size:0.78rem; font-weight:800; color:#9c7020; text-transform:uppercase;">Healthy Fats</div>
              <div style="font-size:1.5rem; font-weight:800; color:#9c7020;" id="modalFatG">60g</div>
              <div style="font-size:0.75rem; color:var(--gray-muted);" id="modalFatPct">30% Caloric Share</div>
            </div>
          </div>
          <p style="font-size:0.88rem; color:var(--gray-muted); line-height:1.6;">
            *All macro distributions strictly follow certified Acceptable Macronutrient Distribution Ranges (AMDR) to ensure sustained energy without nutrient deprivation.
          </p>
        </div>

        <!-- Tab 3: Interactive Grocery Checklist -->
        <div class="modal-tab-panel" id="modalTab-grocery">
          <p style="font-size:0.88rem; color:var(--gray-muted); margin-bottom:10px;">
            Click to check off ingredients as you stock your kitchen for this week's protocol:
          </p>
          <div class="grocery-checklist" id="modalGroceryList">
            <!-- Dynamically populated -->
          </div>
        </div>

        <!-- Tab 4: Clinical Tips (Preserved ID: modalDietTips) -->
        <div class="modal-tab-panel" id="modalTab-guidelines">
          <div class="modal-section-title">
            <i class="fas fa-lightbulb" style="color:var(--accent-gold);"></i> Clinical Adherence Principles
          </div>
          <p style="font-size:0.92rem; color:var(--charcoal); background:var(--cream); padding:16px 20px; border-radius:14px; line-height:1.65; border:1px solid var(--gray-border);" id="modalDietTips">
            Stay hydrated by drinking at least 2.5 liters of water daily. Ensure meal timings remain consistent.
          </p>
          <div style="margin-top:16px; display:flex; align-items:center; gap:12px; background:var(--primary-lighter); padding:12px 18px; border-radius:12px; font-size:0.85rem; color:var(--primary-deep); font-weight:600;">
            <i class="fas fa-tint" style="font-size:1.2rem; color:var(--primary-fresh);"></i>
            <span>Recommended Hydration: 2.5L – 3.2L filtered water daily with natural electrolytes.</span>
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button class="btn-secondary" onclick="printModalDiet()" style="padding:10px 20px;">
          <i class="fas fa-print"></i> Print Protocol
        </button>

        <div style="display:flex; gap:10px;">
          <button class="btn-secondary" onclick="closeModal('dietDetailModal')" style="padding:10px 20px;">
            Close
          </button>
          @auth
            <a href="{{ url('/dashboard') }}" class="btn-primary" style="padding:10px 22px;">
              <i class="fas fa-bookmark"></i> Save to Seeker Studio
            </a>
          @else
            <button class="btn-primary get-started-btn" style="padding:10px 22px;">
              <i class="fas fa-heart"></i> Save & Follow Plan
            </button>
          @endauth
        </div>
      </div>

    </div>
  </div>

  <!-- =========================================================
       8. ROLE SELECTION MODAL
  ========================================================== -->
  <div class="modal-overlay" id="roleModalOverlay">
    <div class="role-modal">
      <button class="modal-close-btn" onclick="closeModal('roleModalOverlay')" aria-label="Close" style="top:14px; right:14px;">&times;</button>
      
      <div style="width:52px; height:52px; border-radius:14px; background:var(--primary-light); color:var(--primary-deep); display:flex; align-items:center; justify-content:center; font-size:1.4rem; margin:0 auto 16px;">
        <i class="fas fa-seedling"></i>
      </div>

      <h3 style="font-size:1.6rem; color:var(--primary-deep); margin-bottom:10px; font-weight:800;">Join BiteWise</h3>
      <p style="color:var(--gray-muted); margin-bottom:28px; font-size:0.95rem; line-height:1.5;">Choose how you want to experience the platform today.</p>
      
      <div style="display:flex; flex-direction:column; gap:14px;">
        <a href="{{ route('register') }}" class="btn-primary" style="justify-content:center; padding:14px;">
          <i class="fas fa-user-plus"></i> Join as Health Seeker (Instant Access)
        </a>
        <a href="{{ route('register') }}?role=contributor" class="btn-secondary" style="justify-content:center; padding:14px;">
          <i class="fas fa-pen-nib"></i> Request Contributor Access
        </a>
        <a href="{{ route('login') }}" style="color:var(--gray-muted); font-weight:700; font-size:0.88rem; text-decoration:underline; margin-top:6px;">
          Already have an account? Log In
        </a>
      </div>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- =========================================================
       9. FOOTER
  ========================================================== -->
  <footer class="footer">
    <div class="container">
      <div>
        <a href="{{ url('/') }}" class="footer-logo">
          <div style="width:34px; height:34px; background:linear-gradient(135deg, var(--accent-gold), #b88628); border-radius:9px; display:flex; align-items:center; justify-content:center; color:#1e2a2f; font-size:1rem;">
            <i class="fas fa-leaf"></i>
          </div>
          BiteWise
        </a>
        <p style="color:#a4b4ac; font-size:0.9rem; max-width:320px; line-height:1.6;">
          Better food, better habits. The accredited recipe & goal-tailored diet plan platform built for lifelong wellness.
        </p>
      </div>

      <div class="footer-col">
        <h4>Explore Platform</h4>
        <a href="{{ url('/') }}">Home Landing</a>
        <a href="{{ route('recipes') }}">Culinary Recipes</a>
        <a href="{{ route('diet-plans') }}">Diet Plans</a>
        <a href="{{ route('about') }}">About Our Mission</a>
      </div>

      <div class="footer-col">
        <h4>Member Access</h4>
        @auth
          <a href="{{ url('/dashboard') }}">Seeker Dashboard</a>
          <a href="{{ route('profile.edit') }}">Account Settings</a>
        @else
          <a href="{{ route('login') }}">Account Login</a>
          <a href="{{ route('register') }}">Join as Seeker</a>
          <a href="{{ route('register') }}?role=contributor">Publish Recipes</a>
        @endauth
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        &copy; {{ date('Y') }} BiteWise Inc. All clinical nutrition models verified under ISO-NRI standards.
      </div>
    </div>
  </footer>

  <!-- =========================================================
       10. JAVASCRIPT CONTROLLERS & DATA
  ========================================================== -->
  <script>
    /* ========== DIET PLANS DATA REPOSITORY ========== */
    const ALL_DIET_PLANS = [
      {
        id: 1,
        title: "Keto Reset Plan",
        goal: "Keto",
        goalTag: "Low Carb",
        caloriesPerDay: 1800,
        duration: 14,
        mealsCount: 5,
        rating: 4.8,
        reviewsCount: 38,
        author: "Sarah Johnson, RD",
        emoji: "🥑",
        difficulty: "Intermediate",
        imageUrl: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80",
        description: "Metabolic keto transition protocol designed to maximize fat oxidation through high healthy fats, moderate protein, and clean low-carb vegetables.",
        breakfast: "Avocado Sourdough Toast with Soft Poached Egg & Green Tea",
        lunch: "Keto Grilled Chicken Caesar Salad with Extra Virgin Olive Dressing",
        snack: "Handful of raw almonds & macadamia nuts",
        dinner: "Honey Glazed Salmon Fillet with Roasted Asparagus & Garlic Butter",
        tips: "Keep net carbs under 25g daily. Increase sodium and electrolyte intake during the first 3 days to avoid transition fatigue.",
        macros: { protein: "135g", carbs: "25g", fat: "140g", pPct: 30, cPct: 5, fPct: 65 },
        mechanism: "Shifts cellular energy reliance from glycogen stores to hepatic ketone bodies (beta-hydroxybutyrate), lowering circulating insulin.",
        groceryStaples: ["Hass Avocados", "Wild Salmon Fillets", "Extra Virgin Olive Oil", "Free-Range Eggs", "Baby Spinach & Arugula", "Macadamia Nuts"]
      },
      {
        id: 2,
        title: "Plant-Based 7-Day Cleanse",
        goal: "Vegan",
        goalTag: "Plant-Based",
        caloriesPerDay: 2000,
        duration: 7,
        mealsCount: 4,
        rating: 4.9,
        reviewsCount: 45,
        author: "Anna K. (Dietitian)",
        emoji: "🌱",
        difficulty: "Beginner Friendly",
        imageUrl: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&auto=format&fit=crop&q=80",
        description: "100% whole-food plant-based reset focusing on alkalizing greens, polyphenol-rich berries, sprouted grains, and gut-healthy dietary fiber.",
        breakfast: "Berry Antioxidant Smoothie Bowl topped with Chia Seeds",
        lunch: "Mediterranean Quinoa Bowl with Cucumbers, Olives & Tahini",
        snack: "Matcha Chia Pudding with Mango & Coconut Flakes",
        dinner: "Tuscan Chickpea & Spinach Stew with Fresh Rosemary",
        tips: "Ensure full hydration with 2.5L water daily. Drink warm lemon water upon waking to stimulate healthy digestion.",
        macros: { protein: "85g", carbs: "275g", fat: "48g", pPct: 18, cPct: 60, fPct: 22 },
        mechanism: "Delivers over 45g of diverse prebiotic dietary fiber daily to accelerate healthy gut microbiota diversity and short-chain fatty acid synthesis.",
        groceryStaples: ["Organic Chickpeas", "White Quinoa", "Fresh Blueberries", "Chia Seeds", "Hulled Tahini", "Organic Baby Kale"]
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
        author: "Marcus R. (Performance Chef)",
        emoji: "⚡",
        difficulty: "Advanced",
        imageUrl: "https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=700&auto=format&fit=crop&q=80",
        description: "Nutrient-dense hypertrophy meal regimen delivering 160g+ daily protein to optimize muscle recovery, strength gains, and athletic endurance.",
        breakfast: "3-Egg Omelet with Spinach, Feta & Whole Grain Toast",
        lunch: "Ginger Tofu Stir-Fry with Broccoli & Steamed Brown Rice",
        snack: "Whey or Plant Protein Shake with Frozen Banana & Peanut Butter",
        dinner: "Pan-Seared Salmon Fillet with Sweet Potato Mash & Asparagus",
        tips: "Consume protein within 45 minutes post-workout. Maintain steady water intake to support protein synthesis.",
        macros: { protein: "180g", carbs: "240g", fat: "65g", pPct: 35, cPct: 40, fPct: 25 },
        mechanism: "Maintains positive nitrogen balance and elevates Muscle Protein Synthesis (MPS) via scheduled 35g-40g leucine-rich protein boluses.",
        groceryStaples: ["Pasture-Raised Eggs", "Grass-Fed Beef or Tofu", "Sweet Potatoes", "Natural Peanut Butter", "Steel-Cut Oats", "Broccoli Florets"]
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
        difficulty: "Beginner Friendly",
        imageUrl: "https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80",
        description: "Clinical Mediterranean diet protocol rich in monounsaturated omega-9 fats, wild seafood, legumes, and vascular-protective antioxidants.",
        breakfast: "Greek Yogurt with Fresh Berries, Honey & Crushed Walnuts",
        lunch: "Mediterranean Quinoa Bowl with Extra Virgin Olive Oil & Lemon",
        snack: "Hummus with Celery & Carrot Sticks",
        dinner: "Grilled Seabass with Steamed Mediterranean Vegetables & Garlic",
        tips: "Use extra virgin olive oil as your primary culinary fat source. Replace refined salt with aromatic herbs.",
        macros: { protein: "115g", carbs: "195g", fat: "75g", pPct: 25, cPct: 40, fPct: 35 },
        mechanism: "Elevates plasma polyphenol and oleic acid concentrations, supporting endothelial nitric oxide production and cardiovascular compliance.",
        groceryStaples: ["Cold-Pressed Olive Oil", "Wild Seabass or Salmon", "Authentic Greek Yogurt", "Raw Walnuts", "Kalamata Olives", "Fresh Garlic & Lemons"]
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
        difficulty: "Intermediate",
        imageUrl: "https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=700&auto=format&fit=crop&q=80",
        description: "Time-restricted eating plan with an 8-hour eating window (12 PM – 8 PM) to promote autophagy, insulin sensitivity, and natural fat loss.",
        breakfast: "Fasting Period: Black Coffee, Herbal Tea & Water",
        lunch: "Avocado Toast Deluxe with 2 Poached Eggs & Microgreens",
        snack: "Handful of Mixed Berries & Raw Pumpkin Seeds",
        dinner: "Tuscan Chickpea Stew with Grilled Turkey Breast",
        tips: "Maintain a strict 16-hour fasting window overnight. Break fast gently with light protein and healthy fats.",
        macros: { protein: "120g", carbs: "140g", fat: "68g", pPct: 30, cPct: 35, fPct: 35 },
        mechanism: "Extends overnight glycogen depletion to activate AMPK pathways, cellular autophagy, and enhance cellular mitochondrial turnover.",
        groceryStaples: ["Cold Brew & Green Tea", "Artisan Sourdough", "Turkey Breast Fillets", "Microgreens", "Pumpkin Seeds", "Canned San Marzano Tomatoes"]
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
        difficulty: "Beginner Friendly",
        imageUrl: "https://images.unsplash.com/photo-1547592166-23ac45744acd?w=700&auto=format&fit=crop&q=80",
        description: "Low Glycemic Index protocol engineered to stabilize blood glucose curves, eliminate afternoon energy slumps, and curb sugar cravings.",
        breakfast: "Rolled Oats cooked with Cinnamon, Chia Seeds & Blueberries",
        lunch: "Ginger Tofu Stir-Fry over Cauliflower Rice",
        snack: "Apple Slices dipped in Raw Almond Butter",
        dinner: "Grilled Chicken Breast with Steamed Broccoli & Quinoa",
        tips: "Eat vegetables and protein before carbohydrates in every meal to flatten post-meal glucose spikes.",
        macros: { protein: "130g", carbs: "170g", fat: "58g", pPct: 30, cPct: 42, fPct: 28 },
        mechanism: "Utilizes resistant starches and slow-release low GI grains (GI < 50) to dampen peak postprandial insulin surges.",
        groceryStaples: ["Rolled Gluten-Free Oats", "Ceylon Cinnamon", "Cauliflower Heads", "Crisp Honeycrisp Apples", "Raw Almond Butter", "Free-Range Chicken Breast"]
      }
    ];

    /* ========== STATE ========== */
    let currentGoal = 'all';
    let currentView = 'grid';
    let userDietBookmarks = JSON.parse(localStorage.getItem('bitewise_public_diet_bookmarks') || '[]');
    let currentModalDiet = null;

    /* ========== FILTER & RENDER ENGINE ========== */
    function filterDietPlans() {
      const searchInput = document.getElementById('dietSearchInput');
      const search = (searchInput.value || '').toLowerCase().trim();
      const sort = document.getElementById('dietSortSelect').value;
      const clearBtn = document.getElementById('clearSearchBtn');

      if (clearBtn) {
        clearBtn.style.display = search.length > 0 ? 'block' : 'none';
      }

      let list = ALL_DIET_PLANS.filter(d => {
        const matchesGoal = currentGoal === 'all' || 
                            d.goal === currentGoal || 
                            d.goalTag === currentGoal;
        const matchesSearch = d.title.toLowerCase().includes(search) || 
                              d.author.toLowerCase().includes(search) ||
                              d.description.toLowerCase().includes(search) ||
                              d.goal.toLowerCase().includes(search) ||
                              (d.difficulty && d.difficulty.toLowerCase().includes(search));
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
      } else if (sort === 'duration-low') {
        list.sort((a, b) => a.duration - b.duration);
      }

      // Update count badge
      const countEl = document.getElementById('visiblePlansCount');
      if (countEl) countEl.textContent = list.length;

      // Render Active View
      renderDietPlansGrid(list);
      renderComparisonTable(list);
    }

    function selectGoal(goal, btnEl, shouldScroll = false) {
      currentGoal = goal;

      // Sync filter pills
      document.querySelectorAll('#filterPillsContainer .filter-pill').forEach(b => {
        if (b.getAttribute('data-goal') === goal) {
          b.classList.add('active');
        } else {
          b.classList.remove('active');
        }
      });

      // Sync matcher chips
      document.querySelectorAll('#matcherChips .matcher-chip').forEach(c => {
        if (c.getAttribute('data-goal') === goal) {
          c.classList.add('active');
        } else {
          c.classList.remove('active');
        }
      });

      filterDietPlans();

      if (shouldScroll) {
        const target = document.getElementById('plansContainer');
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    }

    function clearSearch() {
      const searchInput = document.getElementById('dietSearchInput');
      if (searchInput) {
        searchInput.value = '';
        filterDietPlans();
        searchInput.focus();
      }
    }

    function switchView(mode) {
      currentView = mode;
      const grid = document.getElementById('dietPlansGrid');
      const table = document.getElementById('comparisonContainer');
      const gridBtn = document.getElementById('viewGridBtn');
      const tableBtn = document.getElementById('viewTableBtn');

      if (mode === 'table') {
        grid.style.display = 'none';
        table.classList.add('active');
        gridBtn.classList.remove('active');
        tableBtn.classList.add('active');
      } else {
        grid.style.display = 'grid';
        table.classList.remove('active');
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
      }
    }

    /* ========== GRID VIEW RENDERER ========== */
    function renderDietPlansGrid(items) {
      const grid = document.getElementById('dietPlansGrid');
      if (!grid) return;

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3 style="font-size:1.4rem; color:var(--primary-deep); margin-bottom:8px; font-weight:800;">No Diet Plans Found</h3>
            <p style="color:var(--gray-muted); max-width:480px; margin:0 auto 20px;">
              No meal protocols match your current search or goal filter. Try resetting your filters to see all available plans.
            </p>
            <button class="btn-primary" onclick="selectGoal('all', null)">
              <i class="fas fa-redo"></i> Reset All Filters
            </button>
          </div>
        `;
        return;
      }

      grid.innerHTML = items.map(d => {
        const isBookmarked = userDietBookmarks.includes(d.id);
        const macros = d.macros || { protein: '120g', carbs: '150g', fat: '50g', pPct: 30, cPct: 40, fPct: 30 };
        return `
          <div class="diet-card" id="dietCard-${d.id}">
            
            <!-- Banner Image & Badges -->
            <div class="card-img-wrapper">
              <img src="${d.imageUrl}" alt="${d.title}" class="card-photo" loading="lazy" />
              <div class="card-photo-overlay"></div>

              <div class="card-badge-top-left">
                <span class="card-category-badge">${d.goalTag}</span>
                <span class="card-difficulty-badge">${d.difficulty || 'Evidence-Based'}</span>
              </div>

              <button class="card-bookmark-btn ${isBookmarked ? 'active' : ''}" 
                      onclick="toggleDietBookmark(${d.id}, event)" 
                      title="${isBookmarked ? 'Remove Bookmark' : 'Bookmark Protocol'}">
                <i class="${isBookmarked ? 'fas' : 'far'} fa-bookmark"></i>
              </button>

              <div class="card-banner-bottom">
                <div class="card-emoji-title">
                  <span class="card-emoji">${d.emoji}</span>
                  <span style="font-weight:700; font-size:0.9rem;">${d.goal} Protocol</span>
                </div>
                <div class="card-rating-badge">
                  <i class="fas fa-star" style="color:var(--accent-gold);"></i> ${d.rating} (${d.reviewsCount})
                </div>
              </div>
            </div>

            <!-- Content Area -->
            <div class="card-content">
              <h3 class="card-title">${d.title}</h3>
              <p class="card-desc">${d.description}</p>

              <!-- Macro Distribution Bar -->
              <div class="macro-ratio-wrap">
                <div class="macro-ratio-labels">
                  <span class="macro-tag-p">P: ${macros.protein} (${macros.pPct}%)</span>
                  <span class="macro-tag-c">C: ${macros.carbs} (${macros.cPct}%)</span>
                  <span class="macro-tag-f">F: ${macros.fat} (${macros.fPct}%)</span>
                </div>
                <div class="macro-split-bar">
                  <div class="split-protein" style="width: ${macros.pPct}%;"></div>
                  <div class="split-carbs" style="width: ${macros.cPct}%;"></div>
                  <div class="split-fat" style="width: ${macros.fPct}%;"></div>
                </div>
              </div>

              <!-- Stat Tiles -->
              <div class="card-stats-grid">
                <div class="stat-tile">
                  <span class="stat-tile-val">${d.caloriesPerDay.toLocaleString()}</span>
                  <span class="stat-tile-lbl">kcal / day</span>
                </div>
                <div class="stat-tile">
                  <span class="stat-tile-val">${d.duration} Days</span>
                  <span class="stat-tile-lbl">Duration</span>
                </div>
                <div class="stat-tile">
                  <span class="stat-tile-val">${d.mealsCount} Meals</span>
                  <span class="stat-tile-lbl">Frequency</span>
                </div>
              </div>

              <!-- Author Accreditation -->
              <div class="card-author-row">
                <div class="author-info">
                  <div class="author-avatar-icon"><i class="fas fa-user-md"></i></div>
                  <span class="author-name">${d.author}</span>
                </div>
                <span style="font-size:0.75rem; color:var(--primary-fresh); font-weight:700;">
                  <i class="fas fa-check-circle"></i> ISO Verified
                </span>
              </div>

              <!-- Actions -->
              <div class="card-actions-row">
                <button class="btn-view-protocol" onclick="openDietModal(${d.id})">
                  <i class="fas fa-book-open"></i> View Full Protocol
                </button>
              </div>

            </div>
          </div>
        `;
      }).join('');
    }

    /* ========== COMPARISON TABLE RENDERER ========== */
    function renderComparisonTable(items) {
      const tbody = document.getElementById('comparisonTableBody');
      if (!tbody) return;

      tbody.innerHTML = items.map(d => {
        const macros = d.macros || { protein: '120g', carbs: '150g', fat: '50g', pPct: 30, cPct: 40, fPct: 30 };
        return `
          <tr>
            <td>
              <div class="table-plan-cell">
                <span class="table-plan-emoji">${d.emoji}</span>
                <div>
                  <span class="table-plan-title">${d.title}</span>
                  <span class="table-plan-author">${d.author}</span>
                </div>
              </div>
            </td>
            <td>
              <span class="card-category-badge" style="font-size:0.7rem;">${d.goalTag}</span>
            </td>
            <td><strong>${d.caloriesPerDay.toLocaleString()}</strong> kcal</td>
            <td>
              <span style="font-size:0.8rem; font-weight:700; color:var(--primary-deep);">${macros.pPct}% P</span> · 
              <span style="font-size:0.8rem; font-weight:700; color:var(--primary-fresh);">${macros.cPct}% C</span> · 
              <span style="font-size:0.8rem; font-weight:700; color:#b88628;">${macros.fPct}% F</span>
            </td>
            <td>${d.duration} Days (${d.mealsCount} meals/day)</td>
            <td>
              <span style="font-weight:700; color:var(--primary-deep); font-size:0.85rem;">
                <i class="fas fa-signal" style="color:var(--accent-gold); margin-right:4px;"></i> ${d.difficulty || 'Standard'}
              </span>
            </td>
            <td>
              <button class="btn-secondary" style="padding:6px 14px; font-size:0.8rem;" onclick="openDietModal(${d.id})">
                Inspect <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
              </button>
            </td>
          </tr>
        `;
      }).join('');
    }

    /* ========== BOOKMARKING LOGIC ========== */
    function toggleDietBookmark(id, e) {
      if (e) e.stopPropagation();
      const idx = userDietBookmarks.indexOf(id);
      if (idx !== -1) {
        userDietBookmarks.splice(idx, 1);
        showToast('Diet plan removed from saved bookmarks', 'info');
      } else {
        userDietBookmarks.push(id);
        showToast('Diet plan saved to bookmarks!', 'success');
      }
      localStorage.setItem('bitewise_public_diet_bookmarks', JSON.stringify(userDietBookmarks));
      filterDietPlans();
    }

    /* ========== MODAL CONTROLLER ========== */
    function openDietModal(id) {
      const d = ALL_DIET_PLANS.find(item => item.id === id);
      if (!d) return;

      currentModalDiet = d;

      // Header & Primary IDs
      document.getElementById('modalDietTitle').textContent = d.title;
      document.getElementById('modalDietEmoji').textContent = d.emoji || '📋';
      document.getElementById('modalDietAuthor').textContent = `Accredited Formulation by ${d.author}`;
      document.getElementById('modalDietCal').textContent = `${d.caloriesPerDay.toLocaleString()}`;
      document.getElementById('modalDietDuration').textContent = `${d.duration} Days`;
      document.getElementById('modalDietMeals').textContent = `${d.mealsCount} Meals`;

      // Visuals
      const heroBg = document.getElementById('modalHeroBgImg');
      if (heroBg) heroBg.src = d.imageUrl;
      document.getElementById('modalDietCategoryBadge').textContent = d.goalTag || d.goal;
      document.getElementById('modalDietDifficultyBadge').textContent = d.difficulty || 'Clinical Protocol';

      // Biological Mechanism
      const mechanismEl = document.getElementById('modalDietMechanism');
      if (mechanismEl) {
        mechanismEl.innerHTML = `<i class="fas fa-dna" style="margin-right:6px;"></i> <strong>Clinical Mechanism:</strong> ${d.mechanism || d.description}`;
      }

      // Meal Timeline (Preserved IDs)
      document.getElementById('modalDietBreakfast').textContent = d.breakfast || 'N/A';
      document.getElementById('modalDietLunch').textContent = d.lunch || 'N/A';
      document.getElementById('modalDietSnack').textContent = d.snack || 'N/A';
      document.getElementById('modalDietDinner').textContent = d.dinner || 'N/A';
      document.getElementById('modalDietTips').textContent = d.tips || 'Maintain consistent daily meal scheduling and hydration.';

      // Macros Tab
      const macros = d.macros || { protein: '120g', carbs: '160g', fat: '60g', pPct: 30, cPct: 40, fPct: 30 };
      document.getElementById('modalProteinG').textContent = macros.protein;
      document.getElementById('modalProteinPct').textContent = `${macros.pPct}% Daily Energy`;
      document.getElementById('modalCarbsG').textContent = macros.carbs;
      document.getElementById('modalCarbsPct').textContent = `${macros.cPct}% Daily Energy`;
      document.getElementById('modalFatG').textContent = macros.fat;
      document.getElementById('modalFatPct').textContent = `${macros.fPct}% Daily Energy`;

      // Grocery Checklist Tab
      const groceryContainer = document.getElementById('modalGroceryList');
      if (groceryContainer) {
        const staples = d.groceryStaples || ['Extra Virgin Olive Oil', 'Leafy Greens', 'Whole Grains', 'Lean Protein'];
        groceryContainer.innerHTML = staples.map(item => `
          <div class="grocery-item" onclick="toggleGroceryCheck(this)">
            <div class="grocery-checkbox"><i class="fas fa-check"></i></div>
            <span>${item}</span>
          </div>
        `).join('');
      }

      // Reset to schedule tab
      switchModalTab('schedule');

      document.getElementById('dietDetailModal').classList.add('active');
    }

    function switchModalTab(tabKey, btnEl) {
      document.querySelectorAll('.modal-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.modal-tab-panel').forEach(p => p.classList.remove('active'));

      const targetPanel = document.getElementById(`modalTab-${tabKey}`);
      if (targetPanel) targetPanel.classList.add('active');

      if (btnEl) {
        btnEl.classList.add('active');
      } else {
        const matchingBtn = document.querySelector(`.modal-tab-btn[onclick*="${tabKey}"]`);
        if (matchingBtn) matchingBtn.classList.add('active');
      }
    }

    function toggleGroceryCheck(el) {
      el.classList.toggle('checked');
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      if (modal) modal.classList.remove('active');
    }

    function printModalDiet() {
      window.print();
    }

    function toggleFaqItem(headerEl) {
      const item = headerEl.closest('.faq-item');
      if (item) {
        item.classList.toggle('active');
      }
    }

    function showToast(msg, type = 'success') {
      const container = document.getElementById('toastContainer');
      if (!container) return;
      const toast = document.createElement('div');
      toast.className = 'toast';
      toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}" style="color:${type === 'success' ? 'var(--accent-gold)' : 'white'};"></i> <span>${msg}</span>`;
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
      filterDietPlans();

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

      // Get Started Buttons open Role Modal
      document.querySelectorAll('.get-started-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const roleModal = document.getElementById('roleModalOverlay');
          if (roleModal) roleModal.classList.add('active');
        });
      });

      // Overlay Background Clicks
      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) overlay.classList.remove('active');
        });
      });

      // Keyboard Escape to close modals
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            modal.classList.remove('active');
          });
        }
      });
    });
  </script>
</body>
</html>