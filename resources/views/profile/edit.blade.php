<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BiteWise · Admin Security Profile</title>

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

    /* ========== BASE RESETS ========== */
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
      background: rgba(192, 57, 43, 0.15);
      border: 1px solid rgba(192, 57, 43, 0.3);
      color: #ff7675;
      padding: 10px 16px;
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: var(--transition);
    }

    .logout-btn:hover {
      background: var(--danger);
      color: #ffffff;
      border-color: var(--danger);
    }

    /* ========== MAIN CONTENT AREA ========== */
    .main-content {
      margin-left: var(--sidebar-width);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    /* Top Bar */
    .top-bar {
      height: 80px;
      background: #ffffff;
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 36px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: var(--shadow-sm);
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
    }

    .top-bar-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .portal-link-btn {
      background: var(--cream);
      color: var(--primary-deep);
      border: 1px solid var(--gray-light);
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

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 20px;
      color: var(--primary-deep);
      cursor: pointer;
    }

    /* Page Content */
    .page-content {
      padding: 32px 36px 60px;
    }

    /* ========== PROFILE HERO CARD ========== */
    .profile-hero-card {
      background: linear-gradient(135deg, var(--primary-deep) 0%, #132620 100%);
      color: #ffffff;
      border-radius: var(--radius-card);
      padding: 32px;
      margin-bottom: 32px;
      box-shadow: var(--shadow-card);
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .profile-hero-card::after {
      content: '';
      position: absolute;
      right: -30px;
      top: -30px;
      width: 220px;
      height: 220px;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.15) 0%, rgba(0,0,0,0) 70%);
      border-radius: 50%;
      pointer-events: none;
    }

    .profile-avatar-wrapper {
      position: relative;
    }

    .profile-avatar-img {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      border: 3px solid var(--accent-gold);
      object-fit: cover;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .profile-avatar-badge {
      position: absolute;
      bottom: 2px;
      right: 2px;
      background: var(--accent-gold);
      color: var(--charcoal);
      width: 26px;
      height: 26px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      border: 2px solid var(--sidebar-bg);
    }

    .profile-hero-details {
      flex: 1;
    }

    .profile-hero-details h2 {
      font-size: 24px;
      font-weight: 800;
      color: #ffffff;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .profile-hero-details p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 14px;
      margin-top: 4px;
    }

    .profile-meta-pills {
      display: flex;
      gap: 10px;
      margin-top: 14px;
      flex-wrap: wrap;
    }

    .meta-pill {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.15);
      padding: 4px 12px;
      border-radius: var(--radius-pill);
      font-size: 12px;
      font-weight: 600;
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .meta-pill i {
      color: var(--accent-gold);
    }

    /* ========== TWO-COLUMN GRID ========== */
    .profile-grid {
      display: grid;
      grid-template-columns: 1fr 380px;
      gap: 28px;
    }

    .profile-section-card {
      background: #ffffff;
      border-radius: var(--radius-card);
      border: 1px solid rgba(30, 74, 59, 0.06);
      box-shadow: var(--shadow-card);
      padding: 28px;
      margin-bottom: 28px;
    }

    .section-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--cream-dark);
    }

    .section-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .section-icon.green {
      background: var(--primary-light);
      color: var(--primary-deep);
    }

    .section-icon.gold {
      background: var(--accent-gold-light);
      color: var(--warning);
    }

    .section-icon.red {
      background: var(--danger-bg);
      color: var(--danger);
    }

    .section-header-text h3 {
      font-size: 17px;
      font-weight: 700;
      color: var(--charcoal);
    }

    .section-header-text p {
      font-size: 12.5px;
      color: var(--gray-muted);
    }

    /* ========== FORM STYLING ========== */
    .form-group {
      margin-bottom: 20px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .form-label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: var(--charcoal);
      margin-bottom: 6px;
    }

    .form-input,
    .form-textarea {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid var(--cream-dark);
      border-radius: var(--radius-sm);
      background: var(--cream);
      color: var(--charcoal);
      font-size: 14px;
      font-family: inherit;
      transition: var(--transition);
      outline: none;
    }

    .form-input:focus,
    .form-textarea:focus {
      background: #ffffff;
      border-color: var(--primary-deep);
      box-shadow: 0 0 0 3px rgba(30, 74, 59, 0.1);
    }

    .form-input[readonly] {
      background: var(--gray-soft);
      color: var(--gray-muted);
      cursor: not-allowed;
    }

    .input-with-icon {
      position: relative;
    }

    .input-with-icon .form-input {
      padding-right: 42px;
    }

    .toggle-pw-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--gray-muted);
      cursor: pointer;
      font-size: 15px;
    }

    .toggle-pw-btn:hover {
      color: var(--primary-deep);
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: var(--radius-pill);
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: inherit;
      box-shadow: var(--shadow-sm);
    }

    .btn-primary {
      background: var(--primary-deep);
      color: #ffffff;
    }
    .btn-primary:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(30, 74, 59, 0.25);
    }

    .btn-warning {
      background: var(--accent-gold);
      color: var(--charcoal);
    }
    .btn-warning:hover {
      background: var(--accent-gold-hover);
      transform: translateY(-1px);
    }

    .btn-danger {
      background: var(--danger-bg);
      color: var(--danger);
      border: 1px solid rgba(192, 57, 43, 0.3);
    }
    .btn-danger:hover {
      background: var(--danger);
      color: #ffffff;
    }

    .btn-secondary {
      background: var(--cream-dark);
      color: var(--charcoal);
    }
    .btn-secondary:hover {
      background: var(--gray-light);
    }

    .form-error {
      color: var(--danger);
      font-size: 12px;
      margin-top: 4px;
      font-weight: 500;
    }

    .alert-success {
      background: var(--success-bg);
      border: 1px solid rgba(46, 125, 90, 0.3);
      color: var(--success);
      padding: 12px 16px;
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      font-weight: 600;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* ========== AUDIT WIDGET ========== */
    .audit-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .audit-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      background: var(--cream);
      border-radius: var(--radius-sm);
      border: 1px solid var(--cream-dark);
    }

    .audit-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--gray-muted);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .audit-val {
      font-size: 13px;
      font-weight: 700;
      color: var(--charcoal);
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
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
      border-radius: 28px;
      max-width: 520px;
      width: 100%;
      box-shadow: 0 24px 48px rgba(0,0,0,0.2);
      border: 1px solid rgba(30, 74, 59, 0.1);
      overflow: hidden;
      animation: slideUp 0.25s ease-out;
    }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .modal-header {
      padding: 24px 28px 18px;
      background: var(--cream);
      border-bottom: 1px solid var(--cream-dark);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-body {
      padding: 24px 28px;
    }

    .modal-footer {
      padding: 18px 28px 24px;
      background: var(--cream);
      border-top: 1px solid var(--cream-dark);
      display: flex;
      justify-content: flex-end;
      gap: 12px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .profile-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.open {
        transform: translateX(0);
      }
      .main-content {
        margin-left: 0;
      }
      .menu-toggle {
        display: block;
      }
      .top-bar {
        padding: 0 20px;
      }
      .page-content {
        padding: 20px 16px 40px;
      }
      .form-row {
        grid-template-columns: 1fr;
      }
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
        <span class="badge-admin">{{ ucfirst(Auth::user()->role) }}</span>
      </div>

      <nav class="sidebar-nav">
        <span class="nav-label">Navigation</span>
        @if (Auth::user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="nav-item">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#requests" class="nav-item">
            <i class="fas fa-clock"></i>
            <span>Pending Requests</span>
          </a>
          <a href="{{ route('admin.dashboard') }}#contributors" class="nav-item">
            <i class="fas fa-users"></i>
            <span>Contributors</span>
          </a>
        @elseif (Auth::user()->isContributor())
          <a href="{{ route('contributor.dashboard') }}" class="nav-item">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('contributor.dashboard') }}#recipes" class="nav-item">
            <i class="fas fa-utensils"></i>
            <span>My Recipes</span>
          </a>
          <a href="{{ route('contributor.dashboard') }}#diet-plans" class="nav-item">
            <i class="fas fa-leaf"></i>
            <span>Diet Plans</span>
          </a>
        @else
          <a href="{{ route('seeker.dashboard') }}" class="nav-item">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
          </a>
        @endif

        <span class="nav-label" style="margin-top: 14px;">Account</span>
        <a href="{{ url('/profile') }}" class="nav-item active">
          <i class="fas fa-user-shield"></i>
          <span>Security Profile</span>
        </a>
        <a href="{{ url('/') }}" class="nav-item" target="_blank">
          <i class="fas fa-external-link-alt"></i>
          <span>Visit Main Site</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="admin-profile">
          <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e4a3b&color=d9a84b&size=40" alt="{{ Auth::user()->name }}" />
          <div class="admin-info">
            <span class="admin-name">{{ Auth::user()->name }}</span>
            <span class="admin-email">{{ Auth::user()->email }}</span>
          </div>
        </div>
        <button class="logout-btn" onclick="document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i>
          <span>Sign Out</span>
        </button>
      </div>
    </aside>

    <!-- ========== MAIN CONTENT AREA ========== -->
    <main class="main-content">

      <!-- Top Bar -->
      <header class="top-bar">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
          <i class="fas fa-bars"></i>
        </button>
        <div class="top-bar-title">
          <h1>{{ ucfirst(Auth::user()->role) }} Security Profile</h1>
          <p>Manage account credentials, security preferences, and account protection</p>
        </div>
        <div class="top-bar-actions">
          @if (Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="portal-link-btn" title="Back to Dashboard">
              <i class="fas fa-arrow-left"></i> Dashboard
            </a>
          @elseif (Auth::user()->isContributor())
            <a href="{{ route('contributor.dashboard') }}" class="portal-link-btn" title="Back to Dashboard">
              <i class="fas fa-arrow-left"></i> Dashboard
            </a>
          @else
            <a href="{{ route('seeker.dashboard') }}" class="portal-link-btn" title="Back to Dashboard">
              <i class="fas fa-arrow-left"></i> Dashboard
            </a>
          @endif
          <a href="{{ url('/') }}" class="portal-link-btn" title="View Public Website">
            <i class="fas fa-globe"></i> View Site
          </a>
        </div>
      </header>

      <!-- Page Content -->
      <div class="page-content">

        <!-- ========== PROFILE HERO CARD ========== -->
        <div class="profile-hero-card">
          <div class="profile-avatar-wrapper">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=d9a84b&color=1e4a3b&size=90" class="profile-avatar-img" alt="{{ Auth::user()->name }}" />
            <div class="profile-avatar-badge" title="Super Administrator"><i class="fas fa-shield-alt"></i></div>
          </div>
          <div class="profile-hero-details">
            <h2>
              {{ Auth::user()->name }}
              <span class="badge-admin" style="font-size: 11px;"><i class="fas fa-check-circle"></i> {{ ucfirst(Auth::user()->role) }}</span>
            </h2>
            <p>{{ Auth::user()->email }}</p>
            <div class="profile-meta-pills">
              <span class="meta-pill"><i class="fas fa-user-tag"></i> {{ Auth::user()->specialty ?? 'Super Administrator' }}</span>
              <span class="meta-pill"><i class="fas fa-calendar-alt"></i> Member since {{ Auth::user()->created_at ? Auth::user()->created_at->format('M Y') : 'N/A' }}</span>
              <span class="meta-pill"><i class="fas fa-lock"></i> SSL Encrypted & Secured</span>
            </div>
          </div>
        </div>

        <!-- Session Flash Status Alert -->
        @if (session('status') === 'profile-updated')
          <div class="alert-success">
            <i class="fas fa-check-circle"></i> Administrator profile details updated successfully.
          </div>
        @elseif (session('status') === 'password-updated')
          <div class="alert-success">
            <i class="fas fa-check-circle"></i> Administrator security password updated successfully.
          </div>
        @endif

        <!-- ========== TWO-COLUMN PROFILE GRID ========== -->
        <div class="profile-grid">

          <!-- Left Column: Forms -->
          <div>
            
            <!-- Section 1: Update Profile Details -->
            <div class="profile-section-card">
              <div class="section-header">
                <div class="section-icon green"><i class="fas fa-user-edit"></i></div>
                <div class="section-header-text">
                  <h3>Administrator Profile Details</h3>
                  <p>Update your display name, contact email, and administrative title</p>
                </div>
              </div>

              <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required autocomplete="name" />
                    @error('name')
                      <div class="form-error">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                    @error('email')
                      <div class="form-error">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label" for="specialty">Specialty / Administrative Title</label>
                  <input type="text" id="specialty" name="specialty" class="form-input" value="{{ old('specialty', $user->specialty ?? 'Lead Platform Administrator') }}" placeholder="e.g. Lead Platform Administrator & Security Officer" />
                  @error('specialty')
                    <div class="form-error">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label class="form-label" for="bio">Admin Bio / Responsibility Statement</label>
                  <textarea id="bio" name="bio" class="form-textarea" rows="3" placeholder="Brief statement about your administrator responsibilities...">{{ old('bio', $user->bio) }}</textarea>
                  @error('bio')
                    <div class="form-error">{{ $message }}</div>
                  @enderror
                </div>

                <div style="display:flex; justify-content:flex-end;">
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Profile Changes
                  </button>
                </div>
              </form>
            </div>

            <!-- Section 2: Update Password -->
            <div class="profile-section-card">
              <div class="section-header">
                <div class="section-icon gold"><i class="fas fa-key"></i></div>
                <div class="section-header-text">
                  <h3>Security & Password Management</h3>
                  <p>Ensure your admin account uses a strong, random password</p>
                </div>
              </div>

              <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                  <label class="form-label" for="current_password">Current Password</label>
                  <div class="input-with-icon">
                    <input type="password" id="current_password" name="current_password" class="form-input" autocomplete="current-password" required />
                    <button type="button" class="toggle-pw-btn" onclick="togglePassword('current_password', this)">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                  @error('current_password', 'updatePassword')
                    <div class="form-error">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label" for="password">New Password</label>
                    <div class="input-with-icon">
                      <input type="password" id="password" name="password" class="form-input" autocomplete="new-password" required />
                      <button type="button" class="toggle-pw-btn" onclick="togglePassword('password', this)">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    @error('password', 'updatePassword')
                      <div class="form-error">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <div class="input-with-icon">
                      <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password" required />
                      <button type="button" class="toggle-pw-btn" onclick="togglePassword('password_confirmation', this)">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    @error('password_confirmation', 'updatePassword')
                      <div class="form-error">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div style="display:flex; justify-content:flex-end;">
                  <button type="submit" class="btn btn-warning">
                    <i class="fas fa-lock"></i> Update Security Password
                  </button>
                </div>
              </form>
            </div>

          </div>

          <!-- Right Column: Audit & Emergency Actions -->
          <div>
            
            <!-- Audit Widget -->
            <div class="profile-section-card">
              <div class="section-header">
                <div class="section-icon green"><i class="fas fa-user-shield"></i></div>
                <div class="section-header-text">
                  <h3>Security & Session Audit</h3>
                  <p>Current active session metrics</p>
                </div>
              </div>

              <div class="audit-list">
                <div class="audit-item">
                  <span class="audit-label"><i class="fas fa-user-check" style="color:var(--primary-deep);"></i> Access Level</span>
                  <span class="audit-val"><span class="badge-admin">Super Admin</span></span>
                </div>

                <div class="audit-item">
                  <span class="audit-label"><i class="fas fa-network-wired" style="color:var(--info);"></i> Current IP Address</span>
                  <span class="audit-val">{{ request()->ip() }}</span>
                </div>

                <div class="audit-item">
                  <span class="audit-label"><i class="fas fa-shield-alt" style="color:var(--success);"></i> Session Guard</span>
                  <span class="audit-val" style="color:var(--success);">Active & Encrypted</span>
                </div>

                <div class="audit-item">
                  <span class="audit-label"><i class="fas fa-fingerprint" style="color:var(--warning);"></i> User ID</span>
                  <span class="audit-val">#{{ Auth::id() }}</span>
                </div>

                <div class="audit-item">
                  <span class="audit-label"><i class="fas fa-clock" style="color:var(--gray-muted);"></i> Session Time</span>
                  <span class="audit-val">{{ now()->format('h:i A (T)') }}</span>
                </div>
              </div>
            </div>

            <!-- Danger Zone -->
            <div class="profile-section-card" style="border-color: rgba(192, 57, 43, 0.2);">
              <div class="section-header">
                <div class="section-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="section-header-text">
                  <h3 style="color: var(--danger);">Emergency Account Deletion</h3>
                  <p>Permanently remove account permissions</p>
                </div>
              </div>

              <p style="font-size:13px; color:var(--gray-muted); margin-bottom:18px; line-height:1.5;">
                Once your administrator account is deleted, all access to the BiteWise Admin Portal will be permanently revoked.
              </p>

              <button class="btn btn-danger" style="width:100%; justify-content:center;" onclick="openModal('deleteModal')">
                <i class="fas fa-trash-alt"></i> Delete Admin Account
              </button>
            </div>

          </div>

        </div><!-- /profile-grid -->

      </div><!-- /page-content -->
    </main>
  </div>

  <!-- Delete Account Modal -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 style="color:var(--danger);"><i class="fas fa-exclamation-circle"></i> Confirm Account Deletion</h3>
        </div>
        <button class="modal-close" style="background:none; border:none; font-size:22px; cursor:pointer;" onclick="closeModal('deleteModal')">&times;</button>
      </div>

      <form method="POST" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')

        <div class="modal-body">
          <p style="font-size:14px; color:var(--charcoal); margin-bottom:16px;">
            Are you sure you want to delete your administrator account? Please enter your current password to confirm.
          </p>

          <div class="form-group">
            <label class="form-label" for="delete_password">Current Password</label>
            <input type="password" id="delete_password" name="password" class="form-input" placeholder="Enter your password..." required />
            @error('password', 'userDeletion')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
          <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Confirm Permanent Deletion
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function togglePassword(inputId, btn) {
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

    function openModal(id) {
      document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
    }

    @if ($errors->userDeletion->isNotEmpty())
      openModal('deleteModal');
    @endif
  </script>
</body>
</html>
