<x-guest-layout>
  <div class="auth-card">
    <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-lock" style="color: var(--primary-deep);"></i> New Password
    </h2>
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 4px;">
      Choose a strong new password for your account.
    </p>

    <form method="POST" action="{{ route('password.store') }}" style="margin-top: 20px;">
      @csrf

      <!-- Password Reset Token -->
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">Email Address <span style="color:#dc2626;">*</span></label>
        <input 
          id="email" 
          type="email" 
          name="email" 
          value="{{ old('email', $request->email) }}" 
          required 
          autofocus 
          autocomplete="username"
          placeholder="you@example.com"
        >
        @error('email')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">New Password <span style="color:#dc2626;">*</span></label>
        <input 
          id="password" 
          type="password" 
          name="password" 
          required 
          autocomplete="new-password"
          placeholder="••••••••"
        >
        @error('password')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Confirm Password -->
      <div class="form-group">
        <label for="password_confirmation">Confirm New Password <span style="color:#dc2626;">*</span></label>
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

      <div style="margin-top: 24px;">
        <button type="submit" class="btn-primary">
          <i class="fas fa-check-circle"></i> {{ __('Reset Password') }}
        </button>
      </div>
    </form>
  </div>
</x-guest-layout>
