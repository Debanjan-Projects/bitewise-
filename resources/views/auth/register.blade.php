<x-guest-layout>
  <div class="auth-card">
    <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-leaf" style="color: var(--primary-deep);"></i> Join BiteWise
    </h2>
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 4px;">
      Choose how you want to join our recipe & wellness platform.
    </p>

    <!-- Role Tabs (Seeker vs Contributor) -->
    <div class="login-tabs" id="roleTabs">
      <button type="button" class="login-tab {{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'active' : '' }}" id="seekerTabBtn">
        <i class="fas fa-user"></i> Seeker (Instant Access)
      </button>
      <button type="button" class="login-tab {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'active' : '' }}" id="contributorTabBtn">
        <i class="fas fa-pen-fancy"></i> Contributor (Admin Review)
      </button>
    </div>

    <!-- Role Status / Info Note -->
    <div id="seekerNote" class="status-note" style="display: {{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'block' : 'none' }};">
      <i class="fas fa-check-circle" style="color: var(--primary-fresh);"></i> 
      <strong>Seeker Account:</strong> Instant access! Browse thousands of recipes & diet plans, and submit 1–5 star ratings.
    </div>

    <div id="contributorNote" class="status-note status-pending" style="display: {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'block' : 'none' }};">
      <i class="fas fa-clock" style="color: var(--accent-gold);"></i> 
      <strong>Contributor Application (SRS v2.0):</strong> Requires admin review & approval before publishing recipes and diet plans.
    </div>

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}" id="registerForm">
      @csrf
      <input type="hidden" name="role" id="roleInput" value="{{ old('role', $selectedRole ?? 'seeker') }}">

      <!-- Full Name -->
      <div class="form-group">
        <label for="name">Full Name <span style="color:#dc2626;">*</span></label>
        <input 
          id="name" 
          type="text" 
          name="name" 
          value="{{ old('name') }}" 
          required 
          autofocus 
          autocomplete="name"
          placeholder="e.g., Alex Morgan"
        >
        @error('name')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">Email Address <span style="color:#dc2626;">*</span></label>
        <input 
          id="email" 
          type="email" 
          name="email" 
          value="{{ old('email') }}" 
          required 
          autocomplete="username"
          placeholder="you@example.com"
        >
        @error('email')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Contributor-Specific Fields -->
      <div id="contributorFields" style="display: {{ old('role', $selectedRole ?? 'seeker') === 'contributor' ? 'block' : 'none' }};">
        <div class="form-group">
          <label for="specialty">Culinary / Nutrition Specialty <span style="color:#d9a84b;">*</span></label>
          <select id="specialty" name="specialty">
            <option value="Certified Clinical Dietitian" {{ old('specialty') == 'Certified Clinical Dietitian' ? 'selected' : '' }}>Certified Clinical Dietitian</option>
            <option value="Sports & Fitness Nutritionist" {{ old('specialty') == 'Sports & Fitness Nutritionist' ? 'selected' : '' }}>Sports & Fitness Nutritionist</option>
            <option value="Professional Executive Chef" {{ old('specialty') == 'Professional Executive Chef' ? 'selected' : '' }}>Professional Executive Chef</option>
            <option value="Passionate Home Cook & Recipe Developer" {{ old('specialty') == 'Passionate Home Cook & Recipe Developer' ? 'selected' : '' }}>Passionate Home Cook & Recipe Developer</option>
            <option value="Plant-Based / Vegan Specialist" {{ old('specialty') == 'Plant-Based / Vegan Specialist' ? 'selected' : '' }}>Plant-Based / Vegan Specialist</option>
            <option value="Other Culinary Expert" {{ old('specialty') == 'Other Culinary Expert' ? 'selected' : '' }}>Other Culinary Expert</option>
          </select>
          @error('specialty')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="bio">Application Notes / Bio (FR-ADM-3)</label>
          <textarea 
            id="bio" 
            name="bio" 
            placeholder="Briefly describe your culinary background, diet specialties, or what recipes/plans you plan to share..."
          >{{ old('bio') }}</textarea>
          <div style="font-size: 0.8rem; color: #6a7c82; margin-top: 4px;">
            This information will be reviewed by the BiteWise admin team during approval.
          </div>
          @error('bio')
            <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password <span style="color:#dc2626;">*</span></label>
        <div style="position: relative;">
          <input 
            id="password" 
            type="password" 
            name="password" 
            required 
            autocomplete="new-password"
            placeholder="••••••••"
            style="padding-right: 48px;"
          >
          <button 
            type="button" 
            id="togglePasswordBtn"
            style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #6a7c82; cursor: pointer; font-size: 1rem;"
          >
            <i class="fas fa-eye" id="togglePasswordIcon"></i>
          </button>
        </div>
        <div id="passwordHint" style="font-size: 0.8rem; color: #6a7c82; margin-top: 6px;">
          Must be at least 8 characters (FR-REG-2, FR-SEEK-3).
        </div>
        @error('password')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Confirm Password -->
      <div class="form-group">
        <label for="password_confirmation">Confirm Password <span style="color:#dc2626;">*</span></label>
        <input 
          id="password_confirmation" 
          type="password" 
          name="password_confirmation" 
          required 
          autocomplete="new-password"
          placeholder="••••••••"
        >
        @error('password_confirmation')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Submit Button -->
      <div style="margin-top: 24px;">
        <button type="submit" class="btn-primary" id="submitBtn">
          <i class="fas fa-user-plus"></i> <span id="submitBtnText">{{ old('role', $selectedRole ?? 'seeker') === 'seeker' ? 'Create Seeker Account' : 'Submit Contributor Access Request' }}</span>
        </button>
      </div>
    </form>

    <div style="margin-top: 24px; text-align: center; font-size: 0.95rem;">
      Already have an account? <a href="{{ route('login') }}" class="inline-link">Login here</a>
    </div>
  </div>

  <script>
    (function() {
      const seekerTab = document.getElementById('seekerTabBtn');
      const contributorTab = document.getElementById('contributorTabBtn');
      const roleInput = document.getElementById('roleInput');
      const seekerNote = document.getElementById('seekerNote');
      const contributorNote = document.getElementById('contributorNote');
      const contributorFields = document.getElementById('contributorFields');
      const submitBtnText = document.getElementById('submitBtnText');

      function setRole(role) {
        roleInput.value = role;
        if (role === 'seeker') {
          seekerTab.classList.add('active');
          contributorTab.classList.remove('active');
          seekerNote.style.display = 'block';
          contributorNote.style.display = 'none';
          contributorFields.style.display = 'none';
          submitBtnText.textContent = 'Create Seeker Account';
        } else {
          contributorTab.classList.add('active');
          seekerTab.classList.remove('active');
          contributorNote.style.display = 'block';
          seekerNote.style.display = 'none';
          contributorFields.style.display = 'block';
          submitBtnText.textContent = 'Submit Contributor Access Request';
        }
      }

      seekerTab.addEventListener('click', () => setRole('seeker'));
      contributorTab.addEventListener('click', () => setRole('contributor'));

      // Password toggle
      const pwdInput = document.getElementById('password');
      const toggleBtn = document.getElementById('togglePasswordBtn');
      const toggleIcon = document.getElementById('togglePasswordIcon');
      if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', function() {
          if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
          } else {
            pwdInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
          }
        });
      }
    })();
  </script>
</x-guest-layout>
