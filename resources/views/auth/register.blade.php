<x-guest-layout>
  <style>
    /* Scoped styling to elevate the registration card */
    .auth-card {
      max-width: 680px !important;
      padding: 44px 40px !important;
      border-radius: 32px !important;
      box-shadow: 0 20px 48px rgba(30, 74, 59, 0.08) !important;
      border: 1px solid rgba(30, 74, 59, 0.08) !important;
    }

    .reg-header-wrap {
      text-align: center;
      margin-bottom: 28px;
    }
    .reg-badge {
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
      margin-bottom: 12px;
    }
    .reg-title {
      font-size: 2.1rem;
      font-weight: 800;
      color: var(--primary-deep);
      letter-spacing: -0.03em;
      line-height: 1.2;
      margin-bottom: 8px;
    }
    .reg-subtitle {
      color: var(--gray-muted);
      font-size: 0.96rem;
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.5;
    }

    /* Interactive Dual Role Selector */
    .role-selection-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 24px;
    }
    .role-card-btn {
      background: var(--cream);
      border: 2px solid var(--gray-border);
      border-radius: 20px;
      padding: 16px 18px;
      cursor: pointer;
      text-align: left;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      position: relative;
      user-select: none;
    }
    .role-card-btn:hover {
      border-color: var(--primary-fresh);
      background: var(--primary-lighter);
      transform: translateY(-2px);
    }
    .role-card-btn.active {
      background: white;
      border-color: var(--primary-deep);
      box-shadow: 0 8px 24px rgba(30, 74, 59, 0.12);
    }
    .role-card-btn.active::after {
      content: '\f058';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      top: 14px;
      right: 14px;
      color: var(--primary-deep);
      font-size: 1.15rem;
    }
    .role-card-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: var(--primary-light);
      color: var(--primary-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      margin-bottom: 12px;
      transition: var(--transition);
    }
    .role-card-btn.active .role-card-icon {
      background: var(--primary-deep);
      color: white;
    }
    .role-card-name {
      font-size: 1.05rem;
      font-weight: 800;
      color: var(--primary-deep);
      margin-bottom: 2px;
    }
    .role-card-sub {
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--gray-muted);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    /* Role Notes */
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
      font-size: 1.1rem;
      margin-top: 2px;
    }

    /* Profile Avatar Section */
    .avatar-upload-card {
      background: var(--cream);
      border: 1px dashed rgba(30, 74, 59, 0.25);
      border-radius: 20px;
      padding: 16px 20px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 20px;
      transition: var(--transition);
    }
    .avatar-upload-card:hover {
      border-color: var(--primary-fresh);
      background: var(--primary-lighter);
    }
    .avatar-preview-wrap {
      position: relative;
      flex-shrink: 0;
    }
    .avatar-preview-circle {
      width: 78px;
      height: 78px;
      border-radius: 50%;
      background: white;
      border: 2px solid var(--gray-border);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      box-shadow: 0 4px 14px rgba(0,0,0,0.06);
      position: relative;
    }
    .avatar-preview-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .avatar-preview-circle i.default-icon {
      font-size: 2.2rem;
      color: var(--gray-muted);
    }
    .avatar-badge-cam {
      position: absolute;
      bottom: -2px;
      right: -2px;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: var(--primary-deep);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.72rem;
      border: 2px solid white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .avatar-text-side {
      flex: 1;
    }
    .avatar-title-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 4px;
    }
    .avatar-label-title {
      font-weight: 800;
      font-size: 0.95rem;
      color: var(--primary-deep);
    }
    .optional-pill {
      background: var(--cream-dark);
      color: var(--gray-muted);
      font-size: 0.72rem;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 30px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .avatar-instructions {
      font-size: 0.82rem;
      color: var(--gray-muted);
      line-height: 1.45;
      margin-bottom: 10px;
    }
    .avatar-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .btn-upload-avatar {
      background: white;
      border: 1px solid var(--gray-border);
      color: var(--primary-deep);
      font-weight: 700;
      font-size: 0.82rem;
      padding: 6px 14px;
      border-radius: var(--radius-btn);
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-upload-avatar:hover {
      background: var(--primary-light);
      border-color: var(--primary-fresh);
    }
    .btn-remove-avatar {
      background: none;
      border: none;
      color: #b91c1c;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      padding: 6px 8px;
      display: none;
      align-items: center;
      gap: 4px;
    }
    .btn-remove-avatar:hover {
      text-decoration: underline;
    }

    /* Form Fields Grid */
    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .field-label {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 700;
      font-size: 0.88rem;
      margin-bottom: 7px;
      color: var(--charcoal);
    }
    .req-star {
      color: #dc2626;
      margin-left: 2px;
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
    .input-stylish:focus + .input-icon-lead,
    .input-wrap:focus-within .input-icon-lead {
      color: var(--primary-deep);
    }

    /* Password Strength Bar */
    .pwd-strength-container {
      margin-top: 8px;
    }
    .pwd-strength-bars {
      display: flex;
      gap: 4px;
      height: 4px;
      margin-bottom: 4px;
    }
    .pwd-bar-seg {
      flex: 1;
      background: #e2ded5;
      border-radius: 4px;
      transition: var(--transition);
    }
    .pwd-strength-label {
      font-size: 0.75rem;
      color: var(--gray-muted);
      display: flex;
      justify-content: space-between;
      font-weight: 600;
    }

    /* Submit Section */
    .submit-wrap {
      margin-top: 28px;
    }
    .btn-submit-main {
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
    .btn-submit-main:hover {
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
      .form-grid-2 {
        grid-template-columns: 1fr;
      }
      .role-selection-grid {
        grid-template-columns: 1fr;
      }
      .avatar-upload-card {
        flex-direction: column;
        text-align: center;
      }
      .avatar-actions {
        justify-content: center;
      }
      .avatar-title-row {
        justify-content: center;
      }
    }
  </style>

  <div class="auth-card">
    
    <!-- Top Header -->
    <div class="reg-header-wrap">
      <div class="reg-badge">
        <i class="fas fa-leaf" style="color:var(--accent-gold);"></i> BiteWise Health Community
      </div>
      <h1 class="reg-title">Create Your Account</h1>
      <p class="reg-subtitle" id="regSubtitle">
        Join our evidence-based nutrition hub. Discover verified recipes, tailor diet plans, or publish your own culinary creations.
      </p>
    </div>

    <!-- Dual Role Selector (Seeker vs Contributor) -->
    <div class="role-selection-grid" id="roleTabs">
      
      <!-- Seeker Card Tab -->
      <button 
        type="button" 
        class="role-card-btn login-tab {{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'active' : '' }}" 
        id="seekerTabBtn"
        aria-label="Register as Health Seeker"
      >
        <div class="role-card-icon">
          <i class="fas fa-heart-pulse"></i>
        </div>
        <div class="role-card-name">Health Seeker</div>
        <div class="role-card-sub">Instant Access · Free</div>
      </button>

      <!-- Contributor Card Tab -->
      <button 
        type="button" 
        class="role-card-btn login-tab {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'active' : '' }}" 
        id="contributorTabBtn"
        aria-label="Register as Recipe Contributor"
      >
        <div class="role-card-icon">
          <i class="fas fa-mortar-pestle"></i>
        </div>
        <div class="role-card-name">Recipe Contributor</div>
        <div class="role-card-sub">Admin Review · Creator</div>
      </button>
    </div>

    <!-- Role Benefit / Status Callout -->
    <div id="seekerNote" class="status-note" style="background:#edf5f0; border-left:4px solid var(--primary-fresh); color:var(--primary-deep); display: {{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'flex' : 'none' }};">
      <i class="fas fa-circle-check" style="color:var(--primary-fresh);"></i>
      <div>
        <strong>Seeker Membership (Instant Access):</strong> Explore 1,200+ calorie-calibrated recipes, bookmark custom meal plans, submit star ratings, and follow clinical nutrition protocols.
      </div>
    </div>

    <div id="contributorNote" class="status-note status-pending" style="background:#fef7e9; border-left:4px solid var(--accent-gold); color:#7a5416; display: {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'flex' : 'none' }};">
      <i class="fas fa-clock" style="color:var(--accent-gold);"></i>
      <div>
        <strong>Contributor Application (SRS v2.0):</strong> Requires admin review and credential verification (FR-REG-3). Once approved, you can publish culinary recipes, design diet protocols, and share with 45,000+ members.
      </div>
    </div>

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}" id="registerForm" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="role" id="roleInput" value="{{ old('role', $selectedRole ?? 'seeker') }}">

      <!-- =========================================================
           OPTIONAL PROFILE PICTURE UPLOAD SECTION
      ========================================================== -->
      <div class="avatar-upload-card">
        <div class="avatar-preview-wrap">
          <div class="avatar-preview-circle" id="avatarPreviewCircle">
            <i class="fas fa-user default-icon" id="avatarDefaultIcon"></i>
            <img id="avatarImagePreview" src="" alt="Profile Preview" style="display:none;" />
          </div>
          <div class="avatar-badge-cam" title="Profile Photo">
            <i class="fas fa-camera"></i>
          </div>
        </div>

        <div class="avatar-text-side">
          <div class="avatar-title-row">
            <span class="avatar-label-title">Profile Picture</span>
            <span class="optional-pill">Optional</span>
          </div>
          <p class="avatar-instructions">
            Upload a friendly headshot or culinary avatar (JPG, PNG, or WEBP up to 3MB). You can skip this or add one later.
          </p>
          <div class="avatar-actions">
            <button type="button" class="btn-upload-avatar" onclick="document.getElementById('profile_image').click()">
              <i class="fas fa-cloud-arrow-up"></i> Choose Photo
            </button>
            <button type="button" class="btn-remove-avatar" id="btnRemoveAvatar" onclick="clearAvatarPreview()">
              <i class="fas fa-times-circle"></i> Remove
            </button>
          </div>

          <!-- Hidden File Input -->
          <input 
            type="file" 
            name="profile_image" 
            id="profile_image" 
            accept="image/png,image/jpeg,image/jpg,image/webp,image/gif" 
            style="display:none;" 
            onchange="handleAvatarSelected(this)"
          >
          @error('profile_image')
            <div class="input-error" style="margin-top:6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- =========================================================
           PERSONAL CREDENTIALS
      ========================================================== -->
      <div class="form-grid-2">
        <!-- Full Name -->
        <div class="form-group">
          <label class="field-label" for="name">
            <span>Full Name <span class="req-star">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="name" 
              class="input-stylish"
              type="text" 
              name="name" 
              value="{{ old('name') }}" 
              required 
              autofocus 
              autocomplete="name"
              placeholder="e.g., Alex Morgan"
            >
            <i class="fas fa-user input-icon-lead"></i>
          </div>
          @error('name')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <!-- Email Address -->
        <div class="form-group">
          <label class="field-label" for="email">
            <span>Email Address <span class="req-star">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="email" 
              class="input-stylish"
              type="email" 
              name="email" 
              value="{{ old('email') }}" 
              required 
              autocomplete="username"
              placeholder="alex@example.com"
            >
            <i class="fas fa-envelope input-icon-lead"></i>
          </div>
          @error('email')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- =========================================================
           CONTRIBUTOR SPECIFIC FIELDS
      ========================================================== -->
      <div id="contributorFields" style="display: {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'block' : 'none' }}; margin-top: 4px;">
        
        <div class="form-group">
          <label class="field-label" for="specialty">
            <span>Culinary / Nutrition Specialty <span class="req-star" style="color:var(--accent-gold);">*</span></span>
            <span style="font-size:0.75rem; color:var(--gray-muted); font-weight:500;">Select primary expertise</span>
          </label>
          <div class="input-wrap">
            <select id="specialty" name="specialty" class="input-stylish" style="cursor:pointer;">
              <option value="Certified Clinical Dietitian" {{ old('specialty') == 'Certified Clinical Dietitian' ? 'selected' : '' }}>Certified Clinical Dietitian (RD / CDN)</option>
              <option value="Sports & Fitness Nutritionist" {{ old('specialty') == 'Sports & Fitness Nutritionist' ? 'selected' : '' }}>Sports & Fitness Performance Nutritionist</option>
              <option value="Professional Executive Chef" {{ old('specialty') == 'Professional Executive Chef' ? 'selected' : '' }}>Professional Executive Chef</option>
              <option value="Passionate Home Cook & Recipe Developer" {{ old('specialty', 'Passionate Home Cook & Recipe Developer') == 'Passionate Home Cook & Recipe Developer' ? 'selected' : '' }}>Passionate Home Cook & Recipe Developer</option>
              <option value="Plant-Based / Vegan Specialist" {{ old('specialty') == 'Plant-Based / Vegan Specialist' ? 'selected' : '' }}>Plant-Based / Vegan Culinary Specialist</option>
              <option value="Other Culinary Expert" {{ old('specialty') == 'Other Culinary Expert' ? 'selected' : '' }}>Other Culinary Expert / Holistic Health</option>
            </select>
            <i class="fas fa-award input-icon-lead"></i>
          </div>
          @error('specialty')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label class="field-label" for="bio">
            <span>Application Notes / Background Experience</span>
            <span style="font-size:0.75rem; color:var(--gray-muted); font-weight:500;">Admin review</span>
          </label>
          <textarea 
            id="bio" 
            name="bio" 
            class="input-stylish"
            style="padding-left:16px; border-radius:16px; min-height:85px;"
            placeholder="Briefly describe your culinary background, certifications, diet specialties, or what recipes you plan to publish..."
          >{{ old('bio') }}</textarea>
          <div style="font-size: 0.78rem; color: var(--gray-muted); margin-top: 4px;">
            <i class="fas fa-info-circle"></i> This information is reviewed by the BiteWise clinical administration team during account vetting.
          </div>
          @error('bio')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

      </div>

      <!-- =========================================================
           SECURITY & PASSWORDS
      ========================================================== -->
      <div class="form-grid-2" style="margin-top: 4px;">
        <!-- Password -->
        <div class="form-group">
          <label class="field-label" for="password">
            <span>Password <span class="req-star">*</span></span>
          </label>
          <div class="input-wrap">
            <input 
              id="password" 
              class="input-stylish"
              type="password" 
              name="password" 
              required 
              autocomplete="new-password"
              placeholder="••••••••"
              style="padding-right: 44px;"
              oninput="checkPasswordStrength(this.value)"
            >
            <i class="fas fa-lock input-icon-lead"></i>
            <button 
              type="button" 
              id="togglePasswordBtn"
              style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 0.95rem; padding: 4px;"
              aria-label="Toggle password visibility"
            >
              <i class="fas fa-eye" id="togglePasswordIcon"></i>
            </button>
          </div>

          <!-- Password Strength Meter -->
          <div class="pwd-strength-container" id="pwdStrengthBox">
            <div class="pwd-strength-bars">
              <div class="pwd-bar-seg" id="seg1"></div>
              <div class="pwd-bar-seg" id="seg2"></div>
              <div class="pwd-bar-seg" id="seg3"></div>
              <div class="pwd-bar-seg" id="seg4"></div>
            </div>
            <div class="pwd-strength-label">
              <span id="pwdStrengthText">Must be 8+ characters</span>
              <span id="pwdReqCheck"><i class="fas fa-shield-alt"></i> Secure</span>
            </div>
          </div>

          @error('password')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="field-label" for="password_confirmation">
            <span>Confirm Password <span class="req-star">*</span></span>
            <span id="matchBadge" style="font-size:0.75rem; color:var(--primary-fresh); display:none; font-weight:700;">
              <i class="fas fa-check"></i> Matched
            </span>
          </label>
          <div class="input-wrap">
            <input 
              id="password_confirmation" 
              class="input-stylish"
              type="password" 
              name="password_confirmation" 
              required 
              autocomplete="new-password"
              placeholder="••••••••"
              style="padding-right: 44px;"
              oninput="checkPasswordMatch()"
            >
            <i class="fas fa-lock-open input-icon-lead"></i>
            <button 
              type="button" 
              id="toggleConfirmPasswordBtn"
              style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-muted); cursor: pointer; font-size: 0.95rem; padding: 4px;"
              aria-label="Toggle confirm password visibility"
            >
              <i class="fas fa-eye" id="toggleConfirmPasswordIcon"></i>
            </button>
          </div>
          @error('password_confirmation')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- Submit Button -->
      <div class="submit-wrap">
        <button type="submit" class="btn-submit-main" id="submitBtn">
          <i class="fas fa-user-plus"></i> 
          <span id="submitBtnText">{{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'Create Seeker Account' : 'Submit Contributor Access Request' }}</span>
        </button>
        <div class="trust-guarantee-note">
          <i class="fas fa-shield-halved" style="color:var(--primary-fresh);"></i>
          256-bit encrypted data protection. Your nutritional privacy is 100% safeguarded.
        </div>
      </div>
    </form>

    <!-- Switch to Login -->
    <div style="margin-top: 26px; text-align: center; font-size: 0.95rem; color: var(--charcoal-soft); border-top: 1px solid var(--gray-border); padding-top: 20px;">
      Already have an account? <a href="{{ route('login') }}" class="inline-link" style="color:var(--primary-deep); font-weight:700;">Log In to BiteWise &rarr;</a>
    </div>

  </div>

  <!-- Client-side Interactivity Script -->
  <script>
    (function() {
      const seekerTab = document.getElementById('seekerTabBtn');
      const contributorTab = document.getElementById('contributorTabBtn');
      const roleInput = document.getElementById('roleInput');
      const seekerNote = document.getElementById('seekerNote');
      const contributorNote = document.getElementById('contributorNote');
      const contributorFields = document.getElementById('contributorFields');
      const submitBtnText = document.getElementById('submitBtnText');
      const regSubtitle = document.getElementById('regSubtitle');

      function setRole(role) {
        roleInput.value = role;
        if (role === 'seeker') {
          seekerTab.classList.add('active');
          contributorTab.classList.remove('active');
          seekerNote.style.display = 'flex';
          contributorNote.style.display = 'none';
          contributorFields.style.display = 'none';
          submitBtnText.textContent = 'Create Seeker Account';
          if (regSubtitle) {
            regSubtitle.textContent = 'Join thousands of Health Seekers exploring science-backed recipes and goal-tailored diet plans.';
          }
        } else {
          contributorTab.classList.add('active');
          seekerTab.classList.remove('active');
          contributorNote.style.display = 'flex';
          seekerNote.style.display = 'none';
          contributorFields.style.display = 'block';
          submitBtnText.textContent = 'Submit Contributor Access Request';
          if (regSubtitle) {
            regSubtitle.textContent = 'Apply for Creator privileges to publish culinary recipes, author diet protocols, and reach our community.';
          }
        }
      }

      seekerTab.addEventListener('click', () => setRole('seeker'));
      contributorTab.addEventListener('click', () => setRole('contributor'));

      // Password visibility toggles
      function setupToggle(btnId, inputId, iconId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (btn && input && icon) {
          btn.addEventListener('click', () => {
            if (input.type === 'password') {
              input.type = 'text';
              icon.classList.remove('fa-eye');
              icon.classList.add('fa-eye-slash');
            } else {
              input.type = 'password';
              icon.classList.remove('fa-eye-slash');
              icon.classList.add('fa-eye');
            }
          });
        }
      }

      setupToggle('togglePasswordBtn', 'password', 'togglePasswordIcon');
      setupToggle('toggleConfirmPasswordBtn', 'password_confirmation', 'toggleConfirmPasswordIcon');
    })();

    /* ========== PROFILE IMAGE PREVIEW HANDLER ========== */
    function handleAvatarSelected(input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];

        // Client-side file size check (3MB)
        if (file.size > 3 * 1024 * 1024) {
          alert('Image file size must be less than 3MB.');
          input.value = '';
          return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
          const imgPreview = document.getElementById('avatarImagePreview');
          const defaultIcon = document.getElementById('avatarDefaultIcon');
          const removeBtn = document.getElementById('btnRemoveAvatar');

          imgPreview.src = e.target.result;
          imgPreview.style.display = 'block';
          defaultIcon.style.display = 'none';
          removeBtn.style.display = 'inline-flex';
        };
        reader.readAsDataURL(file);
      }
    }

    function clearAvatarPreview() {
      const input = document.getElementById('profile_image');
      const imgPreview = document.getElementById('avatarImagePreview');
      const defaultIcon = document.getElementById('avatarDefaultIcon');
      const removeBtn = document.getElementById('btnRemoveAvatar');

      if (input) input.value = '';
      if (imgPreview) {
        imgPreview.src = '';
        imgPreview.style.display = 'none';
      }
      if (defaultIcon) defaultIcon.style.display = 'block';
      if (removeBtn) removeBtn.style.display = 'none';
    }

    /* ========== PASSWORD STRENGTH & MATCH ========== */
    function checkPasswordStrength(val) {
      const seg1 = document.getElementById('seg1');
      const seg2 = document.getElementById('seg2');
      const seg3 = document.getElementById('seg3');
      const seg4 = document.getElementById('seg4');
      const text = document.getElementById('pwdStrengthText');

      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;

      [seg1, seg2, seg3, seg4].forEach(s => {
        s.style.background = '#e2ded5';
      });

      if (val.length === 0) {
        text.textContent = 'Must be 8+ characters';
        text.style.color = 'var(--gray-muted)';
        return;
      }

      if (score === 1) {
        seg1.style.background = '#dc2626';
        text.textContent = 'Weak password';
        text.style.color = '#dc2626';
      } else if (score === 2) {
        seg1.style.background = '#d97706';
        seg2.style.background = '#d97706';
        text.textContent = 'Moderate';
        text.style.color = '#d97706';
      } else if (score === 3) {
        seg1.style.background = 'var(--primary-fresh)';
        seg2.style.background = 'var(--primary-fresh)';
        seg3.style.background = 'var(--primary-fresh)';
        text.textContent = 'Good password';
        text.style.color = 'var(--primary-fresh)';
      } else if (score >= 4) {
        seg1.style.background = 'var(--primary-deep)';
        seg2.style.background = 'var(--primary-deep)';
        seg3.style.background = 'var(--primary-deep)';
        seg4.style.background = 'var(--primary-deep)';
        text.textContent = 'Strong & secure';
        text.style.color = 'var(--primary-deep)';
      }

      checkPasswordMatch();
    }

    function checkPasswordMatch() {
      const pwd = document.getElementById('password').value;
      const confirm = document.getElementById('password_confirmation').value;
      const badge = document.getElementById('matchBadge');

      if (confirm.length > 0 && pwd === confirm) {
        badge.style.display = 'inline';
      } else {
        badge.style.display = 'none';
      }
    }
  </script>
</x-guest-layout>