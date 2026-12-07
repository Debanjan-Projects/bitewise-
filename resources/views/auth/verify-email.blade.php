<x-guest-layout>
  <div class="auth-card">
    <h2 style="font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-envelope" style="color: var(--primary-deep);"></i> Verify Email
    </h2>
    <p style="color: #4f5f65; font-size: 0.95rem; margin-top: 6px; line-height: 1.5;">
      {{ __('Thanks for signing up for BiteWise! Please check your inbox and click the verification link to activate your account.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
      <div class="status-note" style="background: #e6f0ea; border-left-color: var(--primary-fresh); color: var(--primary-deep); margin-top: 16px;">
        <i class="fas fa-check-circle"></i> {{ __('A new verification link has been sent to the email address you provided during registration.') }}
      </div>
    @endif

    <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 12px;">
      <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-primary">
          <i class="fas fa-redo"></i> {{ __('Resend Verification Email') }}
        </button>
      </form>

      <form method="POST" action="{{ route('logout') }}" style="text-align: center;">
        @csrf
        <button type="submit" style="background: none; border: none; color: #4f5f65; cursor: pointer; text-decoration: underline; font-size: 0.9rem;">
          {{ __('Log Out') }}
        </button>
      </form>
    </div>
  </div>
</x-guest-layout>
