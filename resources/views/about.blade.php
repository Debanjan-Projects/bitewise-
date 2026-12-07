<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>About Us · BiteWise</title>
  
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
      line-height: 1.6;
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

    /* ----- TYPOGRAPHY HELPERS ----- */
    .section-header {
      text-align: center;
      max-width: 740px;
      margin: 0 auto 52px;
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
      margin-bottom: 14px;
      border: 1px solid rgba(58, 123, 92, 0.15);
    }
    .eyebrow-badge.gold {
      background: var(--accent-gold-light);
      color: #926b1f;
      border-color: rgba(217, 168, 75, 0.3);
    }
    .section-title {
      font-size: clamp(2rem, 3.6vw, 2.75rem);
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.03em;
      line-height: 1.2;
      margin-bottom: 12px;
      text-align: center;
    }
    .section-sub {
      color: var(--gray-muted);
      font-size: 1.1rem;
      line-height: 1.6;
      text-align: center;
      margin-bottom: 40px;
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

    /* ============================================================
       STICKY NAVIGATION BAR
       ============================================================ */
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
       ABOUT PAGE HERO
       ============================================================ */
    .about-hero {
      padding: 60px 0 48px;
      text-align: center;
      background: linear-gradient(180deg, rgba(230, 240, 234, 0.5) 0%, rgba(251, 249, 244, 1) 100%);
      border-bottom: 1px solid rgba(30, 74, 59, 0.05);
      position: relative;
    }
    .page-title {
      font-size: clamp(2.4rem, 4.4vw, 3.4rem);
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.03em;
      line-height: 1.16;
      margin-bottom: 14px;
    }
    .page-title .highlight-text {
      background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-fresh) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .page-subtitle {
      font-size: 1.15rem;
      color: var(--charcoal-soft);
      max-width: 740px;
      margin: 0 auto 32px;
      line-height: 1.65;
    }
    .hero-impact-strip {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .hero-impact-pill {
      background: white;
      border: 1px solid var(--gray-border);
      padding: 9px 22px;
      border-radius: var(--radius-btn);
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--primary-deep);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.04);
    }
    .hero-impact-pill i {
      color: var(--accent-gold);
    }

    /* ============================================================
       THE BITEWISE ORIGIN & MISSION (2-Column Story)
       ============================================================ */
    .story-section {
      padding: 60px 0 40px;
    }
    .story-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 50px;
      align-items: center;
    }
    .story-content h2 {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.025em;
      line-height: 1.25;
      margin-bottom: 18px;
    }
    .story-content p {
      color: var(--charcoal-soft);
      font-size: 1.05rem;
      line-height: 1.7;
      margin-bottom: 24px;
    }
    .story-tenets {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 24px;
    }
    .tenet-card {
      background: white;
      border: 1px solid var(--gray-border);
      border-radius: 16px;
      padding: 16px 18px;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }
    .tenet-card:hover {
      border-color: var(--primary-fresh);
      transform: translateY(-2px);
    }
    .tenet-card h4 {
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .tenet-card p {
      font-size: 0.85rem;
      color: var(--gray-muted);
      margin-bottom: 0;
      line-height: 1.45;
    }

    /* Visual Side */
    .story-visual-wrap {
      position: relative;
    }
    .story-main-img-card {
      background: white;
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-border);
      position: relative;
    }
    .story-main-img-card img {
      width: 100%;
      height: 380px;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }
    .story-main-img-card:hover img {
      transform: scale(1.03);
    }
    .story-floating-badge {
      position: absolute;
      top: -18px;
      right: -18px;
      background: white;
      border-radius: 18px;
      padding: 14px 20px;
      box-shadow: 0 16px 36px rgba(0,0,0,0.1);
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      gap: 12px;
      animation: floatBadge 4s ease-in-out infinite alternate;
    }
    .story-badge-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }
    .story-quote-card {
      position: absolute;
      bottom: -22px;
      left: -20px;
      background: white;
      border-radius: 18px;
      padding: 16px 22px;
      box-shadow: 0 16px 36px rgba(0,0,0,0.1);
      border: 1px solid var(--gray-border);
      max-width: 290px;
      animation: floatBadge 5s ease-in-out 1s infinite alternate;
    }
    .story-quote-text {
      font-size: 0.88rem;
      font-style: italic;
      color: var(--charcoal-soft);
      line-height: 1.4;
      margin-bottom: 6px;
    }
    .story-quote-author {
      font-size: 0.76rem;
      font-weight: 700;
      color: var(--primary-deep);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    @keyframes floatBadge {
      0% { transform: translateY(0); }
      100% { transform: translateY(-8px); }
    }

    /* ============================================================
       WHY BITEWISE FEATURE GRID (#why-bitewise)
       ============================================================ */
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 28px;
      margin-bottom: 70px;
    }
    .feature-item {
      background: white;
      border-radius: var(--radius-card);
      padding: 34px 28px;
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-border);
      transition: var(--transition);
      text-align: left;
      display: flex;
      flex-direction: column;
      position: relative;
    }
    .feature-item:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.3);
    }
    .feature-item .icon-box {
      width: 58px;
      height: 58px;
      border-radius: 16px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 20px;
      transition: var(--transition);
    }
    .feature-item:hover .icon-box {
      background: var(--primary-deep);
      color: white;
      transform: scale(1.05);
    }
    .feature-item h4 {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 10px;
      letter-spacing: -0.015em;
    }
    .feature-item p {
      color: var(--charcoal-soft);
      font-size: 0.95rem;
      line-height: 1.6;
    }

    /* ============================================================
       4-STAGE VERIFICATION PIPELINE
       ============================================================ */
    .pipeline-section {
      padding: 60px 0;
      background: linear-gradient(180deg, rgba(240, 237, 232, 0.4) 0%, rgba(251, 249, 244, 0.8) 100%);
      border-radius: var(--radius-lg);
      margin-bottom: 70px;
      border: 1px solid var(--gray-border);
    }
    .pipeline-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
      padding: 0 32px;
      position: relative;
    }
    .pipeline-card {
      background: white;
      border-radius: 18px;
      padding: 28px 22px;
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-sm);
      position: relative;
      transition: var(--transition);
    }
    .pipeline-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card-hover);
      border-color: var(--primary-fresh);
    }
    .pipeline-step-badge {
      font-size: 0.8rem;
      font-weight: 800;
      color: var(--primary-deep);
      background: var(--primary-light);
      padding: 4px 12px;
      border-radius: 30px;
      display: inline-block;
      margin-bottom: 14px;
    }
    .pipeline-card h3 {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 8px;
      letter-spacing: -0.01em;
    }
    .pipeline-card p {
      font-size: 0.88rem;
      color: var(--gray-muted);
      line-height: 1.55;
    }

    /* ============================================================
       INTERACTIVE ROLE ECOSYSTEM TABS
       ============================================================ */
    .ecosystem-section {
      background: #ffffff;
      border-radius: var(--radius-card);
      padding: 48px 40px;
      box-shadow: var(--shadow-card);
      border: 1px solid var(--gray-border);
      margin-bottom: 70px;
    }
    .role-tabs {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-bottom: 36px;
      flex-wrap: wrap;
    }
    .role-tab-btn {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      padding: 12px 28px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--charcoal-soft);
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .role-tab-btn:hover {
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
    }
    .role-tab-btn.active {
      background: var(--primary-deep);
      color: #ffffff;
      border-color: var(--primary-deep);
      box-shadow: 0 4px 14px rgba(30, 74, 59, 0.2);
    }
    .role-content-panel {
      display: none;
      animation: fadeIn 0.3s ease;
    }
    .role-content-panel.active {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 40px;
      align-items: center;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .role-info h3 {
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 12px;
      letter-spacing: -0.02em;
    }
    .role-info p {
      color: var(--charcoal-soft);
      font-size: 1.02rem;
      line-height: 1.65;
      margin-bottom: 22px;
    }
    .role-list {
      list-style: none;
      margin-bottom: 26px;
    }
    .role-list li {
      padding: 9px 0;
      font-size: 0.96rem;
      color: var(--charcoal);
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .role-badge-box {
      background: var(--cream);
      border-radius: 24px;
      padding: 38px 30px;
      text-align: center;
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-sm);
    }
    .role-badge-box i {
      font-size: 3.8rem;
      color: var(--accent-gold);
      margin-bottom: 16px;
      display: inline-block;
    }
    .role-badge-box h4 {
      font-size: 1.3rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 6px;
    }
    .role-badge-box p {
      color: var(--gray-muted);
      font-size: 0.92rem;
      line-height: 1.5;
    }

    /* ============================================================
       STANDARDS & COMPARISON TABLE (BiteWise vs Generic)
       ============================================================ */
    .comparison-section {
      margin-bottom: 70px;
    }
    .comparison-table-wrap {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      overflow: hidden;
    }
    .comparison-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    .comparison-table th {
      padding: 20px 24px;
      background: var(--primary-lighter);
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--primary-deep);
      border-bottom: 1px solid var(--gray-border);
    }
    .comparison-table td {
      padding: 18px 24px;
      font-size: 0.93rem;
      border-bottom: 1px solid var(--gray-soft);
      color: var(--charcoal);
    }
    .comparison-table tr:last-child td {
      border-bottom: none;
    }
    .table-check {
      color: var(--primary-fresh);
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .table-cross {
      color: #b54949;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* ============================================================
       ADVISORY BOARD & LEADERSHIP SPOTLIGHT
       ============================================================ */
    .advisory-section {
      margin-bottom: 70px;
    }
    .advisory-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 26px;
    }
    .adviser-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 30px 24px;
      text-align: center;
      transition: var(--transition);
    }
    .adviser-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.3);
    }
    .adviser-avatar-wrap {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      margin: 0 auto 18px;
      overflow: hidden;
      border: 3px solid var(--primary-light);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .adviser-avatar-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .adviser-card h4 {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 4px;
    }
    .adviser-role {
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--primary-fresh);
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 12px;
      display: block;
    }
    .adviser-bio {
      font-size: 0.88rem;
      color: var(--gray-muted);
      line-height: 1.5;
    }

    /* ============================================================
       INTERACTIVE FAQ ACCORDION
       ============================================================ */
    .faq-section {
      max-width: 860px;
      margin: 0 auto 70px;
    }
    .faq-item {
      background: #ffffff;
      border: 1px solid var(--gray-border);
      border-radius: 16px;
      margin-bottom: 14px;
      overflow: hidden;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }
    .faq-item:hover {
      border-color: rgba(58, 123, 92, 0.3);
    }
    .faq-question {
      padding: 20px 24px;
      font-weight: 700;
      font-size: 1.05rem;
      color: var(--charcoal);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      user-select: none;
      gap: 16px;
    }
    .faq-question i {
      transition: transform 0.3s ease;
      color: var(--primary-fresh);
      font-size: 0.95rem;
    }
    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
      padding: 0 24px;
      color: var(--charcoal-soft);
      font-size: 0.98rem;
      line-height: 1.65;
    }
    .faq-item.open {
      border-color: rgba(58, 123, 92, 0.35);
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    }
    .faq-item.open .faq-answer {
      max-height: 220px;
      padding: 0 24px 22px;
    }
    .faq-item.open .faq-question i {
      transform: rotate(180deg);
    }

    /* ============================================================
       CALL TO ACTION BANNER
       ============================================================ */
    .cta-section {
      text-align: center;
      background: linear-gradient(135deg, var(--primary-deep) 0%, #123026 100%);
      color: white;
      padding: 64px 36px;
      border-radius: var(--radius-lg);
      margin-bottom: 70px;
      box-shadow: 0 24px 50px rgba(30,74,59,0.22);
      position: relative;
      overflow: hidden;
    }
    .cta-section::before {
      content: '';
      position: absolute;
      top: -80px;
      right: -80px;
      width: 260px;
      height: 260px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.25) 0%, transparent 70%);
      pointer-events: none;
    }
    .cta-section h2 {
      font-size: clamp(2.2rem, 3.8vw, 2.8rem);
      font-weight: 800;
      margin-bottom: 12px;
      letter-spacing: -0.025em;
    }
    .cta-section p {
      color: rgba(255,255,255,0.85);
      font-size: 1.12rem;
      max-width: 620px;
      margin: 0 auto 30px;
      line-height: 1.6;
    }
    .cta-buttons {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }
    .cta-trust-items {
      display: flex;
      justify-content: center;
      gap: 24px;
      flex-wrap: wrap;
      font-size: 0.85rem;
      color: #b9cfc3;
    }
    .cta-trust-items span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .cta-trust-items i {
      color: var(--accent-gold);
    }

    /* ============================================================
       ROLE SELECTION MODAL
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
      animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes modalSlideUp {
      from { transform: translateY(24px) scale(0.97); opacity: 0; }
      to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .modal-close-btn {
      position: absolute;
      top: 18px;
      right: 18px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--cream);
      border: 1px solid var(--gray-border);
      font-size: 1.1rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--charcoal-soft);
      transition: var(--transition);
    }
    .modal-close-btn:hover {
      background: var(--gray-soft);
      color: var(--charcoal);
    }
    .role-modal h3 {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 8px;
    }
    .role-modal p {
      color: var(--gray-muted);
      margin-bottom: 26px;
      font-size: 0.98rem;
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
    @media (max-width: 990px) {
      .story-grid { grid-template-columns: 1fr; gap: 40px; }
      .pipeline-grid { grid-template-columns: repeat(2, 1fr); }
      .role-content-panel.active { grid-template-columns: 1fr; gap: 30px; }
    }
    @media (max-width: 840px) {
      .nav-links { display: none; }
      .nav-actions .btn-primary { display: none; }
      .hamburger { display: flex; }
      .page-title { font-size: 2.1rem; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
      .ecosystem-section { padding: 32px 24px; }
      .story-floating-badge, .story-quote-card { display: none; }
    }
    @media (max-width: 600px) {
      .container { padding: 0 20px; }
      .pipeline-grid { grid-template-columns: 1fr; }
      .feature-grid { grid-template-columns: 1fr; }
      .story-tenets { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; gap: 30px; }
      .cta-section { padding: 48px 24px; }
      .footer-bottom { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

  <!-- ============================================================
       NAVIGATION BAR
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
        <a href="{{ route('recipes') }}" class="nav-link-item">Recipes</a>
        <a href="{{ route('diet-plans') }}" class="nav-link-item">Diet Plans</a>
        <a href="{{ route('about') }}" class="nav-link-item active">About</a>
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
  <header class="about-hero">
    <div class="container">
      <div class="eyebrow-badge">
        <i class="fas fa-seedling"></i> Our Story & Purpose
      </div>
      <h1 class="page-title">
        Nourish with Purpose.<br>
        <span class="highlight-text">Culinary Art Meets Nutritional Science.</span>
      </h1>
      <p class="page-subtitle">
        BiteWise is the accredited culinary platform uniting health-conscious food explorers, registered dietitians, and master chefs under one transparent, ad-free ecosystem.
      </p>

      <div class="hero-impact-strip">
        <div class="hero-impact-pill">
          <i class="fas fa-utensils"></i> 500+ Tested Recipes
        </div>
        <div class="hero-impact-pill">
          <i class="fas fa-user-check"></i> 100% Admin-Vetted Authors
        </div>
        <div class="hero-impact-pill">
          <i class="fas fa-users"></i> 15,000+ Active Seekers
        </div>
        <div class="hero-impact-pill">
          <i class="fas fa-ban"></i> Zero Sponsored Junk Ads
        </div>
      </div>
    </div>
  </header>

  <!-- ============================================================
       MAIN CONTENT CONTAINER
       ============================================================ -->
  <main class="container">
    
    <!-- THE BITEWISE STORY & MANIFESTO -->
    <section class="story-section">
      <div class="story-grid">
        
        <div class="story-content">
          <div class="eyebrow-badge gold">
            <i class="fas fa-award"></i> The Origin Story
          </div>
          <h2>Bridging the Void Between Flavor & Clinical Precision</h2>
          <p>
            The modern internet is flooded with misleading fad diets, unverified blog recipes, and cluttered advertisements that push commercial ultra-processed foods. Eating well shouldn't require deciphering conflicting information or sacrificing the joy of genuine cooking.
          </p>
          <p>
            BiteWise was created with an uncompromising conviction: <strong>food is both medicine and celebration</strong>. We built a platform where culinary artistry and nutritional biochemistry live side by side, verified by administrative oversight so you can cook with complete confidence.
          </p>

          <div class="story-tenets">
            <div class="tenet-card">
              <h4><i class="fas fa-leaf" style="color:var(--primary-fresh);"></i> Real Food First</h4>
              <p>Wholesome, unadulterated ingredients without commercial additives or shortcuts.</p>
            </div>
            <div class="tenet-card">
              <h4><i class="fas fa-flask" style="color:var(--accent-gold);"></i> Science-Backed</h4>
              <p>Nutritional calculations verified against clinical dietary reference databases.</p>
            </div>
            <div class="tenet-card">
              <h4><i class="fas fa-shield-check" style="color:var(--primary-deep);"></i> Vetted Authors</h4>
              <p>Only certified chefs and clinical nutritionists receive publishing authorization.</p>
            </div>
            <div class="tenet-card">
              <h4><i class="fas fa-comments" style="color:#d9534f;"></i> Honest Community</h4>
              <p>Authentic feedback from real home cooks with transparent star ratings.</p>
            </div>
          </div>
        </div>

        <div class="story-visual-wrap">
          <div class="story-main-img-card">
            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&auto=format&fit=crop&q=80" alt="Master chef preparing fresh organic herbs" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&auto=format&fit=crop&q=80';" />
          </div>

          <!-- Floating badge 1 (top right) -->
          <div class="story-floating-badge">
            <div class="story-badge-icon">
              <i class="fas fa-check-double"></i>
            </div>
            <div>
              <div style="font-size:0.75rem; color:var(--gray-muted); font-weight:700;">EDITORIAL INTEGRITY</div>
              <div style="font-size:0.92rem; font-weight:800; color:var(--charcoal);">100% Quality Audited</div>
            </div>
          </div>

          <!-- Floating quote card (bottom left) -->
          <div class="story-quote-card">
            <div class="story-quote-text">
              "When you eat with clarity, vitality follows naturally."
            </div>
            <div class="story-quote-author">
              — The BiteWise Philosophy
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- WHY BITEWISE CORE PILLARS (#why-bitewise) -->
    <section id="why-bitewise" style="padding-top:40px;">
      <div class="section-header">
        <div class="eyebrow-badge">
          <i class="fas fa-shield-heart"></i> Platform Standards
        </div>
        <h2 class="section-title">Why BiteWise?</h2>
        <p class="section-sub">
          A community engineered for authentic recipes, nutritional transparency, and verified contributors.
        </p>
      </div>
      
      <div class="feature-grid">
        <div class="feature-item">
          <div class="icon-box">
            <i class="fas fa-search"></i>
          </div>
          <h4>Discover Chef-Crafted Recipes</h4>
          <p>Explore an expanding library of chef-crafted, whole-food recipes with full macro breakdowns and allergen notices.</p>
        </div>

        <div class="feature-item">
          <div class="icon-box" style="background:var(--accent-gold-light); color:#9c7322;">
            <i class="fas fa-clipboard-list"></i>
          </div>
          <h4>Tailored Diet Plans</h4>
          <p>Calorie targets and meal-by-meal blueprints calibrated for your personal wellness goals—from Keto to Plant-Based.</p>
        </div>

        <div class="feature-item">
          <div class="icon-box">
            <i class="fas fa-user-check"></i>
          </div>
          <h4>Trusted Contributors</h4>
          <p>Admin-approved authors, clinical nutritionists, and certified master chefs guarantee culinary safety and quality.</p>
        </div>

        <div class="feature-item">
          <div class="icon-box" style="background:#eaf2ee; color:var(--primary-fresh);">
            <i class="fas fa-star"></i>
          </div>
          <h4>Honest Community Ratings</h4>
          <p>Unbiased star ratings, culinary notes, and verified preparation feedback from registered food seekers.</p>
        </div>

        <div class="feature-item">
          <div class="icon-box" style="background:var(--accent-gold-light); color:#9c7322;">
            <i class="fas fa-chart-pie"></i>
          </div>
          <h4>100% Macro Transparency</h4>
          <p>Accurate protein, carbohydrate, fat, and calorie tracking for every single protocol to eliminate dietary guesswork.</p>
        </div>

        <div class="feature-item">
          <div class="icon-box">
            <i class="fas fa-shield-halved"></i>
          </div>
          <h4>Admin Verification & Security</h4>
          <p>Multi-level administrative oversight guaranteeing platform safety, credential validation, and continuous quality assurance.</p>
        </div>
      </div>
    </section>

    <!-- 4-STAGE EDITORIAL & VERIFICATION PIPELINE -->
    <section class="pipeline-section">
      <div class="section-header" style="margin-bottom:38px;">
        <div class="eyebrow-badge gold">
          <i class="fas fa-microscope"></i> Rigorous Quality Assurance
        </div>
        <h2 class="section-title">Our 4-Stage Verification Pipeline</h2>
        <p class="section-sub" style="margin-bottom:0;">
          How every dish and meal protocol is evaluated before appearing on the public platform.
        </p>
      </div>

      <div class="pipeline-grid">
        <div class="pipeline-card">
          <span class="pipeline-step-badge">Stage 01</span>
          <h3>Author Credentials</h3>
          <p>Admins verify professional culinary training, dietitian licensing, and background credentials prior to granting publishing access.</p>
        </div>

        <div class="pipeline-card">
          <span class="pipeline-step-badge">Stage 02</span>
          <h3>Nutrient Calibration</h3>
          <p>Ingredient quantities, caloric calculations, and macronutrient balances are checked against standard food science data.</p>
        </div>

        <div class="pipeline-card">
          <span class="pipeline-step-badge">Stage 03</span>
          <h3>Kitchen Usability</h3>
          <p>Step-by-step instructions are reviewed for clarity, timing, equipment, and mandatory allergen disclosures.</p>
        </div>

        <div class="pipeline-card">
          <span class="pipeline-step-badge">Stage 04</span>
          <h3>Seeker Review Loop</h3>
          <p>Community ratings and feedback loops provide continuous auditing to keep only the highest-performing recipes active.</p>
        </div>
      </div>
    </section>

    <!-- INTERACTIVE ROLE ECOSYSTEM TABS -->
    <section class="ecosystem-section">
      <div class="section-header" style="margin-bottom:32px;">
        <div class="eyebrow-badge">
          <i class="fas fa-users-cog"></i> Role-Based Architecture
        </div>
        <h2 class="section-title">The BiteWise Ecosystem</h2>
        <p class="section-sub" style="margin-bottom:24px;">
          Empowering three distinct user roles with specialized tools and tailored workflows.
        </p>
      </div>

      <div class="role-tabs">
        <button class="role-tab-btn active" onclick="switchRoleTab('seeker', this)">
          <i class="fas fa-heart"></i> Food Seekers
        </button>
        <button class="role-tab-btn" onclick="switchRoleTab('contributor', this)">
          <i class="fas fa-pen-nib"></i> Contributors
        </button>
        <button class="role-tab-btn" onclick="switchRoleTab('admin', this)">
          <i class="fas fa-user-shield"></i> Administrators
        </button>
      </div>

      <!-- SEEKER PANEL -->
      <div class="role-content-panel active" id="role-seeker">
        <div class="role-info">
          <h3>Empowering Food Explorers</h3>
          <p>
            Seekers enjoy instant, zero-friction access to explore accredited culinary creations, customize daily calorie targets, bookmark recipes, and track nutrition goals with total peace of mind.
          </p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Instant self-registration with zero waiting period</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Save favorite recipes & meal protocols to personal studio</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Submit community ratings and helpful preparation notes</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Personalize daily target calories and dietary preferences</li>
          </ul>
          <a href="{{ route('register') }}" class="btn-primary">
            Join as Seeker (Instant) &rarr;
          </a>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-utensils"></i>
          <h4>Food Explorer Studio</h4>
          <p>Browse 500+ chef recipes and tailored diet plans immediately without wait time.</p>
        </div>
      </div>

      <!-- CONTRIBUTOR PANEL -->
      <div class="role-content-panel" id="role-contributor">
        <div class="role-info">
          <h3>Accredited Creators & Master Chefs</h3>
          <p>
            Contributors are vetted culinary professionals and certified dietitians authorized to publish original recipes, structured diet plans, and health protocols.
          </p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Request contributor access via standardized application</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Publish recipes & meal plans with full verified macro data</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Dedicated Contributor Studio dashboard for content management</li>
            <li><i class="fas fa-check-circle" style="color:var(--accent-gold);"></i> Build professional reputation through community engagement</li>
          </ul>
          <a href="{{ route('register') }}?role=contributor" class="btn-secondary" style="border-color:var(--accent-gold); color:#8d651a; font-weight:700;">
            Request Contributor Access &rarr;
          </a>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-award"></i>
          <h4>Verified Creator Studio</h4>
          <p>Publish meal collections and gain recognized author credentials subject to admin review.</p>
        </div>
      </div>

      <!-- ADMIN PANEL -->
      <div class="role-content-panel" id="role-admin">
        <div class="role-info">
          <h3>Platform Quality & Governance</h3>
          <p>
            Administrators govern the platform, verify contributor credentials, oversee public content quality, and enforce platform security policies.
          </p>
          <ul class="role-list">
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Approve or reject pending contributor applications</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Suspend or reactivate contributor authoring privileges</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Monitor platform audit trails with CSV data exports</li>
            <li><i class="fas fa-check-circle" style="color:var(--primary-deep);"></i> Full security and user management controls</li>
          </ul>
          <a href="{{ route('login', ['portal' => 'admin']) }}" class="btn-secondary">
            Admin Portal Sign-In &rarr;
          </a>
        </div>
        <div class="role-badge-box">
          <i class="fas fa-shield-alt"></i>
          <h4>Administrator Governance</h4>
          <p>Ensures maximum trust, recipe safety, and reliable nutritional guidance.</p>
        </div>
      </div>
    </section>

    <!-- BITEWISE VS GENERIC COMPARISON -->
    <section class="comparison-section">
      <div class="section-header">
        <div class="eyebrow-badge gold">
          <i class="fas fa-scale-balanced"></i> Honest Comparison
        </div>
        <h2 class="section-title">The BiteWise Difference</h2>
        <p class="section-sub">
          See how our accredited standard compares to generic, unverified recipe sites.
        </p>
      </div>

      <div class="comparison-table-wrap">
        <table class="comparison-table">
          <thead>
            <tr>
              <th>Feature / Standard</th>
              <th>Generic Recipe Websites</th>
              <th style="background:var(--primary-light); color:var(--primary-deep);">BiteWise Standard</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Author Credibility</strong></td>
              <td><span class="table-cross"><i class="fas fa-times"></i> Anyone with an email address</span></td>
              <td><span class="table-check"><i class="fas fa-check-circle"></i> Admin-vetted chefs & dietitians only</span></td>
            </tr>
            <tr>
              <td><strong>Nutritional Data</strong></td>
              <td><span class="table-cross"><i class="fas fa-times"></i> Unchecked user estimates</span></td>
              <td><span class="table-check"><i class="fas fa-check-circle"></i> 100% Macro-audited with calorie breakdown</span></td>
            </tr>
            <tr>
              <td><strong>Distraction-Free Experience</strong></td>
              <td><span class="table-cross"><i class="fas fa-times"></i> Auto-playing video ads & popups</span></td>
              <td><span class="table-check"><i class="fas fa-check-circle"></i> Clean, ad-free focus on wholesome cooking</span></td>
            </tr>
            <tr>
              <td><strong>Structured Diet Programs</strong></td>
              <td><span class="table-cross"><i class="fas fa-times"></i> Disconnected single recipes</span></td>
              <td><span class="table-check"><i class="fas fa-check-circle"></i> Full day-by-day & meal-wise diet plans</span></td>
            </tr>
            <tr>
              <td><strong>Interactive Cooking Tools</strong></td>
              <td><span class="table-cross"><i class="fas fa-times"></i> Static text walls</span></td>
              <td><span class="table-check"><i class="fas fa-check-circle"></i> Live servings scaling & ingredient checklist</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ADVISORY BOARD & CULINARY CONTRIBUTORS -->
    <section class="advisory-section">
      <div class="section-header">
        <div class="eyebrow-badge">
          <i class="fas fa-id-card-clip"></i> Advisory Leadership
        </div>
        <h2 class="section-title">Meet Our Culinary & Health Advisors</h2>
        <p class="section-sub">
          The certified specialists ensuring clinical safety and gourmet culinary excellence across BiteWise.
        </p>
      </div>

      <div class="advisory-grid">
        <div class="adviser-card">
          <div class="adviser-avatar-wrap">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300&auto=format&fit=crop&q=80" alt="Anna Kowalski" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Anna+K&background=3a7b5c&color=fff';" />
          </div>
          <h4>Anna Kowalski, MS, RD</h4>
          <span class="adviser-role">Lead Clinical Dietitian</span>
          <p class="adviser-bio">Specialist in metabolic health, Mediterranean dietary protocols, and cardiovascular wellness.</p>
        </div>

        <div class="adviser-card">
          <div class="adviser-avatar-wrap">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&auto=format&fit=crop&q=80" alt="Marcus Rivera" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Marcus+R&background=1e4a3b&color=fff';" />
          </div>
          <h4>Marcus Rivera</h4>
          <span class="adviser-role">Executive Chef & Standards Lead</span>
          <p class="adviser-bio">Farm-to-table culinary director specializing in nutrient-dense preparation and high-protein gourmet cooking.</p>
        </div>

        <div class="adviser-card">
          <div class="adviser-avatar-wrap">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=300&auto=format&fit=crop&q=80" alt="Elena Vance" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Elena+V&background=d9a84b&color=fff';" />
          </div>
          <h4>Elena Vance, CNC</h4>
          <span class="adviser-role">Holistic Nutrition Director</span>
          <p class="adviser-bio">Certified nutritional consultant specializing in low-carb, keto, and plant-based cleansing meal programs.</p>
        </div>

        <div class="adviser-card">
          <div class="adviser-avatar-wrap">
            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=300&auto=format&fit=crop&q=80" alt="Dr. Julian Thorne" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Julian+T&background=2e6349&color=fff';" />
          </div>
          <h4>Dr. Julian Thorne, PhD</h4>
          <span class="adviser-role">Nutritional Biochemistry Advisor</span>
          <p class="adviser-bio">Researcher dedicated to nutrient bioavailability, gut microbiome health, and whole-food longevity.</p>
        </div>
      </div>
    </section>

    <!-- INTERACTIVE FAQ ACCORDION -->
    <section class="faq-section">
      <div class="section-header">
        <div class="eyebrow-badge">
          <i class="fas fa-question-circle"></i> Answers & Clarity
        </div>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-sub">Got questions about BiteWise? We've got answers.</p>
      </div>

      <div class="faq-item open">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>How are BiteWise contributors verified?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          When an author requests contributor access, BiteWise administrators evaluate their qualifications, culinary experience, and submitted credentials before granting publishing permissions. This ensures all recipes and diet plans adhere to strict clinical and culinary standards.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>Are recipe macronutrients accurate?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes! Every recipe published on BiteWise undergoes macro verification against standardized ingredient nutritional databases to guarantee reliable calorie, protein, carb, and fat breakdowns.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>Is BiteWise free for Food Seekers?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Absolutely. Food Seekers can register instantly at zero cost to browse recipes, save favorites, follow diet plans, and submit community ratings.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>How do I request Contributor access?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Simply select "Request Contributor Access" during registration. Fill in your culinary credentials and experience, and an administrator will review your application.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span>Can I access my saved recipes across multiple devices?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes! When you log into your Seeker account, your saved dishes, personalized calorie targets, and dietary preferences sync seamlessly across desktop, tablet, and mobile browsers.
        </div>
      </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="cta-section">
      <h2>Ready to discover better food choices?</h2>
      <p>
        Join thousands of mindful food seekers, certified dietitians, and accredited chefs on BiteWise today. Start eating with clarity and flavor.
      </p>
      <div class="cta-buttons">
        <button class="btn-accent get-started-btn"><i class="fas fa-rocket"></i> Get Started Free</button>
        <a href="{{ route('recipes') }}" class="btn-secondary" style="background:transparent; color:white; border-color:rgba(255,255,255,0.4);"><i class="fas fa-utensils"></i> Explore Recipes</a>
      </div>
      <div class="cta-trust-items">
        <span><i class="fas fa-check-circle"></i> Instant Seeker Access</span>
        <span><i class="fas fa-check-circle"></i> 100% Ad-Free Experience</span>
        <span><i class="fas fa-check-circle"></i> Admin-Audited Quality</span>
      </div>
    </section>

  </main>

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

        <!-- Navigation Links -->
        <div>
          <h4>Explore</h4>
          <ul class="footer-links-list">
            <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Home</a></li>
            <li><a href="{{ route('recipes') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Explore Recipes</a></li>
            <li><a href="{{ route('diet-plans') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Diet Plans</a></li>
            <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> About BiteWise</a></li>
          </ul>
        </div>

        <!-- Account Links -->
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

        <!-- Platform Portals -->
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
       JAVASCRIPT LOGIC
       - Role Tab Switching (Seeker, Contributor, Admin)
       - Interactive FAQ Accordion
       - Mobile Menu Drawer Toggle
       - Role Selection Modal Toggle
       ============================================================ -->
  <script>
    function switchRoleTab(role, btnEl) {
      document.querySelectorAll('.role-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.role-content-panel').forEach(p => p.classList.remove('active'));
      
      if (btnEl) btnEl.classList.add('active');
      const panel = document.getElementById(`role-${role}`);
      if (panel) panel.classList.add('active');
    }

    function toggleFaq(el) {
      const item = el.closest('.faq-item');
      if (item) {
        item.classList.toggle('open');
      }
    }

    function closeModal(id) {
      const modal = document.getElementById(id);
      if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Mobile Navigation Drawer Toggle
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
  </script>
</body>
</html>
