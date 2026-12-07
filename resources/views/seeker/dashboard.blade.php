<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>BiteWise · Discover Recipes & Diet Plans</title>

  <!-- Google Fonts & Font Awesome 6 -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    /* ========== BITEWISE LUXURY CULINARY DESIGN SYSTEM ========== */
    :root {
      --primary-deep: #1e4a3b;
      --primary-hover: #143b2e;
      --primary-fresh: #2e694e;
      --primary-light: #eef6f1;
      --accent-gold: #d9a84b;
      --accent-gold-hover: #cd9d3e;
      --accent-gold-light: #fef9ee;
      --cream: #fbf9f4;
      --cream-dark: #f0ede6;
      --charcoal: #1e2a2f;
      --gray-muted: #5e7178;
      --gray-light: #ece7df;
      --gray-soft: #f4f0e8;

      --sidebar-bg: #132620;
      --sidebar-card: #1c362e;
      --sidebar-hover: #183028;
      --sidebar-border: rgba(255, 255, 255, 0.08);

      --success: #2e7d5a;
      --success-bg: #eaf6f0;
      --warning: #d9a84b;
      --warning-bg: #fdf6e6;
      --danger: #c0392b;
      --danger-bg: #fdf2f2;
      --info: #2c6e8f;
      --info-bg: #edf5f9;

      --shadow-sm: 0 2px 6px rgba(30, 74, 59, 0.04);
      --shadow-card: 0 12px 30px rgba(30, 74, 59, 0.06);
      --shadow-hover: 0 16px 36px rgba(30, 74, 59, 0.12);
      --shadow-xl: 0 24px 48px rgba(0, 0, 0, 0.2);

      --radius-card: 20px;
      --radius-sm: 12px;
      --radius-pill: 60px;
      --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      --sidebar-width: 280px;
    }

    /* ========== BASE & RESETS ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--cream);
      color: var(--charcoal);
      line-height: 1.55;
      min-height: 100vh;
      overflow-x: hidden;
    }

    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: var(--cream-dark);
    }
    ::-webkit-scrollbar-thumb {
      background: #c8c2b7;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #b3ac9f;
    }

    /* ========== APP CONTAINER ========== */
    .seeker-container {
      display: flex;
      min-height: 100vh;
    }

    /* ========== SIDEBAR ========== */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--sidebar-bg);
      color: #ffffff;
      display: flex;
      flex-direction: column;
      position: fixed;
      height: 100vh;
      z-index: 1000;
      transition: transform 0.3s ease;
      overflow-y: auto;
      border-right: 1px solid var(--sidebar-border);
    }

    .sidebar-header {
      padding: 26px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--sidebar-border);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 20px;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #ffffff;
      text-decoration: none;
    }

    .logo-icon {
      width: 38px;
      height: 38px;
      background: linear-gradient(135deg, var(--accent-gold) 0%, #b8860b 100%);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #132620;
      font-size: 18px;
      box-shadow: 0 4px 12px rgba(217, 168, 75, 0.3);
    }

    .badge-seeker {
      background: rgba(217, 168, 75, 0.18);
      color: var(--accent-gold);
      border: 1px solid rgba(217, 168, 75, 0.3);
      padding: 3px 10px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .sidebar-nav {
      flex: 1;
      padding: 20px 14px;
    }

    .nav-section-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: rgba(255, 255, 255, 0.4);
      padding: 10px 14px 6px;
      font-weight: 700;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 16px;
      color: rgba(255, 255, 255, 0.72);
      text-decoration: none;
      border-radius: var(--radius-sm);
      transition: var(--transition);
      margin-bottom: 4px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
    }

    .nav-item:hover {
      background: var(--sidebar-hover);
      color: #ffffff;
      transform: translateX(3px);
    }

    .nav-item.active {
      background: linear-gradient(135deg, var(--primary-fresh) 0%, var(--primary-deep) 100%);
      color: #ffffff;
      box-shadow: 0 4px 16px rgba(46, 105, 78, 0.4);
      font-weight: 600;
    }

    .nav-item i {
      width: 20px;
      font-size: 16px;
      text-align: center;
      color: var(--accent-gold);
    }

    .nav-item.active i {
      color: #ffffff;
    }

    .nav-item span:not(.badge) {
      flex: 1;
    }

    .nav-item .badge {
      background: var(--accent-gold);
      color: #132620;
      padding: 2px 8px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
    }

    .sidebar-footer {
      padding: 20px 16px;
      border-top: 1px solid var(--sidebar-border);
      background: rgba(0, 0, 0, 0.15);
    }

    .seeker-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
      padding: 6px;
      border-radius: var(--radius-sm);
      background: var(--sidebar-card);
    }

    .seeker-profile img {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      border: 2px solid var(--accent-gold);
      object-fit: cover;
    }

    .seeker-info {
      flex: 1;
      overflow: hidden;
    }

    .seeker-name {
      display: block;
      font-size: 13.5px;
      font-weight: 700;
      color: #ffffff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .seeker-email {
      display: block;
      font-size: 11.5px;
      color: rgba(255, 255, 255, 0.55);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .logout-btn {
      width: 100%;
      padding: 10px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid var(--sidebar-border);
      color: rgba(255, 255, 255, 0.75);
      border-radius: var(--radius-sm);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: var(--transition);
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
    }

    .logout-btn:hover {
      background: var(--danger);
      color: #ffffff;
      border-color: var(--danger);
      box-shadow: 0 4px 12px rgba(192, 57, 43, 0.3);
    }

    /* ========== MAIN CONTENT ========== */
    .main-content {
      flex: 1;
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background: var(--cream);
    }

    /* ========== TOP BAR ========== */
    .top-bar {
      background: #ffffff;
      padding: 16px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--gray-light);
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: var(--shadow-sm);
      gap: 20px;
    }

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 22px;
      color: var(--primary-deep);
      cursor: pointer;
      padding: 4px;
    }

    .top-bar-title h1 {
      font-size: 21px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .top-bar-title p {
      font-size: 12.5px;
      color: var(--gray-muted);
      margin-top: 1px;
    }

    .top-bar-search {
      flex: 1;
      max-width: 440px;
      margin: 0 16px;
      position: relative;
    }

    .top-bar-search i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-muted);
      font-size: 14px;
      pointer-events: none;
    }

    .top-bar-search input {
      width: 100%;
      padding: 9px 14px 9px 40px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-family: inherit;
      transition: var(--transition);
      background: var(--gray-soft);
      color: var(--charcoal);
    }

    .top-bar-search input:focus {
      outline: none;
      border-color: var(--primary-fresh);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(46, 105, 78, 0.15);
    }

    .top-bar-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .quick-badge-btn {
      background: var(--primary-light);
      color: var(--primary-deep);
      border: 1px solid rgba(46, 105, 78, 0.2);
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: var(--transition);
      text-decoration: none;
    }

    .quick-badge-btn:hover {
      background: var(--primary-deep);
      color: #ffffff;
    }

    .portal-link-btn {
      background: var(--cream);
      color: var(--primary-deep);
      border: 1px solid var(--cream-dark);
      padding: 8px 16px;
      border-radius: var(--radius-pill);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition);
    }

    .portal-link-btn:hover {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
    }

    .top-bar-actions .seeker-avatar-small {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--accent-gold);
      cursor: pointer;
      transition: var(--transition);
    }

    .top-bar-actions .seeker-avatar-small:hover {
      transform: scale(1.05);
      box-shadow: 0 2px 8px rgba(217, 168, 75, 0.4);
    }

    .top-bar-actions .seeker-name-small {
      font-size: 14px;
      font-weight: 700;
      color: var(--charcoal);
    }

    .top-bar-actions .dropdown {
      position: relative;
      display: inline-block;
    }

    .top-bar-actions .dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 8px);
      background: #ffffff;
      min-width: 210px;
      box-shadow: var(--shadow-xl);
      border-radius: var(--radius-sm);
      border: 1px solid var(--gray-light);
      z-index: 1000;
      padding: 8px 0;
      animation: fadeIn 0.2s ease;
    }

    .top-bar-actions .dropdown-content.show {
      display: block;
    }

    .top-bar-actions .dropdown-content a,
    .top-bar-actions .dropdown-content button {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 18px;
      color: var(--charcoal);
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      transition: var(--transition);
      cursor: pointer;
      width: 100%;
      border: none;
      background: none;
      text-align: left;
      font-family: inherit;
    }

    .top-bar-actions .dropdown-content a:hover,
    .top-bar-actions .dropdown-content button:hover {
      background: var(--primary-light);
      color: var(--primary-deep);
    }

    .top-bar-actions .dropdown-content i {
      width: 18px;
      color: var(--accent-gold);
    }

    .dropdown-divider {
      border-top: 1px solid var(--gray-light);
      margin: 6px 0;
    }

    /* ========== PAGE CONTENT ========== */
    .page-content {
      padding: 32px 36px 48px;
      flex: 1;
    }

    .page {
      display: none;
      animation: fadeIn 0.3s ease;
    }

    .page.active {
      display: block;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ========== PAGE HEADER ========== */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 24px;
      gap: 16px;
      flex-wrap: wrap;
    }

    .header-left h2 {
      font-size: 23px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .header-subtitle {
      font-size: 13.5px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    /* ========== HERO BANNER ========== */
    .welcome-hero {
      background: linear-gradient(135deg, var(--primary-deep) 0%, #15372b 100%);
      border-radius: var(--radius-card);
      padding: 36px 40px;
      color: #ffffff;
      margin-bottom: 32px;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-card);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 24px;
    }

    .welcome-hero::before {
      content: '';
      position: absolute;
      width: 320px;
      height: 320px;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.25) 0%, rgba(217, 168, 75, 0) 70%);
      top: -80px;
      right: -60px;
      pointer-events: none;
    }

    .welcome-text {
      max-width: 620px;
      position: relative;
      z-index: 1;
    }

    .welcome-text h2 {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .welcome-text p {
      font-size: 14.5px;
      color: rgba(255, 255, 255, 0.85);
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .welcome-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .hero-badge-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(217, 168, 75, 0.2);
      color: var(--accent-gold);
      border: 1px solid rgba(217, 168, 75, 0.35);
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    /* ========== STATS GRID ========== */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 20px;
      margin-bottom: 32px;
    }

    .stat-card {
      background: #ffffff;
      padding: 24px;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(46, 105, 78, 0.3);
    }

    .stat-card .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      margin-bottom: 14px;
    }

    .stat-icon.green {
      background: var(--success-bg);
      color: var(--success);
    }
    .stat-icon.gold {
      background: var(--warning-bg);
      color: #b8860b;
    }
    .stat-icon.blue {
      background: var(--info-bg);
      color: var(--info);
    }
    .stat-icon.red {
      background: var(--danger-bg);
      color: var(--danger);
    }

    .stat-card .stat-label {
      font-size: 13px;
      color: var(--gray-muted);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-card .stat-value {
      font-size: 28px;
      font-weight: 800;
      color: var(--primary-deep);
      margin: 4px 0 8px;
      letter-spacing: -0.02em;
    }

    .stat-card .stat-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--primary-fresh);
      transition: var(--transition);
    }

    .stat-card:hover .stat-action {
      color: var(--accent-gold);
      gap: 10px;
    }

    /* ========== SECTION HEADINGS ========== */
    .section-title {
      font-size: 18px;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .section-title a {
      font-size: 13.5px;
      color: var(--primary-fresh);
      text-decoration: none;
      font-weight: 600;
    }
    .section-title a:hover {
      color: var(--accent-gold);
    }

    /* ========== SPOTLIGHT BANNER ========== */
    .spotlight-card {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      overflow: hidden;
      margin-bottom: 32px;
      box-shadow: var(--shadow-sm);
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      transition: var(--transition);
    }

    .spotlight-card:hover {
      box-shadow: var(--shadow-hover);
    }

    .spotlight-img {
      height: 100%;
      min-height: 260px;
      background-size: cover;
      background-position: center;
      position: relative;
    }

    .spotlight-img .badge {
      position: absolute;
      top: 16px;
      left: 16px;
      background: var(--primary-deep);
      color: #ffffff;
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .spotlight-body {
      padding: 32px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .spotlight-tag {
      font-size: 12px;
      font-weight: 700;
      color: var(--accent-gold);
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin-bottom: 6px;
    }

    .spotlight-body h3 {
      font-size: 22px;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 8px;
      line-height: 1.3;
    }

    .spotlight-body p {
      font-size: 14px;
      color: var(--gray-muted);
      margin-bottom: 16px;
      line-height: 1.6;
    }

    .spotlight-meta {
      display: flex;
      gap: 16px;
      font-size: 13px;
      color: var(--charcoal);
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .spotlight-meta span {
      display: flex;
      align-items: center;
      gap: 6px;
      background: var(--cream);
      padding: 5px 12px;
      border-radius: var(--radius-pill);
      font-weight: 600;
    }

    .spotlight-meta i {
      color: var(--primary-fresh);
    }

    /* ========== FILTER PANEL ========== */
    .filter-panel {
      background: #ffffff;
      padding: 24px 28px;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      margin-bottom: 28px;
      box-shadow: var(--shadow-sm);
    }

    .filter-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto;
      gap: 16px;
      align-items: end;
    }

    .form-group {
      margin-bottom: 0;
    }

    .form-group label {
      font-size: 12.5px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 6px;
      display: block;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .form-control {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      font-family: inherit;
      transition: var(--transition);
      background: var(--gray-soft);
      color: var(--charcoal);
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary-fresh);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(46, 105, 78, 0.15);
    }

    .filter-actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    /* Tag filters bar */
    .category-pills {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 16px;
      padding-top: 14px;
      border-top: 1px solid var(--gray-light);
    }

    .category-pill {
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 12.5px;
      font-weight: 600;
      background: var(--gray-soft);
      color: var(--charcoal);
      border: 1px solid transparent;
      cursor: pointer;
      transition: var(--transition);
    }

    .category-pill:hover {
      background: var(--cream-dark);
    }

    .category-pill.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
      box-shadow: 0 2px 8px rgba(30, 74, 59, 0.2);
    }

    /* ========== CARDS GRID ========== */
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
      gap: 24px;
    }

    .recipe-card,
    .diet-card {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      overflow: hidden;
      transition: var(--transition);
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .recipe-card:hover,
    .diet-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(46, 105, 78, 0.3);
    }

    .card-img-wrapper {
      position: relative;
      height: 200px;
      background: var(--cream-dark);
      overflow: hidden;
    }

    .card-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .recipe-card:hover .card-img-wrapper img,
    .diet-card:hover .card-img-wrapper img {
      transform: scale(1.05);
    }

    .card-badge-top {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(19, 38, 32, 0.85);
      backdrop-filter: blur(4px);
      color: #ffffff;
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.4px;
    }

    .card-favorite-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(4px);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--gray-muted);
      font-size: 15px;
      transition: var(--transition);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .card-favorite-btn:hover {
      transform: scale(1.1);
      color: var(--danger);
      background: #ffffff;
    }

    .card-favorite-btn.favorited {
      color: var(--danger);
      background: #ffffff;
    }

    .card-body {
      padding: 22px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .card-body h3 {
      font-size: 17.5px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 6px;
      line-height: 1.35;
    }

    .card-body .meta {
      font-size: 12.5px;
      color: var(--gray-muted);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .card-body .meta i {
      color: var(--accent-gold);
    }

    .card-body .desc-snippet {
      font-size: 13.5px;
      color: var(--gray-muted);
      line-height: 1.5;
      margin-bottom: 14px;
      flex: 1;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .macro-chips {
      display: flex;
      gap: 6px;
      margin-bottom: 14px;
      flex-wrap: wrap;
    }

    .macro-chip {
      background: var(--cream);
      padding: 3px 8px;
      border-radius: var(--radius-pill);
      font-size: 11.5px;
      font-weight: 600;
      color: var(--charcoal);
      border: 1px solid var(--gray-light);
    }

    .macro-chip.cal {
      background: var(--warning-bg);
      color: #92580a;
      border-color: rgba(217, 168, 75, 0.3);
    }

    .rating-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 12px;
      border-top: 1px solid var(--gray-light);
      margin-bottom: 16px;
    }

    .stars-display {
      display: flex;
      align-items: center;
      gap: 4px;
      color: var(--accent-gold);
      font-size: 13px;
    }

    .rating-score {
      font-size: 13.5px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-left: 4px;
    }

    .rating-count {
      font-size: 12px;
      color: var(--gray-muted);
    }

    .card-actions {
      display: flex;
      gap: 8px;
    }

    .card-actions .btn {
      flex: 1;
      justify-content: center;
    }

    /* ========== BUTTONS ========== */
    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-weight: 600;
      font-family: inherit;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    .btn-primary {
      background: var(--primary-deep);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.2);
    }

    .btn-primary:hover {
      background: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(30, 74, 59, 0.25);
      color: #ffffff;
    }

    .btn-gold {
      background: var(--accent-gold);
      color: #132620;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(217, 168, 75, 0.3);
    }

    .btn-gold:hover {
      background: var(--accent-gold-hover);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: var(--gray-soft);
      color: var(--charcoal);
      border: 1px solid var(--gray-light);
    }

    .btn-secondary:hover {
      background: var(--cream-dark);
      color: var(--primary-deep);
    }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--primary-fresh);
      color: var(--primary-fresh);
    }

    .btn-outline:hover {
      background: var(--primary-fresh);
      color: #ffffff;
    }

    .btn-sm {
      padding: 7px 14px;
      font-size: 12.5px;
    }

    /* ========== MY RATINGS LIST ========== */
    .ratings-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .rating-card-item {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
      flex-wrap: wrap;
    }

    .rating-card-item:hover {
      box-shadow: var(--shadow-card);
      border-color: rgba(46, 105, 78, 0.25);
    }

    .rating-item-left {
      display: flex;
      align-items: center;
      gap: 16px;
      flex: 1;
      min-width: 260px;
    }

    .rating-item-img {
      width: 70px;
      height: 70px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      border: 1px solid var(--gray-light);
    }

    .rating-item-details h4 {
      font-size: 16px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 4px;
    }

    .rating-item-details .badge-type {
      display: inline-block;
      padding: 2px 8px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
      background: var(--primary-light);
      color: var(--primary-deep);
      margin-right: 8px;
    }

    .rating-item-details .comment {
      font-size: 13.5px;
      color: var(--charcoal);
      margin: 6px 0 2px;
      line-height: 1.4;
      font-style: italic;
    }

    .rating-item-details .date {
      font-size: 11.5px;
      color: var(--gray-muted);
    }

    .rating-item-actions {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    /* ========== MODALS ========== */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(19, 38, 32, 0.65);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(6px);
      padding: 20px;
    }

    .modal.active {
      display: flex;
    }

    .modal-content {
      background: #ffffff;
      border-radius: var(--radius-card);
      max-width: 620px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow-xl);
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      border: 1px solid var(--gray-light);
    }

    .modal-content.modal-lg {
      max-width: 780px;
    }

    @keyframes modalSlideUp {
      from {
        transform: translateY(24px) scale(0.98);
        opacity: 0;
      }
      to {
        transform: translateY(0) scale(1);
        opacity: 1;
      }
    }

    .modal-header {
      padding: 22px 28px;
      border-bottom: 1px solid var(--gray-light);
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      background: var(--cream);
      border-radius: var(--radius-card) var(--radius-card) 0 0;
    }

    .modal-header h3 {
      font-size: 20px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.01em;
    }

    .modal-subtitle {
      font-size: 13px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--gray-muted);
      transition: var(--transition);
      line-height: 1;
      padding: 4px;
    }

    .modal-close:hover {
      color: var(--danger);
      transform: rotate(90deg);
    }

    .modal-body {
      padding: 28px;
    }

    .modal-footer {
      padding: 18px 28px;
      border-top: 1px solid var(--gray-light);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background: var(--cream);
      border-radius: 0 0 var(--radius-card) var(--radius-card);
    }

    /* Modal detail sections */
    .detail-hero-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: var(--radius-sm);
      margin-bottom: 20px;
      border: 1px solid var(--gray-light);
    }

    .detail-macros-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 24px;
      text-align: center;
    }

    .detail-macro-box {
      background: var(--cream);
      padding: 12px 8px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--gray-light);
    }

    .detail-macro-box .label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      color: var(--gray-muted);
    }

    .detail-macro-box .val {
      font-size: 17px;
      font-weight: 800;
      color: var(--primary-deep);
      margin-top: 2px;
    }

    .ingredients-checklist {
      list-style: none;
      margin: 12px 0 24px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .ingredient-check-item {
      display: flex;
      align-items: center;
      gap: 10px;
      background: var(--gray-soft);
      padding: 10px 14px;
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      cursor: pointer;
      transition: var(--transition);
      user-select: none;
    }

    .ingredient-check-item:hover {
      background: var(--cream-dark);
    }

    .ingredient-check-item input[type="checkbox"] {
      accent-color: var(--primary-fresh);
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    .ingredient-check-item.checked {
      text-decoration: line-through;
      opacity: 0.6;
      background: var(--cream);
    }

    .instructions-steps {
      margin: 12px 0 24px;
      padding-left: 0;
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .step-item {
      display: flex;
      gap: 14px;
      font-size: 14px;
      line-height: 1.6;
    }

    .step-num {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--primary-deep);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 700;
      flex-shrink: 0;
    }

    /* Rating interaction */
    .interactive-rating-box {
      background: var(--cream);
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-sm);
      padding: 20px;
      margin-top: 24px;
    }

    .interactive-rating-box h4 {
      font-size: 15px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 8px;
    }

    .interactive-stars {
      display: flex;
      gap: 8px;
      font-size: 28px;
      color: var(--gray-light);
      cursor: pointer;
      margin-bottom: 12px;
    }

    .interactive-stars i {
      transition: var(--transition);
    }

    .interactive-stars i.active,
    .interactive-stars i.hovered {
      color: var(--accent-gold);
      transform: scale(1.1);
    }

    /* ========== MEAL SCHEDULE BREAKDOWN (Diet plans) ========== */
    .meal-schedule-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin: 16px 0;
    }

    .meal-schedule-card {
      background: var(--cream);
      padding: 14px 18px;
      border-radius: var(--radius-sm);
      border-left: 4px solid var(--accent-gold);
    }

    .meal-schedule-card .time-label {
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      color: var(--primary-deep);
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .meal-schedule-card .meal-desc {
      font-size: 13.5px;
      color: var(--charcoal);
      line-height: 1.5;
    }

    /* ========== TOAST NOTIFICATIONS ========== */
    .toast-container {
      position: fixed;
      top: 24px;
      right: 24px;
      z-index: 3000;
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-width: 400px;
      width: 100%;
    }

    .toast {
      padding: 14px 18px;
      border-radius: var(--radius-sm);
      color: #ffffff;
      font-size: 13.5px;
      font-weight: 600;
      box-shadow: var(--shadow-xl);
      animation: slideInRight 0.35s ease;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .toast.success {
      background: var(--success);
    }
    .toast.error {
      background: var(--danger);
    }
    .toast.warning {
      background: #b8860b;
    }
    .toast.info {
      background: var(--info);
    }

    @keyframes slideInRight {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
      text-align: center;
      padding: 60px 24px;
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px dashed var(--gray-light);
      grid-column: 1 / -1;
    }

    .empty-state i {
      font-size: 54px;
      color: var(--accent-gold);
      opacity: 0.5;
      margin-bottom: 16px;
    }

    .empty-state h4 {
      font-size: 19px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 6px;
    }

    .empty-state p {
      font-size: 14px;
      color: var(--gray-muted);
      max-width: 420px;
      margin: 0 auto 20px;
    }

    .table-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 4px 0;
      font-size: 13.5px;
      color: var(--gray-muted);
      font-weight: 500;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
      .spotlight-card {
        grid-template-columns: 1fr;
      }
      .spotlight-img {
        min-height: 220px;
      }
      .meal-schedule-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.open {
        transform: translateX(0);
        box-shadow: var(--shadow-xl);
      }
      .main-content {
        margin-left: 0;
      }
      .menu-toggle {
        display: block;
      }
      .top-bar {
        padding: 14px 18px;
        flex-wrap: wrap;
      }
      .top-bar-title h1 {
        font-size: 18px;
      }
      .top-bar-title p {
        display: none;
      }
      .top-bar-search {
        order: 10;
        max-width: 100%;
        flex: 1 1 100%;
        margin: 8px 0 0;
      }
      .page-content {
        padding: 20px 16px;
      }
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .welcome-hero {
        padding: 24px 20px;
      }
      .welcome-hero h2 {
        font-size: 22px;
      }
      .filter-row {
        grid-template-columns: 1fr;
      }
      .filter-actions {
        flex-direction: column;
        width: 100%;
      }
      .filter-actions .btn {
        width: 100%;
        justify-content: center;
      }
      .ingredients-checklist {
        grid-template-columns: 1fr;
      }
      .detail-macros-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .top-bar-actions .seeker-name-small {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- App Wrapper -->
  <div class="seeker-container">

    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="logo">
          <div class="logo-icon">
            <i class="fas fa-utensils"></i>
          </div>
          <span>BiteWise</span>
        </a>
        <span class="badge-seeker">Seeker</span>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-section-label">Explore Culinary</div>
        <a href="#" class="nav-item active" data-page="dashboard">
          <i class="fas fa-compass"></i>
          <span>Dashboard</span>
        </a>
        <a href="#" class="nav-item" data-page="recipes">
          <i class="fas fa-utensil-spoon"></i>
          <span>Explore Recipes</span>
        </a>
        <a href="#" class="nav-item" data-page="diet-plans">
          <i class="fas fa-calendar-alt"></i>
          <span>Diet Plans</span>
        </a>
        <a href="#" class="nav-item" onclick="event.preventDefault(); openBiteWiseAi('find');">
          <i class="fas fa-wand-magic-sparkles"></i>
          <span>Dietora AI Finder</span>
          <span class="badge">Free</span>
        </a>

        <div class="nav-section-label" style="margin-top:16px;">My Kitchen & Health</div>
        <a href="#" class="nav-item" data-page="my-ratings">
          <i class="fas fa-star"></i>
          <span>My Ratings</span>
          <span class="badge" id="myRatingBadge">0</span>
        </a>
        <a href="#" class="nav-item" data-page="favorites">
          <i class="fas fa-bookmark"></i>
          <span>Saved Favorites</span>
          <span class="badge" id="favoritesBadge">0</span>
        </a>
        <a href="#" class="nav-item" data-page="profile">
          <i class="fas fa-user-circle"></i>
          <span>Nutrition Profile</span>
        </a>

        <div class="nav-section-label" style="margin-top:16px;">Platform</div>
        <a href="{{ url('/') }}" target="_blank" class="nav-item">
          <i class="fas fa-external-link-alt"></i>
          <span>View Public Site</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="seeker-profile">
          <img id="sidebarAvatar" src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Seeker') . '&background=1e4a3b&color=d9a84b&size=80' }}" alt="Seeker" />
          <div class="seeker-info">
            <span class="seeker-name" id="sidebarSeekerName">{{ Auth::user()->name ?? 'Food Explorer' }}</span>
            <span class="seeker-email" id="sidebarSeekerEmail">{{ Auth::user()->email ?? 'seeker@bitewise.com' }}</span>
          </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
          @csrf
          <button type="submit" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">

      <!-- Top Bar -->
      <header class="top-bar">
        <button class="menu-toggle" id="menuToggle" onclick="toggleSidebar()">
          <i class="fas fa-bars"></i>
        </button>

        <div class="top-bar-title">
          <h1 id="pageTitle">Discover & Nourish</h1>
          <p id="pageDescription">Explore chef-crafted recipes and science-backed diet plans</p>
        </div>

        <div class="top-bar-search">
          <i class="fas fa-search"></i>
          <input type="text" id="globalSearch" placeholder="Search recipes, ingredients, diet plans..." oninput="handleGlobalSearch(this.value)" />
        </div>

        <div class="top-bar-actions">
          <a href="#" class="quick-badge-btn" onclick="navigateTo('favorites')">
            <i class="fas fa-heart" style="color:var(--danger);"></i>
            <span>Favorites (<span id="topbarFavCount">0</span>)</span>
          </a>

          <a href="{{ url('/') }}" target="_blank" class="portal-link-btn" title="View Public Landing Page">
            <i class="fas fa-globe"></i> <span>View Site</span>
          </a>

          <img class="seeker-avatar-small" id="topbarAvatar" src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Seeker') . '&background=1e4a3b&color=d9a84b&size=80' }}" alt="Avatar" onclick="toggleDropdown()" />
          <span class="seeker-name-small" id="headerSeekerName">{{ Auth::user()->name ?? 'Seeker' }}</span>

          <div class="dropdown">
            <button onclick="toggleDropdown()" style="background:none;border:none;cursor:pointer;font-size:14px;color:var(--gray-muted);padding:4px;">
              <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-content" id="dropdownMenu">
              <a href="#" onclick="navigateTo('profile')"><i class="fas fa-user"></i> My Nutrition Profile</a>
              <a href="#" onclick="navigateTo('my-ratings')"><i class="fas fa-star"></i> My Submitted Ratings</a>
              <a href="#" onclick="navigateTo('favorites')"><i class="fas fa-bookmark"></i> Saved Recipes & Plans</a>
              <a href="{{ url('/') }}" target="_blank"><i class="fas fa-external-link-alt"></i> View Public Site</a>
              <div class="dropdown-divider"></div>
              <button onclick="document.getElementById('logoutForm').submit()"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
            </div>
          </div>
        </div>
      </header>

      <!-- Page Views Container -->
      <div class="page-content">

        <!-- ==================== TAB 1: DASHBOARD ==================== -->
        <div id="page-dashboard" class="page active">
          <!-- Hero Welcome Banner -->
          <div class="welcome-hero">
            <div class="welcome-text">
              <div class="hero-badge-tag">
                <i class="fas fa-leaf"></i> Personalized Culinary Hub
              </div>
              <h2>Welcome back, <span id="welcomeName">{{ Auth::user()->name ?? 'Explorer' }}</span>! 👋</h2>
              <p>Explore thousands of nutritious recipes, customized meal plans, and macro-balanced protocols published by BiteWise accredited culinary contributors.</p>
              <div class="welcome-actions">
                <button class="btn btn-gold" onclick="navigateTo('recipes')">
                  <i class="fas fa-utensil-spoon"></i> Explore Recipes
                </button>
                <button class="btn btn-secondary" onclick="navigateTo('diet-plans')">
                  <i class="fas fa-calendar-alt"></i> Explore Diet Plans
                </button>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:8px;">
                  <i class="fas fa-globe"></i> View Landing Page
                </a>
              </div>
            </div>
          </div>

          <!-- Stats Grid -->
          <div class="stats-grid">
            <div class="stat-card" onclick="navigateTo('recipes')">
              <div class="stat-icon green">
                <i class="fas fa-utensils"></i>
              </div>
              <div class="stat-label">Available Recipes</div>
              <div class="stat-value" id="statRecipesCount">0</div>
              <span class="stat-action">Browse full catalog <i class="fas fa-arrow-right"></i></span>
            </div>

            <div class="stat-card" onclick="navigateTo('diet-plans')">
              <div class="stat-icon blue">
                <i class="fas fa-calendar-check"></i>
              </div>
              <div class="stat-label">Curated Diet Plans</div>
              <div class="stat-value" id="statDietPlansCount">0</div>
              <span class="stat-action">View health protocols <i class="fas fa-arrow-right"></i></span>
            </div>

            <div class="stat-card" onclick="navigateTo('my-ratings')">
              <div class="stat-icon gold">
                <i class="fas fa-star"></i>
              </div>
              <div class="stat-label">My Reviews & Ratings</div>
              <div class="stat-value" id="statRatingsCount">0</div>
              <span class="stat-action">Manage feedback <i class="fas fa-arrow-right"></i></span>
            </div>

            <div class="stat-card" onclick="navigateTo('favorites')">
              <div class="stat-icon red">
                <i class="fas fa-bookmark"></i>
              </div>
              <div class="stat-label">Saved Favorites</div>
              <div class="stat-value" id="statFavoritesCount">0</div>
              <span class="stat-action">View bookmarked items <i class="fas fa-arrow-right"></i></span>
            </div>
          </div>

          <!-- Spotlight of the Day -->
          <div class="section-title">
            <span><i class="fas fa-crown" style="color:var(--accent-gold);margin-right:6px;"></i> Spotlight Recipe of the Day</span>
            <a href="#" onclick="navigateTo('recipes')">View all recipes →</a>
          </div>

          <div class="spotlight-card" id="spotlightRecipeCard">
            <div class="spotlight-img" id="spotlightImg" style="background-image: url('https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=800&auto=format&fit=crop&q=80');">
              <span class="badge"><i class="fas fa-fire"></i> Trending Pick</span>
            </div>
            <div class="spotlight-body">
              <div class="spotlight-tag">Dinner · High Protein</div>
              <h3 id="spotlightTitle">Wild Atlantic Salmon with Garlic Asparagus & Quinoa</h3>
              <p id="spotlightDesc">Pan-seared wild salmon fillet seasoned with garlic herbs, accompanied by tender asparagus spears and nutrient-dense organic tri-color quinoa.</p>
              
              <div class="spotlight-meta">
                <span><i class="fas fa-fire"></i> 490 kcal</span>
                <span><i class="fas fa-dumbbell"></i> 44g Protein</span>
                <span><i class="fas fa-clock"></i> 25 mins</span>
                <span><i class="fas fa-star" style="color:var(--accent-gold);"></i> 4.9 (12 reviews)</span>
              </div>

              <div style="display:flex;gap:12px;">
                <button class="btn btn-primary" onclick="openRecipeDetail(2)">
                  <i class="fas fa-book-open"></i> View Complete Recipe
                </button>
                <button class="btn btn-secondary" onclick="openQuickRate(2, 'recipe')">
                  <i class="fas fa-star"></i> Rate Recipe
                </button>
              </div>
            </div>
          </div>

          <!-- Featured Diet Plans Preview -->
          <div class="section-title" style="margin-top:28px;">
            <span><i class="fas fa-heartbeat" style="color:var(--primary-fresh);margin-right:6px;"></i> Featured Nutrition Protocols</span>
            <a href="#" onclick="navigateTo('diet-plans')">Browse all plans →</a>
          </div>

          <div class="cards-grid" id="dashboardDietPreview"></div>
        </div>

        <!-- ==================== TAB 2: EXPLORE RECIPES ==================== -->
        <div id="page-recipes" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Explore Culinary Recipes</h2>
              <p class="header-subtitle">Filter by ingredients, calorie bounds, and dietary requirements</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button class="btn btn-accent btn-sm" onclick="openBiteWiseAi('find')">
                <i class="fas fa-wand-magic-sparkles"></i> Ask Dietora
              </button>
              <button class="btn btn-secondary btn-sm" onclick="clearRecipeFilters()">
                <i class="fas fa-redo"></i> Reset Filters
              </button>
            </div>
          </div>

          <!-- Filter Panel -->
          <div class="filter-panel">
            <div class="filter-row">
              <div class="form-group">
                <label><i class="fas fa-search"></i> Keyword</label>
                <input type="text" class="form-control" id="recipeKeyword" placeholder="e.g. Salmon, Smoothie, Toast..." oninput="filterRecipes()" />
              </div>
              <div class="form-group">
                <label><i class="fas fa-carrot"></i> Ingredient</label>
                <input type="text" class="form-control" id="recipeIngredient" placeholder="e.g. Avocado, Asparagus..." oninput="filterRecipes()" />
              </div>
              <div class="form-group">
                <label><i class="fas fa-fire"></i> Calories (Min - Max)</label>
                <div style="display:flex;gap:8px;">
                  <input type="number" class="form-control" id="recipeCalMin" placeholder="Min kcal" oninput="filterRecipes()" />
                  <input type="number" class="form-control" id="recipeCalMax" placeholder="Max kcal" oninput="filterRecipes()" />
                </div>
              </div>
              <div class="form-group">
                <label><i class="fas fa-sort-amount-down"></i> Sort By</label>
                <select class="form-control" id="recipeSort" onchange="filterRecipes()">
                  <option value="rating-desc">Highest Rated ⭐</option>
                  <option value="cal-asc">Lowest Calories</option>
                  <option value="cal-desc">Highest Calories</option>
                  <option value="time-asc">Quickest Prep</option>
                  <option value="newest">Newest First</option>
                </select>
              </div>
              <div class="filter-actions">
                <button class="btn btn-primary" onclick="filterRecipes()">
                  <i class="fas fa-filter"></i> Apply
                </button>
              </div>
            </div>

            <!-- Category Pills -->
            <div class="category-pills" id="recipeCategoryPills">
              <button class="category-pill active" onclick="setRecipeCategoryFilter('All', this)">All Categories</button>
              <button class="category-pill" onclick="setRecipeCategoryFilter('Breakfast', this)">🍳 Breakfast</button>
              <button class="category-pill" onclick="setRecipeCategoryFilter('Lunch', this)">🥗 Lunch</button>
              <button class="category-pill" onclick="setRecipeCategoryFilter('Dinner', this)">🍲 Dinner</button>
              <button class="category-pill" onclick="setRecipeCategoryFilter('Snack', this)">🥑 Snack</button>
              <button class="category-pill" onclick="setRecipeCategoryFilter('Dessert', this)">🍓 Healthy Dessert</button>
            </div>
          </div>

          <!-- Recipes Cards Grid -->
          <div class="cards-grid" id="recipesGrid"></div>

          <div class="table-footer">
            <span id="recipeCount">Showing 0 recipes</span>
            <span>Accredited BiteWise Contributors</span>
          </div>
        </div>

        <!-- ==================== TAB 3: DIET PLANS ==================== -->
        <div id="page-diet-plans" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Explore Diet Protocols</h2>
              <p class="header-subtitle">Scientifically calibrated dietary regimens for heart health, weight loss, & vitality</p>
            </div>
            <div style="display:flex;gap:8px;">
              <button class="btn btn-secondary btn-sm" onclick="clearDietFilters()">
                <i class="fas fa-redo"></i> Reset Filters
              </button>
            </div>
          </div>

          <!-- Filter Panel -->
          <div class="filter-panel">
            <div class="filter-row">
              <div class="form-group">
                <label><i class="fas fa-search"></i> Keyword</label>
                <input type="text" class="form-control" id="dietKeyword" placeholder="Search protocol..." oninput="filterDietPlans()" />
              </div>
              <div class="form-group">
                <label><i class="fas fa-heartbeat"></i> Health Goal</label>
                <select class="form-control" id="dietCondition" onchange="filterDietPlans()">
                  <option value="All">All Health Goals</option>
                  <option value="Heart Healthy">Heart Healthy & Longevity</option>
                  <option value="Weight Loss">Fat Loss & Calorie Deficit</option>
                  <option value="Muscle Hypertrophy">High Protein & Muscle Gain</option>
                  <option value="Anti-Inflammatory">Plant-Based Anti-Inflammatory</option>
                  <option value="Diabetes Friendly">Low-Glycemic Glucose Control</option>
                  <option value="Keto">Ketogenic Metabolic Reset</option>
                </select>
              </div>
              <div class="form-group">
                <label><i class="fas fa-fire"></i> Target Cal/Day</label>
                <div style="display:flex;gap:8px;">
                  <input type="number" class="form-control" id="dietCalMin" placeholder="Min" oninput="filterDietPlans()" />
                  <input type="number" class="form-control" id="dietCalMax" placeholder="Max" oninput="filterDietPlans()" />
                </div>
              </div>
              <div class="form-group">
                <label><i class="fas fa-calendar-day"></i> Duration</label>
                <select class="form-control" id="dietDuration" onchange="filterDietPlans()">
                  <option value="All">All Durations</option>
                  <option value="7">7 Days</option>
                  <option value="14">14 Days</option>
                  <option value="21">21 Days</option>
                  <option value="30">30 Days</option>
                </select>
              </div>
              <div class="filter-actions">
                <button class="btn btn-primary" onclick="filterDietPlans()">
                  <i class="fas fa-filter"></i> Apply
                </button>
              </div>
            </div>
          </div>

          <!-- Diet Plans Cards Grid -->
          <div class="cards-grid" id="dietPlansGrid"></div>

          <div class="table-footer">
            <span id="dietCount">Showing 0 diet plans</span>
            <span>Supervised Nutrition Regimens</span>
          </div>
        </div>

        <!-- ==================== TAB 4: MY RATINGS ==================== -->
        <div id="page-my-ratings" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>My Submitted Reviews & Ratings</h2>
              <p class="header-subtitle">Your culinary feedback and ratings on recipes and diet plans</p>
            </div>
          </div>

          <!-- Ratings Filter Pills -->
          <div style="margin-bottom:20px;display:flex;gap:8px;flex-wrap:wrap;">
            <button class="category-pill active" id="filterRatingAll" onclick="filterMyRatings('all', this)">All Ratings</button>
            <button class="category-pill" id="filterRatingRecipes" onclick="filterMyRatings('recipe', this)">🍳 Recipe Reviews</button>
            <button class="category-pill" id="filterRatingDiets" onclick="filterMyRatings('diet', this)">🥗 Diet Plan Reviews</button>
          </div>

          <div class="ratings-list" id="myRatingsList"></div>
        </div>

        <!-- ==================== TAB 5: SAVED FAVORITES ==================== -->
        <div id="page-favorites" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Saved Favorites</h2>
              <p class="header-subtitle">Quickly access your bookmarked recipes and diet protocols</p>
            </div>
          </div>

          <!-- Favorites Filter Pills -->
          <div style="margin-bottom:20px;display:flex;gap:8px;flex-wrap:wrap;">
            <button class="category-pill active" onclick="filterFavorites('all', this)">All Saved Items</button>
            <button class="category-pill" onclick="filterFavorites('recipe', this)">Recipes Only</button>
            <button class="category-pill" onclick="filterFavorites('diet', this)">Diet Plans Only</button>
          </div>

          <div class="cards-grid" id="favoritesGrid"></div>
        </div>

        <!-- ==================== TAB 6: PROFILE ==================== -->
        <div id="page-profile" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>My Nutrition & Seeker Profile</h2>
              <p class="header-subtitle">Customize your dietary goals, macro targets, change password, and manage account security</p>
            </div>
          </div>

          <!-- Flash Session Alerts -->
          @if (session('status') === 'profile-updated')
            <div class="alert-box alert-success" style="margin-bottom: 24px; padding: 14px 20px; background: var(--success-bg); border: 1px solid rgba(46,125,90,0.3); border-radius: var(--radius-sm); color: var(--success); font-weight: 600; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-check-circle"></i> Profile details updated successfully.
            </div>
          @elseif (session('status') === 'password-updated')
            <div class="alert-box alert-success" style="margin-bottom: 24px; padding: 14px 20px; background: var(--success-bg); border: 1px solid rgba(46,125,90,0.3); border-radius: var(--radius-sm); color: var(--success); font-weight: 600; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-check-circle"></i> Security password updated successfully.
            </div>
          @endif

          <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:28px;align-items:start;">
            
            <!-- User Summary Card -->
            <div>
              <div style="background:#ffffff;padding:32px;border-radius:var(--radius-card);border:1px solid var(--gray-light);box-shadow:var(--shadow-sm);text-align:center;">
                <img id="profileAvatarBig" src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Seeker') . '&background=1e4a3b&color=d9a84b&size=140' }}" alt="Avatar" style="width:110px;height:110px;border-radius:50%;border:4px solid var(--accent-gold);margin-bottom:16px;object-fit:cover;" />
                <h3 style="font-size:20px;font-weight:800;color:var(--primary-deep);" id="profileDisplayName">{{ Auth::user()->name ?? 'Food Explorer' }}</h3>
                <p style="font-size:13.5px;color:var(--gray-muted);margin-top:2px;" id="profileDisplayEmail">{{ Auth::user()->email ?? 'seeker@bitewise.com' }}</p>
                
                <div style="display:inline-block;background:var(--primary-light);color:var(--primary-deep);padding:4px 14px;border-radius:var(--radius-pill);font-size:12px;font-weight:700;margin:12px 0 20px;">
                  <i class="fas fa-check-circle"></i> Verified BiteWise Seeker
                </div>

                <div style="border-top:1px solid var(--gray-light);padding-top:20px;text-align:left;">
                  <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:13.5px;">
                    <span style="color:var(--gray-muted);"><i class="fas fa-bullseye" style="color:var(--accent-gold);width:20px;"></i> Goal:</span>
                    <strong style="color:var(--primary-deep);" id="profileDisplayGoal">Clean Eating & Vitality</strong>
                  </div>
                  <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:13.5px;">
                    <span style="color:var(--gray-muted);"><i class="fas fa-fire" style="color:var(--warning);width:20px;"></i> Daily Calorie Target:</span>
                    <strong style="color:var(--primary-deep);" id="profileDisplayCal">2,000 kcal</strong>
                  </div>
                  <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                    <span style="color:var(--gray-muted);"><i class="fas fa-star" style="color:var(--accent-gold);width:20px;"></i> Reviews Submitted:</span>
                    <strong style="color:var(--primary-deep);" id="profileDisplayReviews">0</strong>
                  </div>
                </div>
              </div>
            </div>

            <!-- Profile Preferences & Security Forms -->
            <div>
              
              <!-- 1. Profile Preferences Form -->
              <div style="background:#ffffff;padding:32px;border-radius:var(--radius-card);border:1px solid var(--gray-light);box-shadow:var(--shadow-sm);margin-bottom:24px;">
                <form id="profileForm" method="POST" action="{{ route('profile.update') }}" onsubmit="handleSaveProfile(event)">
                  @csrf
                  @method('patch')

                  <h4 style="font-size:16px;font-weight:800;color:var(--primary-deep);margin-bottom:18px;display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-sliders-h" style="color:var(--accent-gold);"></i> Dietary Preferences & Bio
                  </h4>

                  <div class="form-group" style="margin-bottom:16px;">
                    <label for="profName">Full Name</label>
                    <input type="text" id="profName" name="name" class="form-control" value="{{ old('name', Auth::user()->name ?? 'Food Explorer') }}" required />
                    @error('name')
                      <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="form-group" style="margin-bottom:16px;">
                    <label for="profEmail">Email Address</label>
                    <input type="email" id="profEmail" name="email" class="form-control" value="{{ old('email', Auth::user()->email ?? 'seeker@bitewise.com') }}" required />
                    @error('email')
                      <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>

                  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div class="form-group">
                      <label for="profGoal">Health & Nutritional Focus</label>
                      <select id="profGoal" class="form-control">
                        <option value="Clean Eating & Vitality">Clean Eating & Vitality</option>
                        <option value="Heart Longevity">Heart Longevity (Mediterranean)</option>
                        <option value="Fat Loss & Calorie Deficit">Fat Loss & Calorie Deficit</option>
                        <option value="Lean Muscle Hypertrophy">Lean Muscle Hypertrophy</option>
                        <option value="Ketogenic Metabolic Reset">Ketogenic Metabolic Reset</option>
                        <option value="Blood Sugar Control">Blood Sugar Control (Low GI)</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="profCalTarget">Daily Target (kcal)</label>
                      <input type="number" id="profCalTarget" class="form-control" value="2000" min="1000" max="5000" />
                    </div>
                  </div>

                  <div class="form-group" style="margin-bottom:16px;">
                    <label>Dietary Preferences / Sensitivities</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:6px;">
                      <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;text-transform:none;cursor:pointer;">
                        <input type="checkbox" id="dietGlutenFree" /> Gluten-Free
                      </label>
                      <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;text-transform:none;cursor:pointer;">
                        <input type="checkbox" id="dietDairyFree" /> Dairy-Free
                      </label>
                      <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;text-transform:none;cursor:pointer;">
                        <input type="checkbox" id="dietVegetarian" /> Vegetarian
                      </label>
                      <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;text-transform:none;cursor:pointer;">
                        <input type="checkbox" id="dietHighProtein" /> High Protein Priority
                      </label>
                    </div>
                  </div>

                  <div class="form-group" style="margin-bottom:24px;">
                    <label for="profBio">Personal Bio / Notes</label>
                    <textarea id="profBio" name="bio" class="form-control" rows="3" placeholder="Tell us about your culinary journey, favorite spices, or food philosophy...">{{ old('bio', Auth::user()->bio ?? 'Passionate about wholesome home cooking, balanced macronutrients, and discovering global superfoods.') }}</textarea>
                    @error('bio')
                      <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>

                  <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-save"></i> Save Nutrition Preferences
                    </button>
                  </div>
                </form>
              </div>

              <!-- 2. Security and Password Management Card -->
              <div style="background:#ffffff;padding:32px;border-radius:var(--radius-card);border:1px solid var(--gray-light);box-shadow:var(--shadow-sm);margin-bottom:24px;">
                <h4 style="font-size:16px;font-weight:800;color:var(--primary-deep);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
                  <i class="fas fa-key" style="color:var(--accent-gold);"></i> Security & Password Management
                </h4>
                <p style="font-size:13.5px;color:var(--gray-muted);margin-bottom:20px;">
                  Regularly update your password to keep your BiteWise account and saved diet preferences protected.
                </p>

                <form method="POST" action="{{ route('password.update') }}">
                  @csrf
                  @method('put')

                  <div class="form-group" style="margin-bottom:16px;">
                    <label for="seeker_current_password">Current Password <span class="required">*</span></label>
                    <div style="position:relative;">
                      <input type="password" id="seeker_current_password" name="current_password" class="form-control" autocomplete="current-password" required />
                      <button type="button" onclick="toggleSeekerPassword('seeker_current_password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-muted);cursor:pointer;font-size:15px;">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    @error('current_password', 'updatePassword')
                      <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>

                  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div class="form-group">
                      <label for="seeker_password">New Password <span class="required">*</span></label>
                      <div style="position:relative;">
                        <input type="password" id="seeker_password" name="password" class="form-control" autocomplete="new-password" required />
                        <button type="button" onclick="toggleSeekerPassword('seeker_password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-muted);cursor:pointer;font-size:15px;">
                          <i class="fas fa-eye"></i>
                        </button>
                      </div>
                      @error('password', 'updatePassword')
                        <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label for="seeker_password_confirmation">Confirm New Password <span class="required">*</span></label>
                      <div style="position:relative;">
                        <input type="password" id="seeker_password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required />
                        <button type="button" onclick="toggleSeekerPassword('seeker_password_confirmation', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-muted);cursor:pointer;font-size:15px;">
                          <i class="fas fa-eye"></i>
                        </button>
                      </div>
                      @error('password_confirmation', 'updatePassword')
                        <div style="color:var(--danger);font-size:12px;margin-top:4px;">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary" style="background:var(--accent-gold);color:var(--charcoal);border-color:var(--accent-gold);">
                      <i class="fas fa-lock"></i> Update Security Password
                    </button>
                  </div>
                </form>
              </div>

              <!-- 3. Account Deletion Section (Danger Zone) -->
              <div style="background:#fffcfc;padding:28px 32px;border-radius:var(--radius-card);border:1px solid rgba(192,57,43,0.25);box-shadow:var(--shadow-sm);">
                <h4 style="font-size:16px;font-weight:800;color:var(--danger);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                  <i class="fas fa-exclamation-triangle" style="color:var(--danger);"></i> Emergency Account Deletion
                </h4>
                <p style="font-size:13.5px;color:var(--gray-muted);margin-bottom:18px;line-height:1.5;">
                  Permanently delete your Seeker account. Once deleted, all saved recipes, meal plans, macro history, and account ratings will be removed.
                </p>
                <div style="display:flex;justify-content:flex-end;">
                  <button type="button" class="btn btn-danger" onclick="openModal('seekerDeleteModal')">
                    <i class="fas fa-trash-alt"></i> Delete Seeker Account
                  </button>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <!-- ==================== MODAL 1: RECIPE DETAIL ==================== -->
  <div class="modal" id="recipeDetailModal">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <div>
          <span class="badge-seeker" id="modalRecipeCategory">Category</span>
          <h3 id="modalRecipeTitle" style="margin-top:6px;">Recipe Title</h3>
          <p class="modal-subtitle" id="modalRecipeContributor">By Contributor</p>
        </div>
        <button class="modal-close" onclick="closeModal('recipeDetailModal')">&times;</button>
      </div>

      <div class="modal-body">
        <img id="modalRecipeImg" class="detail-hero-img" src="" alt="Recipe" />

        <!-- Macro breakdown -->
        <div class="detail-macros-grid">
          <div class="detail-macro-box">
            <div class="label">Calories</div>
            <div class="val" id="modalRecipeCal">0 kcal</div>
          </div>
          <div class="detail-macro-box">
            <div class="label">Protein</div>
            <div class="val" id="modalRecipeProtein">0g</div>
          </div>
          <div class="detail-macro-box">
            <div class="label">Carbs</div>
            <div class="val" id="modalRecipeCarbs">0g</div>
          </div>
          <div class="detail-macro-box">
            <div class="label">Healthy Fat</div>
            <div class="val" id="modalRecipeFat">0g</div>
          </div>
        </div>

        <!-- Servings Scaler -->
        <div style="display:flex;justify-content:space-between;align-items:center;background:var(--cream);padding:12px 18px;border-radius:var(--radius-sm);margin-bottom:20px;border:1px solid var(--gray-light);">
          <div>
            <strong style="color:var(--primary-deep);font-size:14px;"><i class="fas fa-users" style="color:var(--accent-gold);margin-right:6px;"></i> Servings Scaler:</strong>
            <span style="font-size:13px;color:var(--gray-muted);margin-left:6px;">Scale ingredients automatically</span>
          </div>
          <div style="display:flex;align-items:center;gap:10px;">
            <button class="btn btn-secondary btn-sm" style="width:30px;height:30px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:50%;" onclick="adjustServings(-1)">-</button>
            <span id="modalServingDisplay" style="font-weight:800;font-size:15px;color:var(--primary-deep);min-width:24px;text-align:center;">2</span>
            <button class="btn btn-secondary btn-sm" style="width:30px;height:30px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:50%;" onclick="adjustServings(1)">+</button>
          </div>
        </div>

        <p id="modalRecipeDesc" style="font-size:14.5px;line-height:1.6;color:var(--charcoal);margin-bottom:24px;"></p>

        <!-- Ingredients with interactive checklist -->
        <h4 style="font-size:16px;font-weight:800;color:var(--primary-deep);display:flex;align-items:center;gap:8px;">
          <i class="fas fa-carrot" style="color:var(--accent-gold);"></i> Ingredients (Interactive Checklist)
        </h4>
        <ul class="ingredients-checklist" id="modalIngredientsList"></ul>

        <!-- Cooking Instructions -->
        <h4 style="font-size:16px;font-weight:800;color:var(--primary-deep);margin-top:24px;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-fire-alt" style="color:var(--primary-fresh);"></i> Step-by-Step Culinary Instructions
        </h4>
        <ol class="instructions-steps" id="modalInstructionsList"></ol>

        <!-- Interactive Rating & Review Section -->
        <div class="interactive-rating-box" id="recipeRatingBox">
          <h4><i class="fas fa-star" style="color:var(--accent-gold);"></i> Rate & Review This Recipe</h4>
          <p style="font-size:13px;color:var(--gray-muted);margin-bottom:10px;">Share your cooking experience and dietary impressions with the community.</p>
          
          <div class="interactive-stars" id="modalRecipeStars">
            <i class="fas fa-star" data-rating="1" onmouseover="hoverStars('modalRecipeStars', 1)" onmouseout="resetStars('modalRecipeStars')" onclick="setRating('modalRecipeStars', 1)"></i>
            <i class="fas fa-star" data-rating="2" onmouseover="hoverStars('modalRecipeStars', 2)" onmouseout="resetStars('modalRecipeStars')" onclick="setRating('modalRecipeStars', 2)"></i>
            <i class="fas fa-star" data-rating="3" onmouseover="hoverStars('modalRecipeStars', 3)" onmouseout="resetStars('modalRecipeStars')" onclick="setRating('modalRecipeStars', 3)"></i>
            <i class="fas fa-star" data-rating="4" onmouseover="hoverStars('modalRecipeStars', 4)" onmouseout="resetStars('modalRecipeStars')" onclick="setRating('modalRecipeStars', 4)"></i>
            <i class="fas fa-star" data-rating="5" onmouseover="hoverStars('modalRecipeStars', 5)" onmouseout="resetStars('modalRecipeStars')" onclick="setRating('modalRecipeStars', 5)"></i>
          </div>

          <textarea id="modalRecipeComment" class="form-control" rows="2" placeholder="Write a brief review (e.g. delicious flavors, easy prep, perfect macros!)..."></textarea>
          
          <div style="display:flex;justify-content:flex-end;margin-top:10px;">
            <button class="btn btn-gold btn-sm" onclick="submitModalRating('recipe')">
              <i class="fas fa-paper-plane"></i> Submit Rating & Review
            </button>
          </div>
        </div>

        <!-- Community reviews stream -->
        <div style="margin-top:28px;">
          <h4 style="font-size:15px;font-weight:800;color:var(--primary-deep);margin-bottom:12px;">Community Reviews (<span id="modalReviewCount">0</span>)</h4>
          <div id="modalCommunityReviews" style="display:flex;flex-direction:column;gap:10px;"></div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('recipeDetailModal')">Close</button>
        <button class="btn btn-outline" id="modalFavRecipeBtn" onclick="toggleFavoriteFromModal('recipe')">
          <i class="fas fa-bookmark"></i> Bookmark Recipe
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL 2: DIET PLAN DETAIL ==================== -->
  <div class="modal" id="dietDetailModal">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <div>
          <span class="badge-seeker" id="modalDietGoal">Goal</span>
          <h3 id="modalDietTitle" style="margin-top:6px;">Diet Plan Title</h3>
          <p class="modal-subtitle" id="modalDietDuration">14-Day Nutritional Protocol</p>
        </div>
        <button class="modal-close" onclick="closeModal('dietDetailModal')">&times;</button>
      </div>

      <div class="modal-body">
        <div style="background:var(--cream);padding:18px 24px;border-radius:var(--radius-sm);border:1px solid var(--gray-light);margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
          <div>
            <div style="font-size:12px;color:var(--gray-muted);font-weight:700;text-transform:uppercase;">Daily Calorie Allowance</div>
            <div style="font-size:22px;font-weight:800;color:var(--primary-deep);" id="modalDietCal">0 kcal / day</div>
          </div>
          <div>
            <div style="font-size:12px;color:var(--gray-muted);font-weight:700;text-transform:uppercase;">Supervised Duration</div>
            <div style="font-size:16px;font-weight:700;color:var(--primary-fresh);" id="modalDietDurationTag">14 Days</div>
          </div>
        </div>

        <p id="modalDietDesc" style="font-size:14.5px;line-height:1.6;color:var(--charcoal);margin-bottom:24px;"></p>

        <!-- Daily Meal Breakdown -->
        <h4 style="font-size:16px;font-weight:800;color:var(--primary-deep);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-utensils" style="color:var(--accent-gold);"></i> Daily Meal Schedule & Macro Allocation
        </h4>

        <div class="meal-schedule-grid">
          <div class="meal-schedule-card">
            <div class="time-label"><i class="fas fa-sun" style="color:#d9a84b;"></i> Breakfast (Morning Energy)</div>
            <div class="meal-desc" id="modalDietBreakfast">Breakfast details</div>
          </div>
          <div class="meal-schedule-card">
            <div class="time-label"><i class="fas fa-cloud-sun" style="color:#2e694e;"></i> Lunch (Midday Sustenance)</div>
            <div class="meal-desc" id="modalDietLunch">Lunch details</div>
          </div>
          <div class="meal-schedule-card">
            <div class="time-label"><i class="fas fa-apple-alt" style="color:#c0392b;"></i> Afternoon Snack (Metabolic Fuel)</div>
            <div class="meal-desc" id="modalDietSnack">Snack details</div>
          </div>
          <div class="meal-schedule-card">
            <div class="time-label"><i class="fas fa-moon" style="color:#2c6e8f;"></i> Dinner (Evening Recovery)</div>
            <div class="meal-desc" id="modalDietDinner">Dinner details</div>
          </div>
        </div>

        <!-- Pro Tips & Guidelines -->
        <div style="background:var(--success-bg);border:1px solid rgba(46,125,90,0.25);border-radius:var(--radius-sm);padding:16px 20px;margin-top:20px;">
          <h5 style="font-size:14px;font-weight:700;color:var(--success);margin-bottom:4px;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-lightbulb"></i> Clinical Nutritionist Recommendations & Hydration Tips
          </h5>
          <p id="modalDietTips" style="font-size:13.5px;color:var(--charcoal);line-height:1.5;"></p>
        </div>

        <!-- Interactive Rating Section -->
        <div class="interactive-rating-box" id="dietRatingBox">
          <h4><i class="fas fa-star" style="color:var(--accent-gold);"></i> Rate & Review This Diet Protocol</h4>
          <p style="font-size:13px;color:var(--gray-muted);margin-bottom:10px;">Share how this diet regimen worked for your energy levels, digestion, and fitness goals.</p>
          
          <div class="interactive-stars" id="modalDietStars">
            <i class="fas fa-star" data-rating="1" onmouseover="hoverStars('modalDietStars', 1)" onmouseout="resetStars('modalDietStars')" onclick="setRating('modalDietStars', 1)"></i>
            <i class="fas fa-star" data-rating="2" onmouseover="hoverStars('modalDietStars', 2)" onmouseout="resetStars('modalDietStars')" onclick="setRating('modalDietStars', 2)"></i>
            <i class="fas fa-star" data-rating="3" onmouseover="hoverStars('modalDietStars', 3)" onmouseout="resetStars('modalDietStars')" onclick="setRating('modalDietStars', 3)"></i>
            <i class="fas fa-star" data-rating="4" onmouseover="hoverStars('modalDietStars', 4)" onmouseout="resetStars('modalDietStars')" onclick="setRating('modalDietStars', 4)"></i>
            <i class="fas fa-star" data-rating="5" onmouseover="hoverStars('modalDietStars', 5)" onmouseout="resetStars('modalDietStars')" onclick="setRating('modalDietStars', 5)"></i>
          </div>

          <textarea id="modalDietComment" class="form-control" rows="2" placeholder="Share your experience (e.g. great energy, easy to sustain, delicious whole foods!)..."></textarea>
          
          <div style="display:flex;justify-content:flex-end;margin-top:10px;">
            <button class="btn btn-gold btn-sm" onclick="submitModalRating('diet')">
              <i class="fas fa-paper-plane"></i> Submit Diet Review
            </button>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('dietDetailModal')">Close</button>
        <button class="btn btn-outline" id="modalFavDietBtn" onclick="toggleFavoriteFromModal('diet')">
          <i class="fas fa-bookmark"></i> Bookmark Plan
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL 3: QUICK RATE ==================== -->
  <div class="modal" id="quickRateModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 id="quickRateTitle">Rate Item</h3>
          <p class="modal-subtitle" id="quickRateSubtitle">Submit your 5-star rating</p>
        </div>
        <button class="modal-close" onclick="closeModal('quickRateModal')">&times;</button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="quickRateId" value="" />
        <input type="hidden" id="quickRateType" value="" />

        <div style="text-align:center;padding:10px 0;">
          <div class="interactive-stars" id="quickRateStars" style="justify-content:center;font-size:36px;">
            <i class="fas fa-star" data-rating="1" onmouseover="hoverStars('quickRateStars', 1)" onmouseout="resetStars('quickRateStars')" onclick="setRating('quickRateStars', 1)"></i>
            <i class="fas fa-star" data-rating="2" onmouseover="hoverStars('quickRateStars', 2)" onmouseout="resetStars('quickRateStars')" onclick="setRating('quickRateStars', 2)"></i>
            <i class="fas fa-star" data-rating="3" onmouseover="hoverStars('quickRateStars', 3)" onmouseout="resetStars('quickRateStars')" onclick="setRating('quickRateStars', 3)"></i>
            <i class="fas fa-star" data-rating="4" onmouseover="hoverStars('quickRateStars', 4)" onmouseout="resetStars('quickRateStars')" onclick="setRating('quickRateStars', 4)"></i>
            <i class="fas fa-star" data-rating="5" onmouseover="hoverStars('quickRateStars', 5)" onmouseout="resetStars('quickRateStars')" onclick="setRating('quickRateStars', 5)"></i>
          </div>

          <div style="margin-top:16px;text-align:left;">
            <label style="font-size:12.5px;font-weight:700;color:var(--primary-deep);margin-bottom:6px;display:block;">Review Comment (Optional)</label>
            <textarea id="quickRateComment" class="form-control" rows="3" placeholder="What did you love about this item? Any tweaks you made?"></textarea>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('quickRateModal')">Cancel</button>
        <button class="btn btn-gold" onclick="submitQuickRate()">
          <i class="fas fa-check"></i> Submit Rating
        </button>
      </div>
  <!-- ==================== SEEKER ACCOUNT DELETION MODAL ==================== -->
  <div class="modal" id="seekerDeleteModal">
    <div class="modal-content" style="max-width: 500px;">
      <div class="modal-header">
        <div>
          <h3 style="color: var(--danger);"><i class="fas fa-exclamation-circle"></i> Confirm Account Deletion</h3>
        </div>
        <button class="modal-close" onclick="closeModal('seekerDeleteModal')">&times;</button>
      </div>
      <form method="POST" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')
        <div class="modal-body" style="padding: 24px;">
          <p style="font-size: 14px; color: var(--charcoal); margin-bottom: 18px; line-height: 1.5;">
            Are you sure you want to permanently delete your Seeker account? Please enter your current password to confirm.
          </p>

          <div class="form-group">
            <label for="seeker_delete_password" style="display:block; font-size:13.5px; font-weight:600; margin-bottom:6px;">Current Password <span class="required">*</span></label>
            <input type="password" id="seeker_delete_password" name="password" class="form-control" placeholder="Enter current password..." required />
            @error('password', 'userDeletion')
              <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 12px; padding: 16px 24px; background: var(--cream);">
          <button type="button" class="btn btn-secondary" onclick="closeModal('seekerDeleteModal')">Cancel</button>
          <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Confirm Deletion
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ==================== JAVASCRIPT LOGIC ==================== -->
  <script>
    /* ========== DEFAULT RECIPES DATA ========== */
    const DEFAULT_RECIPES = [
      {
        id: 1,
        title: "Avocado Sourdough Toast with Poached Organic Egg & Microgreens",
        category: "Breakfast",
        servings: 2,
        prepTime: 10,
        cookTime: 5,
        calories: 380,
        protein: 16,
        carbs: 32,
        fat: 18,
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=600&auto=format&fit=crop&q=80",
        description: "Golden toasted artisanal whole wheat sourdough crowned with mashed Hass avocado, perfectly poached farm eggs, pink Himalayan salt, red pepper flakes, and organic sunflower microgreens.",
        tags: ["High Protein", "Vegetarian", "Heart Healthy"],
        contributor: "Chef Elena Vance",
        ingredients: [
          "2 slices artisanal sourdough bread",
          "1 ripe Haas avocado, pitted and peeled",
          "2 organic cage-free eggs",
          "1 tbsp virgin cold-pressed olive oil",
          "1 cup organic sunflower microgreens",
          "1 pinch chili flakes & sea salt"
        ],
        instructions: [
          "Toast sourdough slices until golden and crisp.",
          "Mash avocado in a bowl with lemon juice, sea salt, and black pepper.",
          "Bring water in a saucepan to a gentle simmer with a drop of vinegar. Swirl and gently drop eggs to poach for 3 minutes.",
          "Spread mashed avocado over toast, crown each with a poached egg, and garnish with fresh microgreens and chili flakes."
        ],
        rating: 4.8,
        reviewsCount: 18
      },
      {
        id: 2,
        title: "Wild Atlantic Salmon with Garlic Asparagus & Tri-Color Quinoa",
        category: "Dinner",
        servings: 2,
        prepTime: 12,
        cookTime: 15,
        calories: 490,
        protein: 44,
        carbs: 34,
        fat: 24,
        imageUrl: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=600&auto=format&fit=crop&q=80",
        description: "Pan-seared wild salmon fillet seasoned with garlic herbs, accompanied by tender asparagus spears and nutrient-dense organic tri-color quinoa.",
        tags: ["Gluten-Free", "High Protein", "Heart Healthy"],
        contributor: "Dr. Marcus Reed",
        ingredients: [
          "2 wild Atlantic salmon fillets (6oz each)",
          "1 bunch tender green asparagus, trimmed",
          "1 cup cooked tri-color organic quinoa",
          "2 tbsp virgin cold-pressed olive oil",
          "1 fresh lemon, juiced and zested",
          "2 cloves minced garlic",
          "Fresh dill and parsley"
        ],
        instructions: [
          "Pat salmon dry and season generously with sea salt, cracked pepper, and minced garlic.",
          "Heat skillet over medium-high heat with olive oil. Place salmon skin-side down for 4-5 minutes, then flip for 3 minutes.",
          "In the same pan, sear trimmed asparagus with lemon juice until vibrant green and tender-crisp.",
          "Plate over warm fluffy quinoa, finish with chopped dill and fresh lemon zest."
        ],
        rating: 4.9,
        reviewsCount: 24
      },
      {
        id: 3,
        title: "Antioxidant Acai Smoothie Bowl with Chia & Hemp Hearts",
        category: "Breakfast",
        servings: 1,
        prepTime: 8,
        cookTime: 0,
        calories: 320,
        protein: 12,
        carbs: 48,
        fat: 9,
        imageUrl: "https://images.unsplash.com/photo-1590301157890-4810ed352733?w=600&auto=format&fit=crop&q=80",
        description: "Thick, velvet acai berry puree blended with organic frozen blueberries, plant milk, crowned with toasted coconut flakes, organic chia seeds, and fresh berries.",
        tags: ["Vegan", "Gluten-Free", "Dairy-Free"],
        contributor: "Chef Elena Vance",
        ingredients: [
          "1 unsweetened frozen acai berry packet",
          "1 frozen ripe banana",
          "1/2 cup organic blueberries",
          "1/2 cup unsweetened almond milk",
          "1 tbsp chia seeds & 1 tbsp hemp hearts",
          "Toasted unsweetened coconut flakes and fresh strawberry slices"
        ],
        instructions: [
          "Blend frozen acai, banana, blueberries, and almond milk on high until ultra thick and smooth.",
          "Pour into a chilled bowl.",
          "Arrange toppings in neat aesthetic rows: sliced strawberries, blueberries, chia seeds, and toasted coconut flakes."
        ],
        rating: 4.7,
        reviewsCount: 14
      },
      {
        id: 4,
        title: "Mediterranean Spiced Chickpea & Rainbow Buddha Bowl",
        category: "Lunch",
        servings: 2,
        prepTime: 15,
        cookTime: 20,
        calories: 450,
        protein: 18,
        carbs: 62,
        fat: 15,
        imageUrl: "https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600&auto=format&fit=crop&q=80",
        description: "Crunchy oven-roasted cumin chickpeas served with shredded purple cabbage, crisp cucumber, heirloom cherry tomatoes, and velvet lemon tahini garlic dressing.",
        tags: ["Vegan", "Gluten-Free", "Low Carb"],
        contributor: "Dr. Marcus Reed",
        ingredients: [
          "1 can organic chickpeas, rinsed and dried",
          "1 tsp ground cumin, smoked paprika, and garlic powder",
          "1 cup shredded red cabbage & baby arugula",
          "1 cup diced Persian cucumbers and cherry tomatoes",
          "3 tbsp whole sesame tahini",
          "Warm water, lemon juice, and minced garlic for dressing"
        ],
        instructions: [
          "Toss dried chickpeas with spices and olive oil. Roast at 400°F (200°C) for 20 minutes until golden crisp.",
          "Whisk tahini with lemon juice, minced garlic, and warm water until velvety smooth.",
          "Assemble bowl with greens, diced vegetables, and warm spiced chickpeas. Drizzle tahini dressing on top."
        ],
        rating: 4.8,
        reviewsCount: 19
      },
      {
        id: 5,
        title: "Grilled Rosemary Herb Chicken Breast with Roasted Sweet Potatoes",
        category: "Dinner",
        servings: 2,
        prepTime: 15,
        cookTime: 25,
        calories: 420,
        protein: 48,
        carbs: 28,
        fat: 12,
        imageUrl: "https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=600&auto=format&fit=crop&q=80",
        description: "Tender, juicy marinated chicken breasts seared with fresh rosemary and lemon, accompanied by caramelized roasted sweet potato cubes and steamed broccoli florets.",
        tags: ["High Protein", "Gluten-Free", "Clean Eating"],
        contributor: "Chef Elena Vance",
        ingredients: [
          "2 free-range chicken breasts (7oz each)",
          "2 medium sweet potatoes, cubed",
          "2 sprigs fresh rosemary, finely minced",
          "2 cups steamed broccoli florets",
          "2 tbsp extra virgin olive oil",
          "Sea salt, garlic powder, black pepper"
        ],
        instructions: [
          "Toss sweet potato cubes with olive oil, salt, and pepper. Roast at 400°F for 25 minutes.",
          "Marinate chicken breasts in olive oil, lemon juice, minced garlic, and chopped rosemary.",
          "Grill chicken over medium-high heat for 6-7 minutes per side until internal temp reaches 165°F.",
          "Slice chicken against the grain and serve alongside sweet potatoes and broccoli."
        ],
        rating: 4.9,
        reviewsCount: 31
      },
      {
        id: 6,
        title: "Keto Creamy Zucchini Noodles with Garlic Pesto & Pine Nuts",
        category: "Lunch",
        servings: 2,
        prepTime: 10,
        cookTime: 5,
        calories: 290,
        protein: 10,
        carbs: 8,
        fat: 26,
        imageUrl: "https://images.unsplash.com/photo-1546549032-9571cd6b27df?w=600&auto=format&fit=crop&q=80",
        description: "Spiralized garden-fresh zucchini noodles lightly sautéed and tossed with homemade fragrant basil pine nut pesto and shaved aged Parmesan cheese.",
        tags: ["Keto", "Low Carb", "Vegetarian", "Gluten-Free"],
        contributor: "Dr. Marcus Reed",
        ingredients: [
          "3 medium green zucchinis, spiralized into noodles",
          "1/3 cup fresh basil pesto",
          "2 tbsp toasted pine nuts",
          "1/4 cup shaved aged Parmesan cheese",
          "1 tbsp extra virgin olive oil",
          "Crushed red pepper flakes & sea salt"
        ],
        instructions: [
          "Heat olive oil in a large skillet over medium-high heat.",
          "Add spiralized zucchini noodles and sauté for just 2-3 minutes to maintain crispness.",
          "Remove from heat immediately, stir in basil pesto until noodles are coated.",
          "Garnish with toasted pine nuts, shaved Parmesan, and red pepper flakes."
        ],
        rating: 4.6,
        reviewsCount: 11
      }
    ];

    /* ========== DEFAULT DIET PLANS DATA ========== */
    const DEFAULT_DIET_PLANS = [
      {
        id: 1,
        title: "14-Day Mediterranean Longevity & Heart Wellness Protocol",
        goal: "Heart Healthy",
        duration: 14,
        caloriesPerDay: 1850,
        description: "A clinically backed nutritional protocol rich in polyphenols, omega-3 fatty acids, vibrant vegetables, extra-virgin olive oil, and clean proteins to reduce systemic inflammation and support cardiovascular vitality.",
        breakfast: "Overnight oats with chia seeds, blueberries, walnut pieces, and a drizzle of raw honey.",
        lunch: "Greek salad with wild greens, Kalamata olives, grilled oregano chicken breast, and whole-wheat pita.",
        snack: "Raw sprouted almonds and sliced crisp Fuji apples.",
        dinner: "Pan-roasted sea bass with sautéed garlic spinach, roasted sweet potato wedges, and herb salsa.",
        tips: "Use cold-pressed extra virgin olive oil generously. Hydrate with 2.5L filtered water and herbal green tea daily.",
        contributor: "Dr. Marcus Reed (Cardiovascular Nutrition)",
        rating: 4.9,
        reviewsCount: 22
      },
      {
        id: 2,
        title: "21-Day Plant-Based Anti-Inflammatory Vitality Protocol",
        goal: "Anti-Inflammatory",
        duration: 21,
        caloriesPerDay: 1750,
        description: "An evidence-based dietary reset emphasizing organic vegetables, legumes, berries, fermented foods, turmeric, and healthy fats designed to revitalize cellular repair and digestion.",
        breakfast: "Warm spiced quinoa porridge with stewed berries, ground flaxseed, and Ceylon cinnamon.",
        lunch: "Roasted butternut squash, chickpea, and baby kale bowl with golden turmeric tahini dressing.",
        snack: "Spiced edamame pods and raw walnut halves.",
        dinner: "Slow-simmered red lentil coconut dahl served over brown jasmine rice with sautéed bok choy.",
        tips: "Incorporate fresh ginger and turmeric root into dressings and teas. Limit refined sugar and processed oils.",
        contributor: "Chef Elena Vance",
        rating: 4.8,
        reviewsCount: 16
      },
      {
        id: 3,
        title: "30-Day Lean Muscle Hypertrophy & Clean Protein Protocol",
        goal: "Muscle Hypertrophy",
        duration: 30,
        caloriesPerDay: 2400,
        description: "A nutrient-dense bodybuilding and active athletic nutrition plan structured with 160g+ daily complete protein, complex carbohydrates for glycogen recovery, and essential micronutrients.",
        breakfast: "4 whole organic scrambled eggs with baby spinach, whole-grain sourdough toast, and half an avocado.",
        lunch: "Grilled lemon herb chicken breast (8oz) with sweet potato mash, steamed asparagus, and extra virgin olive oil.",
        snack: "High-protein Greek yogurt bowl with mixed berries, hemp hearts, and natural peanut butter.",
        dinner: "Grass-fed lean beef sirloin steak with roasted garlic red potatoes and chimichurri green beans.",
        tips: "Consume meals within a 10-hour window. Maintain high water intake (3.5L/day) with added electrolytes on workout days.",
        contributor: "Coach David Sterling",
        rating: 4.9,
        reviewsCount: 29
      },
      {
        id: 4,
        title: "7-Day Ketogenic Metabolic Reset & Fat Adaptation",
        goal: "Keto",
        duration: 7,
        caloriesPerDay: 1650,
        description: "A targeted low-carbohydrate, high-healthy-fat protocol (<25g net carbs) engineered to accelerate fat oxidation, steady blood glucose, and enhance mental focus.",
        breakfast: "Pasture-raised eggs cooked in grass-fed butter, crispy nitrate-free bacon, and sliced avocado.",
        lunch: "Smoked salmon, cucumber, and baby arugula salad with avocado oil mayo and toasted macadamia nuts.",
        snack: "Celery sticks with almond butter and green olives.",
        dinner: "Herb-crusted lamb chops with creamy cauliflower mash and garlic-buttered broccoli.",
        tips: "Maintain electrolyte balance with sodium, potassium, and magnesium supplements. Avoid all grains and added sugars.",
        contributor: "Dr. Marcus Reed",
        rating: 4.7,
        reviewsCount: 15
      }
    ];

    /* ========== STATE MANAGEMENT & LOCAL STORAGE ========== */
    let recipesData = [];
    let dietPlansData = [];
    let userRatings = [];
    let userFavorites = []; // array of { id, type: 'recipe'|'diet' }
    let activeRecipeCategory = 'All';
    let currentModalServings = 2;
    let baseModalRecipe = null;
    let selectedRatingStar = 0;
    let currentRatingTarget = { id: null, type: null };

    // Initialize data from LocalStorage or Defaults
    function initData() {
      const storedRecipes = localStorage.getItem('bitewise_seeker_recipes');
      const storedDiets = localStorage.getItem('bitewise_seeker_diets');
      const storedRatings = localStorage.getItem('bitewise_seeker_ratings');
      const storedFavs = localStorage.getItem('bitewise_seeker_favs');

      recipesData = storedRecipes ? JSON.parse(storedRecipes) : DEFAULT_RECIPES;
      dietPlansData = storedDiets ? JSON.parse(storedDiets) : DEFAULT_DIET_PLANS;
      userFavorites = storedFavs ? JSON.parse(storedFavs) : [];

      if (storedRatings) {
        userRatings = JSON.parse(storedRatings);
      } else {
        // Initial sample rating for demo
        userRatings = [
          {
            id: 1,
            targetId: 2,
            type: 'recipe',
            title: "Wild Atlantic Salmon with Garlic Asparagus & Tri-Color Quinoa",
            imageUrl: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=200&auto=format&fit=crop&q=80",
            stars: 5,
            comment: "Incredible recipe! The garlic asparagus paired with the crisp salmon skin was restaurant-quality. High protein and delicious.",
            date: "2026-08-11"
          }
        ];
        saveRatings();
      }

      saveRecipes();
      saveDiets();
      updateAllUI();
    }

    function saveRecipes() {
      localStorage.setItem('bitewise_seeker_recipes', JSON.stringify(recipesData));
    }
    function saveDiets() {
      localStorage.setItem('bitewise_seeker_diets', JSON.stringify(dietPlansData));
    }
    function saveRatings() {
      localStorage.setItem('bitewise_seeker_ratings', JSON.stringify(userRatings));
    }
    function saveFavorites() {
      localStorage.setItem('bitewise_seeker_favs', JSON.stringify(userFavorites));
    }

    /* ========== NAVIGATION ========== */
    function navigateTo(pageId) {
      document.querySelectorAll('.nav-item').forEach(el => {
        el.classList.remove('active');
        if (el.getAttribute('data-page') === pageId) el.classList.add('active');
      });

      document.querySelectorAll('.page').forEach(el => el.classList.remove('active'));
      const targetPage = document.getElementById(`page-${pageId}`);
      if (targetPage) {
        targetPage.classList.add('active');
      }

      const titles = {
        'dashboard': { title: 'Discover & Nourish', sub: 'Explore chef-crafted recipes and science-backed diet plans' },
        'recipes': { title: 'Explore Recipes', sub: 'Browse wholesome recipes with complete macro breakdowns' },
        'diet-plans': { title: 'Diet Protocols', sub: 'Scientifically calibrated nutritional regimens for optimal vitality' },
        'my-ratings': { title: 'My Reviews & Ratings', sub: 'Manage your submitted ratings, culinary notes, and feedback' },
        'favorites': { title: 'Saved Favorites', sub: 'Your bookmarked culinary recipes and diet protocols' },
        'profile': { title: 'Nutrition Profile', sub: 'Customize your daily calorie targets and dietary preferences' }
      };

      if (titles[pageId]) {
        document.getElementById('pageTitle').textContent = titles[pageId].title;
        document.getElementById('pageDescription').textContent = titles[pageId].sub;
      }

      // Close mobile sidebar if open
      document.getElementById('sidebar').classList.remove('open');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      // Refresh specific views if needed
      if (pageId === 'favorites') renderFavorites();
      if (pageId === 'my-ratings') renderMyRatings();
    }

    document.querySelectorAll('.nav-item').forEach(item => {
      item.addEventListener('click', (e) => {
        const page = item.getAttribute('data-page');
        if (page) {
          e.preventDefault();
          navigateTo(page);
        }
      });
    });

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }

    function toggleDropdown() {
      document.getElementById('dropdownMenu').classList.toggle('show');
    }

    window.onclick = function(e) {
      if (!e.target.closest('.dropdown') && !e.target.closest('.seeker-avatar-small')) {
        const dropdown = document.getElementById('dropdownMenu');
        if (dropdown && dropdown.classList.contains('show')) dropdown.classList.remove('show');
      }
    };

    /* ========== RENDER & UI UPDATES ========== */
    function updateAllUI() {
      renderDashboard();
      renderRecipes(recipesData);
      renderDietPlans(dietPlansData);
      renderMyRatings();
      renderFavorites();
      updateStats();
    }

    function updateStats() {
      document.getElementById('statRecipesCount').textContent = recipesData.length;
      document.getElementById('statDietPlansCount').textContent = dietPlansData.length;
      document.getElementById('statRatingsCount').textContent = userRatings.length;
      document.getElementById('statFavoritesCount').textContent = userFavorites.length;
      
      document.getElementById('myRatingBadge').textContent = userRatings.length;
      document.getElementById('favoritesBadge').textContent = userFavorites.length;
      document.getElementById('topbarFavCount').textContent = userFavorites.length;
      document.getElementById('profileDisplayReviews').textContent = userRatings.length;
    }

    /* ========== DASHBOARD RENDER ========== */
    function renderDashboard() {
      const dietPreview = document.getElementById('dashboardDietPreview');
      dietPreview.innerHTML = '';

      dietPlansData.slice(0, 3).forEach(plan => {
        const isFav = isFavorited(plan.id, 'diet');
        dietPreview.innerHTML += `
          <div class="diet-card">
            <div class="card-img-wrapper" style="height:150px;background:linear-gradient(135deg, #1e4a3b, #132620);display:flex;align-items:center;justify-content:center;color:#fff;">
              <span class="card-badge-top"><i class="fas fa-calendar-alt"></i> ${plan.duration} Days</span>
              <button class="card-favorite-btn ${isFav ? 'favorited' : ''}" onclick="toggleFavorite(${plan.id}, 'diet', event)">
                <i class="fas fa-heart"></i>
              </button>
              <div style="text-align:center;padding:20px;">
                <i class="fas fa-heartbeat" style="font-size:32px;color:var(--accent-gold);margin-bottom:6px;"></i>
                <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.85);">${plan.goal}</div>
              </div>
            </div>
            <div class="card-body">
              <h3>${plan.title}</h3>
              <div class="meta">
                <span><i class="fas fa-fire"></i> ${plan.caloriesPerDay} kcal/day</span>
                <span><i class="fas fa-user-md"></i> ${plan.contributor.split(' ')[0]}</span>
              </div>
              <div class="desc-snippet">${plan.description}</div>
              <div class="rating-row">
                <div class="stars-display">
                  <i class="fas fa-star"></i>
                  <span class="rating-score">${plan.rating.toFixed(1)}</span>
                  <span class="rating-count">(${plan.reviewsCount} reviews)</span>
                </div>
              </div>
              <div class="card-actions">
                <button class="btn btn-primary btn-sm" onclick="openDietDetail(${plan.id})">
                  <i class="fas fa-eye"></i> View Protocol
                </button>
              </div>
            </div>
          </div>
        `;
      });
    }

    /* ========== RECIPES RENDER & FILTERS ========== */
    function renderRecipes(items) {
      const grid = document.getElementById('recipesGrid');
      grid.innerHTML = '';
      document.getElementById('recipeCount').textContent = `Showing ${items.length} recipes`;

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-utensils"></i>
            <h4>No recipes matched your criteria</h4>
            <p>Try adjusting your search keywords, broadening your calorie range, or resetting filters.</p>
            <button class="btn btn-secondary btn-sm" onclick="clearRecipeFilters()">Reset All Filters</button>
          </div>
        `;
        return;
      }

      items.forEach(recipe => {
        const isFav = isFavorited(recipe.id, 'recipe');
        const macroTags = (recipe.tags || []).slice(0, 2).map(t => `<span class="macro-chip">${t}</span>`).join('');

        grid.innerHTML += `
          <div class="recipe-card">
            <div class="card-img-wrapper">
              <img src="${recipe.imageUrl}" alt="${recipe.title}" loading="lazy" />
              <span class="card-badge-top">${recipe.category}</span>
              <button class="card-favorite-btn ${isFav ? 'favorited' : ''}" onclick="toggleFavorite(${recipe.id}, 'recipe', event)">
                <i class="fas fa-heart"></i>
              </button>
            </div>

            <div class="card-body">
              <h3>${recipe.title}</h3>
              <div class="meta">
                <span><i class="fas fa-clock"></i> ${recipe.prepTime + recipe.cookTime} mins</span>
                <span><i class="fas fa-user-circle"></i> ${recipe.contributor || 'Culinary Chef'}</span>
              </div>

              <div class="macro-chips">
                <span class="macro-chip cal"><i class="fas fa-fire"></i> ${recipe.calories} kcal</span>
                <span class="macro-chip">P: ${recipe.protein}g</span>
                <span class="macro-chip">C: ${recipe.carbs}g</span>
                <span class="macro-chip">F: ${recipe.fat}g</span>
                ${macroTags}
              </div>

              <div class="desc-snippet">${recipe.description}</div>

              <div class="rating-row">
                <div class="stars-display">
                  <i class="fas fa-star"></i>
                  <span class="rating-score">${recipe.rating.toFixed(1)}</span>
                  <span class="rating-count">(${recipe.reviewsCount} reviews)</span>
                </div>
              </div>

              <div class="card-actions">
                <button class="btn btn-primary btn-sm" onclick="openRecipeDetail(${recipe.id})">
                  <i class="fas fa-book-open"></i> Recipe
                </button>
                <button class="btn btn-secondary btn-sm" onclick="openQuickRate(${recipe.id}, 'recipe')">
                  <i class="fas fa-star"></i> Rate
                </button>
              </div>
            </div>
          </div>
        `;
      });
    }

    function setRecipeCategoryFilter(cat, btn) {
      activeRecipeCategory = cat;
      document.querySelectorAll('#recipeCategoryPills .category-pill').forEach(el => el.classList.remove('active'));
      if (btn) btn.classList.add('active');
      filterRecipes();
    }

    function filterRecipes() {
      const keyword = (document.getElementById('recipeKeyword').value || '').toLowerCase().trim();
      const ingredient = (document.getElementById('recipeIngredient').value || '').toLowerCase().trim();
      const minCal = parseFloat(document.getElementById('recipeCalMin').value) || 0;
      const maxCal = parseFloat(document.getElementById('recipeCalMax').value) || Infinity;
      const sortBy = document.getElementById('recipeSort').value;

      let filtered = recipesData.filter(r => {
        const matchesCategory = (activeRecipeCategory === 'All') || (r.category === activeRecipeCategory);
        const matchesKeyword = !keyword || r.title.toLowerCase().includes(keyword) || r.description.toLowerCase().includes(keyword) || (r.tags && r.tags.some(t => t.toLowerCase().includes(keyword)));
        const matchesIngredient = !ingredient || (r.ingredients && r.ingredients.some(i => i.toLowerCase().includes(ingredient)));
        const matchesCal = r.calories >= minCal && r.calories <= maxCal;

        return matchesCategory && matchesKeyword && matchesIngredient && matchesCal;
      });

      // Sorting
      if (sortBy === 'rating-desc') filtered.sort((a, b) => b.rating - a.rating);
      if (sortBy === 'cal-asc') filtered.sort((a, b) => a.calories - b.calories);
      if (sortBy === 'cal-desc') filtered.sort((a, b) => b.calories - a.calories);
      if (sortBy === 'time-asc') filtered.sort((a, b) => (a.prepTime + a.cookTime) - (b.prepTime + b.cookTime));
      if (sortBy === 'newest') filtered.sort((a, b) => b.id - a.id);

      renderRecipes(filtered);
    }

    function clearRecipeFilters() {
      document.getElementById('recipeKeyword').value = '';
      document.getElementById('recipeIngredient').value = '';
      document.getElementById('recipeCalMin').value = '';
      document.getElementById('recipeCalMax').value = '';
      document.getElementById('recipeSort').value = 'rating-desc';
      activeRecipeCategory = 'All';
      document.querySelectorAll('#recipeCategoryPills .category-pill').forEach((el, idx) => {
        el.classList.toggle('active', idx === 0);
      });
      renderRecipes(recipesData);
      showToast('Recipe filters reset', 'info');
    }

    /* ========== DIET PLANS RENDER & FILTERS ========== */
    function renderDietPlans(items) {
      const grid = document.getElementById('dietPlansGrid');
      grid.innerHTML = '';
      document.getElementById('dietCount').textContent = `Showing ${items.length} diet plans`;

      if (items.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h4>No diet protocols match your criteria</h4>
            <p>Try adjusting your search keyword or selected health condition.</p>
            <button class="btn btn-secondary btn-sm" onclick="clearDietFilters()">Reset All Filters</button>
          </div>
        `;
        return;
      }

      items.forEach(plan => {
        const isFav = isFavorited(plan.id, 'diet');

        grid.innerHTML += `
          <div class="diet-card">
            <div class="card-img-wrapper" style="height:170px;background:linear-gradient(135deg, #1e4a3b, #15372b);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;">
              <span class="card-badge-top"><i class="fas fa-heartbeat"></i> ${plan.goal}</span>
              <button class="card-favorite-btn ${isFav ? 'favorited' : ''}" onclick="toggleFavorite(${plan.id}, 'diet', event)">
                <i class="fas fa-heart"></i>
              </button>
              <div style="text-align:center;padding:16px;">
                <div style="font-size:24px;font-weight:800;color:var(--accent-gold);margin-bottom:2px;">${plan.duration} Days</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.85);font-weight:600;"><i class="fas fa-fire"></i> ${plan.caloriesPerDay} kcal / day target</div>
              </div>
            </div>

            <div class="card-body">
              <h3>${plan.title}</h3>
              <div class="meta">
                <span><i class="fas fa-user-md"></i> ${plan.contributor}</span>
              </div>
              <div class="desc-snippet">${plan.description}</div>

              <div class="rating-row">
                <div class="stars-display">
                  <i class="fas fa-star"></i>
                  <span class="rating-score">${plan.rating.toFixed(1)}</span>
                  <span class="rating-count">(${plan.reviewsCount} reviews)</span>
                </div>
              </div>

              <div class="card-actions">
                <button class="btn btn-primary btn-sm" onclick="openDietDetail(${plan.id})">
                  <i class="fas fa-eye"></i> View Protocol
                </button>
                <button class="btn btn-secondary btn-sm" onclick="openQuickRate(${plan.id}, 'diet')">
                  <i class="fas fa-star"></i> Rate
                </button>
              </div>
            </div>
          </div>
        `;
      });
    }

    function filterDietPlans() {
      const keyword = (document.getElementById('dietKeyword').value || '').toLowerCase().trim();
      const condition = document.getElementById('dietCondition').value;
      const minCal = parseFloat(document.getElementById('dietCalMin').value) || 0;
      const maxCal = parseFloat(document.getElementById('dietCalMax').value) || Infinity;
      const duration = document.getElementById('dietDuration').value;

      const filtered = dietPlansData.filter(p => {
        const matchesKeyword = !keyword || p.title.toLowerCase().includes(keyword) || p.description.toLowerCase().includes(keyword);
        const matchesCondition = (condition === 'All') || (p.goal.toLowerCase().includes(condition.toLowerCase()));
        const matchesCal = p.caloriesPerDay >= minCal && p.caloriesPerDay <= maxCal;
        const matchesDuration = (duration === 'All') || (p.duration == duration);

        return matchesKeyword && matchesCondition && matchesCal && matchesDuration;
      });

      renderDietPlans(filtered);
    }

    function clearDietFilters() {
      document.getElementById('dietKeyword').value = '';
      document.getElementById('dietCondition').value = 'All';
      document.getElementById('dietCalMin').value = '';
      document.getElementById('dietCalMax').value = '';
      document.getElementById('dietDuration').value = 'All';
      renderDietPlans(dietPlansData);
      showToast('Diet plan filters reset', 'info');
    }

    /* ========== MY RATINGS VIEW ========== */
    function renderMyRatings(filterType = 'all') {
      const list = document.getElementById('myRatingsList');
      list.innerHTML = '';

      const items = filterType === 'all' ? userRatings : userRatings.filter(r => r.type === filterType);

      if (items.length === 0) {
        list.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-star-half-alt"></i>
            <h4>No ratings submitted yet</h4>
            <p>Explore recipes or diet protocols and share your 5-star culinary thoughts and review comments!</p>
            <button class="btn btn-primary btn-sm" onclick="navigateTo('recipes')">Explore Recipes Now</button>
          </div>
        `;
        return;
      }

      items.forEach(item => {
        const starIcons = Array.from({length: 5}, (_, i) => 
          `<i class="fas fa-star" style="color:${i < item.stars ? 'var(--accent-gold)' : 'var(--gray-light)'};"></i>`
        ).join('');

        list.innerHTML += `
          <div class="rating-card-item">
            <div class="rating-item-left">
              <img class="rating-item-img" src="${item.imageUrl || 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=200&auto=format&fit=crop&q=80'}" alt="Item" />
              <div class="rating-item-details">
                <span class="badge-type">${item.type === 'recipe' ? 'Recipe Review' : 'Diet Protocol'}</span>
                <h4>${item.title}</h4>
                <div style="display:flex;align-items:center;gap:6px;margin:2px 0;">
                  ${starIcons}
                  <span style="font-weight:700;font-size:13px;color:var(--primary-deep);margin-left:4px;">${item.stars} / 5</span>
                </div>
                ${item.comment ? `<p class="comment">"${item.comment}"</p>` : ''}
                <span class="date"><i class="fas fa-calendar-alt"></i> Submitted on ${item.date || 'Recently'}</span>
              </div>
            </div>

            <div class="rating-item-actions">
              <button class="btn btn-secondary btn-sm" onclick="openItemFromRating(${item.targetId}, '${item.type}')">
                <i class="fas fa-eye"></i> View Item
              </button>
              <button class="btn btn-secondary btn-sm" onclick="openQuickRate(${item.targetId}, '${item.type}')">
                <i class="fas fa-edit"></i> Edit
              </button>
              <button class="btn btn-secondary btn-sm" style="color:var(--danger);" onclick="deleteRating(${item.id})">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </div>
        `;
      });
    }

    function filterMyRatings(type, btn) {
      document.querySelectorAll('#page-my-ratings .category-pill').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderMyRatings(type);
    }

    function openItemFromRating(id, type) {
      if (type === 'recipe') openRecipeDetail(id);
      else openDietDetail(id);
    }

    function deleteRating(id) {
      userRatings = userRatings.filter(r => r.id !== id);
      saveRatings();
      updateAllUI();
      showToast('Rating removed successfully', 'info');
    }

    /* ========== FAVORITES MANAGEMENT ========== */
    function isFavorited(id, type) {
      return userFavorites.some(f => f.id === id && f.type === type);
    }

    function toggleFavorite(id, type, event) {
      if (event) event.stopPropagation();
      const index = userFavorites.findIndex(f => f.id === id && f.type === type);
      
      if (index > -1) {
        userFavorites.splice(index, 1);
        showToast('Removed from saved favorites', 'info');
      } else {
        userFavorites.push({ id, type });
        showToast('Added to saved favorites!', 'success');
      }

      saveFavorites();
      updateAllUI();
    }

    function renderFavorites(filterType = 'all') {
      const grid = document.getElementById('favoritesGrid');
      grid.innerHTML = '';

      if (userFavorites.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-bookmark"></i>
            <h4>No saved favorites yet</h4>
            <p>Click the bookmark/heart icon on any recipe or diet plan to quickly save it here for later.</p>
            <button class="btn btn-primary btn-sm" onclick="navigateTo('recipes')">Discover Recipes</button>
          </div>
        `;
        return;
      }

      const favRecipes = userFavorites.filter(f => f.type === 'recipe' && (filterType === 'all' || filterType === 'recipe'))
        .map(f => recipesData.find(r => r.id === f.id)).filter(Boolean);

      const favDiets = userFavorites.filter(f => f.type === 'diet' && (filterType === 'all' || filterType === 'diet'))
        .map(f => dietPlansData.find(d => d.id === f.id)).filter(Boolean);

      if (favRecipes.length === 0 && favDiets.length === 0) {
        grid.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-filter"></i>
            <h4>No items match this category</h4>
            <p>Try viewing All Saved Items.</p>
          </div>
        `;
        return;
      }

      favRecipes.forEach(r => {
        grid.innerHTML += `
          <div class="recipe-card">
            <div class="card-img-wrapper">
              <img src="${r.imageUrl}" alt="${r.title}" />
              <span class="card-badge-top">${r.category}</span>
              <button class="card-favorite-btn favorited" onclick="toggleFavorite(${r.id}, 'recipe', event)">
                <i class="fas fa-heart"></i>
              </button>
            </div>
            <div class="card-body">
              <h3>${r.title}</h3>
              <div class="meta">
                <span><i class="fas fa-clock"></i> ${r.prepTime + r.cookTime} mins</span>
                <span><i class="fas fa-fire"></i> ${r.calories} kcal</span>
              </div>
              <div class="desc-snippet">${r.description}</div>
              <div class="card-actions">
                <button class="btn btn-primary btn-sm" onclick="openRecipeDetail(${r.id})">
                  <i class="fas fa-book-open"></i> View Recipe
                </button>
              </div>
            </div>
          </div>
        `;
      });

      favDiets.forEach(d => {
        grid.innerHTML += `
          <div class="diet-card">
            <div class="card-img-wrapper" style="height:170px;background:linear-gradient(135deg, #1e4a3b, #15372b);display:flex;align-items:center;justify-content:center;color:#fff;">
              <span class="card-badge-top"><i class="fas fa-heartbeat"></i> ${d.goal}</span>
              <button class="card-favorite-btn favorited" onclick="toggleFavorite(${d.id}, 'diet', event)">
                <i class="fas fa-heart"></i>
              </button>
              <div style="text-align:center;padding:16px;">
                <div style="font-size:24px;font-weight:800;color:var(--accent-gold);">${d.duration} Days</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.85);">${d.caloriesPerDay} kcal/day</div>
              </div>
            </div>
            <div class="card-body">
              <h3>${d.title}</h3>
              <div class="meta"><span><i class="fas fa-user-md"></i> ${d.contributor}</span></div>
              <div class="desc-snippet">${d.description}</div>
              <div class="card-actions">
                <button class="btn btn-primary btn-sm" onclick="openDietDetail(${d.id})">
                  <i class="fas fa-eye"></i> View Protocol
                </button>
              </div>
            </div>
          </div>
        `;
      });
    }

    function filterFavorites(type, btn) {
      document.querySelectorAll('#page-favorites .category-pill').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderFavorites(type);
    }

    /* ========== RECIPE DETAIL MODAL ========== */
    function openRecipeDetail(id) {
      const recipe = recipesData.find(r => r.id === id);
      if (!recipe) return;

      baseModalRecipe = recipe;
      currentModalServings = recipe.servings || 2;
      currentRatingTarget = { id: recipe.id, type: 'recipe' };

      document.getElementById('modalRecipeTitle').textContent = recipe.title;
      document.getElementById('modalRecipeCategory').textContent = recipe.category;
      document.getElementById('modalRecipeContributor').textContent = `Created by ${recipe.contributor || 'Culinary Chef'}`;
      document.getElementById('modalRecipeImg').src = recipe.imageUrl;
      document.getElementById('modalRecipeDesc').textContent = recipe.description;

      updateModalMacroServings();
      renderModalIngredients(recipe.ingredients || []);
      renderModalInstructions(recipe.instructions || []);

      // Check existing rating
      const existingRating = userRatings.find(r => r.targetId === id && r.type === 'recipe');
      if (existingRating) {
        setRating('modalRecipeStars', existingRating.stars);
        document.getElementById('modalRecipeComment').value = existingRating.comment || '';
      } else {
        setRating('modalRecipeStars', 0);
        document.getElementById('modalRecipeComment').value = '';
      }

      // Community reviews demo
      const reviewsBox = document.getElementById('modalCommunityReviews');
      reviewsBox.innerHTML = `
        <div style="background:var(--cream);padding:12px 16px;border-radius:var(--radius-sm);border:1px solid var(--gray-light);font-size:13px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
            <strong style="color:var(--primary-deep);">Sarah Mitchell (Nutrition Coach)</strong>
            <span style="color:var(--accent-gold);"><i class="fas fa-star"></i> 5.0</span>
          </div>
          <p style="color:var(--charcoal);">"Outstanding balance of macronutrients! Easy to batch prep for weekly meal plans."</p>
        </div>
      `;
      document.getElementById('modalReviewCount').textContent = recipe.reviewsCount || 1;

      // Fav button state
      const isFav = isFavorited(recipe.id, 'recipe');
      const favBtn = document.getElementById('modalFavRecipeBtn');
      favBtn.innerHTML = isFav ? '<i class="fas fa-heart" style="color:var(--danger);"></i> Favorited' : '<i class="fas fa-bookmark"></i> Bookmark Recipe';

      openModal('recipeDetailModal');
    }

    function adjustServings(delta) {
      if (!baseModalRecipe) return;
      currentModalServings = Math.max(1, Math.min(12, currentModalServings + delta));
      document.getElementById('modalServingDisplay').textContent = currentModalServings;
      updateModalMacroServings();
    }

    function updateModalMacroServings() {
      if (!baseModalRecipe) return;
      const baseServings = baseModalRecipe.servings || 1;
      const factor = currentModalServings / baseServings;

      document.getElementById('modalServingDisplay').textContent = currentModalServings;
      document.getElementById('modalRecipeCal').textContent = Math.round(baseModalRecipe.calories * factor) + ' kcal';
      document.getElementById('modalRecipeProtein').textContent = Math.round(baseModalRecipe.protein * factor) + 'g';
      document.getElementById('modalRecipeCarbs').textContent = Math.round(baseModalRecipe.carbs * factor) + 'g';
      document.getElementById('modalRecipeFat').textContent = Math.round(baseModalRecipe.fat * factor) + 'g';
    }

    function renderModalIngredients(ingredients) {
      const list = document.getElementById('modalIngredientsList');
      list.innerHTML = '';

      ingredients.forEach((ing, i) => {
        list.innerHTML += `
          <li class="ingredient-check-item" onclick="toggleIngredientCheck(this)">
            <input type="checkbox" id="ingCheck_${i}" onclick="event.stopPropagation(); this.parentElement.classList.toggle('checked', this.checked);" />
            <label for="ingCheck_${i}" style="margin:0;cursor:pointer;flex:1;">${ing}</label>
          </li>
        `;
      });
    }

    function toggleIngredientCheck(item) {
      const checkbox = item.querySelector('input[type="checkbox"]');
      if (checkbox) {
        checkbox.checked = !checkbox.checked;
        item.classList.toggle('checked', checkbox.checked);
      }
    }

    function renderModalInstructions(instructions) {
      const list = document.getElementById('modalInstructionsList');
      list.innerHTML = '';

      instructions.forEach((step, i) => {
        list.innerHTML += `
          <li class="step-item">
            <span class="step-num">${i + 1}</span>
            <div style="flex:1;">${step}</div>
          </li>
        `;
      });
    }

    function toggleFavoriteFromModal(type) {
      if (!currentRatingTarget.id) return;
      toggleFavorite(currentRatingTarget.id, type);
      const isFav = isFavorited(currentRatingTarget.id, type);
      const btn = type === 'recipe' ? document.getElementById('modalFavRecipeBtn') : document.getElementById('modalFavDietBtn');
      btn.innerHTML = isFav ? '<i class="fas fa-heart" style="color:var(--danger);"></i> Favorited' : '<i class="fas fa-bookmark"></i> Bookmark';
    }

    /* ========== DIET PLAN DETAIL MODAL ========== */
    function openDietDetail(id) {
      const plan = dietPlansData.find(p => p.id === id);
      if (!plan) return;

      currentRatingTarget = { id: plan.id, type: 'diet' };

      document.getElementById('modalDietTitle').textContent = plan.title;
      document.getElementById('modalDietGoal').textContent = plan.goal;
      document.getElementById('modalDietDuration').textContent = `Supervised by ${plan.contributor}`;
      document.getElementById('modalDietDurationTag').textContent = `${plan.duration} Days`;
      document.getElementById('modalDietCal').textContent = `${plan.caloriesPerDay} kcal / day`;
      document.getElementById('modalDietDesc').textContent = plan.description;

      document.getElementById('modalDietBreakfast').textContent = plan.breakfast || 'Nutrient-rich balanced morning meal.';
      document.getElementById('modalDietLunch').textContent = plan.lunch || 'Whole food midday fuel.';
      document.getElementById('modalDietSnack').textContent = plan.snack || 'Metabolic snack & healthy fats.';
      document.getElementById('modalDietDinner').textContent = plan.dinner || 'Cellular recovery evening nutrition.';
      document.getElementById('modalDietTips').textContent = plan.tips || 'Stay hydrated with at least 2.5 liters of filtered water daily.';

      // Check existing rating
      const existingRating = userRatings.find(r => r.targetId === id && r.type === 'diet');
      if (existingRating) {
        setRating('modalDietStars', existingRating.stars);
        document.getElementById('modalDietComment').value = existingRating.comment || '';
      } else {
        setRating('modalDietStars', 0);
        document.getElementById('modalDietComment').value = '';
      }

      // Fav button state
      const isFav = isFavorited(plan.id, 'diet');
      const favBtn = document.getElementById('modalFavDietBtn');
      favBtn.innerHTML = isFav ? '<i class="fas fa-heart" style="color:var(--danger);"></i> Favorited' : '<i class="fas fa-bookmark"></i> Bookmark Plan';

      openModal('dietDetailModal');
    }

    /* ========== QUICK RATE MODAL ========== */
    function openQuickRate(id, type) {
      currentRatingTarget = { id, type };
      const item = type === 'recipe' ? recipesData.find(r => r.id === id) : dietPlansData.find(d => d.id === id);
      if (!item) return;

      document.getElementById('quickRateTitle').textContent = `Rate ${type === 'recipe' ? 'Recipe' : 'Diet Protocol'}`;
      document.getElementById('quickRateSubtitle').textContent = item.title;
      document.getElementById('quickRateId').value = id;
      document.getElementById('quickRateType').value = type;

      const existing = userRatings.find(r => r.targetId === id && r.type === type);
      if (existing) {
        setRating('quickRateStars', existing.stars);
        document.getElementById('quickRateComment').value = existing.comment || '';
      } else {
        setRating('quickRateStars', 0);
        document.getElementById('quickRateComment').value = '';
      }

      openModal('quickRateModal');
    }

    function submitQuickRate() {
      const id = parseInt(document.getElementById('quickRateId').value);
      const type = document.getElementById('quickRateType').value;
      const comment = document.getElementById('quickRateComment').value.trim();

      if (selectedRatingStar === 0) {
        showToast('Please select a star rating between 1 and 5', 'warning');
        return;
      }

      saveOrUpdateRating(id, type, selectedRatingStar, comment);
      closeModal('quickRateModal');
      showToast('Rating and feedback saved successfully!', 'success');
    }

    function submitModalRating(type) {
      if (!currentRatingTarget.id) return;
      const starContainerId = type === 'recipe' ? 'modalRecipeStars' : 'modalDietStars';
      const commentInputId = type === 'recipe' ? 'modalRecipeComment' : 'modalDietComment';
      const comment = document.getElementById(commentInputId).value.trim();

      if (selectedRatingStar === 0) {
        showToast('Please select a star rating between 1 and 5', 'warning');
        return;
      }

      saveOrUpdateRating(currentRatingTarget.id, type, selectedRatingStar, comment);
      showToast('Rating submitted successfully!', 'success');
    }

    function saveOrUpdateRating(targetId, type, stars, comment) {
      const item = type === 'recipe' ? recipesData.find(r => r.id === targetId) : dietPlansData.find(d => d.id === targetId);
      if (!item) return;

      const existingIndex = userRatings.findIndex(r => r.targetId === targetId && r.type === type);
      const ratingObj = {
        id: existingIndex > -1 ? userRatings[existingIndex].id : Date.now(),
        targetId: targetId,
        type: type,
        title: item.title,
        imageUrl: item.imageUrl || 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=200&auto=format&fit=crop&q=80',
        stars: stars,
        comment: comment,
        date: new Date().toISOString().split('T')[0]
      };

      if (existingIndex > -1) {
        userRatings[existingIndex] = ratingObj;
      } else {
        userRatings.unshift(ratingObj);
        item.reviewsCount = (item.reviewsCount || 0) + 1;
      }

      saveRatings();
      saveRecipes();
      saveDiets();
      updateAllUI();
    }

    /* ========== INTERACTIVE STAR RATING HELPERS ========== */
    function hoverStars(containerId, count) {
      const container = document.getElementById(containerId);
      if (!container) return;
      const stars = container.querySelectorAll('i');
      stars.forEach((star, idx) => {
        star.classList.toggle('hovered', idx < count);
      });
    }

    function resetStars(containerId) {
      const container = document.getElementById(containerId);
      if (!container) return;
      const stars = container.querySelectorAll('i');
      stars.forEach(star => star.classList.remove('hovered'));
    }

    function setRating(containerId, count) {
      selectedRatingStar = count;
      const container = document.getElementById(containerId);
      if (!container) return;
      const stars = container.querySelectorAll('i');
      stars.forEach((star, idx) => {
        star.classList.toggle('active', idx < count);
      });
    }

    /* ========== GLOBAL SEARCH ========== */
    function handleGlobalSearch(query) {
      const q = query.toLowerCase().trim();
      if (!q) return;

      // If user is currently on dashboard, jump to recipes or search
      const activePage = document.querySelector('.page.active').id;
      if (activePage === 'page-recipes') {
        document.getElementById('recipeKeyword').value = q;
        filterRecipes();
      } else if (activePage === 'page-diet-plans') {
        document.getElementById('dietKeyword').value = q;
        filterDietPlans();
      } else {
        navigateTo('recipes');
        document.getElementById('recipeKeyword').value = q;
        filterRecipes();
      }
    }

    /* ========== PROFILE SAVE ========== */
    function handleSaveProfile(e) {
      e.preventDefault();
      const name = document.getElementById('profName').value.trim();
      const email = document.getElementById('profEmail').value.trim();
      const goal = document.getElementById('profGoal').value;
      const cal = document.getElementById('profCalTarget').value;

      document.getElementById('welcomeName').textContent = name.split(' ')[0];
      document.getElementById('headerSeekerName').textContent = name;
      document.getElementById('sidebarSeekerName').textContent = name;
      document.getElementById('sidebarSeekerEmail').textContent = email;
      document.getElementById('profileDisplayName').textContent = name;
      document.getElementById('profileDisplayEmail').textContent = email;
      document.getElementById('profileDisplayGoal').textContent = goal;
      document.getElementById('profileDisplayCal').textContent = parseInt(cal).toLocaleString() + ' kcal';

      showToast('Nutrition profile preferences saved!', 'success');
    }

    /* ========== MODAL HELPERS ========== */
    function openModal(id) {
      document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    /* ========== TOAST HELPERS ========== */
    function showToast(msg, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast ${type}`;

      const iconMap = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
      };

      toast.innerHTML = `
        <i class="fas ${iconMap[type] || 'fa-info-circle'}"></i>
        <span>${msg}</span>
      `;

      container.appendChild(toast);

      setTimeout(() => {
        toast.style.transition = 'all 0.4s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 400);
      }, 3500);
    }

    function toggleSeekerPassword(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
      } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
      }
    }

    @if ($errors->userDeletion->isNotEmpty())
      openModal('seekerDeleteModal');
    @endif

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
      initData();
    });

    /* ========== AI RECIPE AGENT HOOKS ========== */
    window.getBiteWiseRecipesContext = function () {
      return recipesData;
    };
    window.onAiSelectRecipe = function (recipe) {
      if (recipe && recipe.id && recipesData.some(r => r.id === recipe.id)) {
        openRecipeDetail(recipe.id);
      }
    };
    window.onAiSaveSeekerRecipe = function (recipe) {
      const newId = Date.now();
      const normalized = {
        id: newId,
        title: recipe.title || 'AI Custom Recipe',
        category: recipe.category || 'Dinner',
        servings: recipe.servings || 2,
        prepTime: recipe.prepTime || 10,
        cookTime: recipe.cookTime || 15,
        calories: recipe.calories || 380,
        protein: recipe.protein || 22,
        carbs: recipe.carbs || 32,
        fat: recipe.fat || 14,
        imageUrl: recipe.imageUrl || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80',
        description: recipe.description || 'Crafted by Dietora AI.',
        tags: recipe.tags || [],
        ingredients: recipe.ingredients || [],
        instructions: recipe.instructions || [],
        contributor: 'Dietora AI',
        rating: 5.0,
        reviewsCount: 1
      };
      recipesData.unshift(normalized);
      saveRecipes();
      if (!userFavorites.some(f => f.id === newId && f.type === 'recipe')) {
        userFavorites.push({ id: newId, type: 'recipe' });
        saveFavorites();
      }
      updateAllUI();
      showToast('AI recipe saved to your catalog & favorites!', 'success');
      openRecipeDetail(newId);
    };
  </script>

  <x-ai-recipe-agent roleMode="finder" />
</body>
</html>
