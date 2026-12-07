<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BiteWise · Administrator Dashboard</title>

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Export Libraries: SheetJS (XLSX) & jsPDF -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

  <style>
    /* ========== BITEWISE DESIGN SYSTEM & ROOT TOKENS ========== */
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
      font-family: 'Inter', -apple-system, sans-serif;
      background: var(--cream);
      color: var(--charcoal);
      line-height: 1.5;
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
      transition: var(--transition);
      overflow-y: auto;
      border-right: 1px solid var(--sidebar-border);
    }

    .sidebar-header {
      padding: 28px 24px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--sidebar-border);
    }

    .brand-logo {
      font-size: 1.6rem;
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

    .badge-admin {
      background: rgba(217, 168, 75, 0.18);
      border: 1px solid rgba(217, 168, 75, 0.4);
      color: var(--accent-gold);
      padding: 4px 10px;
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
      padding: 13px 16px;
      color: rgba(255, 255, 255, 0.72);
      text-decoration: none;
      border-radius: 14px;
      transition: var(--transition);
      margin-bottom: 6px;
      cursor: pointer;
      font-weight: 500;
      font-size: 14.5px;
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
    }

    .nav-item span:not(.badge) {
      flex: 1;
    }

    .nav-item .badge {
      background: var(--accent-gold);
      color: var(--charcoal);
      padding: 2px 9px;
      border-radius: var(--radius-pill);
      font-size: 11px;
      font-weight: 700;
    }

    .sidebar-footer {
      padding: 20px 16px 24px;
      border-top: 1px solid var(--sidebar-border);
      background: rgba(0, 0, 0, 0.12);
    }

    .admin-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
      background: var(--sidebar-card);
      padding: 10px 12px;
      border-radius: 16px;
      border: 1px solid var(--sidebar-border);
    }

    .admin-profile img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid var(--accent-gold);
      object-fit: cover;
    }

    .admin-info {
      flex: 1;
      overflow: hidden;
    }

    .admin-name {
      display: block;
      font-size: 13.5px;
      font-weight: 600;
      color: #ffffff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .admin-email {
      display: block;
      font-size: 11.5px;
      color: rgba(255, 255, 255, 0.5);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .logout-btn {
      width: 100%;
      padding: 12px;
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
    }

    /* ========== TOP BAR ========== */
    .top-bar {
      background: rgba(251, 249, 244, 0.92);
      backdrop-filter: blur(10px);
      padding: 18px 36px;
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
      gap: 12px;
    }

    .top-bar-actions button, .portal-link-btn {
      background: #ffffff;
      border: 1px solid var(--gray-light);
      font-size: 15px;
      color: var(--charcoal);
      cursor: pointer;
      padding: 10px 14px;
      border-radius: var(--radius-pill);
      transition: var(--transition);
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
    }

    .top-bar-actions button:hover, .portal-link-btn:hover {
      background: var(--primary-light);
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
      transform: translateY(-1px);
    }

    .notification-dot {
      position: absolute;
      top: 6px;
      right: 6px;
      width: 8px;
      height: 8px;
      background: var(--danger);
      border-radius: 50%;
      border: 2px solid #ffffff;
      display: none;
    }

    .refresh-btn i {
      transition: transform 0.4s ease;
    }
    .refresh-btn:hover i {
      transform: rotate(180deg);
    }

    /* ========== PAGE CONTENT WRAPPER ========== */
    .page-content {
      padding: 32px 36px;
      flex: 1;
      max-width: 1400px;
      width: 100%;
      margin: 0 auto;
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

    /* ========== PAGE HEADER & CONTROLS ========== */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-bottom: 26px;
      gap: 16px;
      flex-wrap: wrap;
    }

    .header-left h2 {
      font-size: 22px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .header-subtitle {
      font-size: 14px;
      color: var(--gray-muted);
      margin-top: 3px;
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
    }

    .search-input {
      padding: 10px 16px 10px 40px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-family: inherit;
      background: #ffffff;
      color: var(--charcoal);
      transition: var(--transition);
      min-width: 240px;
      box-shadow: var(--shadow-sm);
    }

    .search-input:focus {
      outline: none;
      border-color: var(--primary-deep);
      background: #ffffff;
      box-shadow: 0 0 0 4px var(--primary-light);
    }

    .filter-select {
      padding: 10px 18px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-family: inherit;
      background: #ffffff;
      color: var(--charcoal);
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: var(--shadow-sm);
    }

    .filter-select:focus {
      outline: none;
      border-color: var(--primary-deep);
      box-shadow: 0 0 0 4px var(--primary-light);
    }

    /* ========== STATS GRID (BITEWISE CARD DESIGN) ========== */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 22px;
      margin-bottom: 32px;
    }

    .stat-card {
      background: #ffffff;
      padding: 26px 24px;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.06);
      box-shadow: var(--shadow-card);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(30, 74, 59, 0.15);
    }

    .stat-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }

    .stat-card .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
    }

    .stat-icon.gold {
      background: var(--accent-gold-light);
      color: var(--accent-gold);
      border: 1px solid rgba(217, 168, 75, 0.25);
    }

    .stat-icon.green {
      background: var(--primary-light);
      color: var(--primary-deep);
      border: 1px solid rgba(30, 74, 59, 0.15);
    }

    .stat-icon.charcoal {
      background: var(--gray-soft);
      color: var(--charcoal);
      border: 1px solid var(--gray-light);
    }

    .stat-icon.red {
      background: var(--danger-bg);
      color: var(--danger);
      border: 1px solid rgba(192, 57, 43, 0.2);
    }

    .stat-card .stat-label {
      font-size: 13.5px;
      color: var(--gray-muted);
      font-weight: 600;
      letter-spacing: -0.01em;
    }

    .stat-card .stat-value {
      font-size: 34px;
      font-weight: 800;
      color: var(--charcoal);
      margin: 4px 0 12px;
      letter-spacing: -0.03em;
    }

    .stat-card .stat-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--primary-deep);
      text-decoration: none;
      cursor: pointer;
      transition: var(--transition);
      margin-top: auto;
    }

    .stat-card .stat-action:hover {
      color: var(--primary-hover);
      gap: 10px;
    }

    /* ========== DASHBOARD BOTTOM (ACTIVITY & QUICK ACTIONS) ========== */
    .dashboard-bottom {
      display: grid;
      grid-template-columns: 1.8fr 1.2fr;
      gap: 26px;
    }

    .section-card {
      background: #ffffff;
      padding: 28px;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.06);
      box-shadow: var(--shadow-card);
    }

    .section-card h3 {
      font-size: 17px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .section-card h3 i {
      color: var(--accent-gold);
    }

    .activity-list {
      max-height: 340px;
      overflow-y: auto;
      padding-right: 4px;
    }

    .activity-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid var(--cream-dark);
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
    }

    .activity-icon.approved {
      background: var(--success-bg);
      color: var(--success);
    }

    .activity-icon.rejected {
      background: var(--danger-bg);
      color: var(--danger);
    }

    .activity-icon.pending {
      background: var(--warning-bg);
      color: var(--warning);
    }

    .activity-icon.suspended {
      background: var(--gray-soft);
      color: var(--gray-muted);
    }

    .activity-content {
      flex: 1;
    }

    .activity-text {
      font-size: 13.5px;
      color: var(--charcoal);
    }

    .activity-text strong {
      font-weight: 600;
      color: var(--primary-deep);
    }

    .activity-time {
      font-size: 12px;
      color: var(--gray-muted);
      margin-top: 2px;
    }

    .quick-action-buttons {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .quick-action-btn {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 22px;
      border: 1px solid var(--gray-light);
      border-radius: 18px;
      background: var(--cream);
      cursor: pointer;
      transition: var(--transition);
      font-family: inherit;
      font-size: 14.5px;
      font-weight: 600;
      color: var(--charcoal);
      position: relative;
    }

    .quick-action-btn:hover {
      border-color: var(--primary-deep);
      background: var(--primary-light);
      transform: translateX(4px);
    }

    .quick-action-btn i {
      font-size: 20px;
      color: var(--primary-deep);
      width: 24px;
    }

    .quick-action-btn span:not(.quick-action-badge) {
      flex: 1;
      text-align: left;
    }

    .quick-action-badge {
      background: var(--accent-gold);
      color: var(--charcoal);
      padding: 3px 12px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 700;
    }

    /* ========== TABLE STYLING ========== */
    .table-wrapper {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.06);
      overflow: hidden;
      box-shadow: var(--shadow-card);
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
    }

    .data-table thead {
      background: var(--cream);
    }

    .data-table th {
      padding: 16px 20px;
      text-align: left;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--gray-muted);
      border-bottom: 1px solid var(--cream-dark);
    }

    .data-table td {
      padding: 16px 20px;
      border-bottom: 1px solid var(--cream-dark);
      font-size: 14px;
      vertical-align: middle;
    }

    .data-table tbody tr {
      transition: background 0.15s ease;
    }

    .data-table tbody tr:hover {
      background: #fbfbf9;
    }

    .data-table tbody tr:last-child td {
      border-bottom: none;
    }

    /* ========== STATUS BADGES ========== */
    .status-badge {
      padding: 5px 14px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 600;
      display: inline-block;
      text-transform: capitalize;
    }

    .status-badge.pending {
      background: var(--warning-bg);
      color: var(--warning);
      border: 1px solid rgba(184, 134, 11, 0.25);
    }

    .status-badge.approved,
    .status-badge.active {
      background: var(--success-bg);
      color: var(--success);
      border: 1px solid rgba(46, 125, 90, 0.25);
    }

    .status-badge.rejected {
      background: var(--danger-bg);
      color: var(--danger);
      border: 1px solid rgba(192, 57, 43, 0.25);
    }

    .status-badge.suspended {
      background: var(--gray-soft);
      color: var(--gray-muted);
      border: 1px solid var(--gray-light);
    }

    /* ========== ACTION BUTTONS ========== */
    .action-btn {
      padding: 7px 14px;
      border: none;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      font-family: inherit;
      margin: 2px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn.approve {
      background: var(--primary-deep);
      color: #ffffff;
    }
    .action-btn.approve:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
    }

    .action-btn.reject {
      background: var(--danger-bg);
      color: var(--danger);
      border: 1px solid rgba(192, 57, 43, 0.2);
    }
    .action-btn.reject:hover {
      background: var(--danger);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .action-btn.suspend {
      background: var(--warning-bg);
      color: var(--warning);
      border: 1px solid rgba(184, 134, 11, 0.2);
    }
    .action-btn.suspend:hover {
      background: var(--warning);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .action-btn.reactivate {
      background: var(--success-bg);
      color: var(--success);
      border: 1px solid rgba(46, 125, 90, 0.2);
    }
    .action-btn.reactivate:hover {
      background: var(--success);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .action-btn.view {
      background: var(--cream);
      color: var(--charcoal);
      border: 1px solid var(--gray-light);
    }
    .action-btn.view:hover {
      background: var(--gray-light);
      transform: translateY(-1px);
    }

    /* ========== CONTRIBUTORS GRID ========== */
    .contributors-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 22px;
    }

    .contributor-card {
      background: #ffffff;
      padding: 26px;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.06);
      box-shadow: var(--shadow-card);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }

    .contributor-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: rgba(30, 74, 59, 0.15);
    }

    .contributor-header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 16px;
    }

    .contributor-avatar {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--cream-dark);
    }

    .contributor-info h4 {
      font-size: 16px;
      font-weight: 700;
      color: var(--charcoal);
    }

    .contributor-info p {
      font-size: 13px;
      color: var(--gray-muted);
    }

    .specialty-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 700;
      color: var(--primary-deep);
      background: var(--primary-light);
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      margin-bottom: 12px;
      border: 1px solid rgba(30, 74, 59, 0.1);
    }

    .contributor-bio {
      font-size: 13.5px;
      color: var(--gray-muted);
      margin-bottom: 20px;
      flex: 1;
      line-height: 1.5;
    }

    .contributor-actions {
      display: flex;
      gap: 8px;
      margin-top: auto;
    }

    .contributor-actions .action-btn {
      flex: 1;
      justify-content: center;
      padding: 9px 12px;
    }

    /* ========== TABLE FOOTER ========== */
    .table-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 6px;
      font-size: 13.5px;
      color: var(--gray-muted);
    }

    /* ========== MODALS (BITEWISE STYLING) ========== */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(19, 38, 32, 0.6);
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
      border-radius: 28px;
      max-width: 620px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.2);
      animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      border: 1px solid rgba(30, 74, 59, 0.1);
    }

    .modal-content.modal-lg {
      max-width: 720px;
    }

    @keyframes slideUp {
      from {
        transform: translateY(24px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .modal-header {
      padding: 24px 28px 20px;
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      background: var(--cream);
    }

    .modal-header h3 {
      font-size: 19px;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.02em;
    }

    .modal-subtitle {
      font-size: 13.5px;
      color: var(--gray-muted);
      margin-top: 3px;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 26px;
      cursor: pointer;
      color: var(--gray-muted);
      transition: var(--transition);
      line-height: 1;
      padding: 0 4px;
    }

    .modal-close:hover {
      color: var(--charcoal);
    }

    .modal-body {
      padding: 28px;
    }

    .modal-footer {
      padding: 18px 28px 24px;
      border-top: 1px solid var(--cream-dark);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background: var(--cream);
    }

    /* ========== FORM CONTROLS IN MODALS ========== */
    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 13.5px;
      font-weight: 700;
      color: var(--primary-deep);
      margin-bottom: 6px;
    }

    .form-textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid var(--gray-light);
      border-radius: var(--radius-sm);
      font-size: 14px;
      font-family: inherit;
      resize: vertical;
      transition: var(--transition);
      background: var(--cream);
      color: var(--charcoal);
    }

    .form-textarea:focus {
      outline: none;
      border-color: var(--primary-deep);
      background: #ffffff;
      box-shadow: 0 0 0 4px var(--primary-light);
    }

    .detail-row {
      display: flex;
      padding: 12px 0;
      border-bottom: 1px solid var(--cream-dark);
    }

    .detail-row:last-child {
      border-bottom: none;
    }

    .detail-label {
      font-weight: 700;
      min-width: 160px;
      color: var(--primary-deep);
      font-size: 13.5px;
    }

    .detail-value {
      flex: 1;
      word-break: break-word;
      font-size: 14px;
      color: var(--charcoal);
    }

    .confirmation-message {
      text-align: center;
      padding: 16px 0;
    }

    .confirmation-message i {
      margin-bottom: 16px;
    }

    .confirmation-message p {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 6px;
      color: var(--charcoal);
    }

    .confirmation-message .text-muted {
      font-size: 13.5px;
      color: var(--gray-muted);
    }

    /* ========== BUTTON STYLES (MATCHING LANDING & AUTH) ========== */
    .btn {
      padding: 11px 24px;
      border: none;
      border-radius: var(--radius-pill);
      font-size: 13.5px;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-primary {
      background: var(--primary-deep);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.2);
    }
    .btn-primary:hover {
      background: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(30, 74, 59, 0.25);
    }

    .btn-accent {
      background: var(--accent-gold);
      color: var(--charcoal);
      box-shadow: 0 4px 12px rgba(217, 168, 75, 0.25);
    }
    .btn-accent:hover {
      background: var(--accent-gold-hover);
      transform: translateY(-2px);
    }

    .btn-danger {
      background: var(--danger);
      color: #ffffff;
    }
    .btn-danger:hover {
      background: #a93226;
      transform: translateY(-2px);
    }

    .btn-warning {
      background: var(--warning);
      color: #ffffff;
    }
    .btn-warning:hover {
      background: #9c7209;
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: #ffffff;
      color: var(--charcoal);
      border: 1px solid var(--gray-light);
    }
    .btn-secondary:hover {
      background: var(--cream);
      border-color: var(--gray-muted);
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
      max-width: 420px;
      width: 100%;
    }

    .toast {
      padding: 16px 20px;
      border-radius: var(--radius-card);
      color: #ffffff;
      font-size: 14px;
      font-weight: 600;
      box-shadow: var(--shadow-card);
      animation: slideInRight 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      display: flex;
      align-items: center;
      gap: 12px;
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .toast.success { background: var(--primary-deep); }
    .toast.error { background: var(--danger); }
    .toast.warning { background: var(--warning); color: #ffffff; }
    .toast.info { background: var(--info); }
    .toast i { font-size: 18px; }

    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    /* ========== LOADING OVERLAY ========== */
    .loading-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(251, 249, 244, 0.85);
      z-index: 4000;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 16px;
      backdrop-filter: blur(3px);
    }

    .loading-overlay.active {
      display: flex;
    }

    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 4px solid var(--cream-dark);
      border-top: 4px solid var(--primary-deep);
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .loading-overlay p {
      font-size: 15px;
      color: var(--primary-deep);
      font-weight: 700;
    }

    /* ========== EMPTY STATES ========== */
    .empty-state {
      text-align: center;
      padding: 50px 24px;
    }

    .empty-state i {
      font-size: 46px;
      color: var(--gray-light);
      margin-bottom: 16px;
    }

    .empty-state h4 {
      font-size: 17px;
      font-weight: 700;
      color: var(--charcoal);
      margin-bottom: 4px;
    }

    .empty-state p {
      font-size: 13.5px;
      color: var(--gray-muted);
    }

    /* ========== RESPONSIVE DESIGN ========== */
    @media (max-width: 1024px) {
      .dashboard-bottom { grid-template-columns: 1fr; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.open {
        transform: translateX(0);
        box-shadow: 0 0 30px rgba(0,0,0,0.3);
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
      .top-bar-title h1 {
        font-size: 19px;
      }
      .top-bar-title p {
        display: none;
      }
      .page-content {
        padding: 20px;
      }
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .contributors-grid {
        grid-template-columns: 1fr;
      }
      .page-header {
        flex-direction: column;
        align-items: stretch;
      }
      .filter-controls {
        flex-direction: column;
      }
      .filter-controls .search-wrapper,
      .filter-controls .search-input,
      .filter-controls .filter-select {
        width: 100%;
      }
      .data-table th,
      .data-table td {
        padding: 12px 14px;
      }
      .data-table .hide-mobile {
        display: none;
      }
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

    /* ========== PAGINATION STYLING ========== */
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
  </style>
</head>
<body>

  <!-- Hidden Logout Form -->
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
  </form>

  <div class="admin-container">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <a href="{{ url('/') }}" class="brand-logo">
          <i class="fas fa-utensils"></i>
          <span>BiteWise</span>
        </a>
        <span class="badge-admin">Admin</span>
      </div>

      <nav class="sidebar-nav">
        <span class="nav-label">Management</span>
        <a href="javascript:void(0)" class="nav-item active" data-page="dashboard" onclick="navigateTo('dashboard')">
          <i class="fas fa-th-large"></i>
          <span>Dashboard</span>
        </a>
        <a href="javascript:void(0)" class="nav-item" data-page="requests" onclick="navigateTo('requests')">
          <i class="fas fa-clock"></i>
          <span>Pending Requests</span>
          <span class="badge" id="pendingBadge">0</span>
        </a>
        <a href="javascript:void(0)" class="nav-item" data-page="contributors" onclick="navigateTo('contributors')">
          <i class="fas fa-users"></i>
          <span>Contributors</span>
        </a>

        <span class="nav-label" style="margin-top: 14px;">Quick Links</span>
        <a href="{{ url('/') }}" class="nav-item" target="_blank">
          <i class="fas fa-external-link-alt"></i>
          <span>Visit Main Site</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="admin-profile">
          <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e4a3b&color=d9a84b&size=40" alt="{{ Auth::user()->name }}" id="adminAvatar" />
          <div class="admin-info">
            <span class="admin-name" id="adminNameDisplay">{{ Auth::user()->name }}</span>
            <span class="admin-email" id="adminEmailDisplay">{{ Auth::user()->email }}</span>
          </div>
        </div>
        <button class="logout-btn" id="logoutBtn" onclick="document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i>
          <span>Sign Out</span>
        </button>
      </div>
    </aside>

    <!-- ========== MAIN CONTENT AREA ========== -->
    <main class="main-content">

      <!-- Top Bar -->
      <header class="top-bar">
        <button class="menu-toggle" id="menuToggle" onclick="toggleSidebar()">
          <i class="fas fa-bars"></i>
        </button>
        <div class="top-bar-title">
          <h1 id="pageTitle">Admin Dashboard</h1>
          <p id="pageDescription">Platform overview, requests, and creator management</p>
        </div>
        <div class="top-bar-actions">
          <a href="{{ url('/') }}" class="portal-link-btn" title="View Public Website">
            <i class="fas fa-globe"></i> View Site
          </a>
          <button class="notification-btn" id="notificationBtn" title="Pending Applications" onclick="navigateTo('requests')">
            <i class="fas fa-bell"></i>
            <span class="notification-dot" id="notificationDot"></span>
          </button>
          <button class="refresh-btn" id="refreshBtn" title="Refresh Live Data" onclick="loadAdminData(true)">
            <i class="fas fa-sync"></i>
          </button>
        </div>
      </header>

      <!-- Page Content -->
      <div class="page-content">

        <!-- ===== TAB 1: DASHBOARD OVERVIEW ===== -->
        <div id="page-dashboard" class="page active">
          <div class="stats-grid" id="statsGrid">
            <!-- Dynamically Rendered -->
          </div>

          <div class="dashboard-bottom">
            <!-- Recent Activity Stream -->
            <div class="section-card">
              <h3><i class="fas fa-history"></i> Recent Application Activity</h3>
              <div class="activity-list" id="activityList">
                <!-- Dynamically Rendered -->
              </div>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="section-card">
              <h3><i class="fas fa-bolt"></i> Quick Controls</h3>
              <div class="quick-action-buttons">
                <button class="quick-action-btn" onclick="navigateTo('requests')">
                  <i class="fas fa-user-plus"></i>
                  <span>Review Access Requests</span>
                  <span class="quick-action-badge" id="quickActionBadge">0</span>
                </button>
                <button class="quick-action-btn" onclick="navigateTo('contributors')">
                  <i class="fas fa-user-cog"></i>
                  <span>Manage Active Creators</span>
                </button>
                <a href="{{ url('/profile') }}" class="quick-action-btn" style="text-decoration:none;">
                  <i class="fas fa-user-shield"></i>
                  <span>Admin Security Profile</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== TAB 2: PENDING ACCESS REQUESTS ===== -->
        <div id="page-requests" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Contributor Access Requests</h2>
              <p class="header-subtitle">Review author applications and credentials before granting publishing rights</p>
            </div>
            <div class="export-dropdown" id="exportDropdown">
              <button type="button" class="export-main-btn" onclick="toggleExportMenu(event)">
                <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down" style="font-size:11px; margin-left:2px;"></i>
              </button>
              <div class="export-menu" id="exportMenu">
                <button type="button" class="export-menu-item" onclick="triggerExport('copy')">
                  <i class="fas fa-copy" style="color: #2c6e8f;"></i> Copy
                </button>
                <button type="button" class="export-menu-item" onclick="triggerExport('csv')">
                  <i class="fas fa-file-csv" style="color: #2e694e;"></i> CSV
                </button>
                <button type="button" class="export-menu-item" onclick="triggerExport('excel')">
                  <i class="fas fa-file-excel" style="color: #1e4a3b;"></i> Excel (.xlsx)
                </button>
                <button type="button" class="export-menu-item" onclick="triggerExport('pdf')">
                  <i class="fas fa-file-pdf" style="color: #c0392b;"></i> PDF Document
                </button>
                <button type="button" class="export-menu-item" onclick="triggerExport('print')">
                  <i class="fas fa-print" style="color: #1e2a2f;"></i> Print
                </button>
              </div>
            </div>
          </div>

          <div class="table-top-bar">
            <div class="toolbar-left">
              <div class="entries-wrapper">
                <label for="entriesPerPage">Show</label>
                <select id="entriesPerPage" class="entries-select" onchange="changeEntriesPerPage()">
                  <option value="5">5</option>
                  <option value="10" selected>10</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="all">All</option>
                </select>
                <span>entries</span>
              </div>
              <div id="selectionInfo" class="selection-info-badge" style="display:none;">
                <i class="fas fa-check-square"></i> <span id="selectedCount">0</span> selected
                <button type="button" class="clear-selection-btn" onclick="clearRequestSelection()">Clear</button>
              </div>
            </div>

            <div class="filter-controls">
              <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="requestSearch" placeholder="Search applicant by name or email..." class="search-input" oninput="onSearchChange()" />
              </div>
              <select id="requestFilter" class="filter-select" onchange="onFilterChange()">
                <option value="all">All Submissions</option>
                <option value="pending" selected>Pending Review</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
              </select>
            </div>
          </div>

          <div class="table-wrapper">
            <table class="data-table" id="requestsTable">
              <thead>
                <tr>
                  <th style="width: 46px; text-align: center;">
                    <input type="checkbox" id="selectAllRequests" class="custom-checkbox" onchange="toggleSelectAllRequests(this.checked)" title="Select / Deselect All visible" />
                  </th>
                  <th>Applicant</th>
                  <th>Email</th>
                  <th class="hide-mobile">Submitted On</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="requestsBody"></tbody>
            </table>
          </div>

          <div class="table-footer">
            <span id="requestCount" class="table-count">Showing 0 requests</span>
            <div id="requestPagination" class="pagination-wrapper"></div>
          </div>
        </div>

        <!-- ===== TAB 3: CONTRIBUTOR MANAGEMENT ===== -->
        <div id="page-contributors" class="page">
          <div class="page-header">
            <div class="header-left">
              <h2>Contributor Accounts</h2>
              <p class="header-subtitle">Manage approved recipe authors, nutritionists, and diet creators</p>
            </div>
            <div class="filter-controls">
              <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="contributorSearch" placeholder="Search creators..." class="search-input" oninput="renderContributors()" />
              </div>
              <select id="contributorStatusFilter" class="filter-select" onchange="renderContributors()">
                <option value="all">All Creators</option>
                <option value="approved">Active Only</option>
                <option value="suspended">Suspended Only</option>
              </select>
            </div>
          </div>

          <div class="contributors-grid" id="contributorsGrid"></div>

          <div class="table-footer">
            <span id="contributorCount" class="table-count">Showing 0 contributors</span>
          </div>
        </div>

      </div><!-- /page-content -->
    </main>
  </div>

  <!-- ========== INTERACTIVE MODALS ========== -->

  <!-- Request Details Modal -->
  <div class="modal" id="requestModal">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <div>
          <h3>Contributor Application Details</h3>
          <p class="modal-subtitle">Verify qualifications, bio, and applicant background</p>
        </div>
        <button class="modal-close" onclick="closeModal('requestModal')">&times;</button>
      </div>
      <div class="modal-body" id="modalBody"></div>
      <div class="modal-footer" id="modalFooter"></div>
    </div>
  </div>

  <!-- Reject Request Modal -->
  <div class="modal" id="rejectModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 style="color:var(--danger);"><i class="fas fa-times-circle"></i> Reject Application</h3>
          <p class="modal-subtitle">Provide constructive feedback for the applicant</p>
        </div>
        <button class="modal-close" onclick="closeModal('rejectModal')">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="rejectRequestId" />
        <div class="form-group">
          <label for="rejectionReason">Rejection Feedback / Reason</label>
          <textarea id="rejectionReason" class="form-textarea" placeholder="e.g. Please provide more culinary experience details in your next application..." rows="4"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('rejectModal')">Cancel</button>
        <button class="btn btn-danger" id="confirmRejectBtn" onclick="submitReject()">
          <i class="fas fa-times"></i> Confirm Rejection
        </button>
      </div>
    </div>
  </div>

  <!-- Suspend Contributor Modal -->
  <div class="modal" id="suspendModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 style="color:var(--warning);"><i class="fas fa-pause-circle"></i> Suspend Contributor</h3>
          <p class="modal-subtitle">Temporarily deactivate author access</p>
        </div>
        <button class="modal-close" onclick="closeModal('suspendModal')">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="suspendContributorId" />
        <div class="confirmation-message">
          <i class="fas fa-exclamation-triangle" style="color:var(--warning); font-size:46px;"></i>
          <p>Are you sure you want to suspend <strong id="suspendContributorName"></strong>?</p>
          <p class="text-muted">The contributor will not be able to log in or publish recipes until reactivated.</p>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('suspendModal')">Cancel</button>
        <button class="btn btn-warning" id="confirmSuspendBtn" onclick="submitSuspend()">
          <i class="fas fa-pause"></i> Suspend Account
        </button>
      </div>
    </div>
  </div>

  <!-- Reactivate Contributor Modal -->
  <div class="modal" id="reactivateModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 style="color:var(--success);"><i class="fas fa-play-circle"></i> Reactivate Contributor</h3>
          <p class="modal-subtitle">Restore full publishing access</p>
        </div>
        <button class="modal-close" onclick="closeModal('reactivateModal')">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="reactivateContributorId" />
        <div class="confirmation-message">
          <i class="fas fa-check-circle" style="color:var(--success); font-size:46px;"></i>
          <p>Reactivate <strong id="reactivateContributorName"></strong>'s account?</p>
          <p class="text-muted">Full authoring privileges and diet planning permissions will be restored.</p>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('reactivateModal')">Cancel</button>
        <button class="btn btn-primary" id="confirmReactivateBtn" onclick="submitReactivate()">
          <i class="fas fa-play"></i> Reactivate Account
        </button>
      </div>
    </div>
  </div>

  <!-- Contributor Details Modal -->
  <div class="modal" id="contributorDetailsModal">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <div>
          <h3>Contributor Profile</h3>
          <p class="modal-subtitle">Author details and account status</p>
        </div>
        <button class="modal-close" onclick="closeModal('contributorDetailsModal')">&times;</button>
      </div>
      <div class="modal-body" id="contributorDetailsBody"></div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="closeModal('contributorDetailsModal')">Close</button>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- Loading Overlay -->
  <div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
    <p>Connecting to BiteWise...</p>
  </div>

  <!-- ========== CLIENT SCRIPT ========== -->
  <script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let appData = {
      stats: {},
      requests: [],
      contributors: [],
      activities: [],
      admin: {}
    };

    function navigateTo(pageId) {
      document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));

      const targetPage = document.getElementById('page-' + pageId);
      const targetNav = document.querySelector(`.nav-item[data-page="${pageId}"]`);

      if (targetPage) targetPage.classList.add('active');
      if (targetNav) targetNav.classList.add('active');

      const titles = {
        dashboard: { title: 'Admin Dashboard', desc: 'Platform overview, requests, and creator management' },
        requests: { title: 'Contributor Requests', desc: 'Review author applications and credentials' },
        contributors: { title: 'Contributor Management', desc: 'Manage approved recipe authors and nutritionists' }
      };

      if (titles[pageId]) {
        document.getElementById('pageTitle').textContent = titles[pageId].title;
        document.getElementById('pageDescription').textContent = titles[pageId].desc;
      }

      if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.remove('open');
      }
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }

    function showLoading(show) {
      const overlay = document.getElementById('loadingOverlay');
      if (show) overlay.classList.add('active');
      else overlay.classList.remove('active');
    }

    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast ${type}`;
      const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
      };
      toast.innerHTML = `<i class="fas ${icons[type] || 'fa-info-circle'}"></i> <span>${escapeHtml(message)}</span>`;
      container.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
      }, 3500);
    }

    function openModal(id) {
      document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    function escapeHtml(str) {
      if (!str) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function formatDate(dateStr) {
      if (!dateStr) return 'N/A';
      const d = new Date(dateStr);
      if (isNaN(d)) return dateStr;
      return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    // Fetch Live Admin Data
    async function loadAdminData(notify = false) {
      showLoading(true);
      try {
        const res = await fetch('{{ route("admin.api.data") }}', {
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) throw new Error('Failed to load live data.');
        appData = await res.json();

        renderDashboard();
        renderRequests();
        renderContributors();

        if (notify) showToast('Dashboard data updated.', 'info');
      } catch (err) {
        console.error(err);
        showToast('Unable to load live dashboard data. Check server connection.', 'error');
      } finally {
        showLoading(false);
      }
    }

    // Render Stats & Activity
    function renderDashboard() {
      const stats = appData.stats || {};
      const pending = stats.pendingRequests || 0;
      const approved = stats.activeContributors || 0;
      const suspended = stats.suspendedContributors || 0;
      const totalSeekers = stats.totalSeekers || 0;

      document.getElementById('pendingBadge').textContent = pending;
      document.getElementById('quickActionBadge').textContent = pending;

      const notifDot = document.getElementById('notificationDot');
      if (pending > 0) {
        notifDot.style.display = 'block';
      } else {
        notifDot.style.display = 'none';
      }

      // Render Stat Cards
      const grid = document.getElementById('statsGrid');
      grid.innerHTML = `
        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Pending Requests</span>
            <div class="stat-icon gold"><i class="fas fa-clock"></i></div>
          </div>
          <div class="stat-value">${pending}</div>
          <a class="stat-action" onclick="navigateTo('requests')">Review applications <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Active Contributors</span>
            <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
          </div>
          <div class="stat-value">${approved}</div>
          <a class="stat-action" onclick="navigateTo('contributors')">View creators <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Registered Seekers</span>
            <div class="stat-icon charcoal"><i class="fas fa-users"></i></div>
          </div>
          <div class="stat-value">${totalSeekers}</div>
          <span class="stat-action" style="color:var(--gray-muted);">Platform audience</span>
        </div>

        <div class="stat-card">
          <div class="stat-card-top">
            <span class="stat-label">Suspended Accounts</span>
            <div class="stat-icon red"><i class="fas fa-pause-circle"></i></div>
          </div>
          <div class="stat-value">${suspended}</div>
          <a class="stat-action" onclick="navigateTo('contributors')">Manage status <i class="fas fa-arrow-right"></i></a>
        </div>
      `;

      // Render Activity Stream
      const actList = document.getElementById('activityList');
      if (!appData.activities || appData.activities.length === 0) {
        actList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h4>No recent application activity</h4>
            <p>New contributor applications and review decisions will appear here.</p>
          </div>
        `;
      } else {
        actList.innerHTML = appData.activities.map(a => `
          <div class="activity-item">
            <div class="activity-icon ${escapeHtml(a.type)}">
              <i class="fas ${a.type === 'approved' ? 'fa-check' : (a.type === 'rejected' ? 'fa-times' : 'fa-clock')}"></i>
            </div>
            <div class="activity-content">
              <div class="activity-text">${a.text}</div>
              <div class="activity-time">${escapeHtml(a.time)}</div>
            </div>
          </div>
        `).join('');
      }
    }

    // State Management for Table (Checkboxes, Pagination, Show Entries)
    let selectedRequestIds = new Set();
    let requestCurrentPage = 1;
    let requestEntriesPerPage = 10;

    function onSearchChange() {
      requestCurrentPage = 1;
      renderRequests();
    }

    function onFilterChange() {
      requestCurrentPage = 1;
      renderRequests();
    }

    function changeEntriesPerPage() {
      const val = document.getElementById('entriesPerPage').value;
      requestEntriesPerPage = val === 'all' ? 'all' : parseInt(val, 10);
      requestCurrentPage = 1;
      renderRequests();
    }

    function changePage(newPage) {
      const filtered = getFilteredRequests();
      const perPage = requestEntriesPerPage === 'all' ? filtered.length : requestEntriesPerPage;
      const maxPages = Math.ceil(filtered.length / (perPage || 1)) || 1;
      if (newPage < 1 || newPage > maxPages) return;
      requestCurrentPage = newPage;
      renderRequests();
    }

    function getFilteredRequests() {
      const searchInput = document.getElementById('requestSearch');
      const filterSelect = document.getElementById('requestFilter');
      const query = (searchInput ? searchInput.value : '').toLowerCase();
      const filter = filterSelect ? filterSelect.value : 'all';

      let list = appData.requests || [];
      if (filter !== 'all') {
        list = list.filter(r => r.status === filter);
      }
      if (query) {
        list = list.filter(r => 
          r.name.toLowerCase().includes(query) || 
          r.email.toLowerCase().includes(query) ||
          (r.specialty && r.specialty.toLowerCase().includes(query))
        );
      }
      return list;
    }

    function toggleSelectAllRequests(checked) {
      const filtered = getFilteredRequests();
      const perPage = requestEntriesPerPage === 'all' ? filtered.length : requestEntriesPerPage;
      const start = (requestCurrentPage - 1) * perPage;
      const pageItems = requestEntriesPerPage === 'all' ? filtered : filtered.slice(start, start + perPage);

      pageItems.forEach(r => {
        if (checked) {
          selectedRequestIds.add(r.id);
        } else {
          selectedRequestIds.delete(r.id);
        }
      });
      renderRequests();
    }

    function toggleRequestSelection(id, checked) {
      if (checked) {
        selectedRequestIds.add(id);
      } else {
        selectedRequestIds.delete(id);
      }
      updateSelectionDisplay();
      const rowCheckbox = document.querySelector(`.row-checkbox[value="${id}"]`);
      if (rowCheckbox) {
        const tr = rowCheckbox.closest('tr');
        if (tr) {
          if (checked) tr.classList.add('selected-row');
          else tr.classList.remove('selected-row');
        }
      }
    }

    function clearRequestSelection() {
      selectedRequestIds.clear();
      renderRequests();
    }

    function updateSelectionDisplay() {
      const count = selectedRequestIds.size;
      const badge = document.getElementById('selectionInfo');
      const countSpan = document.getElementById('selectedCount');
      if (badge && countSpan) {
        countSpan.textContent = count;
        badge.style.display = count > 0 ? 'inline-flex' : 'none';
      }

      const selectAllCb = document.getElementById('selectAllRequests');
      if (selectAllCb) {
        const filtered = getFilteredRequests();
        const perPage = requestEntriesPerPage === 'all' ? filtered.length : requestEntriesPerPage;
        const start = (requestCurrentPage - 1) * perPage;
        const pageItems = requestEntriesPerPage === 'all' ? filtered : filtered.slice(start, start + perPage);

        if (pageItems.length === 0) {
          selectAllCb.checked = false;
          selectAllCb.indeterminate = false;
        } else {
          const allSelected = pageItems.every(r => selectedRequestIds.has(r.id));
          const someSelected = pageItems.some(r => selectedRequestIds.has(r.id));
          selectAllCb.checked = allSelected;
          selectAllCb.indeterminate = !allSelected && someSelected;
        }
      }
    }

    // Render Requests Table with Checkboxes, Show Entries, and Pagination
    function renderRequests() {
      const filtered = getFilteredRequests();
      const totalCount = filtered.length;

      const perPage = requestEntriesPerPage === 'all' ? totalCount : requestEntriesPerPage;
      const maxPages = Math.ceil(totalCount / (perPage || 1)) || 1;
      if (requestCurrentPage > maxPages) requestCurrentPage = maxPages;
      if (requestCurrentPage < 1) requestCurrentPage = 1;

      const startIdx = totalCount === 0 ? 0 : (requestCurrentPage - 1) * perPage;
      const endIdx = requestEntriesPerPage === 'all' ? totalCount : Math.min(startIdx + perPage, totalCount);

      const pagedList = requestEntriesPerPage === 'all' ? filtered : filtered.slice(startIdx, endIdx);

      const countEl = document.getElementById('requestCount');
      if (countEl) {
        if (totalCount === 0) {
          countEl.textContent = 'Showing 0 requests';
        } else {
          countEl.textContent = `Showing ${startIdx + 1} to ${endIdx} of ${totalCount} requests`;
        }
      }

      renderPaginationControls(maxPages, totalCount);

      const tbody = document.getElementById('requestsBody');
      if (!tbody) return;

      if (pagedList.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h4>No access requests found</h4>
                <p>There are no applications matching the selected criteria.</p>
              </div>
            </td>
          </tr>
        `;
        updateSelectionDisplay();
        return;
      }

      tbody.innerHTML = pagedList.map(r => {
        const isSelected = selectedRequestIds.has(r.id);
        return `
          <tr class="${isSelected ? 'selected-row' : ''}">
            <td style="text-align:center;">
              <input type="checkbox" class="custom-checkbox row-checkbox" value="${r.id}" ${isSelected ? 'checked' : ''} onchange="toggleRequestSelection(${r.id}, this.checked)" />
            </td>
            <td>
              <div style="font-weight:700; color:var(--primary-deep);">${escapeHtml(r.name)}</div>
              <small style="color:var(--gray-muted); font-size:12px;"><i class="fas fa-award" style="color:var(--accent-gold);"></i> ${escapeHtml(r.specialty || 'Applicant')}</small>
            </td>
            <td style="color:var(--charcoal); font-weight:500;">${escapeHtml(r.email)}</td>
            <td class="hide-mobile" style="color:var(--gray-muted); font-size:13px;">${formatDate(r.submitted)}</td>
            <td><span class="status-badge ${escapeHtml(r.status)}">${escapeHtml(r.status)}</span></td>
            <td>
              <button class="action-btn view" onclick="viewRequestDetails(${r.id})" title="View Bio & Details">
                <i class="fas fa-eye"></i> Details
              </button>
              ${r.status === 'pending' ? `
                <button class="action-btn approve" onclick="approveRequestDirect(${r.id})" title="Approve Request">
                  <i class="fas fa-check"></i> Approve
                </button>
                <button class="action-btn reject" onclick="openRejectModal(${r.id})" title="Reject Request">
                  <i class="fas fa-times"></i> Reject
                </button>
              ` : ''}
            </td>
          </tr>
        `;
      }).join('');

      updateSelectionDisplay();
    }

    function renderPaginationControls(maxPages, totalCount) {
      const container = document.getElementById('requestPagination');
      if (!container) return;

      if (totalCount === 0 || requestEntriesPerPage === 'all' || maxPages <= 1) {
        container.innerHTML = '';
        return;
      }

      let html = '';
      const prevDisabled = requestCurrentPage === 1 ? 'disabled' : '';
      html += `<button class="page-btn ${prevDisabled}" onclick="changePage(${requestCurrentPage - 1})"><i class="fas fa-chevron-left"></i> Previous</button>`;

      for (let p = 1; p <= maxPages; p++) {
        if (p === 1 || p === maxPages || (p >= requestCurrentPage - 1 && p <= requestCurrentPage + 1)) {
          const activeClass = p === requestCurrentPage ? 'active' : '';
          html += `<button class="page-btn ${activeClass}" onclick="changePage(${p})">${p}</button>`;
        } else if (p === requestCurrentPage - 2 || p === requestCurrentPage + 2) {
          html += `<span style="padding:0 4px; color:var(--gray-muted);">...</span>`;
        }
      }

      const nextDisabled = requestCurrentPage === maxPages ? 'disabled' : '';
      html += `<button class="page-btn ${nextDisabled}" onclick="changePage(${requestCurrentPage + 1})">Next <i class="fas fa-chevron-right"></i></button>`;

      container.innerHTML = html;
    }

    // Export Dropdown Toggle Handlers
    function toggleExportMenu(e) {
      if (e) e.stopPropagation();
      const menu = document.getElementById('exportMenu');
      if (menu) menu.classList.toggle('show');
    }

    function triggerExport(type) {
      const menu = document.getElementById('exportMenu');
      if (menu) menu.classList.remove('show');
      exportData(type);
    }

    document.addEventListener('click', (e) => {
      const dropdown = document.getElementById('exportDropdown');
      if (dropdown && !dropdown.contains(e.target)) {
        const menu = document.getElementById('exportMenu');
        if (menu) menu.classList.remove('show');
      }
    });

    // Export Functionality (Copy, CSV, Excel, PDF, Print) based on Checkbox selection or Filtered results
    function exportData(type) {
      let exportItems = [];
      if (selectedRequestIds.size > 0) {
        exportItems = (appData.requests || []).filter(r => selectedRequestIds.has(r.id));
      } else {
        exportItems = getFilteredRequests();
      }

      if (exportItems.length === 0) {
        showToast('No request records available to export.', 'warning');
        return;
      }

      const fileDate = new Date().toISOString().slice(0, 10);

      switch (type) {
        case 'copy':
          copyToClipboard(exportItems);
          break;
        case 'csv':
          downloadCSV(exportItems, fileDate);
          break;
        case 'excel':
          downloadExcel(exportItems, fileDate);
          break;
        case 'pdf':
          downloadPDF(exportItems, fileDate);
          break;
        case 'print':
          printTableData(exportItems);
          break;
      }
    }

    function copyToClipboard(items) {
      let text = "Applicant\tEmail\tSpecialty\tSubmitted Date\tStatus\tBio/Statement\n";
      items.forEach(r => {
        text += `${r.name}\t${r.email}\t${r.specialty || 'N/A'}\t${formatDate(r.submitted)}\t${r.status}\t${(r.bio || '').replace(/[\r\n\t]+/g, ' ')}\n`;
      });

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          showToast(`${items.length} request item(s) copied to clipboard!`, 'success');
        }).catch(() => {
          fallbackCopyText(text, items.length);
        });
      } else {
        fallbackCopyText(text, items.length);
      }
    }

    function fallbackCopyText(text, count) {
      const textarea = document.createElement('textarea');
      textarea.value = text;
      document.body.appendChild(textarea);
      textarea.select();
      document.execCommand('copy');
      document.body.removeChild(textarea);
      showToast(`${count} request item(s) copied to clipboard!`, 'success');
    }

    function downloadCSV(items, dateStr) {
      let csv = '"Applicant","Email","Specialty","Submitted Date","Status","Bio/Statement"\n';
      items.forEach(r => {
        const name = `"${(r.name || '').replace(/"/g, '""')}"`;
        const email = `"${(r.email || '').replace(/"/g, '""')}"`;
        const spec = `"${(r.specialty || 'Applicant').replace(/"/g, '""')}"`;
        const date = `"${formatDate(r.submitted).replace(/"/g, '""')}"`;
        const status = `"${(r.status || '').replace(/"/g, '""')}"`;
        const bio = `"${(r.bio || '').replace(/"/g, '""').replace(/[\r\n]+/g, ' ')}"`;
        csv += `${name},${email},${spec},${date},${status},${bio}\n`;
      });

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `bitewise_access_requests_${dateStr}.csv`;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
      showToast(`CSV exported successfully (${items.length} items)`, 'success');
    }

    function downloadExcel(items, dateStr) {
      if (window.XLSX) {
        const wsData = [
          ["Applicant Name", "Email Address", "Specialty / Title", "Submitted Date", "Status", "Statement / Bio"]
        ];
        items.forEach(r => {
          wsData.push([
            r.name,
            r.email,
            r.specialty || 'Applicant',
            formatDate(r.submitted),
            r.status.toUpperCase(),
            r.bio || 'N/A'
          ]);
        });

        const ws = XLSX.utils.aoa_to_sheet(wsData);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Access Requests");
        XLSX.writeFile(wb, `bitewise_access_requests_${dateStr}.xlsx`);
        showToast(`Excel (.xlsx) exported successfully!`, 'success');
      } else {
        let excelContent = `<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="UTF-8"></head><body><table border="1"><thead><tr><th>Applicant Name</th><th>Email</th><th>Specialty</th><th>Submitted Date</th><th>Status</th><th>Bio</th></tr></thead><tbody>`;
        items.forEach(r => {
          excelContent += `<tr><td>${escapeHtml(r.name)}</td><td>${escapeHtml(r.email)}</td><td>${escapeHtml(r.specialty || 'N/A')}</td><td>${formatDate(r.submitted)}</td><td>${escapeHtml(r.status)}</td><td>${escapeHtml(r.bio || '')}</td></tr>`;
        });
        excelContent += `</tbody></table></body></html>`;

        const blob = new Blob([excelContent], { type: 'application/vnd.ms-excel' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `bitewise_access_requests_${dateStr}.xls`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast(`Excel exported successfully!`, 'success');
      }
    }

    function downloadPDF(items, dateStr) {
      if (window.jspdf && window.jspdf.jsPDF) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'landscape', unit: 'pt' });

        doc.setFillColor(30, 74, 59);
        doc.rect(0, 0, doc.internal.pageSize.width, 50, 'F');

        doc.setFontSize(18);
        doc.setTextColor(255, 255, 255);
        doc.setFont("helvetica", "bold");
        doc.text("BiteWise Administrator Report", 40, 32);

        doc.setFontSize(10);
        doc.setTextColor(94, 113, 120);
        doc.setFont("helvetica", "normal");
        doc.text(`Contributor Access Requests | Export Date: ${new Date().toLocaleString()} | Total Items: ${items.length}`, 40, 68);

        const head = [["#", "Applicant Name", "Email Address", "Specialty", "Submitted Date", "Status"]];
        const body = items.map((r, index) => [
          index + 1,
          r.name,
          r.email,
          r.specialty || 'Applicant',
          formatDate(r.submitted),
          r.status.toUpperCase()
        ]);

        if (doc.autoTable) {
          doc.autoTable({
            head: head,
            body: body,
            startY: 80,
            theme: 'grid',
            headStyles: { fillColor: [30, 74, 59], textColor: [255, 255, 255], fontStyle: 'bold' },
            alternateRowStyles: { fillColor: [251, 249, 244] },
            styles: { fontSize: 9.5, cellPadding: 6 }
          });
        }

        doc.save(`bitewise_access_requests_${dateStr}.pdf`);
        showToast(`PDF report exported successfully!`, 'success');
      } else {
        printTableData(items);
      }
    }

    function printTableData(items) {
      const printWin = window.open('', '_blank', 'width=950,height=750');
      printWin.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
          <title>BiteWise - Contributor Access Requests Report</title>
          <style>
            body { font-family: 'Inter', system-ui, sans-serif; padding: 32px; color: #1e2a2f; background: #fff; }
            .print-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #1e4a3b; padding-bottom: 16px; margin-bottom: 20px; }
            .brand { font-size: 24px; font-weight: 800; color: #1e4a3b; }
            .subtitle { color: #5e7178; font-size: 13px; margin-top: 4px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #ece7df; padding: 10px 14px; text-align: left; font-size: 13px; }
            th { background: #1e4a3b; color: #ffffff; text-transform: uppercase; font-size: 11px; letter-spacing: 0.6px; font-weight: 700; }
            tr:nth-child(even) { background: #fbf9f4; }
            .status { font-weight: 700; text-transform: capitalize; padding: 2px 8px; border-radius: 12px; font-size: 11px; display: inline-block; }
            .status.pending { background: #fdf6e6; color: #b8860b; }
            .status.approved { background: #eaf6f0; color: #2e7d5a; }
            .status.rejected { background: #fdf2f2; color: #c0392b; }
          </style>
        </head>
        <body>
          <div class="print-header">
            <div>
              <div class="brand"><i class="fas fa-utensils"></i> BiteWise Administrator</div>
              <div class="subtitle">Contributor Access Requests Report &bull; ${new Date().toLocaleString()}</div>
            </div>
            <div style="font-weight:700; color:#5e7178;">Total Records: ${items.length}</div>
          </div>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Applicant</th>
                <th>Email</th>
                <th>Specialty</th>
                <th>Submitted On</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              ${items.map((r, i) => `
                <tr>
                  <td>${i + 1}</td>
                  <td><strong>${escapeHtml(r.name)}</strong></td>
                  <td>${escapeHtml(r.email)}</td>
                  <td>${escapeHtml(r.specialty || 'Applicant')}</td>
                  <td>${formatDate(r.submitted)}</td>
                  <td><span class="status ${escapeHtml(r.status)}">${escapeHtml(r.status)}</span></td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </body>
        </html>
      `);
      printWin.document.close();
      printWin.focus();
      setTimeout(() => {
        printWin.print();
        printWin.close();
      }, 350);
      showToast('Print dialog opened.', 'info');
    }

    // Render Contributors Grid
    function renderContributors() {
      const query = (document.getElementById('contributorSearch').value || '').toLowerCase();
      const filter = document.getElementById('contributorStatusFilter').value;

      let list = appData.contributors || [];
      if (filter !== 'all') {
        list = list.filter(c => c.status === filter);
      }
      if (query) {
        list = list.filter(c => 
          c.name.toLowerCase().includes(query) || 
          c.email.toLowerCase().includes(query) ||
          (c.specialty && c.specialty.toLowerCase().includes(query))
        );
      }

      const grid = document.getElementById('contributorsGrid');
      document.getElementById('contributorCount').textContent = `Showing ${list.length} contributor${list.length === 1 ? '' : 's'}`;

      if (list.length === 0) {
        grid.innerHTML = `
          <div class="empty-state" style="grid-column: 1 / -1;">
            <i class="fas fa-user-slash"></i>
            <h4>No contributors found</h4>
            <p>Approved contributors will appear in this section.</p>
          </div>
        `;
        return;
      }

      grid.innerHTML = list.map(c => `
        <div class="contributor-card">
          <div class="contributor-header">
            <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(c.name)}&background=1e4a3b&color=d9a84b&size=54" class="contributor-avatar" alt="${escapeHtml(c.name)}" />
            <div class="contributor-info">
              <h4>${escapeHtml(c.name)}</h4>
              <p>${escapeHtml(c.email)}</p>
              <span class="status-badge ${escapeHtml(c.status)}" style="margin-top:4px;">${escapeHtml(c.status === 'approved' ? 'Active' : c.status)}</span>
            </div>
          </div>
          <div class="specialty-pill">
            <i class="fas fa-certificate"></i> ${escapeHtml(c.specialty || 'Diet & Recipe Author')}
          </div>
          <p class="contributor-bio">${escapeHtml(c.bio || 'No bio or statement provided.')}</p>
          <div class="contributor-actions">
            <button class="action-btn view" onclick="viewContributorDetails(${c.id})">
              <i class="fas fa-user"></i> Profile
            </button>
            ${c.status === 'approved' ? `
              <button class="action-btn suspend" onclick="openSuspendModal(${c.id}, '${escapeHtml(c.name)}')">
                <i class="fas fa-pause"></i> Suspend
              </button>
            ` : `
              <button class="action-btn reactivate" onclick="openReactivateModal(${c.id}, '${escapeHtml(c.name)}')">
                <i class="fas fa-play"></i> Reactivate
              </button>
            `}
          </div>
        </div>
      `).join('');
    }

    // View Request Details Modal
    function viewRequestDetails(id) {
      const req = (appData.requests || []).find(r => r.id === id);
      if (!req) return;

      const modalBody = document.getElementById('modalBody');
      modalBody.innerHTML = `
        <div class="detail-row">
          <span class="detail-label">Applicant Name:</span>
          <span class="detail-value"><strong>${escapeHtml(req.name)}</strong></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Email Address:</span>
          <span class="detail-value">${escapeHtml(req.email)}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Specialty / Title:</span>
          <span class="detail-value">${escapeHtml(req.specialty || 'General Culinary Author')}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Submission Date:</span>
          <span class="detail-value">${formatDate(req.submitted)}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Application Status:</span>
          <span class="detail-value"><span class="status-badge ${escapeHtml(req.status)}">${escapeHtml(req.status)}</span></span>
        </div>
        ${req.rejection_reason ? `
        <div class="detail-row">
          <span class="detail-label">Rejection Reason:</span>
          <span class="detail-value" style="color:var(--danger);">${escapeHtml(req.rejection_reason)}</span>
        </div>` : ''}
        <div class="detail-row">
          <span class="detail-label">Statement / Bio:</span>
          <span class="detail-value" style="white-space:pre-wrap; background:var(--cream); padding:14px; border-radius:14px; border:1px solid var(--cream-dark);">${escapeHtml(req.bio || 'No statement provided by applicant.')}</span>
        </div>
      `;

      const footer = document.getElementById('modalFooter');
      footer.innerHTML = `
        <button class="btn btn-secondary" onclick="closeModal('requestModal')">Close</button>
        ${req.status === 'pending' ? `
          <button class="btn btn-danger" onclick="closeModal('requestModal'); openRejectModal(${req.id});">
            <i class="fas fa-times"></i> Reject
          </button>
          <button class="btn btn-primary" onclick="closeModal('requestModal'); approveRequestDirect(${req.id});">
            <i class="fas fa-check"></i> Approve Application
          </button>
        ` : ''}
      `;

      openModal('requestModal');
    }

    // View Contributor Details Modal
    function viewContributorDetails(id) {
      const cont = (appData.contributors || []).find(c => c.id === id);
      if (!cont) return;

      const body = document.getElementById('contributorDetailsBody');
      body.innerHTML = `
        <div style="display:flex; align-items:center; gap:18px; margin-bottom:20px; padding-bottom:18px; border-bottom:1px solid var(--cream-dark);">
          <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(cont.name)}&background=1e4a3b&color=d9a84b&size=64" style="width:64px; height:64px; border-radius:50%; border:2px solid var(--accent-gold);" />
          <div>
            <h3 style="font-size:19px; font-weight:800; color:var(--primary-deep);">${escapeHtml(cont.name)}</h3>
            <p style="color:var(--gray-muted); font-size:14px;">${escapeHtml(cont.email)}</p>
            <span class="status-badge ${escapeHtml(cont.status)}" style="margin-top:6px;">${escapeHtml(cont.status === 'approved' ? 'Active Contributor' : cont.status)}</span>
          </div>
        </div>
        <div class="detail-row">
          <span class="detail-label">Specialty:</span>
          <span class="detail-value">${escapeHtml(cont.specialty || 'Culinary Contributor')}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Joined On:</span>
          <span class="detail-value">${formatDate(cont.joined)}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Bio / Profile:</span>
          <span class="detail-value" style="white-space:pre-wrap; background:var(--cream); padding:14px; border-radius:14px; border:1px solid var(--cream-dark);">${escapeHtml(cont.bio || 'No bio statement supplied.')}</span>
        </div>
      `;
      openModal('contributorDetailsModal');
    }

    // Approve Request Directly
    async function approveRequestDirect(id) {
      showLoading(true);
      try {
        const res = await fetch(`/admin/api/requests/${id}/approve`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          }
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Approval failed.');
        showToast(data.message || 'Contributor approved successfully!', 'success');
        await loadAdminData(false);
      } catch (err) {
        console.error(err);
        showToast(err.message || 'An error occurred during approval.', 'error');
      } finally {
        showLoading(false);
      }
    }

    function openRejectModal(id) {
      document.getElementById('rejectRequestId').value = id;
      document.getElementById('rejectionReason').value = '';
      openModal('rejectModal');
    }

    async function submitReject() {
      const id = document.getElementById('rejectRequestId').value;
      const reason = document.getElementById('rejectionReason').value;
      closeModal('rejectModal');
      showLoading(true);

      try {
        const res = await fetch(`/admin/api/requests/${id}/reject`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          },
          body: JSON.stringify({ reason: reason })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Rejection failed.');
        showToast(data.message || 'Application rejected.', 'info');
        await loadAdminData(false);
      } catch (err) {
        console.error(err);
        showToast(err.message || 'An error occurred.', 'error');
      } finally {
        showLoading(false);
      }
    }

    function openSuspendModal(id, name) {
      document.getElementById('suspendContributorId').value = id;
      document.getElementById('suspendContributorName').textContent = name;
      openModal('suspendModal');
    }

    async function submitSuspend() {
      const id = document.getElementById('suspendContributorId').value;
      closeModal('suspendModal');
      showLoading(true);

      try {
        const res = await fetch(`/admin/api/contributors/${id}/suspend`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          }
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Suspension failed.');
        showToast(data.message || 'Contributor suspended.', 'warning');
        await loadAdminData(false);
      } catch (err) {
        console.error(err);
        showToast(err.message || 'An error occurred.', 'error');
      } finally {
        showLoading(false);
      }
    }

    function openReactivateModal(id, name) {
      document.getElementById('reactivateContributorId').value = id;
      document.getElementById('reactivateContributorName').textContent = name;
      openModal('reactivateModal');
    }

    async function submitReactivate() {
      const id = document.getElementById('reactivateContributorId').value;
      closeModal('reactivateModal');
      showLoading(true);

      try {
        const res = await fetch(`/admin/api/contributors/${id}/reactivate`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          }
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Reactivation failed.');
        showToast(data.message || 'Contributor reactivated.', 'success');
        await loadAdminData(false);
      } catch (err) {
        console.error(err);
        showToast(err.message || 'An error occurred.', 'error');
      } finally {
        showLoading(false);
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadAdminData();
    });
  </script>
</body>
</html>
