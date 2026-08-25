<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'BiteWise') }} · Discover Better Recipes & Tailored Diet Plans</title>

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
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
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
      justify-content: center;
      gap: 8px;
      letter-spacing: -0.01em;
      border: 1px solid transparent;
      text-decoration: none;
      width: 100%;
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
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    .btn-secondary:hover {
      background: var(--gray-soft);
      border-color: #b0bbb5;
      color: var(--charcoal);
    }

    /* ----- Navbar ----- */
    .navbar {
      padding: 20px 0;
      background: rgba(251, 249, 244, 0.95);
      backdrop-filter: blur(6px);
      border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .navbar .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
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
    .nav-back {
      text-decoration: none;
      color: var(--charcoal);
      font-weight: 600;
      font-size: 0.95rem;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: 0.15s;
    }
    .nav-back:hover {
      color: var(--primary-deep);
    }

    /* ----- Auth Card Section ----- */
    .auth-section {
      padding: 40px 0 60px;
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .auth-card {
      background: white;
      border-radius: 40px;
      padding: 38px 36px;
      box-shadow: var(--shadow-card);
      width: 100%;
      max-width: 540px;
      border: 1px solid rgba(0,0,0,0.02);
    }

    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 6px;
      color: var(--charcoal);
    }
    .form-group input, .form-group select, .form-group textarea {
      width: 100%;
      padding: 14px 18px;
      border-radius: 18px;
      border: 1px solid #d9e0dc;
      font-size: 1rem;
      background: #fafaf8;
      transition: 0.15s;
      font-family: inherit;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
      outline: none;
      border-color: var(--primary-fresh);
      background: white;
      box-shadow: 0 0 0 4px rgba(58, 123, 92, 0.08);
    }
    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .input-error {
      color: #dc2626;
      font-size: 0.82rem;
      margin-top: 5px;
      font-weight: 500;
    }

    .status-note {
      background: #f2f7f4;
      border-radius: 20px;
      padding: 14px 18px;
      margin: 16px 0;
      font-size: 0.9rem;
      color: var(--primary-deep);
      border-left: 4px solid var(--primary-fresh);
      line-height: 1.45;
    }
    .status-pending {
      background: #fbf2e0;
      border-left-color: var(--accent-gold);
      color: #785312;
    }
    .status-danger {
      background: #fee2e2;
      border-left-color: #ef4444;
      color: #991b1b;
    }

    .inline-link {
      color: var(--primary-deep);
      font-weight: 600;
      text-decoration: none;
      border-bottom: 1px dotted;
    }
    .inline-link:hover {
      color: #143b2e;
    }

    /* Tabs */
    .login-tabs {
      display: flex;
      gap: 8px;
      margin: 24px 0 28px;
      flex-wrap: wrap;
    }
    .login-tab {
      flex: 1;
      background: var(--gray-soft);
      border: 1px solid transparent;
      padding: 13px 10px;
      border-radius: 40px;
      font-weight: 600;
      color: #3f4e54;
      cursor: pointer;
      transition: 0.15s;
      font-size: 0.9rem;
      text-align: center;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none;
    }
    .login-tab.active {
      background: var(--primary-deep);
      color: white;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.15);
    }
    .login-tab.admin-tab {
      background: #eae3d8;
    }
    .login-tab.admin-tab.active {
      background: #6b5c4b;
      color: white;
    }

    /* Footer */
    .auth-footer {
      padding: 24px 0;
      text-align: center;
      font-size: 0.85rem;
      color: #6a7c82;
      border-top: 1px solid rgba(0,0,0,0.04);
    }

    @media (max-width: 600px) {
      .auth-card {
        padding: 28px 20px;
        border-radius: 28px;
      }
      .login-tabs {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <!-- Top Bar -->
  <header class="navbar">
    <div class="container">
      <a href="{{ url('/') }}" class="logo">
        <i class="fas fa-leaf"></i> BiteWise
      </a>
      <a href="{{ url('/') }}" class="nav-back">
        <i class="fas fa-arrow-left"></i> Back to Home
      </a>
    </div>
  </header>

  <!-- Auth Card Slot -->
  <main class="auth-section container">
    {{ $slot }}
  </main>

  <!-- Footer -->
  <footer class="auth-footer">
    <div class="container">
      &copy; {{ date('Y') }} BiteWise. Better food, better habits. Version 2.0
    </div>
  </footer>

</body>
</html>
