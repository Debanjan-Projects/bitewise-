<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>BiteWise · Contributor Culinary Studio</title>

  <!-- Google Fonts & Font Awesome 6 -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Export Libraries: SheetJS (XLSX) & jsPDF -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

  <style>
    /* ========== BITEWISE DESIGN SYSTEM & CSS VARIABLES ========== */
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
      --warning: #b8860b;
      --warning-bg: #fdf6e6;
      --danger: #c0392b;
      --danger-bg: #fdf2f2;
      --info: #2c6e8f;
      --info-bg: #edf5f9;

      --shadow-sm: 0 2px 6px rgba(30, 74, 59, 0.04);
      --shadow-card: 0 12px 30px rgba(30, 74, 59, 0.06);
      --shadow-hover: 0 16px 36px rgba(30, 74, 59, 0.12);
      --shadow-xl: 0 24px 48px rgba(0, 0, 0, 0.2);

      --radius-card: 24px;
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
    .admin-container {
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
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      overflow-y: auto;
      border-right: 1px solid var(--sidebar-border);
    }

    .sidebar-header {
      padding: 24px 22px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--sidebar-border);
    }

    .brand-logo {
      font-size: 1.45rem;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: #ffffff;
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .brand-logo i {
      color: var(--accent-gold);
      font-size: 1.4rem;
    }

    .badge-contributor {
      background: rgba(46, 105, 78, 0.35);
      border: 1px solid rgba(46, 105, 78, 0.6);
      color: #72dbac;
      padding: 4px 10px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .sidebar-nav {
      flex: 1;
      padding: 20px 14px;
    }

    .nav-label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: rgba(255, 255, 255, 0.4);
      padding: 10px 14px 6px;
      display: block;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      border-radius: 14px;
      transition: var(--transition);
      margin-bottom: 4px;
      cursor: pointer;
      font-weight: 500;
      font-size: 14px;
      position: relative;
    }

    .nav-item:hover {
      background: var(--sidebar-hover);
      color: #ffffff;
      transform: translateX(3px);
    }

    .nav-item.active {
      background: var(--primary-deep);
      color: #ffffff;
      font-weight: 600;
      box-shadow: 0 4px 16px rgba(30, 74, 59, 0.35);
    }

    .nav-item.active i {
      color: var(--accent-gold);
    }

    .nav-item i {
      width: 20px;
      font-size: 16px;
      color: rgba(255, 255, 255, 0.6);
      transition: var(--transition);
      text-align: center;
    }

    .nav-item span:not(.badge) {
      flex: 1;
    }

    .nav-item .badge {
      background: var(--accent-gold);
      color: var(--charcoal);
      padding: 2px 8px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
    }

    .sidebar-footer {
      padding: 20px 16px;
      border-top: 1px solid var(--sidebar-border);
      background: rgba(0, 0, 0, 0.12);
    }

    .contributor-profile-card {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
      background: var(--sidebar-card);
      padding: 10px 12px;
      border-radius: 16px;
      border: 1px solid var(--sidebar-border);
    }

    .contributor-profile-card img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid var(--accent-gold);
      object-fit: cover;
      background: var(--primary-deep);
    }

    .contributor-info {
      flex: 1;
      overflow: hidden;
    }

    .contributor-name {
      display: block;
      font-size: 13.5px;
      font-weight: 600;
      color: #ffffff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .contributor-email {
      display: block;
      font-size: 11.5px;
      color: rgba(255, 255, 255, 0.5);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .logout-btn {
      width: 100%;
      padding: 11px;
      background: transparent;
      border: 1px solid rgba(255, 255, 255, 0.12);
      color: rgba(255, 255, 255, 0.8);
      border-radius: var(--radius-pill);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: var(--transition);
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 600;
    }

    .logout-btn:hover {
      background: rgba(192, 57, 43, 0.18);
      border-color: rgba(192, 57, 43, 0.5);
      color: #ff9b90;
    }

    /* ========== MAIN CONTENT LAYOUT ========== */
    .main-content {
      flex: 1;
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background: var(--cream);
      transition: margin-left 0.3s ease;
    }

    /* ========== TOP BAR ========== */
    .top-bar {
      background: rgba(251, 249, 244, 0.94);
      backdrop-filter: blur(12px);
      padding: 16px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(30, 74, 59, 0.08);
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: var(--shadow-sm);
      gap: 16px;
    }

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 20px;
      color: var(--primary-deep);
      cursor: pointer;
      padding: 6px;
      border-radius: 8px;
    }
    .menu-toggle:hover {
      background: var(--cream-dark);
    }

    .top-bar-title h1 {
      font-size: 22px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .top-bar-title p {
      font-size: 13px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    .top-bar-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .contributor-avatar-small {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--accent-gold);
      background: var(--primary-deep);
    }

    .contributor-name-small {
      font-size: 14px;
      font-weight: 600;
      color: var(--charcoal);
    }

    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-btn {
      background: white;
      border: 1px solid var(--gray-light);
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--gray-muted);
      transition: var(--transition);
    }
    .dropdown-btn:hover {
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
    }

    .dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 8px);
      background: #ffffff;
      min-width: 220px;
      box-shadow: var(--shadow-hover);
      border-radius: 16px;
      border: 1px solid var(--gray-light);
      z-index: 1000;
      padding: 8px;
      animation: dropDownAnim 0.2s ease;
    }

    .dropdown-content.show {
      display: block;
    }

    @keyframes dropDownAnim {
      from { opacity: 0; transform: translateY(-8px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-content a, .dropdown-content button {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      color: var(--charcoal);
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      border-radius: 10px;
      transition: var(--transition);
      width: 100%;
      background: none;
      border: none;
      text-align: left;
      cursor: pointer;
      font-family: inherit;
    }

    .dropdown-content a:hover, .dropdown-content button:hover {
      background: var(--cream);
      color: var(--primary-deep);
    }

    .dropdown-content a i, .dropdown-content button i {
      width: 18px;
      color: var(--primary-fresh);
    }

    .dropdown-divider {
      border-top: 1px solid var(--gray-light);
      margin: 6px 0;
    }

    /* ========== PAGE CONTENT & TRANSITIONS ========== */
    .page-content {
      padding: 32px 36px 60px;
      flex: 1;
      max-width: 1400px;
      width: 100%;
      margin: 0 auto;
    }

    .page {
      display: none;
      animation: pageFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .page.active {
      display: block;
    }

    @keyframes pageFadeIn {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ========== PAGE HEADER ========== */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 28px;
      gap: 16px;
      flex-wrap: wrap;
    }

    .header-left h2 {
      font-size: 24px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .header-subtitle {
      font-size: 14px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    .filter-controls {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: center;
    }

    .search-wrapper {
      position: relative;
    }

    .search-wrapper i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-muted);
      font-size: 14px;
      pointer-events: none;
    }

    .search-input {
      padding: 10px 14px 10px 38px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-family: inherit;
      background: #ffffff;
      transition: var(--transition);
      min-width: 220px;
      color: var(--charcoal);
    }

    .search-input:focus {
      outline: none;
      border-color: var(--primary-fresh);
      box-shadow: 0 0 0 3px rgba(46, 105, 78, 0.15);
    }

    .filter-select {
      padding: 10px 16px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-family: inherit;
      background: #ffffff;
      color: var(--charcoal);
      cursor: pointer;
      transition: var(--transition);
    }

    .filter-select:focus {
      outline: none;
      border-color: var(--primary-fresh);
      box-shadow: 0 0 0 3px rgba(46, 105, 78, 0.15);
    }

    /* ========== WELCOME HERO BANNER ========== */
    .hero-banner {
      background: linear-gradient(135deg, var(--primary-deep) 0%, #15372b 100%);
      border-radius: var(--radius-card);
      padding: 28px 32px;
      color: #ffffff;
      margin-bottom: 30px;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-card);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .hero-banner::before {
      content: '';
      position: absolute;
      right: -30px;
      bottom: -40px;
      width: 240px;
      height: 240px;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.2) 0%, rgba(217, 168, 75, 0) 70%);
      pointer-events: none;
    }

    .hero-text h2 {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hero-text p {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.82);
      max-width: 600px;
      line-height: 1.5;
    }

    .hero-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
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
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(30, 74, 59, 0.2);
    }

    .stat-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }

    .stat-card .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }

    .stat-icon.green {
      background: var(--primary-light);
      color: var(--primary-fresh);
    }

    .stat-icon.gold {
      background: var(--accent-gold-light);
      color: var(--accent-gold);
    }

    .stat-icon.blue {
      background: var(--info-bg);
      color: var(--info);
    }

    .stat-icon.purple {
      background: #f3e8ff;
      color: #9333ea;
    }

    .stat-card .stat-label {
      font-size: 13px;
      color: var(--gray-muted);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-card .stat-value {
      font-size: 32px;
      font-weight: 800;
      color: var(--primary-deep);
      margin: 4px 0 10px;
      letter-spacing: -0.02em;
    }

    .stat-card .stat-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--primary-fresh);
      text-decoration: none;
      cursor: pointer;
      transition: var(--transition);
      background: none;
      border: none;
      font-family: inherit;
      padding: 0;
    }

    .stat-card .stat-action:hover {
      color: var(--primary-deep);
      gap: 10px;
    }

    /* ========== DASHBOARD SPLIT ========== */
    .dashboard-bottom {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 24px;
    }

    .card-box {
      background: #ffffff;
      padding: 26px 28px;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      box-shadow: var(--shadow-sm);
    }

    .card-box h3 {
      font-size: 17px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .quick-action-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .quick-action-btn {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 16px 18px;
      border: 1px solid var(--gray-light);
      border-radius: 16px;
      background: var(--cream);
      cursor: pointer;
      transition: var(--transition);
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      color: var(--charcoal);
      text-align: left;
    }

    .quick-action-btn:hover {
      border-color: var(--primary-fresh);
      background: var(--primary-light);
      color: var(--primary-deep);
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    .quick-action-btn i {
      font-size: 20px;
      color: var(--primary-fresh);
      width: 26px;
      text-align: center;
    }

    /* ========== RECENT ACTIVITY LIST ========== */
    .activity-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 12px;
      border-radius: 14px;
      background: var(--cream);
      border: 1px solid var(--gray-light);
      transition: var(--transition);
    }

    .activity-item:hover {
      background: #ffffff;
      border-color: rgba(30, 74, 59, 0.2);
    }

    .activity-icon {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .activity-icon.recipe {
      background: var(--primary-light);
      color: var(--primary-fresh);
    }

    .activity-icon.diet {
      background: var(--accent-gold-light);
      color: var(--accent-gold);
    }

    .activity-icon.rating {
      background: #fdf2f2;
      color: var(--danger);
    }

    .activity-info {
      flex: 1;
    }

    .activity-title {
      font-size: 13.5px;
      font-weight: 600;
      color: var(--charcoal);
    }

    .activity-meta {
      font-size: 12px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    /* ========== DATA TABLE ========== */
    .table-wrapper {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      overflow: hidden;
      box-shadow: var(--shadow-sm);
    }

    /* ========== TABLE TOOLBAR & CONTROLS ========== */
    .table-top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }

    .toolbar-left {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .export-dropdown {
      position: relative;
      display: inline-block;
    }

    .export-main-btn {
      background: var(--primary-deep);
      color: #ffffff;
      border: 1px solid var(--primary-deep);
      padding: 9px 18px;
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: var(--shadow-sm);
    }

    .export-main-btn:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.25);
    }

    .export-menu {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 6px);
      background: #ffffff;
      min-width: 180px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
      border: 1px solid var(--cream-dark);
      z-index: 100;
      overflow: hidden;
      padding: 6px 0;
    }

    .export-menu.show {
      display: block;
    }

    .export-menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: 10px 18px;
      border: none;
      background: transparent;
      color: var(--charcoal);
      font-size: 13.5px;
      font-weight: 500;
      text-align: left;
      cursor: pointer;
      transition: background 0.15s ease;
      font-family: inherit;
    }

    .export-menu-item:hover {
      background: var(--cream);
      color: var(--primary-deep);
      font-weight: 600;
    }

    .selection-info-badge {
      background: var(--accent-gold-light);
      color: var(--charcoal);
      border: 1px solid rgba(217, 168, 75, 0.4);
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 12.5px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .clear-selection-btn {
      background: transparent;
      border: none;
      color: var(--danger);
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      text-decoration: underline;
      margin-left: 4px;
    }

    .entries-wrapper {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13.5px;
      color: var(--gray-muted);
      font-weight: 500;
    }

    .entries-select {
      padding: 8px 12px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--cream-dark);
      background: #ffffff;
      color: var(--charcoal);
      font-weight: 600;
      font-size: 13.5px;
      cursor: pointer;
      outline: none;
      transition: var(--transition);
    }

    .entries-select:focus {
      border-color: var(--primary-deep);
      box-shadow: 0 0 0 3px rgba(30, 74, 59, 0.1);
    }

    .custom-checkbox {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: var(--primary-deep);
      border-radius: 4px;
      vertical-align: middle;
    }

    .selected-row {
      background-color: rgba(46, 105, 78, 0.08) !important;
    }

    .pagination-wrapper {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .page-btn {
      padding: 6px 12px;
      border: 1px solid var(--cream-dark);
      background: #ffffff;
      color: var(--charcoal);
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .page-btn:hover:not(.disabled) {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
    }

    .page-btn.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
    }

    .page-btn.disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
    }

    .data-table thead {
      background: var(--cream-dark);
    }

    .data-table th {
      padding: 14px 20px;
      text-align: left;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--gray-muted);
      border-bottom: 1px solid var(--gray-light);
    }

    .data-table td {
      padding: 14px 20px;
      border-bottom: 1px solid var(--gray-light);
      font-size: 14px;
      vertical-align: middle;
    }

    .data-table tbody tr:hover {
      background: var(--cream);
    }

    .data-table tbody tr:last-child td {
      border-bottom: none;
    }

    .recipe-cell {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .recipe-table-img {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      object-fit: cover;
      border: 1px solid var(--gray-light);
      flex-shrink: 0;
    }

    .recipe-table-title {
      font-weight: 700;
      color: var(--primary-deep);
      display: block;
      font-size: 14.5px;
    }

    .recipe-table-category {
      font-size: 12px;
      color: var(--gray-muted);
      display: inline-block;
      margin-top: 2px;
    }

    /* ========== STATUS BADGES ========== */
    .status-badge {
      padding: 5px 12px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      letter-spacing: 0.3px;
    }

    .status-badge.public {
      background: var(--success-bg);
      color: var(--success);
      border: 1px solid rgba(46, 125, 90, 0.25);
    }

    .status-badge.private {
      background: var(--gray-soft);
      color: var(--gray-muted);
      border: 1px solid var(--gray-light);
    }

    .tag-badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      background: var(--primary-light);
      color: var(--primary-fresh);
      margin: 2px;
    }

    /* ========== ACTION BUTTONS ========== */
    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      font-family: inherit;
      margin: 2px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .action-btn.view {
      background: var(--cream-dark);
      color: var(--charcoal);
    }
    .action-btn.view:hover {
      background: var(--gray-light);
      color: var(--primary-deep);
    }

    .action-btn.edit {
      background: var(--info-bg);
      color: var(--info);
    }
    .action-btn.edit:hover {
      background: #d0e7f7;
    }

    .action-btn.toggle {
      background: var(--accent-gold-light);
      color: #946c1c;
    }
    .action-btn.toggle:hover {
      background: #fbeccb;
    }

    .action-btn.delete {
      background: var(--danger-bg);
      color: var(--danger);
    }
    .action-btn.delete:hover {
      background: #fcd5d5;
    }

    /* ========== TABLE FOOTER ========== */
    .table-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 20px;
      font-size: 13.5px;
      color: var(--gray-muted);
      background: var(--cream);
      border-top: 1px solid var(--gray-light);
    }

    /* ========== BUTTONS ========== */
    .btn {
      padding: 11px 24px;
      border: none;
      border-radius: var(--radius-pill);
      font-size: 14px;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      letter-spacing: -0.01em;
    }

    .btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-primary {
      background: var(--primary-deep);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.2);
    }
    .btn-primary:hover:not(:disabled) {
      background: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(30, 74, 59, 0.3);
      color: #ffffff;
    }

    .btn-accent {
      background: var(--accent-gold);
      color: var(--charcoal);
      font-weight: 700;
    }
    .btn-accent:hover:not(:disabled) {
      background: var(--accent-gold-hover);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: #ffffff;
      border: 1px solid var(--gray-light);
      color: var(--charcoal);
    }
    .btn-secondary:hover:not(:disabled) {
      background: var(--cream-dark);
    }

    .btn-danger {
      background: var(--danger);
      color: #ffffff;
    }
    .btn-danger:hover:not(:disabled) {
      background: #a82e21;
    }

    .btn-sm {
      padding: 8px 18px;
      font-size: 13px;
    }

    /* ========== FORMS & CARDS ========== */
    .form-card {
      background: #ffffff;
      padding: 36px;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      box-shadow: var(--shadow-sm);
      max-width: 900px;
      margin: 0 auto;
    }

    .form-section-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--primary-deep);
      margin: 24px 0 16px;
      padding-bottom: 8px;
      border-bottom: 1px solid var(--gray-light);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .form-section-title:first-child {
      margin-top: 0;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--charcoal);
      margin-bottom: 6px;
    }

    .form-group .required {
      color: var(--danger);
      margin-left: 2px;
    }

    .form-group .help-text {
      font-size: 12.5px;
      color: var(--gray-muted);
      margin-top: 4px;
    }

    .form-control {
      width: 100%;
      padding: 11px 16px;
      border: 1.5px solid var(--gray-light);
      border-radius: 12px;
      font-size: 14px;
      font-family: inherit;
      transition: var(--transition);
      background: var(--cream);
      color: var(--charcoal);
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary-fresh);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(46, 105, 78, 0.15);
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 18px;
    }

    .form-textarea {
      min-height: 110px;
      resize: vertical;
    }

    .dynamic-list-container {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 14px;
    }

    .dynamic-row {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .dynamic-row .form-control {
      flex: 1;
    }

    .remove-row-btn {
      background: var(--danger-bg);
      color: var(--danger);
      border: none;
      width: 36px;
      height: 36px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: var(--transition);
      flex-shrink: 0;
    }
    .remove-row-btn:hover {
      background: var(--danger);
      color: #ffffff;
    }

    .add-row-btn {
      background: var(--primary-light);
      color: var(--primary-fresh);
      border: 1px dashed var(--primary-fresh);
      padding: 8px 16px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: var(--transition);
      align-self: flex-start;
      font-family: inherit;
    }
    .add-row-btn:hover {
      background: var(--primary-fresh);
      color: #ffffff;
    }

    .tags-picker {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 6px;
    }

    .tag-checkbox {
      display: none;
    }

    .tag-label {
      padding: 7px 14px;
      border-radius: var(--radius-pill);
      font-size: 13px;
      font-weight: 600;
      border: 1px solid var(--gray-light);
      background: var(--cream);
      color: var(--gray-muted);
      cursor: pointer;
      transition: var(--transition);
      user-select: none;
    }

    .tag-checkbox:checked + .tag-label {
      background: var(--primary-deep);
      border-color: var(--primary-deep);
      color: #ffffff;
    }

    /* ========== IMAGE PICKER & PREVIEW ========== */
    .image-preview-box {
      width: 100%;
      height: 200px;
      border-radius: 16px;
      background: var(--cream);
      border: 2px dashed var(--gray-light);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin-top: 10px;
      position: relative;
    }

    .image-preview-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .image-preview-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      color: var(--gray-muted);
    }
    .image-preview-placeholder i {
      font-size: 32px;
      color: var(--accent-gold);
    }

    /* ========== RATINGS PAGE ========== */
    .rating-summary-card {
      background: #ffffff;
      padding: 32px;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-light);
      box-shadow: var(--shadow-sm);
      margin-bottom: 28px;
      display: flex;
      gap: 40px;
      align-items: center;
      flex-wrap: wrap;
    }

    .rating-big-score {
      text-align: center;
      padding: 24px 36px;
      background: var(--cream);
      border-radius: 20px;
      border: 1px solid var(--gray-light);
    }

    .rating-big-score .score-num {
      font-size: 52px;
      font-weight: 800;
      color: var(--primary-deep);
      line-height: 1;
    }

    .rating-big-score .stars {
      color: var(--accent-gold);
      font-size: 20px;
      margin: 8px 0;
    }

    .rating-big-score .total-reviews {
      font-size: 13px;
      color: var(--gray-muted);
      font-weight: 500;
    }

    .rating-bars {
      flex: 1;
      min-width: 280px;
    }

    .rating-bar-row {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 8px;
      font-size: 13.5px;
      font-weight: 500;
    }

    .rating-bar-row .bar-label {
      width: 40px;
    }

    .rating-bar-track {
      flex: 1;
      height: 10px;
      background: var(--cream-dark);
      border-radius: 6px;
      overflow: hidden;
    }

    .rating-bar-fill {
      height: 100%;
      background: var(--accent-gold);
      border-radius: 6px;
      transition: width 0.6s ease;
    }

    .reviews-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 20px;
    }

    .review-card {
      background: #ffffff;
      padding: 24px;
      border-radius: 20px;
      border: 1px solid var(--gray-light);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }

    .review-card:hover {
      box-shadow: var(--shadow-card);
      transform: translateY(-3px);
    }

    .review-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }

    .reviewer-info {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .reviewer-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--primary-light);
    }

    .reviewer-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--charcoal);
    }

    .review-date {
      font-size: 12px;
      color: var(--gray-muted);
    }

    .review-stars {
      color: var(--accent-gold);
      font-size: 14px;
    }

    .review-item-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      background: var(--cream);
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      color: var(--primary-fresh);
      margin-bottom: 10px;
    }

    .review-comment {
      font-size: 13.5px;
      color: var(--charcoal);
      line-height: 1.6;
    }

    /* ========== MODALS ========== */
    .modal-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(19, 38, 32, 0.6);
      backdrop-filter: blur(6px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-backdrop.active {
      display: flex;
    }

    .modal-box {
      background: #ffffff;
      border-radius: var(--radius-card);
      max-width: 640px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow-xl);
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .modal-box.modal-lg {
      max-width: 800px;
    }

    @keyframes modalSlideUp {
      from { opacity: 0; transform: translateY(20px) scale(0.98); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
      padding: 22px 28px;
      border-bottom: 1px solid var(--gray-light);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--cream);
    }

    .modal-header h3 {
      font-size: 20px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.01em;
    }

    .modal-close-btn {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--gray-muted);
      transition: var(--transition);
      line-height: 1;
      padding: 4px;
    }
    .modal-close-btn:hover {
      color: var(--danger);
    }

    .modal-body {
      padding: 28px;
    }

    .modal-footer {
      padding: 18px 28px;
      border-top: 1px solid var(--gray-light);
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      background: var(--cream);
    }

    /* ========== RECIPE DETAIL MODAL STYLES ========== */
    .detail-hero-img {
      width: 100%;
      height: 240px;
      object-fit: cover;
      border-radius: 16px;
      margin-bottom: 20px;
      border: 1px solid var(--gray-light);
    }

    .nutrition-pills {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin: 18px 0;
    }

    .nutrition-pill {
      background: var(--cream);
      padding: 12px;
      border-radius: 14px;
      text-align: center;
      border: 1px solid var(--gray-light);
    }

    .nutrition-pill .val {
      font-size: 18px;
      font-weight: 800;
      color: var(--primary-deep);
    }

    .nutrition-pill .lbl {
      font-size: 11px;
      color: var(--gray-muted);
      font-weight: 600;
      text-transform: uppercase;
      margin-top: 2px;
    }

    .detail-list {
      list-style: none;
      padding: 0;
    }

    .detail-list li {
      padding: 8px 12px;
      background: var(--cream);
      border-radius: 10px;
      margin-bottom: 6px;
      font-size: 13.5px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .detail-list li i {
      color: var(--primary-fresh);
    }

    .step-list {
      list-style: none;
      counter-reset: step-counter;
      padding: 0;
    }

    .step-list li {
      counter-increment: step-counter;
      position: relative;
      padding-left: 42px;
      margin-bottom: 14px;
      font-size: 14px;
      line-height: 1.6;
    }

    .step-list li::before {
      content: counter(step-counter);
      position: absolute;
      left: 0;
      top: 0;
      width: 28px;
      height: 28px;
      background: var(--primary-deep);
      color: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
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
      padding: 16px 20px;
      border-radius: 16px;
      color: #ffffff;
      font-size: 14px;
      font-weight: 600;
      box-shadow: var(--shadow-xl);
      animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .toast.success {
      background: var(--primary-deep);
      border: 1px solid var(--accent-gold);
    }

    .toast.error {
      background: var(--danger);
    }

    .toast.warning {
      background: var(--warning);
      color: #ffffff;
    }

    .toast.info {
      background: var(--info);
    }

    @keyframes toastSlideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    /* ========== EMPTY STATES ========== */
    .empty-state {
      text-align: center;
      padding: 60px 24px;
    }

    .empty-state i {
      font-size: 54px;
      color: #d1c8b8;
      margin-bottom: 16px;
    }

    .empty-state h4 {
      font-size: 18px;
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

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
      .dashboard-bottom {
        grid-template-columns: 1fr;
      }
      .nutrition-pills {
        grid-template-columns: repeat(2, 1fr);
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
        padding: 14px 20px;
      }
      .page-content {
        padding: 20px 16px 40px;
      }
      .quick-action-grid {
        grid-template-columns: 1fr;
      }
      .top-bar-actions .contributor-name-small {
        display: none;
      }
      .rating-summary-card {
        flex-direction: column;
      }
      .data-table th.hide-mobile,
      .data-table td.hide-mobile {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="admin-container">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <a href="{{ url('/') }}" class="brand-logo">
          <i class="fas fa-utensils"></i>
          <span>BiteWise</span>
        </a>
        <span class="badge-contributor">
          <i class="fas fa-certificate"></i> Creator
        </span>
      </div>

      <nav class="sidebar-nav">
        <span class="nav-label">Main</span>
        <a class="nav-item active" data-page="dashboard" onclick="navigateTo('dashboard')">
          <i class="fas fa-th-large"></i>
          <span>Dashboard</span>
        </a>
        <a class="nav-item" data-page="recipes" onclick="navigateTo('recipes')">
          <i class="fas fa-utensil-spoon"></i>
          <span>My Recipes</span>
          <span class="badge" id="recipeCountBadge">0</span>
        </a>
        <a class="nav-item" data-page="diet-plans" onclick="navigateTo('diet-plans')">
          <i class="fas fa-calendar-alt"></i>
          <span>My Diet Plans</span>
          <span class="badge" id="dietCountBadge">0</span>
        </a>

        <span class="nav-label" style="margin-top: 14px;">Studio</span>
        <a class="nav-item" data-page="ai-assistant" onclick="navigateTo('ai-assistant')">
          <i class="fas fa-wand-magic-sparkles"></i>
          <span>Dietora AI Studio</span>
          <span class="badge">Free</span>
        </a>
        <a class="nav-item" data-page="add-recipe" onclick="navigateTo('add-recipe')">
          <i class="fas fa-plus-circle"></i>
          <span>Add Recipe</span>
        </a>
        <a class="nav-item" data-page="add-diet-plan" onclick="navigateTo('add-diet-plan')">
          <i class="fas fa-file-medical"></i>
          <span>Add Diet Plan</span>
        </a>

        <span class="nav-label" style="margin-top: 14px;">Insights & Profile</span>
        <a class="nav-item" data-page="ratings" onclick="navigateTo('ratings')">
          <i class="fas fa-star"></i>
          <span>Ratings & Reviews</span>
        </a>
        <a class="nav-item" data-page="profile" onclick="navigateTo('profile')">
          <i class="fas fa-user-circle"></i>
          <span>My Profile</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="contributor-profile-card">
          <img id="sidebarAvatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120&auto=format&fit=crop&q=80" alt="Contributor" />
          <div class="contributor-info">
            <span class="contributor-name" id="sidebarName">{{ Auth::user()->name ?? 'Sarah Johnson' }}</span>
            <span class="contributor-email" id="sidebarEmail">{{ Auth::user()->email ?? 'sarah@example.com' }}</span>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
          @csrf
          <button type="submit" class="logout-btn" id="logoutBtn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="main-content">

      <!-- TOP BAR -->
      <header class="top-bar">
        <div style="display: flex; align-items: center; gap: 14px;">
          <button class="menu-toggle" id="menuToggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
          </button>
          <div class="top-bar-title">
            <h1 id="pageTitle">Contributor Studio</h1>
            <p id="pageDescription">Welcome back, {{ Auth::user()->name ?? 'Sarah' }}! Manage recipes and wellness diet plans.</p>
          </div>
        </div>

        <div class="top-bar-actions">
          <img class="contributor-avatar-small" id="topbarAvatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120&auto=format&fit=crop&q=80" alt="Avatar" />
          <span class="contributor-name-small" id="topbarName">{{ Auth::user()->name ?? 'Sarah Johnson' }}</span>
          
          <div class="dropdown">
            <button class="dropdown-btn" onclick="toggleDropdown()">
              <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-content" id="dropdownMenu">
              <a href="javascript:void(0)" onclick="navigateTo('profile')"><i class="fas fa-user-cog"></i> Profile Settings</a>
              <a href="javascript:void(0)" onclick="navigateTo('ratings')"><i class="fas fa-star"></i> Ratings & Feedback</a>
              <a href="{{ url('/') }}" target="_blank"><i class="fas fa-external-link-alt"></i> View Public Site</a>
              <div class="dropdown-divider"></div>
              <button onclick="document.getElementById('logoutForm').submit()" style="color: var(--danger);"><i class="fas fa-sign-out-alt" style="color: var(--danger);"></i> Sign Out</button>
            </div>
          </div>
        </div>
      </header>

      <!-- PAGE CONTAINER -->
      <div class="page-content">

        <!-- ==================== TAB 1: DASHBOARD OVERVIEW ==================== -->
        <div id="page-dashboard" class="page active">
          
          <!-- Hero Banner -->
          <div class="hero-banner">
            <div class="hero-text">
              <h2>
                <i class="fas fa-mortar-pestle" style="color: var(--accent-gold);"></i>
                <span>Culinary Creator Dashboard</span>
              </h2>
              <p>
                Craft wholesome gourmet recipes, design goal-oriented diet regimens, and inspire thousands of BiteWise seekers to live a healthier life.
              </p>
            </div>
            <div class="hero-actions">
              <button class="btn btn-accent btn-sm" onclick="navigateTo('ai-assistant')">
                <i class="fas fa-wand-magic-sparkles"></i> Dietora AI Studio
              </button>
              <button class="btn btn-accent btn-sm" onclick="navigateTo('add-recipe')">
                <i class="fas fa-plus"></i> New Recipe
              </button>
              <button class="btn btn-secondary btn-sm" onclick="navigateTo('add-diet-plan')">
                <i class="fas fa-plus"></i> New Diet Plan
              </button>
            </div>
          </div>

          <!-- KPI Stats Grid -->
          <div class="stats-grid" id="statsGrid">
            <!-- Rendered by JS -->
          </div>

          <!-- Split Bottom: Quick Actions & Recent Activity -->
          <div class="dashboard-bottom">
            <div class="card-box">
              <h3><i class="fas fa-bolt" style="color: var(--accent-gold);"></i> Quick Studio Actions</h3>
              <div class="quick-action-grid">
                <button class="quick-action-btn" onclick="navigateTo('add-recipe')">
                  <i class="fas fa-utensils"></i>
                  <div>
                    <strong>Publish Recipe</strong>
                    <div style="font-size: 12px; color: var(--gray-muted); font-weight: normal;">Add new culinary masterpiece</div>
                  </div>
                </button>
                <button class="quick-action-btn" onclick="navigateTo('add-diet-plan')">
                  <i class="fas fa-calendar-check"></i>
                  <div>
                    <strong>Create Diet Plan</strong>
                    <div style="font-size: 12px; color: var(--gray-muted); font-weight: normal;">Structured daily meal breakdown</div>
                  </div>
                </button>
                <button class="quick-action-btn" onclick="navigateTo('recipes')">
                  <i class="fas fa-list-check"></i>
                  <div>
                    <strong>Manage Recipes</strong>
                    <div style="font-size: 12px; color: var(--gray-muted); font-weight: normal;">Edit, toggle visibility, preview</div>
                  </div>
                </button>
                <button class="quick-action-btn" onclick="navigateTo('diet-plans')">
                  <i class="fas fa-heart-pulse"></i>
                  <div>
                    <strong>Manage Plans</strong>
                    <div style="font-size: 12px; color: var(--gray-muted); font-weight: normal;">Review diet strategies</div>
                  </div>
                </button>
              </div>
            </div>

            <div class="card-box">
              <h3><i class="fas fa-clock-rotate-left" style="color: var(--primary-fresh);"></i> Recent Activity</h3>
              <div class="activity-list" id="recentActivityList">
                <!-- Rendered by JS -->
              </div>
            </div>
          </div>

        </div>

        <!-- ==================== TAB 2: MY RECIPES ==================== -->
        <div id="page-recipes" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>My Recipes Collection</h2>
              <p class="header-subtitle">Browse, update, and manage the visibility of your recipes</p>
            </div>
            <div class="export-dropdown" id="recipeExportDropdown">
              <button type="button" class="export-main-btn" onclick="toggleRecipeExportMenu(event)">
                <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down" style="font-size:11px; margin-left:2px;"></i>
              </button>
              <div class="export-menu" id="recipeExportMenu">
                <button type="button" class="export-menu-item" onclick="triggerRecipeExport('copy')">
                  <i class="fas fa-copy" style="color: #2c6e8f;"></i> Copy
                </button>
                <button type="button" class="export-menu-item" onclick="triggerRecipeExport('csv')">
                  <i class="fas fa-file-csv" style="color: #2e694e;"></i> CSV
                </button>
                <button type="button" class="export-menu-item" onclick="triggerRecipeExport('excel')">
                  <i class="fas fa-file-excel" style="color: #1e4a3b;"></i> Excel (.xlsx)
                </button>
                <button type="button" class="export-menu-item" onclick="triggerRecipeExport('pdf')">
                  <i class="fas fa-file-pdf" style="color: #c0392b;"></i> PDF Document
                </button>
                <button type="button" class="export-menu-item" onclick="triggerRecipeExport('print')">
                  <i class="fas fa-print" style="color: #1e2a2f;"></i> Print
                </button>
              </div>
            </div>
          </div>

          <div class="table-top-bar">
            <div class="toolbar-left">
              <div class="entries-wrapper">
                <label for="recipeEntriesPerPage">Show</label>
                <select id="recipeEntriesPerPage" class="entries-select" onchange="changeRecipeEntriesPerPage()">
                  <option value="5">5</option>
                  <option value="10" selected>10</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="all">All</option>
                </select>
                <span>entries</span>
              </div>
              <div id="recipeSelectionInfo" class="selection-info-badge" style="display:none;">
                <i class="fas fa-check-square"></i> <span id="recipeSelectedCount">0</span> selected
                <button type="button" class="clear-selection-btn" onclick="clearRecipeSelection()">Clear</button>
              </div>
            </div>

            <div class="filter-controls">
              <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="recipeSearch" placeholder="Search title, ingredients..." class="search-input" oninput="onRecipeSearchChange()" />
              </div>
              <select id="recipeCategoryFilter" class="filter-select" onchange="onRecipeFilterChange()">
                <option value="all">All Categories</option>
                <option value="Breakfast">Breakfast</option>
                <option value="Lunch">Lunch</option>
                <option value="Dinner">Dinner</option>
                <option value="Snack">Snack</option>
                <option value="Dessert">Dessert</option>
              </select>
              <select id="recipeFilter" class="filter-select" onchange="onRecipeFilterChange()">
                <option value="all">All Visibility</option>
                <option value="public">Public Only</option>
                <option value="private">Private Drafts</option>
              </select>
              <button class="btn btn-primary btn-sm" onclick="navigateTo('add-recipe')">
                <i class="fas fa-plus"></i> Add Recipe
              </button>
            </div>
          </div>

          <div class="table-wrapper">
            <table class="data-table" id="recipesTable">
              <thead>
                <tr>
                  <th style="width: 46px; text-align: center;">
                    <input type="checkbox" id="selectAllRecipes" class="custom-checkbox" onchange="toggleSelectAllRecipes(this.checked)" title="Select / Deselect All visible" />
                  </th>
                  <th>Recipe</th>
                  <th>Category</th>
                  <th class="hide-mobile">Prep / Cook</th>
                  <th class="hide-mobile">Calories</th>
                  <th>Visibility</th>
                  <th class="hide-mobile">Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="recipesBody">
                <!-- Rendered by JS -->
              </tbody>
            </table>
          </div>
          <div class="table-footer">
            <span id="recipeCount" class="table-count">Showing 0 recipes</span>
            <div id="recipePagination" class="pagination-wrapper"></div>
          </div>
        </div>

        <!-- ==================== TAB 3: MY DIET PLANS ==================== -->
        <div id="page-diet-plans" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>My Diet & Meal Plans</h2>
              <p class="header-subtitle">Goal-tailored wellness meal structures and guidance</p>
            </div>
            <div class="export-dropdown" id="dietExportDropdown">
              <button type="button" class="export-main-btn" onclick="toggleDietExportMenu(event)">
                <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down" style="font-size:11px; margin-left:2px;"></i>
              </button>
              <div class="export-menu" id="dietExportMenu">
                <button type="button" class="export-menu-item" onclick="triggerDietExport('copy')">
                  <i class="fas fa-copy" style="color: #2c6e8f;"></i> Copy
                </button>
                <button type="button" class="export-menu-item" onclick="triggerDietExport('csv')">
                  <i class="fas fa-file-csv" style="color: #2e694e;"></i> CSV
                </button>
                <button type="button" class="export-menu-item" onclick="triggerDietExport('excel')">
                  <i class="fas fa-file-excel" style="color: #1e4a3b;"></i> Excel (.xlsx)
                </button>
                <button type="button" class="export-menu-item" onclick="triggerDietExport('pdf')">
                  <i class="fas fa-file-pdf" style="color: #c0392b;"></i> PDF Document
                </button>
                <button type="button" class="export-menu-item" onclick="triggerDietExport('print')">
                  <i class="fas fa-print" style="color: #1e2a2f;"></i> Print
                </button>
              </div>
            </div>
          </div>

          <div class="table-top-bar">
            <div class="toolbar-left">
              <div class="entries-wrapper">
                <label for="dietEntriesPerPage">Show</label>
                <select id="dietEntriesPerPage" class="entries-select" onchange="changeDietEntriesPerPage()">
                  <option value="5">5</option>
                  <option value="10" selected>10</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="all">All</option>
                </select>
                <span>entries</span>
              </div>
              <div id="dietSelectionInfo" class="selection-info-badge" style="display:none;">
                <i class="fas fa-check-square"></i> <span id="dietSelectedCount">0</span> selected
                <button type="button" class="clear-selection-btn" onclick="clearDietSelection()">Clear</button>
              </div>
            </div>

            <div class="filter-controls">
              <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="dietSearch" placeholder="Search diet plans..." class="search-input" oninput="onDietSearchChange()" />
              </div>
              <select id="dietGoalFilter" class="filter-select" onchange="onDietFilterChange()">
                <option value="all">All Goals</option>
                <option value="Weight Loss">Weight Loss</option>
                <option value="Muscle Gain">Muscle Gain</option>
                <option value="Keto / Low Carb">Keto / Low Carb</option>
                <option value="Heart Healthy">Heart Healthy</option>
                <option value="Plant-Based">Plant-Based</option>
              </select>
              <select id="dietFilter" class="filter-select" onchange="onDietFilterChange()">
                <option value="all">All Visibility</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
              <button class="btn btn-primary btn-sm" onclick="navigateTo('add-diet-plan')">
                <i class="fas fa-plus"></i> Add Diet Plan
              </button>
            </div>
          </div>

          <div class="table-wrapper">
            <table class="data-table" id="dietPlansTable">
              <thead>
                <tr>
                  <th style="width: 46px; text-align: center;">
                    <input type="checkbox" id="selectAllDiets" class="custom-checkbox" onchange="toggleSelectAllDiets(this.checked)" title="Select / Deselect All visible" />
                  </th>
                  <th>Plan Title</th>
                  <th>Goal Category</th>
                  <th class="hide-mobile">Duration</th>
                  <th class="hide-mobile">Cal / Day</th>
                  <th>Visibility</th>
                  <th class="hide-mobile">Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="dietPlansBody">
                <!-- Rendered by JS -->
              </tbody>
            </table>
          </div>
          <div class="table-footer">
            <span id="dietCount" class="table-count">Showing 0 diet plans</span>
            <div id="dietPagination" class="pagination-wrapper"></div>
          </div>
        </div>

        <!-- ==================== TAB 4: ADD RECIPE ==================== -->
        <div id="page-add-recipe" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Publish a New Recipe</h2>
              <p class="header-subtitle">Provide ingredients, cooking instructions, and nutritional insights</p>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="navigateTo('recipes')">
              <i class="fas fa-arrow-left"></i> Back to Recipes
            </button>
          </div>

          <div class="form-card">
            <div style="background: linear-gradient(135deg, #eef6f1 0%, #fef9ee 100%); border: 1px solid rgba(46, 105, 78, 0.22); border-radius: 16px; padding: 16px 18px; margin-bottom: 24px; display: flex; flex-wrap: wrap; align-items: center; gap: 12px; justify-content: space-between;">
              <div style="flex: 1; min-width: 240px;">
                <div style="font-size: 13.5px; font-weight: 800; color: var(--primary-deep); display: flex; align-items: center; gap: 8px;">
                  <i class="fas fa-wand-magic-sparkles" style="color: var(--accent-gold);"></i>
                  <span>Dietora · Free AI Recipe Generator</span>
                </div>
                <p style="font-size: 12.5px; color: var(--gray-muted); margin-top: 2px;">Describe a dish or ingredients and let Dietora auto-fill this entire recipe form for you.</p>
              </div>
              <div style="display: flex; gap: 8px; flex: 1.4; min-width: 260px;">
                <input type="text" id="inlineAiRecipePrompt" class="form-control" placeholder="e.g. High-protein Mediterranean chicken bowl under 450 kcal" />
                <button type="button" class="btn btn-accent btn-sm" id="inlineAiFillBtn" onclick="generateInlineAiRecipe()" style="white-space: nowrap;">
                  <i class="fas fa-magic"></i> Generate with Dietora
                </button>
              </div>
            </div>

            <form id="recipeForm" onsubmit="handleSaveRecipe(event)">
              <input type="hidden" id="recipeEditId" value="" />

              <!-- Basic Info -->
              <div class="form-section-title">
                <i class="fas fa-info-circle"></i> Basic Recipe Details
              </div>

              <div class="form-group">
                <label for="recipeTitle">Recipe Title <span class="required">*</span></label>
                <input type="text" id="recipeTitle" class="form-control" placeholder="e.g. Avocado Toast with Poached Egg & Microgreens" required />
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="recipeCategory">Category <span class="required">*</span></label>
                  <select id="recipeCategory" class="form-control" required>
                    <option value="Breakfast">Breakfast</option>
                    <option value="Lunch">Lunch</option>
                    <option value="Dinner">Dinner</option>
                    <option value="Snack">Healthy Snack</option>
                    <option value="Dessert">Guilt-Free Dessert</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="recipeServings">Servings <span class="required">*</span></label>
                  <input type="number" id="recipeServings" class="form-control" value="2" min="1" required />
                </div>
              </div>

              <div class="form-group">
                <label for="recipeDescription">Short Description</label>
                <textarea id="recipeDescription" class="form-control form-textarea" placeholder="Briefly describe what makes this recipe delicious and healthy..."></textarea>
              </div>

              <!-- Timings & Nutrition -->
              <div class="form-section-title">
                <i class="fas fa-clock"></i> Timings & Macronutrients
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="recipePrepTime">Prep Time (mins)</label>
                  <input type="number" id="recipePrepTime" class="form-control" value="15" min="0" />
                </div>
                <div class="form-group">
                  <label for="recipeCookTime">Cook Time (mins)</label>
                  <input type="number" id="recipeCookTime" class="form-control" value="20" min="0" />
                </div>
                <div class="form-group">
                  <label for="recipeCalories">Calories (kcal) <span class="required">*</span></label>
                  <input type="number" id="recipeCalories" class="form-control" value="380" min="0" required />
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="recipeProtein">Protein (g)</label>
                  <input type="number" id="recipeProtein" class="form-control" value="18" min="0" />
                </div>
                <div class="form-group">
                  <label for="recipeCarbs">Carbohydrates (g)</label>
                  <input type="number" id="recipeCarbs" class="form-control" value="32" min="0" />
                </div>
                <div class="form-group">
                  <label for="recipeFat">Fat (g)</label>
                  <input type="number" id="recipeFat" class="form-control" value="14" min="0" />
                </div>
              </div>

              <!-- Image -->
              <div class="form-section-title">
                <i class="fas fa-image"></i> Recipe Photography
              </div>
              <div class="form-group">
                <label for="recipeImageUrl">Image URL (Unsplash or direct image link)</label>
                <input type="url" id="recipeImageUrl" class="form-control" placeholder="https://images.unsplash.com/..." oninput="updateImagePreview(this.value)" />
                <div class="image-preview-box" id="imagePreviewBox">
                  <div class="image-preview-placeholder">
                    <i class="fas fa-camera-retro"></i>
                    <span>Photo Preview</span>
                  </div>
                </div>
              </div>

              <!-- Dietary Tags -->
              <div class="form-section-title">
                <i class="fas fa-tags"></i> Dietary Badges & Tags
              </div>
              <div class="tags-picker">
                <input type="checkbox" id="tagKeto" value="Keto" class="tag-checkbox" />
                <label for="tagKeto" class="tag-label">🥑 Keto</label>

                <input type="checkbox" id="tagVegan" value="Vegan" class="tag-checkbox" />
                <label for="tagVegan" class="tag-label">🌱 Vegan</label>

                <input type="checkbox" id="tagHighProtein" value="High Protein" class="tag-checkbox" />
                <label for="tagHighProtein" class="tag-label">💪 High Protein</label>

                <input type="checkbox" id="tagGlutenFree" value="Gluten-Free" class="tag-checkbox" />
                <label for="tagGlutenFree" class="tag-label">🌾 Gluten-Free</label>

                <input type="checkbox" id="tagLowCarb" value="Low Carb" class="tag-checkbox" />
                <label for="tagLowCarb" class="tag-label">🥗 Low Carb</label>

                <input type="checkbox" id="tagDairyFree" value="Dairy-Free" class="tag-checkbox" />
                <label for="tagDairyFree" class="tag-label">🥛 Dairy-Free</label>
              </div>

              <!-- Ingredients Dynamic List -->
              <div class="form-section-title">
                <i class="fas fa-carrot"></i> Ingredients List <span class="required">*</span>
              </div>
              <div class="dynamic-list-container" id="ingredientsList">
                <div class="dynamic-row">
                  <input type="text" class="form-control" placeholder="e.g. 2 slices artisan sourdough bread" required />
                  <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
                </div>
                <div class="dynamic-row">
                  <input type="text" class="form-control" placeholder="e.g. 1 ripe Hass avocado, sliced" required />
                  <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
                </div>
              </div>
              <button type="button" class="add-row-btn" onclick="addIngredientRow()">
                <i class="fas fa-plus"></i> Add Ingredient
              </button>

              <!-- Step-by-Step Instructions -->
              <div class="form-section-title" style="margin-top: 24px;">
                <i class="fas fa-list-ol"></i> Step-by-Step Cooking Instructions <span class="required">*</span>
              </div>
              <div class="dynamic-list-container" id="instructionsList">
                <div class="dynamic-row">
                  <input type="text" class="form-control" placeholder="Step 1: Toast the bread slices until golden brown and crisp." required />
                  <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
                </div>
                <div class="dynamic-row">
                  <input type="text" class="form-control" placeholder="Step 2: Spread mashed avocado evenly and season with sea salt." required />
                  <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
                </div>
              </div>
              <button type="button" class="add-row-btn" onclick="addInstructionRow()">
                <i class="fas fa-plus"></i> Add Instruction Step
              </button>

              <!-- Visibility -->
              <div class="form-section-title" style="margin-top: 24px;">
                <i class="fas fa-globe"></i> Publishing Visibility
              </div>
              <div class="form-group">
                <select id="recipeVisibility" class="form-control">
                  <option value="public">Public (Visible to all BiteWise users & seekers)</option>
                  <option value="private">Private Draft (Only visible to you in this studio)</option>
                </select>
              </div>

              <!-- Form Submit Actions -->
              <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; border-top: 1px solid var(--gray-light); padding-top: 20px;">
                <button type="button" class="btn btn-secondary" onclick="navigateTo('recipes')">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveRecipeBtn">
                  <i class="fas fa-check-circle"></i> Save Recipe
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- ==================== TAB 5: ADD DIET PLAN ==================== -->
        <div id="page-add-diet-plan" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Design a Structured Diet Plan</h2>
              <p class="header-subtitle">Build daily nutrition guidelines to guide seekers toward their wellness goals</p>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="navigateTo('diet-plans')">
              <i class="fas fa-arrow-left"></i> Back to Diet Plans
            </button>
          </div>

          <div class="form-card">
            <form id="dietPlanForm" onsubmit="handleSaveDietPlan(event)">
              <input type="hidden" id="dietEditId" value="" />

              <!-- Overview -->
              <div class="form-section-title">
                <i class="fas fa-bullseye"></i> Goal & Overview
              </div>

              <div class="form-group">
                <label for="dietTitle">Diet Plan Title <span class="required">*</span></label>
                <input type="text" id="dietTitle" class="form-control" placeholder="e.g. 14-Day Mediterranean Energy & Longevity Protocol" required />
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="dietGoal">Primary Goal <span class="required">*</span></label>
                  <select id="dietGoal" class="form-control" required>
                    <option value="Weight Loss">Weight Loss & Fat Burn</option>
                    <option value="Muscle Gain">Lean Muscle Building</option>
                    <option value="Keto / Low Carb">Keto Metabolic Reset</option>
                    <option value="Heart Healthy">Cardiovascular & Heart Health</option>
                    <option value="Plant-Based">Plant-Powered Nutrition</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="dietDuration">Duration (Days) <span class="required">*</span></label>
                  <input type="number" id="dietDuration" class="form-control" value="14" min="1" required />
                </div>
                <div class="form-group">
                  <label for="dietCalories">Target Calories/Day (kcal)</label>
                  <input type="number" id="dietCalories" class="form-control" value="1800" min="500" />
                </div>
              </div>

              <div class="form-group">
                <label for="dietDescription">Diet Philosophy & Overview</label>
                <textarea id="dietDescription" class="form-control form-textarea" placeholder="Explain the nutritional science, benefits, and key habits required for this diet plan..."></textarea>
              </div>

              <!-- Daily Meal Routine -->
              <div class="form-section-title">
                <i class="fas fa-utensils"></i> Standard Daily Meal Schedule
              </div>

              <div class="form-group">
                <label for="dietBreakfast">Breakfast Structure</label>
                <input type="text" id="dietBreakfast" class="form-control" placeholder="e.g. 2 Poached eggs with spinach, avocado, and green tea" required />
              </div>

              <div class="form-group">
                <label for="dietLunch">Lunch Structure</label>
                <input type="text" id="dietLunch" class="form-control" placeholder="e.g. Grilled salmon bowl with quinoa, roasted chickpeas & tahini dressing" required />
              </div>

              <div class="form-group">
                <label for="dietSnack">Snack Structure</label>
                <input type="text" id="dietSnack" class="form-control" placeholder="e.g. Handful of raw almonds and sliced green apples with cinnamon" />
              </div>

              <div class="form-group">
                <label for="dietDinner">Dinner Structure</label>
                <input type="text" id="dietDinner" class="form-control" placeholder="e.g. Zucchini noodles with homemade walnut pesto and grilled chicken breast" required />
              </div>

              <!-- Lifestyle Tips -->
              <div class="form-section-title">
                <i class="fas fa-heart"></i> Hydration & Lifestyle Guidelines
              </div>
              <div class="form-group">
                <textarea id="dietTips" class="form-control form-textarea" placeholder="e.g. Drink 3L of water daily. Ensure 7-8 hours of restorative sleep. Engage in 30 mins of moderate zone-2 cardio."></textarea>
              </div>

              <!-- Visibility -->
              <div class="form-section-title">
                <i class="fas fa-globe"></i> Visibility Status
              </div>
              <div class="form-group">
                <select id="dietVisibility" class="form-control">
                  <option value="public">Public (Published to community seekers)</option>
                  <option value="private">Private (Saved as draft in studio)</option>
                </select>
              </div>

              <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; border-top: 1px solid var(--gray-light); padding-top: 20px;">
                <button type="button" class="btn btn-secondary" onclick="navigateTo('diet-plans')">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveDietBtn">
                  <i class="fas fa-check-circle"></i> Save Diet Plan
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- ==================== TAB 6: RATINGS & REVIEWS ==================== -->
        <div id="page-ratings" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Ratings & Seeker Feedback</h2>
              <p class="header-subtitle">Real-time reviews and star ratings received on your recipes and meal plans</p>
            </div>
          </div>

          <!-- Overall Summary -->
          <div class="rating-summary-card">
            <div class="rating-big-score">
              <div class="score-num" id="avgRatingScore">4.9</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <div class="total-reviews" id="totalReviewsCount">Based on 148 ratings</div>
            </div>

            <div class="rating-bars">
              <div class="rating-bar-row">
                <span class="bar-label">5 ★</span>
                <div class="rating-bar-track"><div class="rating-bar-fill" style="width: 86%;"></div></div>
                <span>86%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">4 ★</span>
                <div class="rating-bar-track"><div class="rating-bar-fill" style="width: 10%;"></div></div>
                <span>10%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">3 ★</span>
                <div class="rating-bar-track"><div class="rating-bar-fill" style="width: 3%;"></div></div>
                <span>3%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">2 ★</span>
                <div class="rating-bar-track"><div class="rating-bar-fill" style="width: 1%;"></div></div>
                <span>1%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">1 ★</span>
                <div class="rating-bar-track"><div class="rating-bar-fill" style="width: 0%;"></div></div>
                <span>0%</span>
              </div>
            </div>
          </div>

          <!-- Reviews Grid -->
          <h3 style="font-size: 18px; font-weight: 700; color: var(--primary-deep); margin-bottom: 18px;">
            Recent Seeker Reviews
          </h3>
          <div class="reviews-grid" id="reviewsGrid">
            <!-- Rendered by JS -->
          </div>
        </div>

        <!-- ==================== TAB 7: MY PROFILE & SECURITY ==================== -->
        <div id="page-profile" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Contributor Profile & Security Settings</h2>
              <p class="header-subtitle">Update your culinary credentials, change security password, and manage account protection</p>
            </div>
          </div>

          <div style="max-width: 900px; margin: 0 auto;">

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

            <!-- 1. Personal Profile & Credentials Card -->
            <div class="form-card" style="margin-bottom: 28px;">
              <div class="form-section-title">
                <i class="fas fa-user-edit" style="color:var(--accent-gold);"></i> Personal Profile & Culinary Credentials
              </div>
              <form id="profileForm" method="POST" action="{{ route('profile.update') }}" onsubmit="handleSaveProfile(event)">
                @csrf
                @method('patch')

                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 24px;">
                  <img id="profileAvatarPreview" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Sarah Johnson') }}&background=1e4a3b&color=d9a84b&size=80" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--accent-gold);" />
                  <div>
                    <h3 id="profileNameDisplay" style="font-size: 18px; font-weight: 700; color: var(--primary-deep);">{{ Auth::user()->name ?? 'Sarah Johnson' }}</h3>
                    <p id="profileSpecialtyDisplay" style="font-size: 13.5px; color: var(--gray-muted);">{{ Auth::user()->specialty ?? 'Certified Nutritionist & Culinary Author' }}</p>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label for="profileName">Full Name <span class="required">*</span></label>
                    <input type="text" id="profileName" name="name" class="form-control" value="{{ old('name', Auth::user()->name ?? 'Sarah Johnson') }}" required />
                    @error('name')
                      <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="form-group">
                    <label for="profileEmail">Email Address <span class="required">*</span></label>
                    <input type="email" id="profileEmail" name="email" class="form-control" value="{{ old('email', Auth::user()->email ?? 'sarah@example.com') }}" required />
                    @error('email')
                      <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="form-group">
                  <label for="profileSpecialty">Culinary Specialty / Title</label>
                  <input type="text" id="profileSpecialty" name="specialty" class="form-control" value="{{ old('specialty', Auth::user()->specialty ?? 'Holistic Nutritionist & Recipe Developer') }}" placeholder="e.g. Holistic Nutritionist & Recipe Developer" />
                  @error('specialty')
                    <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="profileAvatar">Avatar Image URL</label>
                  <input type="url" id="profileAvatar" class="form-control" value="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Sarah Johnson') }}&background=1e4a3b&color=d9a84b&size=120" oninput="document.getElementById('profileAvatarPreview').src = this.value" />
                </div>

                <div class="form-group">
                  <label for="profileBio">Bio & Culinary Philosophy</label>
                  <textarea id="profileBio" name="bio" class="form-control form-textarea" placeholder="Tell food seekers about your approach to wholesome ingredients and nutrition...">{{ old('bio', Auth::user()->bio ?? 'Dedicated to crafting nourishing, delicious recipes that make healthy eating a joyful daily ritual.') }}</textarea>
                  @error('bio')
                    <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                  @enderror
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Profile Details
                  </button>
                </div>
              </form>
            </div>

            <!-- 2. Security and Password Management Card -->
            <div class="form-card" style="margin-bottom: 28px;">
              <div class="form-section-title">
                <i class="fas fa-key" style="color:var(--accent-gold);"></i> Security & Password Management
              </div>
              <p style="font-size: 13.5px; color: var(--gray-muted); margin-bottom: 20px;">
                Regularly update your account password to maintain full protection over your published culinary recipes and diet plans.
              </p>

              <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                  <label for="contributor_current_password">Current Password <span class="required">*</span></label>
                  <div style="position: relative;">
                    <input type="password" id="contributor_current_password" name="current_password" class="form-control" autocomplete="current-password" required />
                    <button type="button" onclick="toggleContributorPassword('contributor_current_password', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 15px;">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                  @error('current_password', 'updatePassword')
                    <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label for="contributor_password">New Password <span class="required">*</span></label>
                    <div style="position: relative;">
                      <input type="password" id="contributor_password" name="password" class="form-control" autocomplete="new-password" required />
                      <button type="button" onclick="toggleContributorPassword('contributor_password', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 15px;">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    @error('password', 'updatePassword')
                      <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="form-group">
                    <label for="contributor_password_confirmation">Confirm New Password <span class="required">*</span></label>
                    <div style="position: relative;">
                      <input type="password" id="contributor_password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required />
                      <button type="button" onclick="toggleContributorPassword('contributor_password_confirmation', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 15px;">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    @error('password_confirmation', 'updatePassword')
                      <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                  <button type="submit" class="btn btn-primary" style="background: var(--accent-gold); color: var(--charcoal); border-color: var(--accent-gold);">
                    <i class="fas fa-lock"></i> Update Security Password
                  </button>
                </div>
              </form>
            </div>

            <!-- 3. Account Deletion Section (Danger Zone) -->
            <div class="form-card" style="border-color: rgba(192, 57, 43, 0.25); background: #fffcfc;">
              <div class="form-section-title" style="color: var(--danger); border-bottom-color: rgba(192, 57, 43, 0.15);">
                <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Emergency Account Deletion
              </div>
              <p style="font-size: 13.5px; color: var(--gray-muted); margin-bottom: 20px; line-height: 1.5;">
                Permanently delete your contributor account. Once deleted, all author privileges, recipe submissions, and published content will be removed.
              </p>
              <div style="display: flex; justify-content: flex-end;">
                <button type="button" class="btn btn-danger" onclick="openModal('contributorDeleteModal')">
                  <i class="fas fa-trash-alt"></i> Delete Contributor Account
                </button>
              </div>
            </div>

          </div>
        </div>

        <!-- ==================== TAB 8: AI RECIPE STUDIO ==================== -->
        <div id="page-ai-assistant" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Dietora · Free AI Recipe Studio</h2>
              <p class="header-subtitle">Generate complete recipes with macros, ingredients, and steps—or search existing recipes to inspire new creations</p>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="navigateTo('add-recipe')">
              <i class="fas fa-pen-nib"></i> Manual Recipe Form
            </button>
          </div>

          <div style="display: grid; grid-template-columns: minmax(300px, 1fr) minmax(320px, 1.15fr); gap: 24px; align-items: start;">
            <!-- Left: AI Prompt & Options -->
            <div class="form-card">
              <div class="form-section-title">
                <i class="fas fa-wand-magic-sparkles" style="color: var(--accent-gold);"></i> Craft Recipe with Dietora (100% Free)
              </div>

              <div class="form-group">
                <label for="studioAiPrompt">What recipe would you like to create? <span class="required">*</span></label>
                <textarea id="studioAiPrompt" class="form-control form-textarea" rows="3" placeholder="e.g. Create a high-protein garlic lemon salmon bowl with quinoa under 460 kcal for 2 servings..."></textarea>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="studioAiCategory">Category</label>
                  <select id="studioAiCategory" class="form-control">
                    <option value="">Auto-detect</option>
                    <option value="Breakfast">Breakfast</option>
                    <option value="Lunch">Lunch</option>
                    <option value="Dinner">Dinner</option>
                    <option value="Snack">Snack</option>
                    <option value="Dessert">Dessert</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="studioAiServings">Servings</label>
                  <input type="number" id="studioAiServings" class="form-control" value="2" min="1" max="12" />
                </div>
                <div class="form-group">
                  <label for="studioAiMaxCal">Max Calories</label>
                  <input type="number" id="studioAiMaxCal" class="form-control" placeholder="e.g. 450" min="100" />
                </div>
              </div>

              <div class="form-group">
                <label>Dietary Preferences</label>
                <div class="tags-picker">
                  <input type="checkbox" id="aiTagHighProtein" value="High Protein" class="tag-checkbox" />
                  <label for="aiTagHighProtein" class="tag-label">💪 High Protein</label>
                  <input type="checkbox" id="aiTagVegan" value="Vegan" class="tag-checkbox" />
                  <label for="aiTagVegan" class="tag-label">🌱 Vegan</label>
                  <input type="checkbox" id="aiTagKeto" value="Keto" class="tag-checkbox" />
                  <label for="aiTagKeto" class="tag-label">🥑 Keto</label>
                  <input type="checkbox" id="aiTagGlutenFree" value="Gluten-Free" class="tag-checkbox" />
                  <label for="aiTagGlutenFree" class="tag-label">🌾 Gluten-Free</label>
                  <input type="checkbox" id="aiTagDairyFree" value="Dairy-Free" class="tag-checkbox" />
                  <label for="aiTagDairyFree" class="tag-label">🥛 Dairy-Free</label>
                </div>
              </div>

              <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="setStudioAiExample('High-protein Mediterranean chicken quinoa bowl under 460 kcal')">🍗 Chicken Bowl</button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="setStudioAiExample('Quick 10-minute vegan berry chia smoothie breakfast')">🫐 Vegan Smoothie</button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="setStudioAiExample('Keto garlic butter salmon with zucchini noodles')">🐟 Keto Salmon</button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="setStudioAiExample('No-bake dark cocoa plant protein energy bites')">🍫 Protein Bites</button>
              </div>

              <button type="button" class="btn btn-primary" id="studioAiGenerateBtn" onclick="generateStudioAiRecipe()" style="width: 100%; justify-content: center;">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Complete Recipe
              </button>
            </div>

            <!-- Right: Generated Recipe Preview & Actions -->
            <div class="form-card" id="studioAiResultCard">
              <div class="form-section-title">
                <i class="fas fa-utensils" style="color: var(--primary-fresh);"></i> Dietora Generated Recipe Preview
              </div>
              <div id="studioAiResultBody" style="color: var(--gray-muted); font-size: 13.5px; line-height: 1.6;">
                <div style="text-align: center; padding: 36px 16px;">
                  <i class="fas fa-robot" style="font-size: 42px; color: var(--accent-gold); margin-bottom: 12px;"></i>
                  <h4 style="color: var(--primary-deep); font-size: 16px; margin-bottom: 6px;">Ready to Craft Your Next Recipe</h4>
                  <p>Describe your recipe idea on the left and click <strong>Generate Complete Recipe</strong>. You can refine macros or dietary tags, auto-fill the Add Recipe form, or publish straight to My Recipes.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <!-- ==================== VIEW RECIPE MODAL ==================== -->
  <div class="modal-backdrop" id="viewRecipeModal">
    <div class="modal-box modal-lg">
      <div class="modal-header">
        <h3 id="viewRecipeTitle">Recipe Details</h3>
        <button class="modal-close-btn" onclick="closeModal('viewRecipeModal')">&times;</button>
      </div>
      <div class="modal-body" id="viewRecipeContent">
        <!-- Injected via JS -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" onclick="closeModal('viewRecipeModal')">Close</button>
      </div>
    </div>
  </div>

  <!-- ==================== VIEW DIET PLAN MODAL ==================== -->
  <div class="modal-backdrop" id="viewDietModal">
    <div class="modal-box modal-lg">
      <div class="modal-header">
        <h3 id="viewDietTitle">Diet Plan Details</h3>
        <button class="modal-close-btn" onclick="closeModal('viewDietModal')">&times;</button>
      </div>
      <div class="modal-body" id="viewDietContent">
        <!-- Injected via JS -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" onclick="closeModal('viewDietModal')">Close</button>
      </div>
    </div>
  </div>

  <!-- ==================== CONFIRM DELETE MODAL ==================== -->
  <div class="modal-backdrop" id="confirmDeleteModal">
    <div class="modal-box" style="max-width: 440px; text-align: center;">
      <div class="modal-body" style="padding: 36px 28px 24px;">
        <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: var(--danger); margin-bottom: 16px;"></i>
        <h3 style="font-size: 20px; font-weight: 800; color: var(--primary-deep); margin-bottom: 8px;">Are you sure?</h3>
        <p style="font-size: 14px; color: var(--gray-muted);" id="deleteConfirmMessage">
          This item will be permanently removed from your studio collection.
        </p>
      </div>
      <div class="modal-footer" style="justify-content: center;">
        <button class="btn btn-secondary btn-sm" onclick="closeModal('confirmDeleteModal')">Cancel</button>
        <button class="btn btn-danger btn-sm" id="confirmDeleteBtn"><i class="fas fa-trash"></i> Delete</button>
      </div>
  </div>

  <!-- ==================== CONTRIBUTOR ACCOUNT DELETION MODAL ==================== -->
  <div class="modal-backdrop" id="contributorDeleteModal">
    <div class="modal-box" style="max-width: 500px;">
      <div class="modal-header">
        <h3 style="color: var(--danger);"><i class="fas fa-exclamation-circle"></i> Confirm Account Deletion</h3>
        <button class="modal-close-btn" onclick="closeModal('contributorDeleteModal')">&times;</button>
      </div>
      <form method="POST" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')
        <div class="modal-body" style="padding: 24px;">
          <p style="font-size: 14px; color: var(--charcoal); margin-bottom: 18px; line-height: 1.5;">
            Are you sure you want to permanently delete your contributor account? Please enter your current password to confirm.
          </p>

          <div class="form-group">
            <label for="contributor_delete_password" style="display:block; font-size:13.5px; font-weight:600; margin-bottom:6px;">Current Password <span class="required">*</span></label>
            <input type="password" id="contributor_delete_password" name="password" class="form-control" placeholder="Enter current password..." required />
            @error('password', 'userDeletion')
              <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 12px; padding: 16px 24px; background: var(--cream);">
          <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('contributorDeleteModal')">Cancel</button>
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash"></i> Confirm Deletion
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ==================== SCRIPT ==================== -->
  <script>
    /* ========== STATE & INITIAL SEED DATA ========== */
    const DEFAULT_RECIPES = [
      {
        id: 1,
        title: "Avocado Sourdough Toast with Soft Poached Egg",
        category: "Breakfast",
        servings: 2,
        prepTime: 10,
        cookTime: 10,
        calories: 360,
        protein: 16,
        carbs: 28,
        fat: 20,
        imageUrl: "https://images.unsplash.com/photo-1525351484163-7529414344d8?w=500&auto=format&fit=crop&q=80",
        description: "Crispy artisan sourdough bread layered with creamy Haas avocado, seasoned soft poached organic egg, red pepper flakes, and fresh radish microgreens.",
        tags: ["Keto", "High Protein", "Vegetarian"],
        ingredients: [
          "2 slices artisanal sourdough bread",
          "1 ripe Haas avocado, lightly mashed",
          "2 organic pasture-raised eggs",
          "1 tbsp extra virgin olive oil",
          "Flaky sea salt, crushed black pepper, and chili flakes",
          "Fresh microgreens for garnish"
        ],
        instructions: [
          "Toast sourdough slices in a pan with a drizzle of olive oil until crispy and golden.",
          "Bring a small pot of water with 1 tsp white vinegar to a gentle simmer. Swirl water and gently slide eggs in for 3 minutes for soft yolks.",
          "Generously layer the mashed avocado across warm sourdough toast.",
          "Top with soft poached eggs, sprinkle sea salt, chili flakes, and garnish with fresh microgreens."
        ],
        visibility: "public",
        createdDate: "2026-08-10"
      },
      {
        id: 2,
        title: "Wild Atlantic Salmon with Charred Asparagus & Lemon Herb Quinoa",
        category: "Dinner",
        servings: 2,
        prepTime: 15,
        cookTime: 20,
        calories: 540,
        protein: 44,
        carbs: 34,
        fat: 24,
        imageUrl: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=500&auto=format&fit=crop&q=80",
        description: "Pan-seared wild salmon fillet seasoned with garlic herbs, accompanied by tender asparagus spears and nutrient-dense organic fluffy quinoa.",
        tags: ["Gluten-Free", "High Protein", "Heart Healthy"],
        ingredients: [
          "2 wild Atlantic salmon fillets (6oz each)",
          "1 bunch tender green asparagus",
          "1 cup cooked tri-color organic quinoa",
          "2 tbsp virgin cold-pressed olive oil",
          "1 fresh lemon, juiced and zested",
          "2 cloves minced garlic",
          "Fresh dill and parsley"
        ],
        instructions: [
          "Pat salmon dry and season generously with sea salt, cracked pepper, and minced garlic.",
          "Heat skillet over medium-high heat with olive oil. Place salmon skin-side down for 4-5 minutes, then flip for 3 minutes until medium tender.",
          "In the same pan, sear trimmed asparagus with lemon juice until vibrant green and tender-crisp.",
          "Plate over warm fluffy quinoa, finish with chopped dill and fresh lemon zest."
        ],
        visibility: "public",
        createdDate: "2026-08-11"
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
        imageUrl: "https://images.unsplash.com/photo-1590301157890-4810ed352733?w=500&auto=format&fit=crop&q=80",
        description: "Thick, velvet acai berry puree blended with organic frozen blueberries, plant milk, crowned with toasted coconut flakes, organic chia seeds, and fresh berries.",
        tags: ["Vegan", "Gluten-Free", "Dairy-Free"],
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
        visibility: "public",
        createdDate: "2026-08-11"
      },
      {
        id: 4,
        title: "Mediterranean Spiced Chickpea & Rainbow Vegetable Buddha Bowl",
        category: "Lunch",
        servings: 2,
        prepTime: 15,
        cookTime: 25,
        calories: 450,
        protein: 18,
        carbs: 62,
        fat: 15,
        imageUrl: "https://images.unsplash.com/photo-1540420773420-3366772f4999?w=500&auto=format&fit=crop&q=80",
        description: "Crunchy oven-roasted cumin chickpeas served with shredded purple cabbage, crisp cucumber, heirloom cherry tomatoes, and velvet lemon tahini garlic dressing.",
        tags: ["Vegan", "Gluten-Free", "Low Carb"],
        ingredients: [
          "1 can organic chickpeas, rinsed and dried",
          "1 tsp ground cumin, smoked paprika, and garlic powder",
          "1 cup shredded red cabbage & baby arugula",
          "1 cup diced Persian cucumbers and cherry tomatoes",
          "3 tbsp whole sesame tahini",
          "Warm water, lemon juice, and minced garlic for dressing"
        ],
        instructions: [
          "Toss dried chickpeas with spices and olive oil. Roast at 400°F (200°C) for 22 minutes until golden crisp.",
          "Whisk tahini with lemon juice, minced garlic, and warm water until velvety smooth.",
          "Assemble bowl with greens, diced vegetables, and warm spiced chickpeas. Drizzle tahini dressing on top."
        ],
        visibility: "private",
        createdDate: "2026-08-12"
      }
    ];

    const DEFAULT_DIET_PLANS = [
      {
        id: 1,
        title: "14-Day Mediterranean Longevity & Heart Wellness Protocol",
        goal: "Heart Healthy",
        duration: 14,
        caloriesPerDay: 1850,
        description: "A clinical-backed nutritional protocol rich in polyphenols, omega-3 fatty acids, vibrant vegetables, extra-virgin olive oil, and clean proteins to reduce systemic inflammation.",
        breakfast: "Overnight oats with chia seeds, blueberries, walnut pieces, and a drizzle of raw honey.",
        lunch: "Greek salad with wild greens, Kalamata olives, grilled oregano chicken breast, and whole-wheat pita.",
        snack: "Raw sprouted almonds and sliced crisp Fuji apples.",
        dinner: "Pan-roasted sea bass with sautéed garlic spinach, roasted sweet potato wedges, and herb salsa.",
        tips: "Use cold-pressed extra virgin olive oil generously. Hydrate with 2.5L filtered water and herbal green tea daily.",
        visibility: "public",
        createdDate: "2026-08-09"
      },
      {
        id: 2,
        title: "21-Day Metabolic Cleanse & Lean Weight Loss Roadmap",
        goal: "Weight Loss",
        duration: 21,
        caloriesPerDay: 1550,
        description: "Calorie-conscious, nutrient-dense meal schedule designed to stimulate sustained fat oxidation while preserving lean muscle mass and stabilizing blood glucose.",
        breakfast: "Spinach, avocado, and free-range egg white scramble with sliced cherry tomatoes.",
        lunch: "Turmeric spiced grilled turkey breast bowl with steamed broccoli and cauliflower rice.",
        snack: "Cucumber slices with organic roasted red pepper hummus.",
        dinner: "Baked wild cod with steamed green beans, lemon garlic sauce, and side garden salad.",
        tips: "Complete all dinner meals at least 3 hours prior to sleep. Incorporate 8,000 to 10,000 daily steps.",
        visibility: "public",
        createdDate: "2026-08-10"
      },
      {
        id: 3,
        title: "High-Protein Clean Bulk & Athletic Performance Plan",
        goal: "Muscle Gain",
        duration: 28,
        caloriesPerDay: 2600,
        description: "Optimized macronutrient ratio (40% Carbs, 35% Protein, 25% Fats) engineered to maximize hypertrophy, athletic recovery, and glycogen replenishment.",
        breakfast: "4 whole eggs with sourdough toast, avocado slices, and high-protein Greek yogurt berry bowl.",
        lunch: "Grass-fed lean ground beef stir fry with jasmine rice, bell peppers, and sesame ginger reduction.",
        snack: "Post-workout whey isolate shake with banana, almond butter, and oat milk.",
        dinner: "Grilled salmon fillet with baked potato, asparagus, and side of mixed roasted root vegetables.",
        tips: "Consume 1.8g to 2.2g of protein per kg of target bodyweight. Prioritize 8 hours of uninterrupted sleep.",
        visibility: "private",
        createdDate: "2026-08-12"
      }
    ];

    const DEFAULT_REVIEWS = [
      {
        id: 1,
        author: "Marcus Chen",
        avatar: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80",
        rating: 5,
        item: "Avocado Sourdough Toast",
        date: "Yesterday",
        comment: "This recipe is now my absolute favorite weekend breakfast! The poaching timing was perfection and the texture was restaurant-grade."
      },
      {
        id: 2,
        author: "Elena Rostova",
        avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80",
        rating: 5,
        item: "14-Day Mediterranean Protocol",
        date: "3 days ago",
        comment: "Down 4 lbs in 10 days while feeling more energized than ever! The meal variety made it effortless to stick with. Thank you Chef Sarah!"
      },
      {
        id: 3,
        author: "David Miller",
        avatar: "https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=100&auto=format&fit=crop&q=80",
        rating: 5,
        item: "Wild Atlantic Salmon with Quinoa",
        date: "5 days ago",
        comment: "The garlic lemon herbs on the salmon were extraordinary. Even my kids who usually dislike fish loved every bite."
      },
      {
        id: 4,
        author: "Sophia Patel",
        avatar: "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=100&auto=format&fit=crop&q=80",
        rating: 4,
        item: "Antioxidant Acai Smoothie Bowl",
        date: "1 week ago",
        comment: "Super refreshing and filling breakfast. I substituted hemp hearts for pumpkin seeds and it was incredible!"
      }
    ];

    // Local Storage synchronization
    function loadState(key, defaultVal) {
      try {
        const item = localStorage.getItem('bitewise_contributor_' + key);
        return item ? JSON.parse(item) : defaultVal;
      } catch (e) {
        return defaultVal;
      }
    }

    function saveState(key, val) {
      try {
        localStorage.setItem('bitewise_contributor_' + key, JSON.stringify(val));
      } catch (e) {}
    }

    let recipes = loadState('recipes', DEFAULT_RECIPES);
    let dietPlans = loadState('diet_plans', DEFAULT_DIET_PLANS);
    let reviews = loadState('reviews', DEFAULT_REVIEWS);
    let activities = loadState('activities', [
      { type: 'recipe', text: 'Published <strong>Avocado Sourdough Toast</strong>', time: '2 hours ago' },
      { type: 'diet', text: 'Created <strong>14-Day Mediterranean Protocol</strong>', time: '1 day ago' },
      { type: 'rating', text: 'Received ★★★★★ rating from <strong>Marcus Chen</strong>', time: '1 day ago' }
    ]);

    let pendingDelete = null; // { type: 'recipe'|'diet', id: 1 }

    /* ========== INITIALIZATION ========== */
    document.addEventListener('DOMContentLoaded', () => {
      renderStats();
      renderRecentActivities();
      renderRecipesTable();
      renderDietPlansTable();
      renderReviews();
      updateBadges();
    });

    /* ========== NAVIGATION ========== */
    function navigateTo(pageId) {
      document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));

      const targetPage = document.getElementById('page-' + pageId);
      if (targetPage) {
        targetPage.classList.add('active');
      }

      const activeNav = document.querySelector(`.nav-item[data-page="${pageId}"]`);
      if (activeNav) {
        activeNav.classList.add('active');
      }

      // Close mobile sidebar if open
      document.getElementById('sidebar').classList.remove('open');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      // Update Topbar Title
      const titleMap = {
        'dashboard': ['Contributor Studio', 'Welcome back! Here is your culinary overview'],
        'recipes': ['My Recipes', 'Manage your published recipes and nutritional data'],
        'diet-plans': ['My Diet Plans', 'Structured daily meal strategies for wellness seekers'],
        'add-recipe': ['Add New Recipe', 'Craft and publish a nutritious recipe for the community'],
        'add-diet-plan': ['Add New Diet Plan', 'Design a goal-tailored wellness meal plan'],
        'ratings': ['Ratings & Reviews', 'Community engagement and seeker star feedback'],
        'profile': ['Contributor Profile', 'Update your personal culinary bio and credentials'],
        'ai-assistant': ['Dietora AI Studio', 'Use Dietora, our free AI chef, to craft, refine, and publish recipes']
      };

      if (titleMap[pageId]) {
        document.getElementById('pageTitle').textContent = titleMap[pageId][0];
        document.getElementById('pageDescription').textContent = titleMap[pageId][1];
      }

      // Close dropdown
      document.getElementById('dropdownMenu').classList.remove('show');
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }

    function toggleDropdown() {
      document.getElementById('dropdownMenu').classList.toggle('show');
    }

    // Close dropdown on outside click
    window.addEventListener('click', (e) => {
      if (!e.target.closest('.dropdown')) {
        document.getElementById('dropdownMenu').classList.remove('show');
      }
    });

    /* ========== STATS & BADGES ========== */
    function updateBadges() {
      document.getElementById('recipeCountBadge').textContent = recipes.length;
      document.getElementById('dietCountBadge').textContent = dietPlans.length;
    }

    function renderStats() {
      const publicRecipes = recipes.filter(r => r.visibility === 'public').length;
      const publicDiets = dietPlans.filter(d => d.visibility === 'public').length;
      const totalRatings = 148;
      const avgRating = "4.9";

      const statsGrid = document.getElementById('statsGrid');
      statsGrid.innerHTML = `
        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-label">Total Recipes</span>
            <div class="stat-icon green"><i class="fas fa-utensil-spoon"></i></div>
          </div>
          <div class="stat-value">${recipes.length}</div>
          <button class="stat-action" onclick="navigateTo('recipes')">
            <span>Manage Collection</span> <i class="fas fa-arrow-right"></i>
          </button>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-label">Diet Plans</span>
            <div class="stat-icon gold"><i class="fas fa-calendar-check"></i></div>
          </div>
          <div class="stat-value">${dietPlans.length}</div>
          <button class="stat-action" onclick="navigateTo('diet-plans')">
            <span>View All Plans</span> <i class="fas fa-arrow-right"></i>
          </button>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-label">Avg Rating</span>
            <div class="stat-icon purple"><i class="fas fa-star"></i></div>
          </div>
          <div class="stat-value">${avgRating} <span style="font-size: 18px; color: var(--accent-gold);">★</span></div>
          <button class="stat-action" onclick="navigateTo('ratings')">
            <span>${totalRatings} Seeker Reviews</span> <i class="fas fa-arrow-right"></i>
          </button>
        </div>

        <div class="stat-card">
          <div class="stat-card-header">
            <span class="stat-label">Public Creations</span>
            <div class="stat-icon blue"><i class="fas fa-globe"></i></div>
          </div>
          <div class="stat-value">${publicRecipes + publicDiets}</div>
          <button class="stat-action" onclick="navigateTo('recipes')">
            <span>Live on Platform</span> <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      `;
    }

    function renderRecentActivities() {
      const container = document.getElementById('recentActivityList');
      if (activities.length === 0) {
        container.innerHTML = `<div style="font-size: 13px; color: var(--gray-muted);">No recent studio activity.</div>`;
        return;
      }

      container.innerHTML = activities.slice(0, 5).map(act => `
        <div class="activity-item">
          <div class="activity-icon ${act.type}">
            <i class="fas ${act.type === 'recipe' ? 'fa-utensils' : (act.type === 'diet' ? 'fa-calendar-alt' : 'fa-star')}"></i>
          </div>
          <div class="activity-info">
            <div class="activity-title">${act.text}</div>
            <div class="activity-meta">${act.time}</div>
          </div>
        </div>
      `).join('');
    }

    function addActivity(type, text) {
      activities.unshift({ type, text, time: 'Just now' });
      saveState('activities', activities);
      renderRecentActivities();
    }

    /* ========== RECIPE TABLE SELECTION, PAGINATION & EXPORT ========== */
    let selectedRecipeIds = new Set();
    let recipeCurrentPage = 1;
    let recipeEntriesPerPage = 10;

    function getFilteredRecipes() {
      const search = (document.getElementById('recipeSearch')?.value || '').toLowerCase().trim();
      const catFilter = document.getElementById('recipeCategoryFilter')?.value || 'all';
      const visFilter = document.getElementById('recipeFilter')?.value || 'all';

      return recipes.filter(r => {
        const matchesSearch = r.title.toLowerCase().includes(search) || 
                              (r.description && r.description.toLowerCase().includes(search)) ||
                              (r.tags && r.tags.some(t => t.toLowerCase().includes(search)));
        const matchesCat = catFilter === 'all' || r.category === catFilter;
        const matchesVis = visFilter === 'all' || r.visibility === visFilter;
        return matchesSearch && matchesCat && matchesVis;
      });
    }

    function onRecipeSearchChange() {
      recipeCurrentPage = 1;
      renderRecipesTable();
    }

    function onRecipeFilterChange() {
      recipeCurrentPage = 1;
      renderRecipesTable();
    }

    function changeRecipeEntriesPerPage() {
      const val = document.getElementById('recipeEntriesPerPage')?.value;
      recipeEntriesPerPage = val === 'all' ? 'all' : parseInt(val, 10);
      recipeCurrentPage = 1;
      renderRecipesTable();
    }

    function toggleSelectRecipe(id, checked) {
      if (checked) {
        selectedRecipeIds.add(id);
      } else {
        selectedRecipeIds.delete(id);
      }
      updateRecipeSelectionUI();
      renderRecipesTable(false);
    }

    function toggleSelectAllRecipes(checked) {
      const filtered = getFilteredRecipes();
      const limit = recipeEntriesPerPage === 'all' ? filtered.length : recipeEntriesPerPage;
      const start = (recipeCurrentPage - 1) * limit;
      const pageItems = filtered.slice(start, start + limit);

      pageItems.forEach(r => {
        if (checked) {
          selectedRecipeIds.add(r.id);
        } else {
          selectedRecipeIds.delete(r.id);
        }
      });
      updateRecipeSelectionUI();
      renderRecipesTable(false);
    }

    function clearRecipeSelection() {
      selectedRecipeIds.clear();
      updateRecipeSelectionUI();
      const selectAll = document.getElementById('selectAllRecipes');
      if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
      }
      renderRecipesTable(false);
    }

    function updateRecipeSelectionUI() {
      const infoBadge = document.getElementById('recipeSelectionInfo');
      const countSpan = document.getElementById('recipeSelectedCount');
      if (infoBadge && countSpan) {
        if (selectedRecipeIds.size > 0) {
          infoBadge.style.display = 'inline-flex';
          countSpan.textContent = selectedRecipeIds.size;
        } else {
          infoBadge.style.display = 'none';
        }
      }
    }

    function renderRecipesTable(updateSelection = true) {
      const filtered = getFilteredRecipes();
      const tbody = document.getElementById('recipesBody');
      const countEl = document.getElementById('recipeCount');
      const paginationEl = document.getElementById('recipePagination');

      if (!tbody || !countEl || !paginationEl) return;

      const totalItems = filtered.length;
      let limit = recipeEntriesPerPage === 'all' ? totalItems : recipeEntriesPerPage;
      if (limit <= 0) limit = 1;

      const totalPages = Math.ceil(totalItems / limit) || 1;
      if (recipeCurrentPage > totalPages) recipeCurrentPage = totalPages;

      const startIdx = (recipeCurrentPage - 1) * limit;
      const endIdx = recipeEntriesPerPage === 'all' ? totalItems : Math.min(startIdx + limit, totalItems);
      const pageItems = filtered.slice(startIdx, endIdx);

      // Update Header select-all checkbox
      const selectAllCheckbox = document.getElementById('selectAllRecipes');
      if (selectAllCheckbox) {
        const visibleSelectedCount = pageItems.filter(r => selectedRecipeIds.has(r.id)).length;
        if (pageItems.length > 0 && visibleSelectedCount === pageItems.length) {
          selectAllCheckbox.checked = true;
          selectAllCheckbox.indeterminate = false;
        } else if (visibleSelectedCount > 0) {
          selectAllCheckbox.checked = false;
          selectAllCheckbox.indeterminate = true;
        } else {
          selectAllCheckbox.checked = false;
          selectAllCheckbox.indeterminate = false;
        }
      }

      if (updateSelection) {
        updateRecipeSelectionUI();
      }

      if (totalItems === 0) {
        countEl.textContent = `Showing 0 recipes`;
      } else {
        countEl.textContent = `Showing ${startIdx + 1} to ${endIdx} of ${totalItems} recipes`;
      }

      if (totalItems === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <i class="fas fa-mortar-pestle"></i>
                <h4>No recipes found</h4>
                <p>Try adjusting your search filters or publish a fresh culinary creation to your collection.</p>
                <button class="btn btn-primary btn-sm" onclick="navigateTo('add-recipe')">
                  <i class="fas fa-plus"></i> Create New Recipe
                </button>
              </div>
            </td>
          </tr>
        `;
        paginationEl.innerHTML = '';
        return;
      }

      tbody.innerHTML = pageItems.map(r => {
        const isSelected = selectedRecipeIds.has(r.id);
        return `
          <tr class="${isSelected ? 'selected-row' : ''}">
            <td style="text-align: center;">
              <input type="checkbox" class="custom-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleSelectRecipe(${r.id}, this.checked)" />
            </td>
            <td>
              <div class="recipe-cell">
                <img src="${r.imageUrl || 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=100&auto=format&fit=crop&q=80'}" alt="${r.title}" class="recipe-table-img" />
                <div>
                  <span class="recipe-table-title">${r.title}</span>
                  <div>
                    ${(r.tags || []).map(t => `<span class="tag-badge">${t}</span>`).join('')}
                  </div>
                </div>
              </div>
            </td>
            <td><span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);">${r.category}</span></td>
            <td class="hide-mobile">${r.prepTime + r.cookTime} mins</td>
            <td class="hide-mobile"><strong>${r.calories}</strong> kcal</td>
            <td>
              <span class="status-badge ${r.visibility}">
                <i class="fas ${r.visibility === 'public' ? 'fa-eye' : 'fa-lock'}"></i>
                ${r.visibility === 'public' ? 'Public' : 'Private'}
              </span>
            </td>
            <td class="hide-mobile">${r.createdDate || 'Recent'}</td>
            <td>
              <button class="action-btn view" onclick="viewRecipeDetails(${r.id})" title="View Full Recipe">
                <i class="fas fa-eye"></i>
              </button>
              <button class="action-btn edit" onclick="editRecipe(${r.id})" title="Edit Recipe">
                <i class="fas fa-pen"></i>
              </button>
              <button class="action-btn toggle" onclick="toggleRecipeVisibility(${r.id})" title="Toggle Visibility">
                <i class="fas fa-exchange-alt"></i>
              </button>
              <button class="action-btn delete" onclick="confirmDeleteItem('recipe', ${r.id}, '${r.title.replace(/'/g, "\\'")}')" title="Delete Recipe">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
      }).join('');

      // Pagination controls
      if (recipeEntriesPerPage === 'all' || totalPages <= 1) {
        paginationEl.innerHTML = '';
      } else {
        let pagesHtml = '';
        pagesHtml += `<button class="page-btn ${recipeCurrentPage === 1 ? 'disabled' : ''}" onclick="goToRecipePage(${recipeCurrentPage - 1})" ${recipeCurrentPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i> Previous</button>`;
        
        for (let p = 1; p <= totalPages; p++) {
          if (p === 1 || p === totalPages || (p >= recipeCurrentPage - 1 && p <= recipeCurrentPage + 1)) {
            pagesHtml += `<button class="page-btn ${p === recipeCurrentPage ? 'active' : ''}" onclick="goToRecipePage(${p})">${p}</button>`;
          } else if (p === recipeCurrentPage - 2 || p === recipeCurrentPage + 2) {
            pagesHtml += `<span style="padding:0 4px; color:var(--gray-muted);">...</span>`;
          }
        }

        pagesHtml += `<button class="page-btn ${recipeCurrentPage === totalPages ? 'disabled' : ''}" onclick="goToRecipePage(${recipeCurrentPage + 1})" ${recipeCurrentPage === totalPages ? 'disabled' : ''}>Next <i class="fas fa-chevron-right"></i></button>`;
        paginationEl.innerHTML = pagesHtml;
      }
    }

    function goToRecipePage(page) {
      const filtered = getFilteredRecipes();
      const limit = recipeEntriesPerPage === 'all' ? filtered.length : recipeEntriesPerPage;
      const totalPages = Math.ceil(filtered.length / limit) || 1;
      if (page >= 1 && page <= totalPages) {
        recipeCurrentPage = page;
        renderRecipesTable(false);
      }
    }

    function toggleRecipeExportMenu(e) {
      e.stopPropagation();
      const menu = document.getElementById('recipeExportMenu');
      if (menu) menu.classList.toggle('show');
    }

    function triggerRecipeExport(format) {
      const menu = document.getElementById('recipeExportMenu');
      if (menu) menu.classList.remove('show');
      exportRecipeData(format);
    }

    function getRecipesForExport() {
      const filtered = getFilteredRecipes();
      if (selectedRecipeIds.size > 0) {
        return filtered.filter(r => selectedRecipeIds.has(r.id));
      }
      return filtered;
    }

    function exportRecipeData(format) {
      const items = getRecipesForExport();
      if (items.length === 0) {
        showToast('No recipes selected or available to export', 'warning');
        return;
      }

      if (format === 'copy') {
        const headers = ["Title", "Category", "Prep/Cook Time", "Calories (kcal)", "Visibility", "Created Date"];
        const rows = items.map(r => [
          r.title,
          r.category,
          `${r.prepTime + r.cookTime} mins`,
          r.calories,
          r.visibility.toUpperCase(),
          r.createdDate || 'Recent'
        ]);
        const text = [headers.join("\t"), ...rows.map(row => row.join("\t"))].join("\n");
        navigator.clipboard.writeText(text).then(() => {
          showToast(`Copied ${items.length} recipes to clipboard!`, 'success');
        });
      } else if (format === 'csv') {
        const headers = ["Title", "Category", "Prep Time (mins)", "Cook Time (mins)", "Calories", "Protein (g)", "Carbs (g)", "Fat (g)", "Visibility", "Created Date"];
        const rows = items.map(r => [
          `"${r.title.replace(/"/g, '""')}"`,
          `"${r.category}"`,
          r.prepTime,
          r.cookTime,
          r.calories,
          r.protein,
          r.carbs,
          r.fat,
          `"${r.visibility}"`,
          `"${r.createdDate || 'Recent'}"`
        ]);
        const csvContent = "data:text/csv;charset=utf-8," + [headers.join(","), ...rows.map(row => row.join(","))].join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `bitewise_recipes_export_${Date.now()}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        showToast(`Exported ${items.length} recipes to CSV`, 'success');
      } else if (format === 'excel') {
        const data = items.map(r => ({
          "Recipe Title": r.title,
          "Category": r.category,
          "Prep Time (mins)": r.prepTime,
          "Cook Time (mins)": r.cookTime,
          "Calories (kcal)": r.calories,
          "Protein (g)": r.protein,
          "Carbs (g)": r.carbs,
          "Fat (g)": r.fat,
          "Visibility": r.visibility.toUpperCase(),
          "Created Date": r.createdDate || 'Recent'
        }));
        const worksheet = XLSX.utils.json_to_sheet(data);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "Recipes");
        XLSX.writeFile(workbook, `bitewise_recipes_export_${Date.now()}.xlsx`);
        showToast(`Exported ${items.length} recipes to Excel`, 'success');
      } else if (format === 'pdf') {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.text("BiteWise Contributor Recipes Collection", 14, 15);
        doc.setFontSize(10);
        doc.text(`Generated on: ${new Date().toLocaleDateString()} | Total Items: ${items.length}`, 14, 22);

        const tableHeaders = [["Title", "Category", "Time", "Calories", "Macros (P/C/F)", "Visibility"]];
        const tableData = items.map(r => [
          r.title,
          r.category,
          `${r.prepTime + r.cookTime}m`,
          `${r.calories} kcal`,
          `${r.protein}g / ${r.carbs}g / ${r.fat}g`,
          r.visibility.toUpperCase()
        ]);

        doc.autoTable({
          head: tableHeaders,
          body: tableData,
          startY: 28,
          theme: 'striped',
          headStyles: { fillColor: [30, 74, 59] }
        });
        doc.save(`bitewise_recipes_export_${Date.now()}.pdf`);
        showToast(`Exported ${items.length} recipes to PDF`, 'success');
      } else if (format === 'print') {
        const printWindow = window.open('', '_blank');
        const printContent = `
          <!DOCTYPE html>
          <html>
          <head>
            <title>Print Recipes - BiteWise</title>
            <style>
              body { font-family: Arial, sans-serif; padding: 20px; color: #1e2a2f; }
              h2 { color: #1e4a3b; }
              table { width: 100%; border-collapse: collapse; margin-top: 15px; }
              th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; font-size: 13px; }
              th { background-color: #fbf9f4; color: #1e4a3b; }
            </style>
          </head>
          <body>
            <h2>BiteWise Contributor Recipes Collection</h2>
            <p>Printed on: ${new Date().toLocaleString()} | Total Items: ${items.length}</p>
            <table>
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Prep/Cook</th>
                  <th>Calories</th>
                  <th>Macros</th>
                  <th>Visibility</th>
                </tr>
              </thead>
              <tbody>
                ${items.map(r => `
                  <tr>
                    <td><strong>${r.title}</strong></td>
                    <td>${r.category}</td>
                    <td>${r.prepTime + r.cookTime} mins</td>
                    <td>${r.calories} kcal</td>
                    <td>${r.protein}g P / ${r.carbs}g C / ${r.fat}g F</td>
                    <td>${r.visibility.toUpperCase()}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
            <script>window.print(); setTimeout(() => window.close(), 1000);<\/script>
          </body>
          </html>
        `;
        printWindow.document.write(printContent);
        printWindow.document.close();
      }
    }

    function toggleRecipeVisibility(id) {
      const recipe = recipes.find(r => r.id === id);
      if (recipe) {
        recipe.visibility = recipe.visibility === 'public' ? 'private' : 'public';
        saveState('recipes', recipes);
        renderRecipesTable();
        renderStats();
        showToast(`Recipe set to ${recipe.visibility}`, 'info');
        addActivity('recipe', `Updated visibility of <strong>${recipe.title}</strong> to ${recipe.visibility}`);
      }
    }

    function viewRecipeDetails(id) {
      const r = recipes.find(item => item.id === id);
      if (!r) return;

      document.getElementById('viewRecipeTitle').textContent = r.title;
      document.getElementById('viewRecipeContent').innerHTML = `
        <img src="${r.imageUrl || 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=600&auto=format&fit=crop&q=80'}" class="detail-hero-img" alt="${r.title}" />
        <p style="font-size: 14.5px; color: var(--charcoal); margin-bottom: 16px;">${r.description || 'No description provided.'}</p>
        
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
          <span class="status-badge ${r.visibility}"><i class="fas ${r.visibility === 'public' ? 'fa-eye' : 'fa-lock'}"></i> ${r.visibility.toUpperCase()}</span>
          <span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);"><i class="fas fa-utensils"></i> ${r.category}</span>
          <span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);"><i class="fas fa-users"></i> ${r.servings} Servings</span>
          <span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);"><i class="fas fa-clock"></i> Prep: ${r.prepTime}m | Cook: ${r.cookTime}m</span>
        </div>

        <div class="nutrition-pills">
          <div class="nutrition-pill">
            <div class="val">${r.calories}</div>
            <div class="lbl">Calories</div>
          </div>
          <div class="nutrition-pill">
            <div class="val">${r.protein}g</div>
            <div class="lbl">Protein</div>
          </div>
          <div class="nutrition-pill">
            <div class="val">${r.carbs}g</div>
            <div class="lbl">Carbs</div>
          </div>
          <div class="nutrition-pill">
            <div class="val">${r.fat}g</div>
            <div class="lbl">Fat</div>
          </div>
        </div>

        <h4 style="font-size: 15px; font-weight: 700; color: var(--primary-deep); margin: 20px 0 10px;">
          <i class="fas fa-carrot" style="color: var(--primary-fresh);"></i> Ingredients (${(r.ingredients || []).length})
        </h4>
        <ul class="detail-list">
          ${(r.ingredients || []).map(ing => `<li><i class="fas fa-check"></i> ${ing}</li>`).join('')}
        </ul>

        <h4 style="font-size: 15px; font-weight: 700; color: var(--primary-deep); margin: 24px 0 12px;">
          <i class="fas fa-list-ol" style="color: var(--primary-fresh);"></i> Preparation Method
        </h4>
        <ol class="step-list">
          ${(r.instructions || []).map(step => `<li>${step}</li>`).join('')}
        </ol>
      `;

      openModal('viewRecipeModal');
    }

    function editRecipe(id) {
      const r = recipes.find(item => item.id === id);
      if (!r) return;

      document.getElementById('recipeEditId').value = r.id;
      document.getElementById('recipeTitle').value = r.title;
      document.getElementById('recipeCategory').value = r.category;
      document.getElementById('recipeServings').value = r.servings || 2;
      document.getElementById('recipeDescription').value = r.description || '';
      document.getElementById('recipePrepTime').value = r.prepTime || 10;
      document.getElementById('recipeCookTime').value = r.cookTime || 15;
      document.getElementById('recipeCalories').value = r.calories || 350;
      document.getElementById('recipeProtein').value = r.protein || 20;
      document.getElementById('recipeCarbs').value = r.carbs || 30;
      document.getElementById('recipeFat').value = r.fat || 12;
      document.getElementById('recipeImageUrl').value = r.imageUrl || '';
      document.getElementById('recipeVisibility').value = r.visibility || 'public';
      updateImagePreview(r.imageUrl || '');

      // Dietary tags
      const tags = r.tags || [];
      document.getElementById('tagKeto').checked = tags.includes('Keto');
      document.getElementById('tagVegan').checked = tags.includes('Vegan');
      document.getElementById('tagHighProtein').checked = tags.includes('High Protein');
      document.getElementById('tagGlutenFree').checked = tags.includes('Gluten-Free');
      document.getElementById('tagLowCarb').checked = tags.includes('Low Carb');
      document.getElementById('tagDairyFree').checked = tags.includes('Dairy-Free');

      // Populate ingredients
      const ingContainer = document.getElementById('ingredientsList');
      ingContainer.innerHTML = '';
      (r.ingredients && r.ingredients.length > 0 ? r.ingredients : ['']).forEach(ing => {
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.innerHTML = `
          <input type="text" class="form-control" value="${ing.replace(/"/g, '&quot;')}" placeholder="e.g. 1 ripe avocado" required />
          <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
        `;
        ingContainer.appendChild(row);
      });

      // Populate instructions
      const insContainer = document.getElementById('instructionsList');
      insContainer.innerHTML = '';
      (r.instructions && r.instructions.length > 0 ? r.instructions : ['']).forEach(step => {
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.innerHTML = `
          <input type="text" class="form-control" value="${step.replace(/"/g, '&quot;')}" placeholder="Step instruction..." required />
          <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
        `;
        insContainer.appendChild(row);
      });

      document.getElementById('saveRecipeBtn').innerHTML = `<i class="fas fa-save"></i> Update Recipe`;
      navigateTo('add-recipe');
    }

    function handleSaveRecipe(e) {
      e.preventDefault();

      const editId = document.getElementById('recipeEditId').value;
      const title = document.getElementById('recipeTitle').value.trim();
      const category = document.getElementById('recipeCategory').value;
      const servings = parseInt(document.getElementById('recipeServings').value) || 2;
      const description = document.getElementById('recipeDescription').value.trim();
      const prepTime = parseInt(document.getElementById('recipePrepTime').value) || 0;
      const cookTime = parseInt(document.getElementById('recipeCookTime').value) || 0;
      const calories = parseInt(document.getElementById('recipeCalories').value) || 0;
      const protein = parseInt(document.getElementById('recipeProtein').value) || 0;
      const carbs = parseInt(document.getElementById('recipeCarbs').value) || 0;
      const fat = parseInt(document.getElementById('recipeFat').value) || 0;
      const imageUrl = document.getElementById('recipeImageUrl').value.trim() || 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=500&auto=format&fit=crop&q=80';
      const visibility = document.getElementById('recipeVisibility').value;

      // Collect tags
      const tags = [];
      if (document.getElementById('tagKeto').checked) tags.push('Keto');
      if (document.getElementById('tagVegan').checked) tags.push('Vegan');
      if (document.getElementById('tagHighProtein').checked) tags.push('High Protein');
      if (document.getElementById('tagGlutenFree').checked) tags.push('Gluten-Free');
      if (document.getElementById('tagLowCarb').checked) tags.push('Low Carb');
      if (document.getElementById('tagDairyFree').checked) tags.push('Dairy-Free');

      // Collect ingredients
      const ingredients = [];
      document.querySelectorAll('#ingredientsList input').forEach(inp => {
        if (inp.value.trim()) ingredients.push(inp.value.trim());
      });

      // Collect instructions
      const instructions = [];
      document.querySelectorAll('#instructionsList input').forEach(inp => {
        if (inp.value.trim()) instructions.push(inp.value.trim());
      });

      if (ingredients.length === 0) {
        showToast('Please add at least one ingredient', 'warning');
        return;
      }
      if (instructions.length === 0) {
        showToast('Please add at least one preparation step', 'warning');
        return;
      }

      if (editId) {
        // Update
        const idx = recipes.findIndex(r => r.id === parseInt(editId));
        if (idx !== -1) {
          recipes[idx] = {
            ...recipes[idx],
            title, category, servings, description,
            prepTime, cookTime, calories, protein, carbs, fat,
            imageUrl, visibility, tags, ingredients, instructions
          };
          showToast('Recipe successfully updated!', 'success');
          addActivity('recipe', `Updated recipe <strong>${title}</strong>`);
        }
      } else {
        // Create new
        const newRecipe = {
          id: Date.now(),
          title, category, servings, description,
          prepTime, cookTime, calories, protein, carbs, fat,
          imageUrl, visibility, tags, ingredients, instructions,
          createdDate: new Date().toISOString().split('T')[0]
        };
        recipes.unshift(newRecipe);
        showToast('Recipe successfully published!', 'success');
        addActivity('recipe', `Published new recipe <strong>${title}</strong>`);
      }

      saveState('recipes', recipes);
      renderRecipesTable();
      renderStats();
      updateBadges();

      // Reset form
      document.getElementById('recipeForm').reset();
      document.getElementById('recipeEditId').value = '';
      document.getElementById('saveRecipeBtn').innerHTML = `<i class="fas fa-check-circle"></i> Save Recipe`;
      updateImagePreview('');
      navigateTo('recipes');
    }

    function addIngredientRow() {
      const container = document.getElementById('ingredientsList');
      const row = document.createElement('div');
      row.className = 'dynamic-row';
      row.innerHTML = `
        <input type="text" class="form-control" placeholder="e.g. 1 tbsp fresh lemon juice" required />
        <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
      `;
      container.appendChild(row);
      row.querySelector('input').focus();
    }

    function addInstructionRow() {
      const container = document.getElementById('instructionsList');
      const row = document.createElement('div');
      row.className = 'dynamic-row';
      row.innerHTML = `
        <input type="text" class="form-control" placeholder="Next step description..." required />
        <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
      `;
      container.appendChild(row);
      row.querySelector('input').focus();
    }

    function removeDynamicRow(btn) {
      const row = btn.closest('.dynamic-row');
      const parent = row.parentElement;
      if (parent.children.length > 1) {
        row.remove();
      } else {
        showToast('At least one row is required', 'warning');
      }
    }

    function updateImagePreview(url) {
      const box = document.getElementById('imagePreviewBox');
      if (url && url.startsWith('http')) {
        box.innerHTML = `<img src="${url}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=500&auto=format&fit=crop&q=80'" alt="Preview" />`;
      } else {
        box.innerHTML = `
          <div class="image-preview-placeholder">
            <i class="fas fa-camera-retro"></i>
            <span>Photo Preview</span>
          </div>
        `;
      }
    }

    /* ========== DIET PLANS TABLE SELECTION, PAGINATION & EXPORT ========== */
    let selectedDietIds = new Set();
    let dietCurrentPage = 1;
    let dietEntriesPerPage = 10;

    function getFilteredDietPlans() {
      const search = (document.getElementById('dietSearch')?.value || '').toLowerCase().trim();
      const goalFilter = document.getElementById('dietGoalFilter')?.value || 'all';
      const visFilter = document.getElementById('dietFilter')?.value || 'all';

      return dietPlans.filter(d => {
        const matchesSearch = d.title.toLowerCase().includes(search) || 
                              (d.description && d.description.toLowerCase().includes(search));
        const matchesGoal = goalFilter === 'all' || d.goal === goalFilter;
        const matchesVis = visFilter === 'all' || d.visibility === visFilter;
        return matchesSearch && matchesGoal && matchesVis;
      });
    }

    function onDietSearchChange() {
      dietCurrentPage = 1;
      renderDietPlansTable();
    }

    function onDietFilterChange() {
      dietCurrentPage = 1;
      renderDietPlansTable();
    }

    function changeDietEntriesPerPage() {
      const val = document.getElementById('dietEntriesPerPage')?.value;
      dietEntriesPerPage = val === 'all' ? 'all' : parseInt(val, 10);
      dietCurrentPage = 1;
      renderDietPlansTable();
    }

    function toggleSelectDiet(id, checked) {
      if (checked) {
        selectedDietIds.add(id);
      } else {
        selectedDietIds.delete(id);
      }
      updateDietSelectionUI();
      renderDietPlansTable(false);
    }

    function toggleSelectAllDiets(checked) {
      const filtered = getFilteredDietPlans();
      const limit = dietEntriesPerPage === 'all' ? filtered.length : dietEntriesPerPage;
      const start = (dietCurrentPage - 1) * limit;
      const pageItems = filtered.slice(start, start + limit);

      pageItems.forEach(d => {
        if (checked) {
          selectedDietIds.add(d.id);
        } else {
          selectedDietIds.delete(d.id);
        }
      });
      updateDietSelectionUI();
      renderDietPlansTable(false);
    }

    function clearDietSelection() {
      selectedDietIds.clear();
      updateDietSelectionUI();
      const selectAll = document.getElementById('selectAllDiets');
      if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
      }
      renderDietPlansTable(false);
    }

    function updateDietSelectionUI() {
      const infoBadge = document.getElementById('dietSelectionInfo');
      const countSpan = document.getElementById('dietSelectedCount');
      if (infoBadge && countSpan) {
        if (selectedDietIds.size > 0) {
          infoBadge.style.display = 'inline-flex';
          countSpan.textContent = selectedDietIds.size;
        } else {
          infoBadge.style.display = 'none';
        }
      }
    }

    function renderDietPlansTable(updateSelection = true) {
      const filtered = getFilteredDietPlans();
      const tbody = document.getElementById('dietPlansBody');
      const countEl = document.getElementById('dietCount');
      const paginationEl = document.getElementById('dietPagination');

      if (!tbody || !countEl || !paginationEl) return;

      const totalItems = filtered.length;
      let limit = dietEntriesPerPage === 'all' ? totalItems : dietEntriesPerPage;
      if (limit <= 0) limit = 1;

      const totalPages = Math.ceil(totalItems / limit) || 1;
      if (dietCurrentPage > totalPages) dietCurrentPage = totalPages;

      const startIdx = (dietCurrentPage - 1) * limit;
      const endIdx = dietEntriesPerPage === 'all' ? totalItems : Math.min(startIdx + limit, totalItems);
      const pageItems = filtered.slice(startIdx, endIdx);

      // Update Header select-all checkbox
      const selectAllCheckbox = document.getElementById('selectAllDiets');
      if (selectAllCheckbox) {
        const visibleSelectedCount = pageItems.filter(d => selectedDietIds.has(d.id)).length;
        if (pageItems.length > 0 && visibleSelectedCount === pageItems.length) {
          selectAllCheckbox.checked = true;
          selectAllCheckbox.indeterminate = false;
        } else if (visibleSelectedCount > 0) {
          selectAllCheckbox.checked = false;
          selectAllCheckbox.indeterminate = true;
        } else {
          selectAllCheckbox.checked = false;
          selectAllCheckbox.indeterminate = false;
        }
      }

      if (updateSelection) {
        updateDietSelectionUI();
      }

      if (totalItems === 0) {
        countEl.textContent = `Showing 0 diet plans`;
      } else {
        countEl.textContent = `Showing ${startIdx + 1} to ${endIdx} of ${totalItems} diet plans`;
      }

      if (totalItems === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <i class="fas fa-calendar-check"></i>
                <h4>No diet plans found</h4>
                <p>Design a nutrition protocol to help seekers reach their fitness, keto, or heart health goals.</p>
                <button class="btn btn-primary btn-sm" onclick="navigateTo('add-diet-plan')">
                  <i class="fas fa-plus"></i> Create Diet Plan
                </button>
              </div>
            </td>
          </tr>
        `;
        paginationEl.innerHTML = '';
        return;
      }

      tbody.innerHTML = pageItems.map(d => {
        const isSelected = selectedDietIds.has(d.id);
        return `
          <tr class="${isSelected ? 'selected-row' : ''}">
            <td style="text-align: center;">
              <input type="checkbox" class="custom-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleSelectDiet(${d.id}, this.checked)" />
            </td>
            <td>
              <strong style="color: var(--primary-deep); font-size: 14.5px;">${d.title}</strong>
            </td>
            <td><span class="status-badge" style="background: var(--accent-gold-light); color: #946c1c;">${d.goal}</span></td>
            <td class="hide-mobile"><i class="fas fa-calendar-day" style="color: var(--gray-muted);"></i> ${d.duration} Days</td>
            <td class="hide-mobile"><strong>${d.caloriesPerDay || '1800'}</strong> kcal</td>
            <td>
              <span class="status-badge ${d.visibility}">
                <i class="fas ${d.visibility === 'public' ? 'fa-eye' : 'fa-lock'}"></i>
                ${d.visibility === 'public' ? 'Public' : 'Private'}
              </span>
            </td>
            <td class="hide-mobile">${d.createdDate || 'Recent'}</td>
            <td>
              <button class="action-btn view" onclick="viewDietDetails(${d.id})" title="View Diet Details">
                <i class="fas fa-eye"></i>
              </button>
              <button class="action-btn edit" onclick="editDietPlan(${d.id})" title="Edit Plan">
                <i class="fas fa-pen"></i>
              </button>
              <button class="action-btn toggle" onclick="toggleDietVisibility(${d.id})" title="Toggle Visibility">
                <i class="fas fa-exchange-alt"></i>
              </button>
              <button class="action-btn delete" onclick="confirmDeleteItem('diet', ${d.id}, '${d.title.replace(/'/g, "\\'")}')" title="Delete Plan">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
      }).join('');

      // Pagination controls
      if (dietEntriesPerPage === 'all' || totalPages <= 1) {
        paginationEl.innerHTML = '';
      } else {
        let pagesHtml = '';
        pagesHtml += `<button class="page-btn ${dietCurrentPage === 1 ? 'disabled' : ''}" onclick="goToDietPage(${dietCurrentPage - 1})" ${dietCurrentPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i> Previous</button>`;
        
        for (let p = 1; p <= totalPages; p++) {
          if (p === 1 || p === totalPages || (p >= dietCurrentPage - 1 && p <= dietCurrentPage + 1)) {
            pagesHtml += `<button class="page-btn ${p === dietCurrentPage ? 'active' : ''}" onclick="goToDietPage(${p})">${p}</button>`;
          } else if (p === dietCurrentPage - 2 || p === dietCurrentPage + 2) {
            pagesHtml += `<span style="padding:0 4px; color:var(--gray-muted);">...</span>`;
          }
        }

        pagesHtml += `<button class="page-btn ${dietCurrentPage === totalPages ? 'disabled' : ''}" onclick="goToDietPage(${dietCurrentPage + 1})" ${dietCurrentPage === totalPages ? 'disabled' : ''}>Next <i class="fas fa-chevron-right"></i></button>`;
        paginationEl.innerHTML = pagesHtml;
      }
    }

    function goToDietPage(page) {
      const filtered = getFilteredDietPlans();
      const limit = dietEntriesPerPage === 'all' ? filtered.length : dietEntriesPerPage;
      const totalPages = Math.ceil(filtered.length / limit) || 1;
      if (page >= 1 && page <= totalPages) {
        dietCurrentPage = page;
        renderDietPlansTable(false);
      }
    }

    function toggleDietExportMenu(e) {
      e.stopPropagation();
      const menu = document.getElementById('dietExportMenu');
      if (menu) menu.classList.toggle('show');
    }

    function triggerDietExport(format) {
      const menu = document.getElementById('dietExportMenu');
      if (menu) menu.classList.remove('show');
      exportDietData(format);
    }

    function getDietPlansForExport() {
      const filtered = getFilteredDietPlans();
      if (selectedDietIds.size > 0) {
        return filtered.filter(d => selectedDietIds.has(d.id));
      }
      return filtered;
    }

    function exportDietData(format) {
      const items = getDietPlansForExport();
      if (items.length === 0) {
        showToast('No diet plans selected or available to export', 'warning');
        return;
      }

      if (format === 'copy') {
        const headers = ["Title", "Goal Category", "Duration (Days)", "Calories/Day (kcal)", "Visibility", "Created Date"];
        const rows = items.map(d => [
          d.title,
          d.goal,
          `${d.duration} Days`,
          d.caloriesPerDay || '1800',
          d.visibility.toUpperCase(),
          d.createdDate || 'Recent'
        ]);
        const text = [headers.join("\t"), ...rows.map(row => row.join("\t"))].join("\n");
        navigator.clipboard.writeText(text).then(() => {
          showToast(`Copied ${items.length} diet plans to clipboard!`, 'success');
        });
      } else if (format === 'csv') {
        const headers = ["Title", "Goal Category", "Duration (Days)", "Calories Per Day", "Visibility", "Created Date"];
        const rows = items.map(d => [
          `"${d.title.replace(/"/g, '""')}"`,
          `"${d.goal}"`,
          d.duration,
          d.caloriesPerDay || 1800,
          `"${d.visibility}"`,
          `"${d.createdDate || 'Recent'}"`
        ]);
        const csvContent = "data:text/csv;charset=utf-8," + [headers.join(","), ...rows.map(row => row.join(","))].join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `bitewise_diet_plans_export_${Date.now()}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        showToast(`Exported ${items.length} diet plans to CSV`, 'success');
      } else if (format === 'excel') {
        const data = items.map(d => ({
          "Plan Title": d.title,
          "Goal Category": d.goal,
          "Duration (Days)": d.duration,
          "Calories / Day (kcal)": d.caloriesPerDay || 1800,
          "Visibility": d.visibility.toUpperCase(),
          "Created Date": d.createdDate || 'Recent'
        }));
        const worksheet = XLSX.utils.json_to_sheet(data);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "Diet Plans");
        XLSX.writeFile(workbook, `bitewise_diet_plans_export_${Date.now()}.xlsx`);
        showToast(`Exported ${items.length} diet plans to Excel`, 'success');
      } else if (format === 'pdf') {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.text("BiteWise Contributor Diet Plans Collection", 14, 15);
        doc.setFontSize(10);
        doc.text(`Generated on: ${new Date().toLocaleDateString()} | Total Items: ${items.length}`, 14, 22);

        const tableHeaders = [["Plan Title", "Goal Category", "Duration", "Calories/Day", "Visibility"]];
        const tableData = items.map(d => [
          d.title,
          d.goal,
          `${d.duration} Days`,
          `${d.caloriesPerDay || '1800'} kcal`,
          d.visibility.toUpperCase()
        ]);

        doc.autoTable({
          head: tableHeaders,
          body: tableData,
          startY: 28,
          theme: 'striped',
          headStyles: { fillColor: [30, 74, 59] }
        });
        doc.save(`bitewise_diet_plans_export_${Date.now()}.pdf`);
        showToast(`Exported ${items.length} diet plans to PDF`, 'success');
      } else if (format === 'print') {
        const printWindow = window.open('', '_blank');
        const printContent = `
          <!DOCTYPE html>
          <html>
          <head>
            <title>Print Diet Plans - BiteWise</title>
            <style>
              body { font-family: Arial, sans-serif; padding: 20px; color: #1e2a2f; }
              h2 { color: #1e4a3b; }
              table { width: 100%; border-collapse: collapse; margin-top: 15px; }
              th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; font-size: 13px; }
              th { background-color: #fbf9f4; color: #1e4a3b; }
            </style>
          </head>
          <body>
            <h2>BiteWise Contributor Diet Plans Collection</h2>
            <p>Printed on: ${new Date().toLocaleString()} | Total Items: ${items.length}</p>
            <table>
              <thead>
                <tr>
                  <th>Plan Title</th>
                  <th>Goal Category</th>
                  <th>Duration</th>
                  <th>Calories/Day</th>
                  <th>Visibility</th>
                </tr>
              </thead>
              <tbody>
                ${items.map(d => `
                  <tr>
                    <td><strong>${d.title}</strong></td>
                    <td>${d.goal}</td>
                    <td>${d.duration} Days</td>
                    <td>${d.caloriesPerDay || '1800'} kcal</td>
                    <td>${d.visibility.toUpperCase()}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
            <script>window.print(); setTimeout(() => window.close(), 1000);<\/script>
          </body>
          </html>
        `;
        printWindow.document.write(printContent);
        printWindow.document.close();
      }
    }

    // Window click listener to close export dropdown menus
    window.addEventListener('click', (e) => {
      if (!e.target.closest('#recipeExportDropdown')) {
        const recipeMenu = document.getElementById('recipeExportMenu');
        if (recipeMenu) recipeMenu.classList.remove('show');
      }
      if (!e.target.closest('#dietExportDropdown')) {
        const dietMenu = document.getElementById('dietExportMenu');
        if (dietMenu) dietMenu.classList.remove('show');
      }
    });

    function toggleDietVisibility(id) {
      const plan = dietPlans.find(d => d.id === id);
      if (plan) {
        plan.visibility = plan.visibility === 'public' ? 'private' : 'public';
        saveState('diet_plans', dietPlans);
        renderDietPlansTable();
        renderStats();
        showToast(`Diet plan set to ${plan.visibility}`, 'info');
        addActivity('diet', `Updated visibility of <strong>${plan.title}</strong> to ${plan.visibility}`);
      }
    }

    function viewDietDetails(id) {
      const d = dietPlans.find(item => item.id === id);
      if (!d) return;

      document.getElementById('viewDietTitle').textContent = d.title;
      document.getElementById('viewDietContent').innerHTML = `
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
          <span class="status-badge ${d.visibility}"><i class="fas ${d.visibility === 'public' ? 'fa-eye' : 'fa-lock'}"></i> ${d.visibility.toUpperCase()}</span>
          <span class="status-badge" style="background: var(--accent-gold-light); color: #946c1c;"><i class="fas fa-bullseye"></i> ${d.goal}</span>
          <span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);"><i class="fas fa-clock"></i> ${d.duration} Days</span>
          <span class="status-badge" style="background: var(--cream-dark); color: var(--charcoal);"><i class="fas fa-fire"></i> ~${d.caloriesPerDay} kcal/day</span>
        </div>

        <p style="font-size: 14.5px; color: var(--charcoal); margin-bottom: 20px; line-height: 1.6;">${d.description || 'No description provided.'}</p>

        <h4 style="font-size: 16px; font-weight: 700; color: var(--primary-deep); margin-bottom: 12px;">
          <i class="fas fa-utensils" style="color: var(--accent-gold);"></i> Standard Daily Meal Breakdown
        </h4>

        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
          <div style="padding: 12px 16px; background: var(--cream); border-radius: 12px; border: 1px solid var(--gray-light);">
            <strong style="color: var(--primary-deep); display: block; font-size: 13px; text-transform: uppercase;">🌅 Breakfast</strong>
            <span style="font-size: 14px;">${d.breakfast || 'N/A'}</span>
          </div>
          <div style="padding: 12px 16px; background: var(--cream); border-radius: 12px; border: 1px solid var(--gray-light);">
            <strong style="color: var(--primary-deep); display: block; font-size: 13px; text-transform: uppercase;">☀️ Lunch</strong>
            <span style="font-size: 14px;">${d.lunch || 'N/A'}</span>
          </div>
          <div style="padding: 12px 16px; background: var(--cream); border-radius: 12px; border: 1px solid var(--gray-light);">
            <strong style="color: var(--primary-deep); display: block; font-size: 13px; text-transform: uppercase;">🍎 Afternoon Snack</strong>
            <span style="font-size: 14px;">${d.snack || 'N/A'}</span>
          </div>
          <div style="padding: 12px 16px; background: var(--cream); border-radius: 12px; border: 1px solid var(--gray-light);">
            <strong style="color: var(--primary-deep); display: block; font-size: 13px; text-transform: uppercase;">🌙 Dinner</strong>
            <span style="font-size: 14px;">${d.dinner || 'N/A'}</span>
          </div>
        </div>

        <h4 style="font-size: 15px; font-weight: 700; color: var(--primary-deep); margin-bottom: 8px;">
          <i class="fas fa-heart" style="color: var(--danger);"></i> Lifestyle & Hydration Advice
        </h4>
        <p style="font-size: 13.5px; color: var(--gray-muted); line-height: 1.6; background: var(--cream); padding: 12px 16px; border-radius: 12px;">
          ${d.tips || 'Drink at least 2.5 liters of water daily and maintain 7-8 hours of sleep.'}
        </p>
      `;

      openModal('viewDietModal');
    }

    function editDietPlan(id) {
      const d = dietPlans.find(item => item.id === id);
      if (!d) return;

      document.getElementById('dietEditId').value = d.id;
      document.getElementById('dietTitle').value = d.title;
      document.getElementById('dietGoal').value = d.goal;
      document.getElementById('dietDuration').value = d.duration || 14;
      document.getElementById('dietCalories').value = d.caloriesPerDay || 1800;
      document.getElementById('dietDescription').value = d.description || '';
      document.getElementById('dietBreakfast').value = d.breakfast || '';
      document.getElementById('dietLunch').value = d.lunch || '';
      document.getElementById('dietSnack').value = d.snack || '';
      document.getElementById('dietDinner').value = d.dinner || '';
      document.getElementById('dietTips').value = d.tips || '';
      document.getElementById('dietVisibility').value = d.visibility || 'public';

      document.getElementById('saveDietBtn').innerHTML = `<i class="fas fa-save"></i> Update Diet Plan`;
      navigateTo('add-diet-plan');
    }

    function handleSaveDietPlan(e) {
      e.preventDefault();

      const editId = document.getElementById('dietEditId').value;
      const title = document.getElementById('dietTitle').value.trim();
      const goal = document.getElementById('dietGoal').value;
      const duration = parseInt(document.getElementById('dietDuration').value) || 14;
      const caloriesPerDay = parseInt(document.getElementById('dietCalories').value) || 1800;
      const description = document.getElementById('dietDescription').value.trim();
      const breakfast = document.getElementById('dietBreakfast').value.trim();
      const lunch = document.getElementById('dietLunch').value.trim();
      const snack = document.getElementById('dietSnack').value.trim();
      const dinner = document.getElementById('dietDinner').value.trim();
      const tips = document.getElementById('dietTips').value.trim();
      const visibility = document.getElementById('dietVisibility').value;

      if (editId) {
        const idx = dietPlans.findIndex(d => d.id === parseInt(editId));
        if (idx !== -1) {
          dietPlans[idx] = {
            ...dietPlans[idx],
            title, goal, duration, caloriesPerDay, description,
            breakfast, lunch, snack, dinner, tips, visibility
          };
          showToast('Diet plan updated successfully!', 'success');
          addActivity('diet', `Updated diet plan <strong>${title}</strong>`);
        }
      } else {
        const newPlan = {
          id: Date.now(),
          title, goal, duration, caloriesPerDay, description,
          breakfast, lunch, snack, dinner, tips, visibility,
          createdDate: new Date().toISOString().split('T')[0]
        };
        dietPlans.unshift(newPlan);
        showToast('Diet plan published successfully!', 'success');
        addActivity('diet', `Published new diet plan <strong>${title}</strong>`);
      }

      saveState('diet_plans', dietPlans);
      renderDietPlansTable();
      renderStats();
      updateBadges();

      document.getElementById('dietPlanForm').reset();
      document.getElementById('dietEditId').value = '';
      document.getElementById('saveDietBtn').innerHTML = `<i class="fas fa-check-circle"></i> Save Diet Plan`;
      navigateTo('diet-plans');
    }

    /* ========== DELETE CONFIRMATION ========== */
    function confirmDeleteItem(type, id, name) {
      pendingDelete = { type, id };
      document.getElementById('deleteConfirmMessage').innerHTML = `Are you sure you want to delete <strong>"${name}"</strong>? This action cannot be undone.`;
      
      const confirmBtn = document.getElementById('confirmDeleteBtn');
      confirmBtn.onclick = executeDelete;
      
      openModal('confirmDeleteModal');
    }

    function executeDelete() {
      if (!pendingDelete) return;

      if (pendingDelete.type === 'recipe') {
        recipes = recipes.filter(r => r.id !== pendingDelete.id);
        saveState('recipes', recipes);
        renderRecipesTable();
        showToast('Recipe deleted successfully', 'danger');
      } else if (pendingDelete.type === 'diet') {
        dietPlans = dietPlans.filter(d => d.id !== pendingDelete.id);
        saveState('diet_plans', dietPlans);
        renderDietPlansTable();
        showToast('Diet plan deleted successfully', 'danger');
      }

      renderStats();
      updateBadges();
      closeModal('confirmDeleteModal');
      pendingDelete = null;
    }

    /* ========== REVIEWS & RATINGS ========== */
    function renderReviews() {
      const grid = document.getElementById('reviewsGrid');
      grid.innerHTML = reviews.map(r => `
        <div class="review-card">
          <div class="review-header">
            <div class="reviewer-info">
              <img src="${r.avatar}" class="reviewer-avatar" alt="${r.author}" />
              <div>
                <div class="reviewer-name">${r.author}</div>
                <div class="review-date">${r.date}</div>
              </div>
            </div>
            <div class="review-stars">
              ${'★'.repeat(r.rating)}${'☆'.repeat(5 - r.rating)}
            </div>
          </div>
          <div class="review-item-tag">
            <i class="fas fa-bookmark"></i> ${r.item}
          </div>
          <div class="review-comment">"${r.comment}"</div>
        </div>
      `).join('');
    }

    /* ========== PROFILE UPDATE ========== */
    function handleSaveProfile(e) {
      e.preventDefault();
      const name = document.getElementById('profileName').value.trim();
      const email = document.getElementById('profileEmail').value.trim();
      const specialty = document.getElementById('profileSpecialty').value.trim();
      const avatar = document.getElementById('profileAvatar').value.trim();

      document.getElementById('sidebarName').textContent = name;
      document.getElementById('sidebarEmail').textContent = email;
      document.getElementById('topbarName').textContent = name;
      document.getElementById('profileNameDisplay').textContent = name;
      document.getElementById('profileSpecialtyDisplay').textContent = specialty;
      
      if (avatar) {
        document.getElementById('sidebarAvatar').src = avatar;
        document.getElementById('topbarAvatar').src = avatar;
        document.getElementById('profileAvatarPreview').src = avatar;
      }

      showToast('Profile information updated successfully!', 'success');
      addActivity('recipe', `Updated creator profile credentials`);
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
        danger: 'fa-trash-alt',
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

    function toggleContributorPassword(inputId, btn) {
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
      openModal('contributorDeleteModal');
    @endif

    /* ========== AI RECIPE AGENT INTEGRATION (CONTRIBUTOR STUDIO) ========== */
    let studioLastAiRecipe = null;

    window.getBiteWiseRecipesContext = function () {
      return recipes;
    };

    window.onAiSelectRecipe = function (recipe) {
      if (recipe && recipe.id && recipes.some(r => r.id === recipe.id)) {
        viewRecipeDetails(recipe.id);
      }
    };

    window.onAiFillContributorForm = function (recipe) {
      if (!recipe) return;
      document.getElementById('recipeEditId').value = '';
      document.getElementById('recipeTitle').value = recipe.title || '';
      document.getElementById('recipeCategory').value = ['Breakfast', 'Lunch', 'Dinner', 'Snack', 'Dessert'].includes(recipe.category) ? recipe.category : 'Dinner';
      document.getElementById('recipeServings').value = recipe.servings || 2;
      document.getElementById('recipeDescription').value = recipe.description || '';
      document.getElementById('recipePrepTime').value = recipe.prepTime ?? 10;
      document.getElementById('recipeCookTime').value = recipe.cookTime ?? 15;
      document.getElementById('recipeCalories').value = recipe.calories ?? 380;
      document.getElementById('recipeProtein').value = recipe.protein ?? 22;
      document.getElementById('recipeCarbs').value = recipe.carbs ?? 30;
      document.getElementById('recipeFat').value = recipe.fat ?? 12;
      document.getElementById('recipeImageUrl').value = recipe.imageUrl || '';
      document.getElementById('recipeVisibility').value = recipe.visibility || 'public';
      updateImagePreview(recipe.imageUrl || '');

      const tags = recipe.tags || [];
      document.getElementById('tagKeto').checked = tags.includes('Keto');
      document.getElementById('tagVegan').checked = tags.includes('Vegan');
      document.getElementById('tagHighProtein').checked = tags.includes('High Protein');
      document.getElementById('tagGlutenFree').checked = tags.includes('Gluten-Free');
      document.getElementById('tagLowCarb').checked = tags.includes('Low Carb');
      document.getElementById('tagDairyFree').checked = tags.includes('Dairy-Free');

      const ingContainer = document.getElementById('ingredientsList');
      ingContainer.innerHTML = '';
      const ingredients = (recipe.ingredients && recipe.ingredients.length > 0) ? recipe.ingredients : ['1 cup primary ingredient'];
      ingredients.forEach(ing => {
        const text = typeof ing === 'object' ? `${ing.amount ?? ''} ${ing.unit ?? ''} ${ing.name ?? ''}`.trim() : String(ing);
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.innerHTML = `
          <input type="text" class="form-control" value="${text.replace(/"/g, '&quot;')}" required />
          <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
        `;
        ingContainer.appendChild(row);
      });

      const insContainer = document.getElementById('instructionsList');
      insContainer.innerHTML = '';
      const instructions = (recipe.instructions && recipe.instructions.length > 0) ? recipe.instructions : ['Prepare and serve warm.'];
      instructions.forEach(step => {
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.innerHTML = `
          <input type="text" class="form-control" value="${String(step).replace(/"/g, '&quot;')}" required />
          <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-trash"></i></button>
        `;
        insContainer.appendChild(row);
      });

      document.getElementById('saveRecipeBtn').innerHTML = '<i class="fas fa-check-circle"></i> Save Recipe';
      navigateTo('add-recipe');
      showToast('AI recipe loaded into Add Recipe form! Review & save when ready.', 'success');
    };

    window.onAiPublishContributorRecipe = function (recipe) {
      if (!recipe) return;
      const newRecipe = {
        id: Date.now(),
        title: recipe.title || 'AI Crafted Recipe',
        category: ['Breakfast', 'Lunch', 'Dinner', 'Snack', 'Dessert'].includes(recipe.category) ? recipe.category : 'Dinner',
        servings: parseInt(recipe.servings) || 2,
        description: recipe.description || 'Crafted with Dietora AI.',
        prepTime: parseInt(recipe.prepTime) || 10,
        cookTime: parseInt(recipe.cookTime) || 15,
        calories: parseInt(recipe.calories) || 380,
        protein: parseInt(recipe.protein) || 22,
        carbs: parseInt(recipe.carbs) || 30,
        fat: parseInt(recipe.fat) || 12,
        imageUrl: recipe.imageUrl || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80',
        visibility: 'public',
        tags: Array.isArray(recipe.tags) ? recipe.tags : [],
        ingredients: Array.isArray(recipe.ingredients) ? recipe.ingredients : [],
        instructions: Array.isArray(recipe.instructions) ? recipe.instructions : [],
        createdDate: new Date().toISOString().split('T')[0]
      };

      recipes.unshift(newRecipe);
      saveState('recipes', recipes);
      renderRecipesTable();
      renderStats();
      updateBadges();
      addActivity('recipe', `Published AI-crafted recipe <strong>${newRecipe.title}</strong>`);
      showToast(`"${newRecipe.title}" added to My Recipes!`, 'success');
      navigateTo('recipes');
    };

    function setStudioAiExample(text) {
      const el = document.getElementById('studioAiPrompt');
      if (el) el.value = text;
    }

    async function callContributorAiEndpoint(payload) {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const resp = await fetch(@json(route('ai-agent.chat')), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify(payload)
      });
      const json = await resp.json();
      if (!resp.ok || !json.success) {
        throw new Error('AI request failed');
      }
      return json.data;
    }

    async function generateInlineAiRecipe() {
      const promptInp = document.getElementById('inlineAiRecipePrompt');
      const btn = document.getElementById('inlineAiFillBtn');
      const prompt = (promptInp?.value || '').trim();
      if (!prompt) {
        showToast('Enter a short recipe idea first (e.g. "Keto salmon bowl")', 'warning');
        promptInp?.focus();
        return;
      }

      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Crafting...';
      try {
        const data = await callContributorAiEndpoint({
          message: prompt,
          mode: 'create'
        });
        if (data.generated_recipe) {
          window.onAiFillContributorForm(data.generated_recipe);
        }
      } catch (e) {
        showToast('Could not generate recipe right now.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-magic"></i> Generate with Dietora';
      }
    }

    async function generateStudioAiRecipe() {
      const promptEl = document.getElementById('studioAiPrompt');
      const btn = document.getElementById('studioAiGenerateBtn');
      const prompt = (promptEl?.value || '').trim();
      if (!prompt) {
        showToast('Please describe the recipe you want AI to create.', 'warning');
        promptEl?.focus();
        return;
      }

      const tags = [];
      ['aiTagHighProtein', 'aiTagVegan', 'aiTagKeto', 'aiTagGlutenFree', 'aiTagDairyFree'].forEach(id => {
        const cb = document.getElementById(id);
        if (cb && cb.checked) tags.push(cb.value);
      });

      const options = {
        category: document.getElementById('studioAiCategory')?.value || null,
        servings: parseInt(document.getElementById('studioAiServings')?.value || '2', 10),
        max_calories: document.getElementById('studioAiMaxCal')?.value ? parseInt(document.getElementById('studioAiMaxCal').value, 10) : null,
        tags: tags
      };

      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating Recipe...';
      try {
        const data = await callContributorAiEndpoint({
          message: prompt,
          mode: 'create',
          options: options
        });
        if (data.generated_recipe) {
          studioLastAiRecipe = data.generated_recipe;
          renderStudioAiPreview(data.generated_recipe, data.reply);
          showToast('AI crafted your recipe! Review, refine, or publish.', 'success');
        }
      } catch (e) {
        showToast('Could not generate recipe right now.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-wand-magic-sparkles"></i> Generate Complete Recipe';
      }
    }

    async function refineStudioAiRecipe(instruction) {
      if (!studioLastAiRecipe) return;
      const body = document.getElementById('studioAiResultBody');
      if (body) body.style.opacity = '0.6';
      try {
        const data = await callContributorAiEndpoint({
          message: instruction,
          mode: 'refine',
          current_recipe: studioLastAiRecipe
        });
        if (data.generated_recipe) {
          studioLastAiRecipe = data.generated_recipe;
          renderStudioAiPreview(data.generated_recipe, data.reply);
          showToast('Recipe refined by AI!', 'info');
        }
      } catch (e) {
        showToast('Could not refine recipe.', 'error');
      } finally {
        if (body) body.style.opacity = '1';
      }
    }

    function renderStudioAiPreview(r, replyText) {
      const container = document.getElementById('studioAiResultBody');
      if (!container) return;
      const tagsHtml = (r.tags || []).map(t => `<span class="status-badge public" style="font-size:11px;">${t}</span>`).join(' ');
      container.innerHTML = `
        <div style="background: var(--primary-light); color: var(--primary-deep); padding: 10px 12px; border-radius: 10px; font-size: 12.5px; margin-bottom: 14px;">
          <i class="fas fa-sparkles"></i> ${String(replyText || '').replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')}
        </div>
        <img src="${r.imageUrl}" alt="${r.title}" style="width:100%; height:180px; object-fit:cover; border-radius:14px; margin-bottom:12px;" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80'" />
        <h3 style="font-size:18px; font-weight:800; color:var(--primary-deep); margin-bottom:6px;">${r.title}</h3>
        <p style="font-size:13px; color:var(--gray-muted); margin-bottom:10px;">${r.description}</p>
        <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:12px;">
          <span class="status-badge" style="background:var(--cream-dark); color:var(--charcoal);">${r.category} · ${r.servings} servings</span>
          <span class="status-badge" style="background:var(--cream-dark); color:var(--charcoal);">${r.prepTime + r.cookTime} mins</span>
          ${tagsHtml}
        </div>
        <div class="nutrition-pills" style="margin-bottom:14px;">
          <div class="nutrition-pill"><div class="val">${r.calories}</div><div class="lbl">Calories</div></div>
          <div class="nutrition-pill"><div class="val">${r.protein}g</div><div class="lbl">Protein</div></div>
          <div class="nutrition-pill"><div class="val">${r.carbs}g</div><div class="lbl">Carbs</div></div>
          <div class="nutrition-pill"><div class="val">${r.fat}g</div><div class="lbl">Fat</div></div>
        </div>
        <div style="margin-bottom:12px;">
          <strong style="font-size:13px; color:var(--primary-deep);">Quick AI Refinements:</strong>
          <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:6px;">
            <button type="button" class="btn btn-secondary btn-sm" onclick="refineStudioAiRecipe('Make it higher protein (+15g)')">+15g Protein</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="refineStudioAiRecipe('Make it vegan & dairy-free')">Make Vegan</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="refineStudioAiRecipe('Make it keto low carb')">Make Keto</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="refineStudioAiRecipe('Lower calories under 350 kcal')">Under 350 kcal</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="refineStudioAiRecipe('Make it gluten-free')">Gluten-Free</button>
          </div>
        </div>
        <h4 style="font-size:13.5px; font-weight:700; color:var(--primary-deep); margin:10px 0 6px;">Ingredients</h4>
        <ul class="detail-list" style="margin-bottom:12px;">
          ${(r.ingredients || []).map(i => `<li><i class="fas fa-check"></i> ${i}</li>`).join('')}
        </ul>
        <h4 style="font-size:13.5px; font-weight:700; color:var(--primary-deep); margin:10px 0 6px;">Instructions</h4>
        <ol class="step-list" style="margin-bottom:16px;">
          ${(r.instructions || []).map(s => `<li>${s}</li>`).join('')}
        </ol>
        <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:flex-end; border-top:1px solid var(--gray-light); padding-top:14px;">
          <button type="button" class="btn btn-accent" onclick="onAiFillContributorForm(studioLastAiRecipe)">
            <i class="fas fa-edit"></i> Edit in Add Recipe Form
          </button>
          <button type="button" class="btn btn-primary" onclick="onAiPublishContributorRecipe(studioLastAiRecipe)">
            <i class="fas fa-plus-circle"></i> Publish to My Recipes
          </button>
        </div>
      `;
    }
  </script>

  <x-ai-recipe-agent roleMode="contributor" />
</body>
</html>
