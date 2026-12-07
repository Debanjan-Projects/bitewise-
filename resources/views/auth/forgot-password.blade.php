<x-guest-layout>
  <div class="auth-card">
    <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-key" style="color: var(--primary-deep);"></i> Reset Password
    </h2>
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 6px; line-height: 1.5;">
      {{ __('Forgot your password? No problem. Enter your email address and we will send you a password reset link.') }}
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="status-note" style="background: #e6f0ea; border-left-color: var(--primary-fresh); color: var(--primary-deep);" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" style="margin-top: 20px;">
      @csrf

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">Email Address <span style="color:#dc2626;">*</span></label>
        <input 
          id="email" 
          type="email" 
          name="email" 
          value="{{ old('email') }}" 
          required 
          autofocus 
          placeholder="you@example.com"
        >
        @error('email')
          <div class="input-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn-primary">
          <i class="fas fa-paper-plane"></i> {{ __('Email Password Reset Link') }}
        </button>
      </div>
    </form>

    <div style="margin-top: 24px; text-align: center; font-size: 0.95rem;">
      <a href="{{ route('login') }}" class="inline-link">&larr; Back to Login</a>
    </div>
  </div>
</x-guest-layout>
