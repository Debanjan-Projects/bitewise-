<x-guest-layout>
  <div class="auth-card">
    <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-shield-alt" style="color: var(--primary-deep);"></i> Confirm Password
    </h2>
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 6px; line-height: 1.5;">
      {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" style="margin-top: 20px;">
      @csrf

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password <span style="color:#dc2626;">*</span></label>
        <input 
          id="password" 
          type="password" 
          name="password" 
          required 
          autocomplete="current-password"
          placeholder="••••••••"
        >
        @error('password')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn-primary">
          <i class="fas fa-check"></i> {{ __('Confirm') }}
        </button>
      </div>
    </form>
  </div>
</x-guest-layout>
