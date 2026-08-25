<x-guest-layout>
  <div class="auth-card">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
      <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
        <i class="fas fa-leaf" style="color: var(--primary-deep);"></i> Welcome back
      </h2>
      <button 
        type="button" 
        id="toggleStatusCheckerBtn"
        style="background: none; border: none; color: var(--primary-deep); font-weight: 600; font-size: 0.85rem; cursor: pointer; display: flex; align-items: center; gap: 5px;"
      >
        <i class="fas fa-search"></i> <span id="statusCheckerBtnText">Check Request Status</span>
      </button>
    </div>
    
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 4px;" id="loginSubtext">
      Sign in to manage recipes, meal plans, or rate and review dishes.
    </p>

    <!-- Success / Session Status -->
    <x-auth-session-status class="status-note" style="background: #e6f0ea; border-left-color: var(--primary-fresh); color: var(--primary-deep);" :status="session('status')" />

    <!-- Flash Submission Status (FR-REG-3) -->
    @if(session('status_info'))
      <div class="status-note status-pending">
        <i class="fas fa-clock"></i> <strong>{{ session('status_info.title') }}</strong><br>
        {{ session('status_info.message') }}
        @if(session('status_info.email'))
          <div style="margin-top: 4px; font-size: 0.8rem; font-family: monospace;">Email: {{ session('status_info.email') }}</div>
        @endif
      </div>
    @endif

    <!-- SECTION 1: Standard Login Form -->
    <div id="loginFormSection">
      <!-- Role Tabs (Seeker, Contributor, Admin - SRS Section 7) -->
      <div class="login-tabs" id="portalTabs">
        <button type="button" class="login-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'seeker' ? 'active' : '' }}" id="seekerPortalBtn">
          <i class="fas fa-search"></i> Seeker Login
        </button>
        <button type="button" class="login-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'contributor' ? 'active' : '' }}" id="contributorPortalBtn">
          <i class="fas fa-pen-fancy"></i> Contributor Login
        </button>
        <button type="button" class="login-tab admin-tab {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'admin' ? 'active' : '' }}" id="adminPortalBtn">
          <i class="fas fa-shield-alt"></i> Admin Login
        </button>
      </div>

      <!-- Role Status Notes -->
      <div id="seekerPortalNote" class="status-note" style="display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'seeker' ? 'block' : 'none' }};">
        <i class="fas fa-user" style="color: var(--primary-fresh);"></i> 
        <strong>Seeker Portal:</strong> Instant access for food seekers to browse and submit star ratings.
      </div>

      <div id="contributorPortalNote" class="status-note status-pending" style="display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'contributor' ? 'block' : 'none' }};">
        <i class="fas fa-clock" style="color: var(--accent-gold);"></i> 
        <strong>Contributor Portal:</strong> Authoring dashboard for approved creators. Requires admin review prior to first login (FR-AUTH-2).
      </div>

      <div id="adminPortalNote" class="status-note" style="background:#eae3d8; border-left-color:#6b5c4b; color:#4a3f33; display: {{ old('portal', $selectedPortal ?? request('portal', 'seeker')) === 'admin' ? 'block' : 'none' }};">
        <i class="fas fa-lock" style="color: #6b5c4b;"></i> 
        <strong>Admin Portal:</strong> Dedicated operator panel to review pending contributor applications (FR-ADM-1).
      </div>

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}" class="mt-12">
        @csrf
        <input type="hidden" name="portal" id="portalInput" value="{{ old('portal', $selectedPortal ?? request('portal', 'seeker')) }}">

        <!-- Email -->
        <div class="form-group">
          <label for="email">Email Address</label>
          <input 
            id="email" 
            type="email" 
            name="email" 
            value="{{ old('email') }}" 
            required 
            autofocus 
            autocomplete="username"
            placeholder="you@example.com"
          >
          @error('email')
            <div class="status-note status-danger" style="margin-top: 8px;">
              <i class="fas fa-exclamation-triangle"></i> {{ $message }}
            </div>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
          <label for="password">Password</label>
          <div style="position: relative;">
            <input 
              id="password" 
              type="password" 
              name="password" 
              required 
              autocomplete="current-password"
              placeholder="••••••••"
              style="padding-right: 48px;"
            >
            <button 
              type="button" 
              id="toggleLoginPasswordBtn"
              style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #6a7c82; cursor: pointer; font-size: 1rem;"
            >
              <i class="fas fa-eye" id="toggleLoginPasswordIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 12px 0 20px; font-size: 0.9rem;">
          <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: #4f5f65;">
            <input type="checkbox" name="remember" style="width: auto; padding: 0; border-radius: 4px;"> Remember me
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color: var(--primary-deep); font-weight: 500; text-decoration: none;">Forgot password?</a>
          @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-primary" id="loginSubmitBtn">
          <i class="fas fa-sign-in-alt"></i> Login
        </button>

        <p style="margin-top: 22px; text-align: center; font-size: 0.95rem;">
          New to BiteWise? <a href="{{ route('register') }}" class="inline-link" id="registerLink">Create an account</a>
        </p>
      </form>
    </div>

    <!-- SECTION 2: Contributor Status Check Tool (FR-REG-4) -->
    <div id="statusCheckerSection" style="display: {{ session('status_check_result') ? 'block' : 'none' }}; margin-top: 16px;">
      <div class="status-note status-pending">
        <i class="fas fa-info-circle"></i> 
        <strong>Contributor Application Status (FR-REG-4):</strong> 
        Enter your submitted email address below to check the real-time review status of your application.
      </div>

      <form method="POST" action="{{ route('request.status.check') }}">
        @csrf
        <div class="form-group">
          <label for="status_email">Your Submitted Email</label>
          <input 
            id="status_email" 
            type="email" 
            name="email" 
            value="{{ old('email') }}" 
            required 
            placeholder="you@example.com"
          >
        </div>
        <button type="submit" class="btn-secondary" style="width:100%; justify-content:center;">
          <i class="fas fa-search"></i> Check Status
        </button>
      </form>

      <!-- Status Result -->
      @if(session('status_check_result'))
        @php $res = session('status_check_result'); @endphp
        <div class="status-note @if(!$res['found'] || ($res['status'] ?? '') === 'rejected') status-danger @elseif(($res['status'] ?? '') === 'pending') status-pending @else @endif" style="margin-top: 16px;">
          <div style="font-weight: 700; margin-bottom: 4px;">
            @if(!$res['found'])
              <i class="fas fa-times-circle"></i> Application Not Found
            @else
              <i class="fas fa-info-circle"></i> Status: {{ strtoupper($res['status'] ?? 'UNKNOWN') }}
            @endif
          </div>
          <p>{{ $res['message'] }}</p>
          @if($res['found'] && isset($res['submitted_at']))
            <div style="margin-top: 6px; font-size: 0.8rem; color: #6a7c82;">
              Submitted on: {{ $res['submitted_at'] }}
              @if(!empty($res['specialty'])) · {{ $res['specialty'] }} @endif
            </div>
          @endif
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
          seekerNote.style.display = 'block';
          registerLink.href = "{{ route('register', ['role' => 'seeker']) }}";
        } else if (portal === 'contributor') {
          contributorBtn.classList.add('active');
          contributorNote.style.display = 'block';
          registerLink.href = "{{ route('register', ['role' => 'contributor']) }}";
        } else if (portal === 'admin') {
          adminBtn.classList.add('active');
          adminNote.style.display = 'block';
          registerLink.href = "{{ route('register') }}";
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
      const loginSubtext = document.getElementById('loginSubtext');

      if (toggleCheckerBtn) {
        toggleCheckerBtn.addEventListener('click', function() {
          if (statusSection.style.display === 'none' || statusSection.style.display === '') {
            statusSection.style.display = 'block';
            loginSection.style.display = 'none';
            checkerText.textContent = 'Back to Sign In';
            loginSubtext.textContent = 'Check the review status of your Contributor access request.';
          } else {
            statusSection.style.display = 'none';
            loginSection.style.display = 'block';
            checkerText.textContent = 'Check Request Status';
            loginSubtext.textContent = 'Sign in to manage recipes, meal plans, or rate and review dishes.';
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
    })();
  </script>
</x-guest-layout>
