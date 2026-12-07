<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BiteWise · Discover Better Recipes & Tailored Diet Plans</title>
  
  <!-- Fonts & Icons -->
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
      --primary-fresh-hover: #316c50;
      --primary-light: #e6f0ea;
      --primary-lighter: #f2f7f4;
      --accent-gold: #d9a84b;
      --accent-gold-hover: #c49439;
      --accent-gold-light: #fef7e9;
      --cream: #fbf9f4;
      --cream-dark: #f2eee6;
      --charcoal: #1e2a2f;
      --charcoal-soft: #38464d;
      --gray-muted: #64757c;
      --gray-soft: #f0ede8;
      --gray-border: #e6e1d8;
      --white: #ffffff;
      
      --shadow-sm: 0 2px 8px rgba(30, 74, 59, 0.04);
      --shadow-card: 0 12px 30px rgba(30, 42, 47, 0.05);
      --shadow-card-hover: 0 20px 42px rgba(30, 74, 59, 0.12);
      --shadow-glow: 0 8px 24px rgba(58, 123, 92, 0.2);
      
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
      overflow-x: hidden;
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
      max-width: 720px;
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
      font-size: clamp(2rem, 3.8vw, 2.75rem);
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.03em;
      line-height: 1.18;
      margin-bottom: 14px;
    }
    .section-sub {
      color: var(--gray-muted);
      font-size: 1.1rem;
      line-height: 1.6;
      font-weight: 400;
    }

    /* ----- BUTTONS ----- */
    .btn-primary {
      background: var(--primary-deep);
      border: 1px solid transparent;
      color: white;
      font-weight: 600;
      padding: 13px 32px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 14px rgba(30, 74, 59, 0.18);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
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
      padding: 13px 30px;
      border-radius: var(--radius-btn);
      font-size: 0.95rem;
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
      padding: 13px 32px;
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
    .btn-outline-primary {
      background: transparent;
      border: 1.5px solid var(--primary-deep);
      color: var(--primary-deep);
      font-weight: 600;
      padding: 11px 26px;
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
    .btn-outline-primary:hover {
      background: var(--primary-deep);
      color: white;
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
       HERO SECTION (Split 2-Column Professional Layout)
       ============================================================ */
    .hero {
      padding: 64px 0 76px;
      position: relative;
    }
    .hero-grid {
      display: grid;
      grid-template-columns: 1.12fr 0.88fr;
      gap: 56px;
      align-items: center;
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: white;
      border: 1px solid var(--gray-border);
      padding: 7px 18px;
      border-radius: 40px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--charcoal);
      margin-bottom: 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .hero-badge i {
      color: var(--accent-gold);
    }
    .hero h1 {
      font-size: clamp(2.6rem, 5.2vw, 4.2rem);
      font-weight: 800;
      letter-spacing: -0.035em;
      line-height: 1.1;
      color: var(--charcoal);
      margin-bottom: 22px;
    }
    .hero h1 .highlight-text {
      background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-fresh) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      position: relative;
      display: inline-block;
    }
    .hero-desc {
      font-size: 1.18rem;
      color: var(--charcoal-soft);
      line-height: 1.65;
      margin-bottom: 34px;
      max-width: 580px;
    }
    .hero-cta-group {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 42px;
    }
    .hero-cta-group .btn-primary {
      padding: 16px 36px;
      font-size: 1.02rem;
    }
    .hero-cta-group .btn-secondary {
      padding: 16px 32px;
      font-size: 1.02rem;
    }

    /* Trust metrics under CTA */
    .hero-trust {
      display: flex;
      align-items: center;
      gap: 18px;
      padding-top: 24px;
      border-top: 1px solid var(--gray-border);
    }
    .avatar-stack {
      display: flex;
      align-items: center;
    }
    .avatar-stack img {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 2.5px solid var(--cream);
      margin-left: -10px;
      object-fit: cover;
    }
    .avatar-stack img:first-child {
      margin-left: 0;
    }
    .trust-text {
      font-size: 0.9rem;
      color: var(--charcoal-soft);
      line-height: 1.35;
    }
    .trust-stars {
      color: var(--accent-gold);
      font-size: 0.85rem;
      margin-bottom: 2px;
    }

    /* Hero Right Showcase */
    .hero-showcase {
      position: relative;
    }
    .hero-card-main {
      background: white;
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: 0 24px 50px rgba(30, 42, 47, 0.1);
      border: 1px solid rgba(30, 74, 59, 0.08);
      position: relative;
      transition: var(--transition);
    }
    .hero-card-main:hover {
      transform: translateY(-4px);
      box-shadow: 0 30px 60px rgba(30, 74, 59, 0.14);
    }
    .hero-img-wrap {
      position: relative;
      width: 100%;
      height: 260px;
      background: #e8eee9;
      overflow: hidden;
    }
    .hero-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }
    .hero-card-main:hover .hero-img-wrap img {
      transform: scale(1.04);
    }
    .hero-badge-float {
      position: absolute;
      top: 16px;
      left: 16px;
      background: rgba(30, 74, 59, 0.92);
      backdrop-filter: blur(8px);
      color: white;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 40px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .hero-badge-float i {
      color: var(--accent-gold);
    }
    .hero-card-body {
      padding: 24px 28px;
    }
    .hero-meta-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }
    .hero-tag {
      font-size: 0.76rem;
      font-weight: 700;
      color: var(--primary-fresh);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .hero-cal-badge {
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--primary-deep);
      background: var(--primary-light);
      padding: 4px 12px;
      border-radius: 40px;
    }
    .hero-dish-title {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 14px;
      letter-spacing: -0.02em;
    }
    /* Macro preview */
    .macro-preview-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      background: var(--cream);
      padding: 12px 14px;
      border-radius: var(--radius-sm);
      margin-bottom: 16px;
      border: 1px solid var(--gray-border);
    }
    .macro-item {
      text-align: center;
    }
    .macro-val {
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--charcoal);
      display: block;
    }
    .macro-label {
      font-size: 0.72rem;
      color: var(--gray-muted);
      font-weight: 600;
      text-transform: uppercase;
    }
    .hero-author-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 14px;
      border-top: 1px solid var(--gray-soft);
    }
    .author-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .author-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      object-fit: cover;
    }
    .author-name {
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--charcoal);
      line-height: 1.2;
    }
    .author-role {
      font-size: 0.75rem;
      color: var(--primary-fresh);
      font-weight: 600;
    }

    /* Floating micro widgets around main hero card */
    .floating-widget-1 {
      position: absolute;
      top: -24px;
      right: -24px;
      background: white;
      border-radius: 18px;
      padding: 14px 18px;
      box-shadow: 0 16px 36px rgba(0,0,0,0.1);
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      gap: 12px;
      z-index: 3;
      animation: floatSlow 4s ease-in-out infinite alternate;
    }
    .widget-icon-wrap {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: var(--accent-gold-light);
      color: #b07e24;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
    }
    .floating-widget-2 {
      position: absolute;
      bottom: -22px;
      left: -28px;
      background: white;
      border-radius: 18px;
      padding: 14px 20px;
      box-shadow: 0 16px 36px rgba(0,0,0,0.1);
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      gap: 14px;
      z-index: 3;
      animation: floatSlow 5s ease-in-out 1s infinite alternate;
    }
    .progress-circle {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: conic-gradient(var(--primary-fresh) 0% 92%, var(--primary-light) 92% 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .progress-circle-inner {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.72rem;
      font-weight: 800;
      color: var(--primary-deep);
    }
    @keyframes floatSlow {
      0% { transform: translateY(0); }
      100% { transform: translateY(-8px); }
    }

    /* ============================================================
       METRICS / CREDIBILITY STRIP
       ============================================================ */
    .metrics-section {
      padding: 30px 0 60px;
    }
    .metrics-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 32px 40px;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }
    .metric-col {
      display: flex;
      align-items: center;
      gap: 16px;
      position: relative;
    }
    .metric-col:not(:last-child)::after {
      content: '';
      position: absolute;
      right: -12px;
      top: 15%;
      height: 70%;
      width: 1px;
      background: var(--gray-border);
    }
    .metric-icon-wrap {
      width: 50px;
      height: 50px;
      border-radius: 14px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      flex-shrink: 0;
    }
    .metric-num {
      font-size: 1.9rem;
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.03em;
      line-height: 1.1;
    }
    .metric-label {
      font-size: 0.88rem;
      color: var(--gray-muted);
      font-weight: 500;
      margin-top: 2px;
    }

    /* ============================================================
       DISCOVERY PILLS BAR (Interactive tags)
       ============================================================ */
    .discovery-pills-wrap {
      margin-bottom: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .filter-pill {
      background: white;
      border: 1px solid var(--gray-border);
      color: var(--charcoal-soft);
      font-size: 0.9rem;
      font-weight: 600;
      padding: 9px 20px;
      border-radius: 40px;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .filter-pill:hover {
      border-color: var(--primary-fresh);
      color: var(--primary-deep);
      background: var(--primary-lighter);
    }
    .filter-pill.active {
      background: var(--primary-deep);
      color: white;
      border-color: var(--primary-deep);
      box-shadow: 0 4px 12px rgba(30, 74, 59, 0.2);
    }

    /* ============================================================
       RECIPES SECTION (Explore Recipes)
       ============================================================ */
    .recipes-section {
      padding: 70px 0;
    }
    .recipes-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
      gap: 30px;
      margin-bottom: 44px;
    }
    .recipe-card {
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
    .recipe-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.25);
    }
    .recipe-thumb {
      position: relative;
      width: 100%;
      height: 200px;
      background: #e5ece6;
      overflow: hidden;
    }
    .recipe-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .recipe-card:hover .recipe-thumb img {
      transform: scale(1.06);
    }
    .recipe-time-badge {
      position: absolute;
      bottom: 14px;
      left: 14px;
      background: rgba(30, 42, 47, 0.85);
      backdrop-filter: blur(6px);
      color: white;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: 30px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .recipe-cal-pill {
      position: absolute;
      top: 14px;
      left: 14px;
      background: white;
      color: var(--primary-deep);
      font-size: 0.8rem;
      font-weight: 800;
      padding: 4px 12px;
      border-radius: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .bookmark-btn {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(4px);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--charcoal);
      cursor: pointer;
      transition: var(--transition);
      font-size: 0.95rem;
    }
    .bookmark-btn:hover {
      background: white;
      color: #e04b4b;
      transform: scale(1.1);
    }
    .bookmark-btn.saved {
      color: #e04b4b;
    }

    .recipe-card-content {
      padding: 22px 22px 24px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .recipe-tag {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--primary-fresh);
      margin-bottom: 6px;
    }
    .recipe-title {
      font-size: 1.22rem;
      font-weight: 700;
      color: var(--charcoal);
      line-height: 1.3;
      margin-bottom: 10px;
      letter-spacing: -0.01em;
    }
    .recipe-meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.85rem;
      color: var(--gray-muted);
      margin-bottom: 16px;
    }
    .rating-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-weight: 700;
      color: var(--charcoal);
    }
    .rating-badge i {
      color: var(--accent-gold);
    }

    .recipe-author-box {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 0;
      border-top: 1px solid var(--gray-soft);
      margin-bottom: 16px;
    }
    .author-thumb-sm {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: var(--primary-light);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary-deep);
      font-size: 0.85rem;
      font-weight: 700;
    }
    .author-text-sm {
      font-size: 0.85rem;
      color: var(--charcoal-soft);
      line-height: 1.25;
    }
    .author-text-sm strong {
      color: var(--charcoal);
      display: block;
    }

    .recipe-card .btn-secondary {
      width: 100%;
      padding: 11px 20px;
      font-size: 0.9rem;
      border-color: var(--gray-border);
      border-radius: var(--radius-btn);
      margin-top: auto;
    }
    .recipe-card .btn-secondary:hover {
      background: var(--primary-deep);
      border-color: var(--primary-deep);
      color: white;
    }

    .section-actions-center {
      text-align: center;
      margin-top: 16px;
    }

    /* ============================================================
       DIET PLANS SECTION (Explore Diet Plans)
       ============================================================ */
    .diet-section {
      padding: 70px 0;
      background: linear-gradient(180deg, rgba(242, 238, 230, 0.5) 0%, rgba(251, 249, 244, 0) 100%);
    }
    .diet-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 32px;
      margin-bottom: 44px;
    }
    .diet-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }
    .diet-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.25);
    }
    .diet-header {
      padding: 24px 28px 18px;
      border-bottom: 1px solid var(--gray-soft);
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
    }
    .diet-goal-badge {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 4px 12px;
      border-radius: 30px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: inline-block;
      margin-bottom: 8px;
    }
    .diet-goal-badge.gold {
      background: var(--accent-gold-light);
      color: #9c7322;
    }
    .diet-title {
      font-size: 1.4rem;
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.02em;
    }
    .diet-icon-box {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: var(--cream);
      border: 1px solid var(--gray-border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      color: var(--primary-fresh);
      flex-shrink: 0;
    }
    .diet-body {
      padding: 24px 28px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .diet-stats-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
      padding-bottom: 16px;
      border-bottom: 1px dashed var(--gray-border);
    }
    .diet-stat-item {
      display: flex;
      flex-direction: column;
    }
    .diet-stat-label {
      font-size: 0.76rem;
      color: var(--gray-muted);
      text-transform: uppercase;
      font-weight: 600;
    }
    .diet-stat-val {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--charcoal);
    }

    /* Macro Bar */
    .macro-bar-label-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--charcoal-soft);
      margin-bottom: 8px;
    }
    .macro-split-bar {
      height: 10px;
      border-radius: 6px;
      background: var(--gray-soft);
      overflow: hidden;
      display: flex;
      margin-bottom: 20px;
    }
    .macro-seg-fat { background: #d9a84b; }
    .macro-seg-pro { background: #3a7b5c; }
    .macro-seg-carb { background: #1e4a3b; }

    .diet-meal-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 22px;
    }
    .meal-pill {
      font-size: 0.8rem;
      font-weight: 600;
      background: var(--cream);
      color: var(--charcoal-soft);
      padding: 5px 12px;
      border-radius: 20px;
      border: 1px solid var(--gray-border);
    }
    .diet-footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 18px;
      border-top: 1px solid var(--gray-soft);
      margin-top: auto;
    }
    .diet-creator {
      font-size: 0.85rem;
      color: var(--charcoal-soft);
    }
    .diet-creator strong {
      color: var(--charcoal);
    }

    /* ============================================================
       HOW IT WORKS SECTION
       ============================================================ */
    .workflow-section {
      padding: 70px 0;
    }
    .workflow-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
      position: relative;
    }
    .workflow-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 36px 30px;
      position: relative;
      transition: var(--transition);
    }
    .workflow-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-card-hover);
    }
    .step-badge {
      width: 44px;
      height: 44px;
      border-radius: 14px;
      background: var(--primary-light);
      color: var(--primary-deep);
      font-size: 1.15rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 22px;
    }
    .workflow-card h3 {
      font-size: 1.3rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 12px;
      letter-spacing: -0.02em;
    }
    .workflow-card p {
      color: var(--gray-muted);
      font-size: 0.98rem;
      line-height: 1.6;
    }

    /* ============================================================
       WHY BITEWISE / BENTO FEATURES (id="about")
       ============================================================ */
    .bento-section {
      padding: 70px 0;
    }
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(12, 1fr);
      gap: 28px;
    }
    .bento-item {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 36px 32px;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .bento-item:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(58, 123, 92, 0.25);
    }
    .bento-large-left {
      grid-column: span 7;
      background: linear-gradient(145deg, #ffffff 0%, var(--primary-lighter) 100%);
    }
    .bento-large-right {
      grid-column: span 5;
    }
    .bento-small-1 {
      grid-column: span 4;
    }
    .bento-small-2 {
      grid-column: span 4;
    }
    .bento-small-3 {
      grid-column: span 4;
    }
    .bento-icon {
      width: 52px;
      height: 52px;
      border-radius: 16px;
      background: var(--primary-light);
      color: var(--primary-deep);
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }
    .bento-icon.gold {
      background: var(--accent-gold-light);
      color: #9e7525;
    }
    .bento-item h3 {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 10px;
      letter-spacing: -0.02em;
    }
    .bento-item p {
      color: var(--charcoal-soft);
      font-size: 0.98rem;
      line-height: 1.6;
    }
    .bento-tag-list {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 20px;
    }
    .bento-tag {
      background: white;
      border: 1px solid var(--gray-border);
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--primary-fresh);
    }

    /* ============================================================
       DUAL PATHWAY SPOTLIGHT (Seeker vs Contributor)
       ============================================================ */
    .dual-path-section {
      padding: 70px 0;
      background: linear-gradient(180deg, rgba(251, 249, 244, 0) 0%, rgba(240, 237, 232, 0.6) 100%);
    }
    .dual-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }
    .dual-card {
      background: white;
      border-radius: var(--radius-card);
      border: 2px solid transparent;
      padding: 42px 36px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: var(--transition);
      position: relative;
    }
    .dual-card.seeker {
      border-color: rgba(58, 123, 92, 0.2);
    }
    .dual-card.seeker:hover {
      border-color: var(--primary-fresh);
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
    }
    .dual-card.contributor {
      border-color: rgba(217, 168, 75, 0.3);
    }
    .dual-card.contributor:hover {
      border-color: var(--accent-gold);
      transform: translateY(-6px);
      box-shadow: 0 20px 42px rgba(217, 168, 75, 0.16);
    }
    .dual-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.8rem;
      font-weight: 800;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 30px;
      margin-bottom: 16px;
    }
    .dual-badge.seeker {
      background: var(--primary-light);
      color: var(--primary-deep);
    }
    .dual-badge.contributor {
      background: var(--accent-gold-light);
      color: #926b1f;
    }
    .dual-card h3 {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 12px;
      letter-spacing: -0.02em;
    }
    .dual-card p {
      color: var(--charcoal-soft);
      font-size: 1.02rem;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .dual-feature-list {
      list-style: none;
      margin-bottom: 32px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .dual-feature-list li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.95rem;
      color: var(--charcoal-soft);
      font-weight: 500;
    }
    .dual-feature-list li i {
      color: var(--primary-fresh);
      font-size: 0.9rem;
    }
    .dual-card.contributor .dual-feature-list li i {
      color: var(--accent-gold);
    }
    .dual-card .btn-primary, .dual-card .btn-secondary {
      width: 100%;
      padding: 15px;
      font-size: 1rem;
    }

    /* ============================================================
       TESTIMONIALS SECTION
       ============================================================ */
    .testimonial-section {
      padding: 70px 0;
    }
    .testimonial-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
    .testimonial-card {
      background: white;
      border-radius: var(--radius-card);
      border: 1px solid var(--gray-border);
      box-shadow: var(--shadow-card);
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: var(--transition);
    }
    .testimonial-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card-hover);
    }
    .testimonial-stars {
      color: var(--accent-gold);
      font-size: 0.9rem;
      margin-bottom: 16px;
    }
    .testimonial-quote {
      font-size: 1rem;
      color: var(--charcoal-soft);
      line-height: 1.6;
      margin-bottom: 24px;
      font-style: italic;
    }
    .testimonial-user {
      display: flex;
      align-items: center;
      gap: 12px;
      padding-top: 16px;
      border-top: 1px solid var(--gray-soft);
    }
    .user-avatar-circle {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
    }
    .user-name-box h5 {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--charcoal);
    }
    .user-name-box span {
      font-size: 0.78rem;
      color: var(--gray-muted);
    }

    /* ============================================================
       FAQ SECTION (Interactive Accordion)
       ============================================================ */
    .faq-section {
      padding: 70px 0;
    }
    .faq-container {
      max-width: 820px;
      margin: 0 auto;
    }
    .faq-item {
      background: white;
      border-radius: 16px;
      border: 1px solid var(--gray-border);
      margin-bottom: 14px;
      overflow: hidden;
      transition: var(--transition);
    }
    .faq-question {
      padding: 20px 24px;
      font-weight: 700;
      font-size: 1.05rem;
      color: var(--charcoal);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      user-select: none;
    }
    .faq-question i {
      font-size: 0.9rem;
      color: var(--primary-fresh);
      transition: transform 0.25s ease;
    }
    .faq-answer {
      padding: 0 24px;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
      color: var(--charcoal-soft);
      font-size: 0.98rem;
      line-height: 1.65;
    }
    .faq-item.active {
      border-color: rgba(58, 123, 92, 0.3);
      box-shadow: 0 6px 16px rgba(0,0,0,0.03);
    }
    .faq-item.active .faq-question i {
      transform: rotate(180deg);
    }
    .faq-item.active .faq-answer {
      padding: 0 24px 22px;
      max-height: 200px;
    }

    /* ============================================================
       CALL TO ACTION (High-Converting Banner)
       ============================================================ */
    .cta-section {
      padding: 60px 0 90px;
    }
    .cta-banner {
      background: linear-gradient(140deg, var(--primary-deep) 0%, #12362b 100%);
      border-radius: var(--radius-lg);
      padding: 70px 50px;
      color: white;
      text-align: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 30px 60px rgba(20, 59, 46, 0.25);
    }
    .cta-banner::before {
      content: '';
      position: absolute;
      top: -100px;
      right: -100px;
      width: 320px;
      height: 320px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(217, 168, 75, 0.2) 0%, rgba(217, 168, 75, 0) 70%);
      pointer-events: none;
    }
    .cta-banner::after {
      content: '';
      position: absolute;
      bottom: -100px;
      left: -100px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(58, 123, 92, 0.3) 0%, rgba(58, 123, 92, 0) 70%);
      pointer-events: none;
    }
    .cta-content {
      position: relative;
      z-index: 2;
      max-width: 680px;
      margin: 0 auto;
    }
    .cta-banner h2 {
      font-size: clamp(2.2rem, 4vw, 3rem);
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1.15;
      margin-bottom: 16px;
    }
    .cta-banner p {
      font-size: 1.15rem;
      color: #d1ded6;
      line-height: 1.6;
      margin-bottom: 34px;
    }
    .cta-actions {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }
    .cta-actions .btn-accent {
      padding: 16px 38px;
      font-size: 1.05rem;
    }
    .cta-actions .btn-secondary {
      padding: 16px 36px;
      font-size: 1.05rem;
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.3);
      color: white;
    }
    .cta-actions .btn-secondary:hover {
      background: white;
      color: var(--charcoal);
    }
    .cta-badges {
      display: flex;
      justify-content: center;
      gap: 24px;
      flex-wrap: wrap;
      font-size: 0.85rem;
      color: #b7cbbf;
    }
    .cta-badges span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .cta-badges i {
      color: var(--accent-gold);
    }

    /* ============================================================
       ROLE SELECTION MODAL (Get Started)
       ============================================================ */
    .role-overlay {
      background: rgba(18, 36, 30, 0.6);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      position: fixed;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 999;
      padding: 24px;
      visibility: hidden;
      opacity: 0;
      transition: all 0.25s ease;
    }
    .role-overlay.active {
      visibility: visible;
      opacity: 1;
    }
    .role-modal {
      background: white;
      max-width: 820px;
      width: 100%;
      border-radius: var(--radius-lg);
      padding: 48px 44px;
      box-shadow: 0 40px 80px rgba(0,0,0,0.25);
      position: relative;
      transform: scale(0.95);
      transition: transform 0.25s ease;
    }
    .role-overlay.active .role-modal {
      transform: scale(1);
    }
    .role-modal-header {
      text-align: center;
      max-width: 520px;
      margin: 0 auto 34px;
    }
    .role-modal h2 {
      font-size: 2.1rem;
      font-weight: 800;
      color: var(--charcoal);
      letter-spacing: -0.025em;
      margin-bottom: 8px;
    }
    .role-modal .sub {
      color: var(--gray-muted);
      font-size: 1.05rem;
    }
    .role-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    .role-card {
      background: var(--cream);
      border-radius: var(--radius-card);
      padding: 32px 28px;
      border: 2px solid var(--gray-border);
      transition: var(--transition);
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .role-card:hover {
      border-color: var(--primary-fresh);
      background: white;
      box-shadow: var(--shadow-card-hover);
      transform: translateY(-4px);
    }
    .role-card.contributor-choice:hover {
      border-color: var(--accent-gold);
      box-shadow: 0 20px 42px rgba(217, 168, 75, 0.16);
    }
    .role-icon-box {
      width: 54px;
      height: 54px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 18px;
    }
    .role-icon-box.seeker {
      background: var(--primary-light);
      color: var(--primary-deep);
    }
    .role-icon-box.contributor {
      background: var(--accent-gold-light);
      color: #9c7322;
    }
    .role-card h3 {
      font-size: 1.45rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 8px;
      letter-spacing: -0.015em;
    }
    .role-card p {
      color: var(--charcoal-soft);
      font-size: 0.95rem;
      line-height: 1.5;
      margin-bottom: 24px;
    }
    .role-card .role-perks {
      list-style: none;
      margin-bottom: 26px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .role-card .role-perks li {
      font-size: 0.88rem;
      color: var(--charcoal-soft);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .role-card .role-perks li i {
      font-size: 0.78rem;
      color: var(--primary-fresh);
    }
    .role-card.contributor-choice .role-perks li i {
      color: var(--accent-gold);
    }
    .role-card .btn-primary, .role-card .btn-secondary {
      width: 100%;
      padding: 13px;
      justify-content: center;
    }
    .role-footer {
      margin-top: 30px;
      text-align: center;
      font-size: 0.95rem;
      color: var(--gray-muted);
    }
    .role-footer a {
      color: var(--primary-deep);
      font-weight: 700;
      text-decoration: none;
      border-bottom: 1px dotted var(--primary-deep);
      transition: var(--transition);
    }
    .role-footer a:hover {
      color: var(--primary-fresh);
    }
    .close-modal {
      position: absolute;
      top: 24px;
      right: 28px;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: var(--cream);
      border: 1px solid var(--gray-border);
      font-size: 1.1rem;
      cursor: pointer;
      color: var(--charcoal-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    .close-modal:hover {
      background: var(--gray-soft);
      color: var(--charcoal);
    }

    /* ============================================================
       FOOTER
       ============================================================ */
    .footer {
      background: #17242a;
      color: #bcc9cf;
      padding: 70px 0 34px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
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
    @media (max-width: 1080px) {
      .hero-grid {
        grid-template-columns: 1fr;
        gap: 50px;
        text-align: center;
      }
      .hero-desc {
        margin: 0 auto 34px;
      }
      .hero-cta-group {
        justify-content: center;
      }
      .hero-trust {
        justify-content: center;
      }
      .hero-showcase {
        max-width: 580px;
        margin: 0 auto;
      }
      .metrics-card {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
      }
      .metric-col:nth-child(2)::after {
        display: none;
      }
      .bento-large-left, .bento-large-right,
      .bento-small-1, .bento-small-2, .bento-small-3 {
        grid-column: span 12;
      }
      .footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: 36px;
      }
    }

    @media (max-width: 840px) {
      .nav-links { display: none; }
      .nav-actions .btn-primary { display: none; }
      .hamburger { display: flex; }
      .workflow-grid { grid-template-columns: 1fr; }
      .dual-grid { grid-template-columns: 1fr; }
      .testimonial-grid { grid-template-columns: 1fr; }
      .role-grid { grid-template-columns: 1fr; }
      .role-modal { padding: 36px 24px; }
      .floating-widget-1, .floating-widget-2 { display: none; }
    }

    @media (max-width: 600px) {
      .container { padding: 0 20px; }
      .hero { padding: 40px 0 50px; }
      .hero h1 { font-size: 2.4rem; }
      .hero-img-wrap { height: 210px; }
      .metrics-card { grid-template-columns: 1fr; padding: 24px; }
      .metric-col::after { display: none !important; }
      .cta-banner { padding: 48px 24px; }
      .footer-grid { grid-template-columns: 1fr; gap: 30px; }
      .footer-bottom { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

<!-- ============================================================
     STICKY NAVIGATION BAR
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
      <a href="{{ url('/') }}" class="nav-link-item active">Home</a>
      <a href="{{ route('recipes') }}" class="nav-link-item">Recipes</a>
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
     HERO SECTION
     ============================================================ -->
<section class="hero container">
  <div class="hero-grid">
    
    <!-- Hero Left Column -->
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fas fa-certificate"></i>
        <span>100% Admin-Verified Nutrition & Recipes</span>
      </div>

      <h1>
        Discover Better Recipes.<br>
        <span class="highlight-text">Build Better Eating Habits.</span>
      </h1>

      <p class="hero-desc">
        BiteWise connects mindful food seekers with certified culinary creators and dietitians. Explore calorie-accurate recipes and structured meal plans crafted for real life.
      </p>

      <div class="hero-cta-group">
        <button class="btn-primary get-started-btn">
          <i class="fas fa-rocket"></i> Get Started Free
        </button>
        <a href="#recipes" class="btn-secondary">
          <i class="fas fa-utensils"></i> Explore Recipes
        </a>
      </div>

      <!-- Social Proof / Credibility -->
      <div class="hero-trust">
        <div class="avatar-stack">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80" alt="Seeker" onerror="this.src='https://ui-avatars.com/api/?name=Sarah+M&background=3a7b5c&color=fff'">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&h=120&q=80" alt="Seeker" onerror="this.src='https://ui-avatars.com/api/?name=David+R&background=1e4a3b&color=fff'">
          <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&h=120&q=80" alt="Seeker" onerror="this.src='https://ui-avatars.com/api/?name=Elena+V&background=d9a84b&color=fff'">
          <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&h=120&q=80" alt="Seeker" onerror="this.src='https://ui-avatars.com/api/?name=Marcus+K&background=2e6349&color=fff'">
        </div>
        <div class="trust-text">
          <div class="trust-stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <div><strong>4.9 / 5.0 Rating</strong> from 15,000+ active food seekers</div>
        </div>
      </div>
    </div>

    <!-- Hero Right Column Showcase Canvas -->
    <div class="hero-showcase">
      
      <!-- Floating Badge 1 (Top Right) -->
      <div class="floating-widget-1">
        <div class="widget-icon-wrap">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div>
          <div style="font-size:0.75rem; color:var(--gray-muted); font-weight:600;">VERIFIED ACCURACY</div>
          <div style="font-size:0.92rem; font-weight:800; color:var(--charcoal);">Dietitian Approved</div>
        </div>
      </div>

      <!-- Main Showcase Card -->
      <div class="hero-card-main">
        <div class="hero-img-wrap">
          <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80" alt="Mediterranean Quinoa Bowl" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=80';">
          <div class="hero-badge-float">
            <i class="fas fa-award"></i> Editor's Choice
          </div>
        </div>

        <div class="hero-card-body">
          <div class="hero-meta-row">
            <span class="hero-tag">Mediterranean Clean Eating</span>
            <span class="hero-cal-badge"><i class="fas fa-fire-alt"></i> 340 kcal</span>
          </div>
          
          <h2 class="hero-dish-title">Mediterranean Quinoa Bowl</h2>

          <!-- Macro Pills -->
          <div class="macro-preview-grid">
            <div class="macro-item">
              <span class="macro-val">18g</span>
              <span class="macro-label">Protein</span>
            </div>
            <div class="macro-item">
              <span class="macro-val">42g</span>
              <span class="macro-label">Carbs</span>
            </div>
            <div class="macro-item">
              <span class="macro-val">11g</span>
              <span class="macro-label">Healthy Fats</span>
            </div>
          </div>

          <!-- Author attribution -->
          <div class="hero-author-row">
            <div class="author-info">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&h=120&q=80" alt="Anna K." class="author-avatar" onerror="this.src='https://ui-avatars.com/api/?name=Anna+K&background=3a7b5c&color=fff'">
              <div>
                <div class="author-name">Anna K. <i class="fas fa-check-circle" style="color:var(--primary-fresh); font-size:0.78rem;"></i></div>
                <div class="author-role">Certified Clinical Dietitian</div>
              </div>
            </div>
            <div class="rating-badge">
              <i class="fas fa-star"></i> 4.8 <span style="color:var(--gray-muted); font-size:0.8rem; font-weight:500;">(42)</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Floating Micro Widget 2 (Bottom Left) -->
      <div class="floating-widget-2">
        <div class="progress-circle">
          <div class="progress-circle-inner">92%</div>
        </div>
        <div>
          <div style="font-size:0.75rem; color:var(--gray-muted); font-weight:600;">DAILY GOAL</div>
          <div style="font-size:0.92rem; font-weight:800; color:var(--charcoal);">Nutrition On Track</div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ============================================================
     METRICS & SOCIAL PROOF STRIP
     ============================================================ -->
<section class="metrics-section container">
  <div class="metrics-card">
    
    <div class="metric-col">
      <div class="metric-icon-wrap">
        <i class="fas fa-utensils"></i>
      </div>
      <div>
        <div class="metric-num">500+</div>
        <div class="metric-label">Chef-Crafted Recipes</div>
      </div>
    </div>

    <div class="metric-col">
      <div class="metric-icon-wrap" style="background:var(--accent-gold-light); color:#9b7223;">
        <i class="fas fa-check-double"></i>
      </div>
      <div>
        <div class="metric-num">100%</div>
        <div class="metric-label">Admin-Vetted Quality</div>
      </div>
    </div>

    <div class="metric-col">
      <div class="metric-icon-wrap">
        <i class="fas fa-calendar-check"></i>
      </div>
      <div>
        <div class="metric-num">45+</div>
        <div class="metric-label">Structured Diet Plans</div>
      </div>
    </div>

    <div class="metric-col">
      <div class="metric-icon-wrap" style="background:#f4ece6; color:#9c582e;">
        <i class="fas fa-users"></i>
      </div>
      <div>
        <div class="metric-num">15k+</div>
        <div class="metric-label">Active Food Seekers</div>
      </div>
    </div>

  </div>
</section>

<!-- ============================================================
     EXPLORE RECIPES SECTION
     ============================================================ -->
<section class="recipes-section container" id="recipes">
  
  <div class="section-header">
    <div class="eyebrow-badge">
      <i class="fas fa-bowl-food"></i> Culinary Excellence
    </div>
    <h2 class="section-title">Explore Featured Recipes</h2>
    <p class="section-sub">
      Discover chef-crafted, nutritionally balanced meals for every lifestyle with complete macro and calorie transparency.
    </p>
  </div>

  <!-- Interactive Filter Tabs -->
  <div class="discovery-pills-wrap">
    <button class="filter-pill active" data-category="all"><i class="fas fa-th-large"></i> All Recipes</button>
    <button class="filter-pill" data-category="high-protein"><i class="fas fa-dumbbell"></i> High Protein</button>
    <button class="filter-pill" data-category="plant-based"><i class="fas fa-leaf"></i> Plant-Based</button>
    <button class="filter-pill" data-category="low-carb"><i class="fas fa-seedling"></i> Low Carb</button>
    <button class="filter-pill" data-category="quick"><i class="fas fa-bolt"></i> Under 20 Mins</button>
  </div>

  <!-- Recipe Cards Grid -->
  <div class="recipes-grid">

    <!-- Card 1: Mediterranean Quinoa Bowl -->
    <div class="recipe-card" data-category="plant-based">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80" alt="Mediterranean Quinoa Bowl" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 340 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 20 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">Mediterranean · Clean Carb</div>
        <h3 class="recipe-title">Mediterranean Quinoa Bowl</h3>
        <div class="recipe-meta-row">
          <span>P: 18g · C: 42g · F: 11g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 4.8 (42)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm"><i class="fas fa-user-md"></i></div>
          <div class="author-text-sm">
            <strong>Anna K.</strong>
            <span>Registered Dietitian</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

    <!-- Card 2: Ginger Tofu Stir-Fry -->
    <div class="recipe-card" data-category="plant-based quick">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80" alt="Ginger Tofu Stir-Fry" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 280 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 15 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">Vegan · High Fiber</div>
        <h3 class="recipe-title">Ginger Tofu Stir-Fry</h3>
        <div class="recipe-meta-row">
          <span>P: 22g · C: 24g · F: 8g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 4.5 (27)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm" style="background:var(--accent-gold-light); color:#9c7322;"><i class="fas fa-hat-chef"></i></div>
          <div class="author-text-sm">
            <strong>Marcus R.</strong>
            <span>Culinary Master Chef</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

    <!-- Card 3: Avocado Toast Deluxe -->
    <div class="recipe-card" data-category="low-carb quick">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=700&q=80" alt="Avocado Toast Deluxe" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 210 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 10 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">Healthy Fats · Omega 3</div>
        <h3 class="recipe-title">Avocado Toast Deluxe</h3>
        <div class="recipe-meta-row">
          <span>P: 10g · C: 19g · F: 12g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 4.9 (63)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm"><i class="fas fa-seedling"></i></div>
          <div class="author-text-sm">
            <strong>Elena V.</strong>
            <span>Holistic Nutritionist</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

    <!-- Card 4: Berry Antioxidant Bowl -->
    <div class="recipe-card" data-category="plant-based quick">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=700&q=80" alt="Berry Antioxidant Bowl" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 195 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 8 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">Superfood · Immunity</div>
        <h3 class="recipe-title">Berry Antioxidant Bowl</h3>
        <div class="recipe-meta-row">
          <span>P: 8g · C: 34g · F: 3g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 4.9 (51)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm" style="background:#eaf2ee; color:var(--primary-fresh);"><i class="fas fa-utensil-spoon"></i></div>
          <div class="author-text-sm">
            <strong>Chef David</strong>
            <span>Culinary Specialist</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

    <!-- Card 5: Pan-Seared Lemon Herb Salmon -->
    <div class="recipe-card" data-category="high-protein low-carb">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=700&q=80" alt="Lemon Herb Salmon" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 410 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 22 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">High Protein · Keto Friendly</div>
        <h3 class="recipe-title">Lemon Herb Crisp Salmon</h3>
        <div class="recipe-meta-row">
          <span>P: 38g · C: 4g · F: 22g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 5.0 (89)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm"><i class="fas fa-fish"></i></div>
          <div class="author-text-sm">
            <strong>Chef Chloe</strong>
            <span>Executive Health Chef</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

    <!-- Card 6: Warm Sweet Potato Buddha Bowl -->
    <div class="recipe-card" data-category="plant-based high-protein">
      <div class="recipe-thumb">
        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=700&q=80" alt="Sweet Potato Buddha Bowl" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80';">
        <span class="recipe-cal-pill"><i class="fas fa-fire-alt"></i> 360 kcal</span>
        <span class="recipe-time-badge"><i class="far fa-clock"></i> 25 mins</span>
        <button class="bookmark-btn" aria-label="Save Recipe"><i class="far fa-heart"></i></button>
      </div>
      <div class="recipe-card-content">
        <div class="recipe-tag">Complex Carbs · Recovery</div>
        <h3 class="recipe-title">Sweet Potato Buddha Bowl</h3>
        <div class="recipe-meta-row">
          <span>P: 16g · C: 52g · F: 9g</span>
          <span class="rating-badge"><i class="fas fa-star"></i> 4.7 (38)</span>
        </div>
        <div class="recipe-author-box">
          <div class="author-thumb-sm" style="background:var(--accent-gold-light); color:#9c7322;"><i class="fas fa-leaf"></i></div>
          <div class="author-text-sm">
            <strong>Leo Vance</strong>
            <span>Sports Nutritionist</span>
          </div>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary">View Recipe &rarr;</a>
      </div>
    </div>

  </div>

  <div class="section-actions-center">
    <a href="{{ route('recipes') }}" class="btn-primary">
      <i class="fas fa-th-large"></i> Explore All 500+ Recipes &rarr;
    </a>
  </div>

</section>

<!-- ============================================================
     EXPLORE DIET PLANS SECTION
     ============================================================ -->
<section class="diet-section" id="diet-plans">
  <div class="container">
    
    <div class="section-header">
      <div class="eyebrow-badge gold">
        <i class="fas fa-clipboard-check"></i> Goal-Oriented Systems
      </div>
      <h2 class="section-title">Explore Tailored Diet Plans</h2>
      <p class="section-sub">
        Comprehensive meal-wise diet plans designed with strategic calorie targets and macro distributions by registered clinical experts.
      </p>
    </div>

    <div class="diet-grid">

      <!-- Plan 1: Keto Reset Plan -->
      <div class="diet-card">
        <div class="diet-header">
          <div>
            <span class="diet-goal-badge gold">Low Carb · Metabolic</span>
            <h3 class="diet-title">Keto Reset Plan</h3>
          </div>
          <div class="diet-icon-box">
            <i class="fas fa-fire"></i>
          </div>
        </div>

        <div class="diet-body">
          <div class="diet-stats-row">
            <div class="diet-stat-item">
              <span class="diet-stat-label">Daily Target</span>
              <span class="diet-stat-val">1,800 kcal</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Meal Rhythm</span>
              <span class="diet-stat-val">5 Meals/day</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Rating</span>
              <span class="diet-stat-val"><i class="fas fa-star" style="color:var(--accent-gold); font-size:0.95rem;"></i> 4.6</span>
            </div>
          </div>

          <div class="macro-bar-label-row">
            <span>Macro Distribution</span>
            <span>70% Fat · 25% Pro · 5% Carb</span>
          </div>
          <div class="macro-split-bar">
            <div class="macro-seg-fat" style="width: 70%;"></div>
            <div class="macro-seg-pro" style="width: 25%;"></div>
            <div class="macro-seg-carb" style="width: 5%;"></div>
          </div>

          <div class="diet-meal-pills">
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Butter Coffee</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Avocado Eggs</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Salmon Bowl</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Almond Snacks</span>
          </div>

          <div class="diet-footer-row">
            <div class="diet-creator">
              By <strong>Elena V.</strong> (Nutritionist)
            </div>
            <a href="{{ route('login') }}" class="btn-primary" style="padding: 10px 22px; font-size: 0.88rem;">
              View Plan &rarr;
            </a>
          </div>
        </div>
      </div>

      <!-- Plan 2: Plant-Based 7-Day Cleanse -->
      <div class="diet-card">
        <div class="diet-header">
          <div>
            <span class="diet-goal-badge">100% Vegan · Anti-Inflammatory</span>
            <h3 class="diet-title">Plant-Based Cleanse</h3>
          </div>
          <div class="diet-icon-box">
            <i class="fas fa-seedling"></i>
          </div>
        </div>

        <div class="diet-body">
          <div class="diet-stats-row">
            <div class="diet-stat-item">
              <span class="diet-stat-label">Daily Target</span>
              <span class="diet-stat-val">2,000 kcal</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Meal Rhythm</span>
              <span class="diet-stat-val">3 Meals + 2 Snacks</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Rating</span>
              <span class="diet-stat-val"><i class="fas fa-star" style="color:var(--accent-gold); font-size:0.95rem;"></i> 4.8</span>
            </div>
          </div>

          <div class="macro-bar-label-row">
            <span>Macro Distribution</span>
            <span>55% Carb · 25% Pro · 20% Fat</span>
          </div>
          <div class="macro-split-bar">
            <div class="macro-seg-carb" style="width: 55%;"></div>
            <div class="macro-seg-pro" style="width: 25%;"></div>
            <div class="macro-seg-fat" style="width: 20%;"></div>
          </div>

          <div class="diet-meal-pills">
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Green Glow Smoothie</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Quinoa Stir-Fry</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Lentil Stew</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Berry Chia Bowl</span>
          </div>

          <div class="diet-footer-row">
            <div class="diet-creator">
              By <strong>Anna K.</strong> (Dietitian)
            </div>
            <a href="{{ route('login') }}" class="btn-primary" style="padding: 10px 22px; font-size: 0.88rem;">
              View Plan &rarr;
            </a>
          </div>
        </div>
      </div>

      <!-- Plan 3: High Protein Muscle Fuel -->
      <div class="diet-card">
        <div class="diet-header">
          <div>
            <span class="diet-goal-badge gold">Fitness · Muscle Building</span>
            <h3 class="diet-title">High Protein Muscle Fuel</h3>
          </div>
          <div class="diet-icon-box">
            <i class="fas fa-dumbbell"></i>
          </div>
        </div>

        <div class="diet-body">
          <div class="diet-stats-row">
            <div class="diet-stat-item">
              <span class="diet-stat-label">Daily Target</span>
              <span class="diet-stat-val">2,400 kcal</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Meal Rhythm</span>
              <span class="diet-stat-val">4 Power Meals</span>
            </div>
            <div class="diet-stat-item">
              <span class="diet-stat-label">Rating</span>
              <span class="diet-stat-val"><i class="fas fa-star" style="color:var(--accent-gold); font-size:0.95rem;"></i> 4.9</span>
            </div>
          </div>

          <div class="macro-bar-label-row">
            <span>Macro Distribution</span>
            <span>40% Pro · 40% Carb · 20% Fat</span>
          </div>
          <div class="macro-split-bar">
            <div class="macro-seg-pro" style="width: 40%;"></div>
            <div class="macro-seg-carb" style="width: 40%;"></div>
            <div class="macro-seg-fat" style="width: 20%;"></div>
          </div>

          <div class="diet-meal-pills">
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Oatmeal & Whey</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Grilled Chicken Bowl</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Salmon Steak</span>
            <span class="meal-pill"><i class="fas fa-check" style="color:var(--primary-fresh);"></i> Greek Yogurt Pot</span>
          </div>

          <div class="diet-footer-row">
            <div class="diet-creator">
              By <strong>Marcus R.</strong> (Performance Chef)
            </div>
            <a href="{{ route('login') }}" class="btn-primary" style="padding: 10px 22px; font-size: 0.88rem;">
              View Plan &rarr;
            </a>
          </div>
        </div>
      </div>

    </div>

    <div class="section-actions-center">
      <a href="{{ route('diet-plans') }}" class="btn-secondary">
        <i class="fas fa-calendar-alt"></i> Browse All Structured Diet Plans &rarr;
      </a>
    </div>

  </div>
</section>

<!-- ============================================================
     HOW IT WORKS (Interactive 3-Step Experience)
     ============================================================ -->
<section class="workflow-section container">
  <div class="section-header">
    <div class="eyebrow-badge">
      <i class="fas fa-route"></i> Simple & Science-Backed
    </div>
    <h2 class="section-title">How BiteWise Works for You</h2>
    <p class="section-sub">
      From discovering chef-curated meals to tracking your daily nutrition goals, eating better has never been this straightforward.
    </p>
  </div>

  <div class="workflow-grid">
    
    <div class="workflow-card">
      <div class="step-badge">01</div>
      <h3>Choose Your Goals</h3>
      <p>Select your health objectives—weight balance, athletic fuel, clean eating, or allergen avoidance—to get personalized recommendations.</p>
    </div>

    <div class="workflow-card">
      <div class="step-badge" style="background:var(--accent-gold-light); color:#9c7322;">02</div>
      <h3>Explore Verified Meals</h3>
      <p>Browse hundreds of admin-reviewed recipes and structured diet plans, complete with step-by-step guides and calorie breakdowns.</p>
    </div>

    <div class="workflow-card">
      <div class="step-badge" style="background:#eaf2ee; color:var(--primary-fresh);">03</div>
      <h3>Thrive & Review</h3>
      <p>Cook delicious food, track your daily nutrition targets, and contribute honest reviews to help the BiteWise community grow.</p>
    </div>

  </div>
</section>

<!-- ============================================================
     WHY BITEWISE (Bento Grid id="about")
     ============================================================ -->
<section class="bento-section container" id="about">
  
  <div class="section-header">
    <div class="eyebrow-badge">
      <i class="fas fa-shield-heart"></i> Why BiteWise
    </div>
    <h2 class="section-title">A Community Built on Trust & Flavor</h2>
    <p class="section-sub">
      Unlike generic recipe sites loaded with unverified posts and spam, BiteWise guarantees certified quality on every single dish.
    </p>
  </div>

  <div class="bento-grid">

    <!-- Bento 1 (Large Left): Admin-Approved Quality -->
    <div class="bento-item bento-large-left">
      <div>
        <div class="bento-icon">
          <i class="fas fa-user-check"></i>
        </div>
        <h3>Admin-Vetted Contributor Network</h3>
        <p>
          Every contributor undergoes review by our administrative team. We verify culinary certifications, nutritionist credentials, and recipe accuracy before granting publishing privileges.
        </p>
      </div>
      <div class="bento-tag-list">
        <span class="bento-tag"><i class="fas fa-check"></i> Zero Fake Recipes</span>
        <span class="bento-tag"><i class="fas fa-check"></i> Verified Chef Profiles</span>
        <span class="bento-tag"><i class="fas fa-check"></i> Quality Control</span>
      </div>
    </div>

    <!-- Bento 2 (Large Right): Calorie & Macro Transparency -->
    <div class="bento-item bento-large-right">
      <div>
        <div class="bento-icon gold">
          <i class="fas fa-chart-pie"></i>
        </div>
        <h3>Nutritional Transparency</h3>
        <p>
          No more nutritional guessing. Every recipe displays accurate calories, protein, carbs, healthy fats, and allergen flags verified against standard nutrient databases.
        </p>
      </div>
      <div class="bento-tag-list">
        <span class="bento-tag"><i class="fas fa-check"></i> Macro Breakdown</span>
        <span class="bento-tag"><i class="fas fa-check"></i> Calorie Counters</span>
      </div>
    </div>

    <!-- Bento 3: Honest Reviews -->
    <div class="bento-item bento-small-1">
      <div>
        <div class="bento-icon">
          <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Real Community Ratings</h3>
        <p>Honest reviews from registered food seekers who have actually prepared the meals at home.</p>
      </div>
    </div>

    <!-- Bento 4: Structured Plans -->
    <div class="bento-item bento-small-2">
      <div>
        <div class="bento-icon gold">
          <i class="fas fa-calendar-alt"></i>
        </div>
        <h3>Turnkey Diet Plans</h3>
        <p>Multi-meal daily schedules designed with precision calorie budgets to hit your wellness milestones.</p>
      </div>
    </div>

    <!-- Bento 5: Ad-Free Wholesome Focus -->
    <div class="bento-item bento-small-3">
      <div>
        <div class="bento-icon" style="background:#f4ece6; color:#9c582e;">
          <i class="fas fa-heartbeat"></i>
        </div>
        <h3>100% Real Food Value</h3>
        <p>No intrusive ads, no sponsored junk food. Pure culinary inspiration that respects your body and time.</p>
      </div>
    </div>

  </div>

</section>

<!-- ============================================================
     DUAL PATHWAY SPOTLIGHT (Seeker vs Contributor)
     ============================================================ -->
<section class="dual-path-section">
  <div class="container">
    
    <div class="section-header">
      <div class="eyebrow-badge">
        <i class="fas fa-users-cog"></i> Choose Your Role
      </div>
      <h2 class="section-title">Two Ways to Join BiteWise</h2>
      <p class="section-sub">
        Whether you are seeking nutritional inspiration or passionate about sharing your culinary expertise, BiteWise is built for you.
      </p>
    </div>

    <div class="dual-grid">

      <!-- Seeker Box -->
      <div class="dual-card seeker">
        <div>
          <span class="dual-badge seeker"><i class="fas fa-user"></i> Instant Access</span>
          <h3>Join as a Seeker</h3>
          <p>
            Explore recipes, discover structured diet plans, save your favorite meals, and rate chef creations with zero waiting time.
          </p>

          <ul class="dual-feature-list">
            <li><i class="fas fa-check-circle"></i> Instant registration and free account creation</li>
            <li><i class="fas fa-check-circle"></i> Unlimited access to public recipes & diet plans</li>
            <li><i class="fas fa-check-circle"></i> Leave verified ratings and honest feedback</li>
            <li><i class="fas fa-check-circle"></i> Filter meals by calories, macros, and diet type</li>
          </ul>
        </div>

        <a href="{{ route('register', ['role' => 'seeker']) }}" class="btn-primary">
          Join as Seeker &rarr;
        </a>
      </div>

      <!-- Contributor Box -->
      <div class="dual-card contributor">
        <div>
          <span class="dual-badge contributor"><i class="fas fa-pen-fancy"></i> Expert Authors</span>
          <h3>Become a Contributor</h3>
          <p>
            Publish your original recipes and meal plans, build a dedicated following, and inspire thousands of health-minded individuals.
          </p>

          <ul class="dual-feature-list">
            <li><i class="fas fa-check-circle"></i> Publish custom recipes and daily diet plans</li>
            <li><i class="fas fa-check-circle"></i> Receive official Admin Verification badge</li>
            <li><i class="fas fa-check-circle"></i> Access dedicated Contributor analytics dashboard</li>
            <li><i class="fas fa-check-circle"></i> Build your culinary brand and community reputation</li>
          </ul>
        </div>

        <a href="{{ route('register', ['role' => 'contributor']) }}" class="btn-secondary" style="border-color:var(--accent-gold); color:#8d651a; font-weight:700;">
          Request Contributor Access &rarr;
        </a>
      </div>

    </div>

  </div>
</section>

<!-- ============================================================
     COMMUNITY TESTIMONIALS
     ============================================================ -->
<section class="testimonial-section container">
  
  <div class="section-header">
    <div class="eyebrow-badge">
      <i class="fas fa-quote-left"></i> Member Stories
    </div>
    <h2 class="section-title">Loved by Food Lovers Everywhere</h2>
    <p class="section-sub">
      See how BiteWise is empowering everyday home cooks and health seekers to eat with confidence.
    </p>
  </div>

  <div class="testimonial-grid">

    <div class="testimonial-card">
      <div class="testimonial-stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p class="testimonial-quote">
        "BiteWise completely replaced endless Google searches for healthy recipes. Knowing the meals are vetted by actual dietitians gives me tremendous confidence."
      </p>
      <div class="testimonial-user">
        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&h=120&q=80" alt="Maya S." class="user-avatar-circle" onerror="this.src='https://ui-avatars.com/api/?name=Maya+S&background=3a7b5c&color=fff'">
        <div class="user-name-box">
          <h5>Maya Sorenson</h5>
          <span>Fitness Seeker · Member for 8 months</span>
        </div>
      </div>
    </div>

    <div class="testimonial-card">
      <div class="testimonial-stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p class="testimonial-quote">
        "As a clinical dietitian, having a platform with genuine review standards makes all the difference. My clients love the structured diet plans I share here."
      </p>
      <div class="testimonial-user">
        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=120&h=120&q=80" alt="Dr. Julian T." class="user-avatar-circle" onerror="this.src='https://ui-avatars.com/api/?name=Julian+T&background=1e4a3b&color=fff'">
        <div class="user-name-box">
          <h5>Dr. Julian Thorne</h5>
          <span>Certified Dietitian & Contributor</span>
        </div>
      </div>
    </div>

    <div class="testimonial-card">
      <div class="testimonial-stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p class="testimonial-quote">
        "The High Protein plans kept my meal prep organized and delicious. The macro breakdown on every single dish is an absolute game-changer."
      </p>
      <div class="testimonial-user">
        <img src="https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=120&h=120&q=80" alt="Kevin L." class="user-avatar-circle" onerror="this.src='https://ui-avatars.com/api/?name=Kevin+L&background=d9a84b&color=fff'">
        <div class="user-name-box">
          <h5>Kevin Lindqvist</h5>
          <span>Seeker · Powerlifter & Cook</span>
        </div>
      </div>
    </div>

  </div>

</section>

<!-- ============================================================
     FREQUENTLY ASKED QUESTIONS (Accordion)
     ============================================================ -->
<section class="faq-section container">
  <div class="section-header">
    <div class="eyebrow-badge">
      <i class="fas fa-question-circle"></i> Clarifications
    </div>
    <h2 class="section-title">Frequently Asked Questions</h2>
    <p class="section-sub">
      Got questions about BiteWise, accounts, or recipe submissions? We have answers.
    </p>
  </div>

  <div class="faq-container">
    
    <div class="faq-item active">
      <div class="faq-question">
        <span>Is BiteWise free for recipe seekers?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        Yes! Registering as a Seeker is 100% free and gives you immediate access to explore all recipes, view structured diet plans, leave reviews, and bookmark your favorite dishes.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>How does Contributor verification work?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        When you submit an access request to become a Contributor, our administrative team reviews your profile and background to ensure high-quality, safe culinary and dietary content. You will be notified once your contributor status is approved.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Are the calories and macros reliable?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        Yes. All submitted recipes and diet plans require detailed ingredient quantities and nutrient disclosures, which are evaluated for nutritional plausibility before publication.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Can I access BiteWise on mobile devices?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        Absolutely. BiteWise is designed with a responsive, modern interface that works flawlessly across smartphones, tablets, laptops, and desktop screens.
      </div>
    </div>

  </div>
</section>

<!-- ============================================================
     HIGH-CONVERTING FINAL CTA
     ============================================================ -->
<section class="cta-section container">
  <div class="cta-banner">
    <div class="cta-content">
      <h2>Ready to Elevate Your Daily Nutrition?</h2>
      <p>
        Join thousands of health seekers, culinary enthusiasts, and verified dietitians on BiteWise today. Start discovering better meals in seconds.
      </p>

      <div class="cta-actions">
        <button class="btn-accent get-started-btn">
          <i class="fas fa-rocket"></i> Get Started Free
        </button>
        <a href="{{ route('login') }}" class="btn-secondary">
          <i class="fas fa-sign-in-alt"></i> Sign In to Account
        </a>
      </div>

      <div class="cta-badges">
        <span><i class="fas fa-check-circle"></i> Instant Free Seeker Access</span>
        <span><i class="fas fa-check-circle"></i> No Credit Card Required</span>
        <span><i class="fas fa-check-circle"></i> Admin-Verified Quality</span>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     ROLE SELECTION MODAL (Get Started)
     Preserves exact modal ID `#roleModal`, close button `#closeRoleModal`,
     and seeker/contributor routes with parameters.
     ============================================================ -->
<div class="role-overlay" id="roleModal">
  <div class="role-modal">
    <button class="close-modal" id="closeRoleModal" aria-label="Close Modal">
      <i class="fas fa-times"></i>
    </button>
    
    <div class="role-modal-header">
      <span class="eyebrow-badge">
        <i class="fas fa-sparkles"></i> Welcome to BiteWise
      </span>
      <h2>Choose your path</h2>
      <p class="sub">Select how you want to experience the BiteWise platform.</p>
    </div>

    <div class="role-grid">
      <!-- Seeker Card -->
      <a href="{{ route('register', ['role' => 'seeker']) }}" class="role-card">
        <div>
          <div class="role-icon-box seeker">
            <i class="fas fa-user"></i>
          </div>
          <h3>Seeker</h3>
          <p>Browse recipes & diet plans, save favorite meals, and leave honest reviews. Register instantly with zero waiting time.</p>
          <ul class="role-perks">
            <li><i class="fas fa-check"></i> Instant access to all recipes</li>
            <li><i class="fas fa-check"></i> Personalized calorie recommendations</li>
            <li><i class="fas fa-check"></i> Save favorite dishes and plans</li>
          </ul>
        </div>
        <span class="btn-primary">Join as Seeker &rarr;</span>
      </a>

      <!-- Contributor Card -->
      <a href="{{ route('register', ['role' => 'contributor']) }}" class="role-card contributor-choice">
        <div>
          <div class="role-icon-box contributor">
            <i class="fas fa-pen-fancy"></i>
          </div>
          <h3>Contributor</h3>
          <p>Create and publish your own culinary recipes & structured diet plans. Submit your request for administrator review.</p>
          <ul class="role-perks">
            <li><i class="fas fa-check"></i> Author original meal collections</li>
            <li><i class="fas fa-check"></i> Receive verified author credential</li>
            <li><i class="fas fa-check"></i> Access contributor dashboard</li>
          </ul>
        </div>
        <span class="btn-secondary" style="border-color:var(--accent-gold); color:#8d651a; font-weight:700;">Request Contributor Access &rarr;</span>
      </a>
    </div>

    <div class="role-footer">
      Already have a BiteWise account? <a href="{{ route('login') }}" id="loginFromRole">Log in here</a>
    </div>
  </div>
</div>

<!-- ============================================================
     PROFESSIONAL FOOTER
     Preserves all links, platform portals, and copyright info.
     ============================================================ -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      
      <!-- Brand & Story -->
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
          Empowering healthier lifestyles with verified recipes, precise nutritional breakdowns, and expert-crafted diet plans.
        </p>
        <div class="footer-socials">
          <a href="#" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-btn" aria-label="GitHub"><i class="fab fa-github"></i></a>
        </div>
      </div>

      <!-- Explore Links -->
      <div>
        <h4>Explore</h4>
        <ul class="footer-links-list">
          <li><a href="#recipes"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Featured Recipes</a></li>
          <li><a href="#diet-plans"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Diet Plans</a></li>
          <li><a href="{{ route('recipes') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Full Collection</a></li>
          <li><a href="{{ route('diet-plans') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> All Diet Programs</a></li>
          <li><a href="#about"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Why BiteWise</a></li>
        </ul>
      </div>

      <!-- Account Links -->
      <div>
        <h4>Account</h4>
        <ul class="footer-links-list">
          <li><a href="{{ route('login') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Log In to Account</a></li>
          <li><a href="{{ route('register') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Register as Seeker</a></li>
          <li><a href="{{ route('register', ['role' => 'contributor']) }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> Become a Contributor</a></li>
          <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right" style="font-size:0.65rem;"></i> About BiteWise</a></li>
        </ul>
      </div>

      <!-- Platform Portals -->
      <div>
        <h4>Platform Portals</h4>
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
      <div style="display:flex; gap:20px;">
        <span style="color:#9cb0b8;"><i class="fas fa-heart" style="color:#d9534f;"></i> Built for authentic healthy living</span>
      </div>
    </div>
  </div>
</footer>

<!-- ============================================================
     INTERACTIVE JAVASCRIPT CONTROLLERS
     - Role Selection Modal (opens on any .get-started-btn click, ESC key, backdrop click)
     - Mobile Navigation Drawer Toggle
     - Live Recipe Category Filter (Client-side instant filter)
     - Bookmark Heart Micro-interaction
     - FAQ Accordion Toggle
     ============================================================ -->
<script>
  (function() {
    'use strict';

    // 1. Role Selection Modal Controller
    const roleModal = document.getElementById('roleModal');
    const openBtns = document.querySelectorAll('.get-started-btn');
    const closeBtn = document.getElementById('closeRoleModal');

    function openModal() {
      if (roleModal) {
        roleModal.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeModal() {
      if (roleModal) {
        roleModal.classList.remove('active');
        document.body.style.overflow = '';
      }
    }

    openBtns.forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        openModal();
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', closeModal);
    }

    if (roleModal) {
      roleModal.addEventListener('click', function(e) {
        if (e.target === roleModal) {
          closeModal();
        }
      });
    }

    // Close on Escape key press
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && roleModal && roleModal.classList.contains('active')) {
        closeModal();
      }
    });

    // 2. Mobile Menu Drawer Toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileBtn && mobileMenu) {
      mobileBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('active');
        const icon = mobileBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-bars');
          icon.classList.toggle('fa-times');
        }
      });

      // Close mobile menu when clicking a link
      mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function() {
          mobileMenu.classList.remove('active');
          const icon = mobileBtn.querySelector('i');
          if (icon) {
            icon.classList.add('fa-bars');
            icon.classList.remove('fa-times');
          }
        });
      });
    }

    // 3. Recipe Category Filter Tabs
    const filterPills = document.querySelectorAll('.filter-pill');
    const recipeCards = document.querySelectorAll('.recipe-card');

    filterPills.forEach(pill => {
      pill.addEventListener('click', function() {
        filterPills.forEach(p => p.classList.remove('active'));
        this.classList.add('active');

        const category = this.getAttribute('data-category');

        recipeCards.forEach(card => {
          if (category === 'all') {
            card.style.display = 'flex';
          } else {
            const cardCategories = card.getAttribute('data-category') || '';
            if (cardCategories.includes(category)) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          }
        });
      });
    });

    // 4. Bookmark Heart Micro-Interaction
    const bookmarkBtns = document.querySelectorAll('.bookmark-btn');
    bookmarkBtns.forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.toggle('saved');
        const icon = this.querySelector('i');
        if (icon) {
          icon.classList.toggle('fas');
          icon.classList.toggle('far');
        }
      });
    });

    // 5. FAQ Accordion Toggle
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
      const question = item.querySelector('.faq-question');
      if (question) {
        question.addEventListener('click', function() {
          const isOpen = item.classList.contains('active');
          faqItems.forEach(i => i.classList.remove('active'));
          if (!isOpen) {
            item.classList.add('active');
          }
        });
      }
    });

  })();
</script>

<x-ai-recipe-agent roleMode="finder" />
</body>
</html>
