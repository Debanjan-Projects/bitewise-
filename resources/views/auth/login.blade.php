<x-guest-layout>
  <style>
    /* Scoped styling to elevate the login card */
    .auth-card {
      max-width: 680px !important;
      padding: 44px 40px !important;
      border-radius: 32px !important;
      box-shadow: 0 20px 48px rgba(30, 74, 59, 0.08) !important;
      border: 1px solid rgba(30, 74, 59, 0.08) !important;
    }

    .login-header-wrap {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }
    .login-header-text {
      flex: 1;
      min-width: 280px;
    }
    .login-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--primary-light);
      border: 1px solid rgba(58, 123, 92, 0.2);
      color: var(--primary-deep);
      font-size: 0.76rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 40px;
      margin-bottom: 10px;
    }
    .login-title {
      font-size: 2.1rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.03em;
      line-height: 1.2;
      margin-bottom: 6px;
    }
    .login-subtitle {
      color: var(--gray-muted);
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /* Status Checker Toggle Button */
    .btn-toggle-status {
      background: var(--cream);
      border: 1px solid var(--gray-border);
      color: var(--primary-deep);
      font-weight: 700;
      font-size: 0.82rem;
      padding: 8px 16px;
      border-radius: var(--radius-btn);
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 7px;
      white-space: nowrap;
      margin-top: 4px;
    }
    .btn-toggle-status:hover {
      background: var(--primary-light);
      border-color: var(--primary-fresh);
      transform: translateY(-1px);
    }

    /* 3-Portal Interactive Selector */
    .portal-selection-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin-bottom: 24px;
    }
    .portal-card-btn {
      background: var(--cream);
      border: 2px solid var(--gray-border);
      border-radius: 18px;
      padding: 14px 12px;
      cursor: pointer;
      text-align: center;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      user-select: none;
    }
    .portal-card-btn:hover {
      border-color: var(--primary-fresh);
      background: var(--primary-lighter);
      transform: translateY(-2px);
    }
    .portal-card-btn.active {
      background: white;
      border-color: var(--primary-deep);
      box-shadow: 0 6px 20px rgba(30, 74, 59, 0.12);
    }
    .portal-card-btn.active::after {
      content: '';
      position: absolute;
      top: -2px;
      left: 50%;
      transform: translateX(-50%);
      width: 32px;
      height: 4px;
      background: var(--primary-deep);
      border-radius: 0 0 4px 4px;
    }
    .portal-card-btn.admin-card.active {
      border-color: #6b5c4b;
    }
    .portal-card-btn.admin-card.active::after {
      background: #6b5c4b;
    }
    .portal-card-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      margin-bottom: 8px;
      transition: var(--transition);
    }
    .portal-card-btn.active .portal-card-icon {
      background: var(--primary-deep);
      color: white;
    }
    .portal-card-btn.admin-card .portal-card-icon {
      background: #eee8e0;
      color: #6b5c4b;
    }
    .portal-card-btn.admin-card.active .portal-card-icon {
      background: #6b5c4b;
      color: white;
    }
    .portal-card-title {
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--charcoal);
      margin-bottom: 2px;
    }
    .portal-card-btn.active .portal-card-title {
      color: var(--primary-deep);
    }
    .portal-card-sub {
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--gray-muted);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    /* Portal Status Notes */
    .status-note {
      border-radius: 16px;
      padding: 14px 18px;
      margin: 0 0 24px;
      font-size: 0.88rem;
      line-height: 1.5;
      display: flex;
      gap: 12px;
      align-items: flex-start;
    }
    .status-note i {
      font-size: 1.15rem;
      margin-top: 2px;
      flex-shrink: 0;
    }

    /* Stylish Input Fields */
    .field-label {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 700;
      font-size: 0.88rem;
      margin-bottom: 7px;
      color: var(--charcoal);
    }
    .input-wrap {
      position: relative;
    }
    .input-icon-lead {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-muted);
      font-size: 0.95rem;
      pointer-events: none;
      transition: var(--transition);
    }
    .input-stylish {
      width: 100%;
      padding: 13px 18px 13px 44px;
      border-radius: 14px;
      border: 1px solid var(--gray-border);
      font-size: 0.95rem;
      background: #fafaf8;
      transition: var(--transition);
      font-family: inherit;
      color: var(--charcoal);
    }
    .input-stylish:focus {
      outline: none;
      border-color: var(--primary-fresh);
      background: white;
      box-shadow: 0 0 0 4px rgba(58, 123, 92, 0.1);
    }
    .input-wrap:focus-within .input-icon-lead {
      color: var(--primary-deep);
    }

    /* Submit Button */
    .btn-submit-login {
      width: 100%;
      background: var(--primary-deep);
      border: 1px solid transparent;
      color: white;
      font-weight: 700;
      padding: 15px 32px;
      border-radius: var(--radius-btn);
      font-size: 1rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 6px 18px rgba(30, 74, 59, 0.2);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .btn-submit-login:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(30, 74, 59, 0.28);
    }

    .trust-guarantee-note {
      text-align: center;
      font-size: 0.8rem;
      color: var(--gray-muted);
      margin-top: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    @media (max-width: 680px) {
      .auth-card {
        padding: 30px 20px !important;
        border-radius: 24px !important;
      }
      .portal-selection-grid {
        grid-template-columns: 1fr;
      }
      .portal-card-btn {
        flex-direction: row;
        gap: 12px;
        padding: 12px 16px;
        text-align: left;
      }
      .portal-card-icon {
        margin-bottom: 0;
      }
    }
  </style>

  <div class="auth-card">
    
    <!-- Top Header & Status Checker Button -->
    <div class="login-header-wrap">
      <div class="login-header-text">
        <div class="login-badge">
          <i class="fas fa-lock" style="color:var(--accent-gold);"></i> BiteWise Secure Access
        </div>
        <h1 class="login-title">Welcome Back</h1>
        <p class="login-subtitle" id="loginSubtext">
          Sign in to access your culinary studio, goal-tailored meal plans, or administrative controls.
        </p>
      </div>

      <button 
        type="button" 
        id="toggleStatusCheckerBtn"
        class="btn-toggle-status"
      >
        <i class="fas fa-search"></i> <span id="statusCheckerBtnText">Check Request Status</span>
      </button>
    </div>

    <!-- Success / Session Status -->
    <x-auth-session-status class="status-note" style="background:#edf5f0; border-left:4px solid var(--primary-fresh); color:var(--primary-deep);" :status="session('status')" />

    <!-- Flash Submission Status (FR-REG-3) -->
    @if(session('status_info'))
      <div class="status-note status-pending" style="background:#fef7e9; border-left:4px solid var(--accent-gold); color:#7a5416;">
        <i class="fas fa-clock" style="color:var(--accent-gold);"></i>
        <div>
          <strong>{{ session('status_info.title') }}</strong><br>
          {{ session('status_info.message') }}
          @if(session('status_info.email'))
            <div style="margin-top: 4px; font-size: 0.8rem; font-family: monospace; color:var(--charcoal);">
              Account Email: {{ session('status_info.email') }}
            </div>
          @endif
        </div>
      </div>
    @endif

    <!-- =========================================================
         SECTION 1: STANDARD LOGIN FORM
    ========================================================== -->
    <div id="loginFormSection">
      
      <!-- Role Tabs (Seeker, Contributor, Admin - SRS Section 7) -->
      <div class="portal-selection-grid login-tabs" id="portalTabs">
        
        <!-- Seeker Portal Tab -->
        <button 
          type="button" 
          class="portal-card-btn login-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'seeker' ? 'active' : '' }}" 
          id="seekerPortalBtn"
          aria-label="Seeker Login"
        >
          <div class="portal-card-icon">
            <i class="fas fa-heart-pulse"></i>
          </div>
          <div class="portal-card-title">Seeker</div>
          <div class="portal-card-sub">Instant Access</div>
        </button>

        <!-- Contributor Portal Tab -->
        <button 
          type="button" 
          class="portal-card-btn login-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'contributor' ? 'active' : '' }}" 
          id="contributorPortalBtn"
          aria-label="Contributor Login"
        >
          <div class="portal-card-icon">
            <i class="fas fa-mortar-pestle"></i>
          </div>
          <div class="portal-card-title">Contributor</div>
          <div class="portal-card-sub">Creator Studio</div>
        </button>

        <!-- Admin Portal Tab -->
        <button 
          type="button" 
          class="portal-card-btn admin-card login-tab admin-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'admin' ? 'active' : '' }}" 
          id="adminPortalBtn"
          aria-label="Admin Login"
        >
          <div class="portal-card-icon">
            <i class="fas fa-shield-halved"></i>
          </div>
          <div class="portal-card-title">Admin</div>
          <div class="portal-card-sub">Operator Panel</div>
        </button>
      </div>

      <!-- Role Status Notes -->
      <div id="seekerPortalNote" class="status-note" style="background:#edf5f0; border-left:4px solid var(--primary-fresh); color:var(--primary-deep); display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'seeker' ? 'flex' : 'none' }};">
        <i class="fas fa-circle-check" style="color:var(--primary-fresh);"></i> 
        <div>
          <strong>Seeker Portal:</strong> Instant access for health seekers to browse recipes, follow goal-tailored diet protocols, track daily nutrients, and submit ratings.
        </div>
      </div>

      <div id="contributorPortalNote" class="status-note status-pending" style="background:#fef7e9; border-left:4px solid var(--accent-gold); color:#7a5416; display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'contributor' ? 'flex' : 'none' }};">
        <i class="fas fa-clock" style="color:var(--accent-gold);"></i> 
        <div>
          <strong>Contributor Portal:</strong> Authoring dashboard for verified culinary creators and dietitians. Requires admin approval prior to first login (FR-AUTH-2).
        </div>
      </div>

      <div id="adminPortalNote" class="status-note" style="background:#f3efe9; border-left:4px solid #6b5c4b; color:#43372c; display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'admin' ? 'flex' : 'none' }};">
        <i class="fas fa-shield-halved" style="color:#6b5c4b;"></i> 
        <div>
          <strong>Admin Portal:</strong> Dedicated management console to audit pending contributor applications, manage recipe quality, and oversee platform integrity (FR-ADM-1).
        </div>
      </div>

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf
        <input type="hidden" name="portal" id="portalInput" value="{{ old('portal', $selectedPortal ?? request('portal', 'seeker')) }}">

        <!-- Email Address -->
        <div class="form-group">
          <label class="field-label" for="email">
            <span>Email Address <span style="color:#dc2626;">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="email" 
              class="input-stylish"
              type="email" 
              name="email" 
              value="{{ old('email') }}" 
              required 
              autofocus 
              autocomplete="username"
              placeholder="you@example.com"
            >
            <i class="fas fa-envelope input-icon-lead"></i>
          </div>
          @error('email')
            <div class="status-note status-danger" style="margin-top: 8px; background:#fee2e2; border-left:4px solid #ef4444; color:#991b1b; padding:10px 14px;">
              <i class="fas fa-exclamation-triangle"></i> {{ $message }}
            </div>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group" style="margin-top: 16px;">
          <label class="field-label" for="password">
            <span>Password <span style="color:#dc2626;">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="password" 
              class="input-stylish"
              type="password" 
              name="password" 
              required 
              autocomplete="current-password"
              placeholder="••••••••"
              style="padding-right: 48px;"
            >
            <i class="fas fa-lock input-icon-lead"></i>
            <button 
              type="button" 
              id="toggleLoginPasswordBtn"
              style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 0.95rem; padding: 4px;"
              aria-label="Toggle password visibility"
            >
              <i class="fas fa-eye" id="toggleLoginPasswordIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="input-error" style="margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 16px 0 24px; font-size: 0.88rem;">
          <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: var(--charcoal-soft); font-weight: 600;">
            <input type="checkbox" name="remember" style="width: 16px; height: 16px; accent-color: var(--primary-deep); cursor: pointer;"> Remember this session
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color: var(--primary-deep); font-weight: 700; text-decoration: none; transition: var(--transition);">
              Forgot password?
            </a>
          @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-submit-login" id="loginSubmitBtn">
          <i class="fas fa-sign-in-alt"></i> 
          <span id="loginSubmitBtnText">Sign In to BiteWise</span>
        </button>

        <div class="trust-guarantee-note">
          <i class="fas fa-shield-halved" style="color:var(--primary-fresh);"></i>
          Rate-limited security protection with 256-bit encrypted authentication.
        </div>

        <!-- Register Switcher Link -->
        <p style="margin-top: 24px; text-align: center; font-size: 0.95rem; color: var(--charcoal-soft); border-top: 1px solid var(--gray-border); padding-top: 18px;">
          New to BiteWise? <a href="{{ route('register') }}" class="inline-link" id="registerLink" style="color:var(--primary-deep); font-weight:700;">Create an account &rarr;</a>
        </p>
      </form>
    </div>

    <!-- =========================================================
         SECTION 2: CONTRIBUTOR STATUS CHECK TOOL (FR-REG-4)
    ========================================================== -->
    <div id="statusCheckerSection" style="display: {{ session('status_check_result') ? 'block' : 'none' }}; margin-top: 16px;">
      
      <div class="status-note status-pending" style="background:#fef7e9; border-left:4px solid var(--accent-gold); color:#7a5416;">
        <i class="fas fa-info-circle" style="color:var(--accent-gold);"></i> 
        <div>
          <strong>Contributor Application Tracker (FR-REG-4):</strong> 
          Enter your submitted email address below to inspect the real-time review status of your contributor application.
        </div>
      </div>

      <form method="POST" action="{{ route('request.status.check') }}">
        @csrf
        <div class="form-group">
          <label class="field-label" for="status_email">
            <span>Your Submitted Email Address <span style="color:#dc2626;">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="status_email" 
              class="input-stylish"
              type="email" 
              name="email" 
              value="{{ old('email') }}" 
              required 
              placeholder="contributor@example.com"
            >
            <i class="fas fa-envelope input-icon-lead"></i>
          </div>
        </div>

        <button type="submit" class="btn-submit-login" style="background:var(--accent-gold); color:#1e2a2f; margin-top: 14px;">
          <i class="fas fa-search"></i> Check Application Status
        </button>
      </form>

      <!-- Status Check Result Banner -->
      @if(session('status_check_result'))
        @php $res = session('status_check_result'); @endphp
        <div class="status-note @if(!$res['found'] || ($res['status'] ?? '') === 'rejected') status-danger @elseif(($res['status'] ?? '') === 'pending') status-pending @else @endif" 
             style="margin-top: 20px; @if(!$res['found'] || ($res['status'] ?? '') === 'rejected') background:#fee2e2; border-left:4px solid #ef4444; color:#991b1b; @elseif(($res['status'] ?? '') === 'pending') background:#fef7e9; border-left:4px solid var(--accent-gold); color:#7a5416; @else background:#edf5f0; border-left:4px solid var(--primary-fresh); color:var(--primary-deep); @endif">
          <div>
            <div style="font-weight: 800; font-size: 1rem; margin-bottom: 4px; display:flex; align-items:center; gap:8px;">
              @if(!$res['found'])
                <i class="fas fa-times-circle" style="color:#ef4444;"></i> Application Not Found
              @elseif(($res['status'] ?? '') === 'pending')
                <i class="fas fa-clock" style="color:var(--accent-gold);"></i> Status: PENDING REVIEW
              @elseif(($res['status'] ?? '') === 'approved')
                <i class="fas fa-check-circle" style="color:var(--primary-fresh);"></i> Status: APPROVED & ACTIVATED
              @elseif(($res['status'] ?? '') === 'rejected')
                <i class="fas fa-ban" style="color:#ef4444;"></i> Status: APPLICATION REJECTED
              @else
                <i class="fas fa-info-circle"></i> Status: {{ strtoupper($res['status'] ?? 'UNKNOWN') }}
              @endif
            </div>

            <p style="margin-bottom: 6px;">{{ $res['message'] }}</p>

            @if($res['found'] && isset($res['submitted_at']))
              <div style="margin-top: 8px; font-size: 0.8rem; opacity: 0.9; border-top: 1px dashed rgba(0,0,0,0.15); padding-top: 6px;">
                <strong>Submitted on:</strong> {{ $res['submitted_at'] }}
                @if(!empty($res['specialty'])) · <strong>Specialty:</strong> {{ $res['specialty'] }} @endif
                @if(!empty($res['rejection_reason']))
                  <div style="margin-top: 4px; color:#991b1b;">
                    <strong>Reviewer Notes:</strong> {{ $res['rejection_reason'] }}
                  </div>
                @endif
              </div>
            @endif
          </div>
        </div>
      @endif

    </div>

  </div>

  <script>
    (function() {
      // Portal Tabs
      const seekerBtn = document.getElementById('seekerPortalBtn');
      const contributorBtn = document.getElementById('contributorPortalBtn');
      const adminBtn = document.getElementById('adminPortalBtn');
      const portalInput = document.getElementById('portalInput');

      const seekerNote = document.getElementById('seekerPortalNote');
      const contributorNote = document.getElementById('contributorPortalNote');
      const adminNote = document.getElementById('adminPortalNote');
      const registerLink = document.getElementById('registerLink');
      const submitText = document.getElementById('loginSubmitBtnText');
      const loginSubtext = document.getElementById('loginSubtext');

      function setPortal(portal) {
        portalInput.value = portal;
        seekerBtn.classList.remove('active');
        contributorBtn.classList.remove('active');
        adminBtn.classList.remove('active');

        seekerNote.style.display = 'none';
        contributorNote.style.display = 'none';
        adminNote.style.display = 'none';

        if (portal === 'seeker') {
          seekerBtn.classList.add('active');
          seekerNote.style.display = 'flex';
          registerLink.href = "{{ route('register', ['role' => 'seeker']) }}";
          if (submitText) submitText.textContent = 'Sign In as Health Seeker';
          if (loginSubtext) loginSubtext.textContent = 'Sign in to access your culinary dashboard, saved recipes, and nutrition tracker.';
        } else if (portal === 'contributor') {
          contributorBtn.classList.add('active');
          contributorNote.style.display = 'flex';
          registerLink.href = "{{ route('register', ['role' => 'contributor']) }}";
          if (submitText) submitText.textContent = 'Sign In to Creator Studio';
          if (loginSubtext) loginSubtext.textContent = 'Sign in to publish culinary recipes, design diet protocols, and manage followers.';
        } else if (portal === 'admin') {
          adminBtn.classList.add('active');
          adminNote.style.display = 'flex';
          registerLink.href = "{{ route('register') }}";
          if (submitText) submitText.textContent = 'Sign In as Administrator';
          if (loginSubtext) loginSubtext.textContent = 'Sign in to review contributor applications, oversee recipe accuracy, and system analytics.';
        }
      }

      seekerBtn.addEventListener('click', () => setPortal('seeker'));
      contributorBtn.addEventListener('click', () => setPortal('contributor'));
      adminBtn.addEventListener('click', () => setPortal('admin'));

      // Status checker toggle
      const toggleCheckerBtn = document.getElementById('toggleStatusCheckerBtn');
      const checkerText = document.getElementById('statusCheckerBtnText');
      const loginSection = document.getElementById('loginFormSection');
      const statusSection = document.getElementById('statusCheckerSection');

      if (toggleCheckerBtn) {
        toggleCheckerBtn.addEventListener('click', function() {
          if (statusSection.style.display === 'none' || statusSection.style.display === '') {
            statusSection.style.display = 'block';
            loginSection.style.display = 'none';
            checkerText.textContent = 'Back to Sign In';
            if (loginSubtext) loginSubtext.textContent = 'Check the real-time verification status of your Contributor access request.';
          } else {
            statusSection.style.display = 'none';
            loginSection.style.display = 'block';
            checkerText.textContent = 'Check Request Status';
            if (loginSubtext) loginSubtext.textContent = 'Sign in to access your culinary studio, goal-tailored meal plans, or administrative controls.';
          }
        });
      }

      // Password visibility toggle
      const pwd = document.getElementById('password');
      const togglePwdBtn = document.getElementById('toggleLoginPasswordBtn');
      const togglePwdIcon = document.getElementById('toggleLoginPasswordIcon');
      if (togglePwdBtn && pwd) {
        togglePwdBtn.addEventListener('click', function() {
          if (pwd.type === 'password') {
            pwd.type = 'text';
            togglePwdIcon.classList.remove('fa-eye');
            togglePwdIcon.classList.add('fa-eye-slash');
          } else {
            pwd.type = 'password';
            togglePwdIcon.classList.remove('fa-eye-slash');
            togglePwdIcon.classList.add('fa-eye');
          }
        });
      }

      // Initialize button text based on default portal
      const currentPortal = portalInput.value || 'seeker';
      setPortal(currentPortal);
    })();
  </script>
</x-guest-layout>