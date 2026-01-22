{{-- LOGIN MODAL (Tailwind + Framework Design) --}}
<div id="login-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm" tabindex="-1">
  <div class="relative w-full max-w-md mx-4">
    <div class="bg-white border-2 border-primary shadow-2xl">
      {{-- Header --}}
      <div class="border-b-2 border-primary p-8">
        <div class="flex items-center justify-between">
          <h2 class="text-4xl uppercase tracking-tighter font-impact text-primary">Hello!</h2>
          <button type="button" class="text-primary hover:text-secondary transition-colors" id="login-close">
            <i data-lucide="x" class="w-8 h-8"></i>
          </button>
        </div>
      </div>
      
      {{-- Body --}}
      <div class="p-8">
        <form id="login-form" class="space-y-6">
          <div>
            <label for="login-email" class="text-label block mb-3">EMAIL ADDRESS *</label>
            <input id="login-email" name="email" type="email" 
                   class="form-input text-base" 
                   required 
                   placeholder="your.email@example.com"
                   autocomplete="email">
            <div class="text-red-500 text-sm mt-2 hidden" id="login-email-error">
              Please enter a valid email address
            </div>
          </div>
          
          <div>
            <label for="login-password" class="text-label block mb-3">PASSWORD *</label>
            <div class="relative">
              <input id="login-password" name="password" type="password" 
                     class="form-input text-base pr-12" 
                     required 
                     placeholder="Enter your password">
              <button type="button" 
                      id="toggle-login-password"
                      class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-primary transition-colors">
                <i data-lucide="eye" class="w-5 h-5" id="login-eye-icon"></i>
              </button>
            </div>
            <div class="text-red-500 text-sm mt-2 hidden" id="login-password-error">
              Password is required
            </div>
          </div>
          
          <div class="flex items-center">
            <input type="checkbox" id="remember-me" class="w-4 h-4 border-2 border-border">
            <label for="remember-me" class="ml-3 text-sm text-secondary">Remember me for 30 days</label>
          </div>
          
          <button type="submit" class="btn-primary w-full text-lg">
            Sign In
          </button>
          
          <div id="login-feedback" class="hidden p-4 border-l-4" role="alert"></div>
        </form>
        
        <div class="mt-8 pt-8 border-t-2 border-border">
          <div class="text-center space-y-4">
            <a href="#" id="forgot-password-link" class="block text-primary hover:underline uppercase text-sm tracking-wider">
              Forgot your password?
            </a>
            <p class="text-secondary">
              Don't have an account? 
              <a href="#" id="show-signup-modal" class="text-primary hover:underline font-semibold uppercase text-sm tracking-wider">
                Sign up here
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- SIGNUP MODAL --}}
<div id="signup-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm" tabindex="-1">
  <div class="relative w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="bg-white border-2 border-primary shadow-2xl">
      {{-- Header --}}
      <div class="border-b-2 border-primary p-8">
        <div class="flex items-center justify-between">
          <h2 class="text-4xl uppercase tracking-tighter font-impact text-primary">Create Account</h2>
          <button type="button" class="text-primary hover:text-secondary transition-colors" id="signup-close">
            <i data-lucide="x" class="w-8 h-8"></i>
          </button>
        </div>
      </div>
      
      {{-- Body --}}
      <div class="p-8">
        <form id="signup-form" class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label for="signup-first-name" class="text-label block mb-3">FIRST NAME *</label>
              <input id="signup-first-name" name="firstName" type="text" 
                     class="form-input text-base" 
                     required 
                     placeholder="John"
                     autocomplete="given-name">
              <div class="text-red-500 text-sm mt-2 hidden" id="signup-firstname-error">Required (min 2 chars)</div>
            </div>
            
            <div>
              <label for="signup-last-name" class="text-label block mb-3">LAST NAME *</label>
              <input id="signup-last-name" name="lastName" type="text" 
                     class="form-input text-base" 
                     required 
                     placeholder="Doe"
                     autocomplete="family-name">
              <div class="text-red-500 text-sm mt-2 hidden" id="signup-lastname-error">Required (min 2 chars)</div>
            </div>
          </div>
          
          <div>
            <label for="signup-middle-name" class="text-label block mb-3">MIDDLE NAME (OPTIONAL)</label>
            <input id="signup-middle-name" name="middleName" type="text" 
                   class="form-input text-base" 
                   placeholder="Optional"
                   autocomplete="additional-name">
          </div>
          
          <div>
            <label for="signup-email" class="text-label block mb-3">EMAIL ADDRESS *</label>
            <input id="signup-email" name="email" type="email" 
                   class="form-input text-base" 
                   required 
                   placeholder="your.email@example.com"
                   autocomplete="email">
            <div class="text-red-500 text-sm mt-2 hidden" id="signup-email-error">Please enter a valid email</div>
          </div>
          
          <div>
            <label for="signup-address1" class="text-label block mb-3">ADDRESS LINE 1 <span class="text-red-500">*</span></label>
            <input id="signup-address1" name="address1" type="text" 
                   class="form-input text-base" 
                   required 
                   placeholder="123 Street Name"
                   autocomplete="address-line1">
            <div class="text-red-500 text-sm mt-2 hidden" id="signup-address-error">Address required</div>
          </div>
          
          <div>
            <label for="signup-address2" class="text-label block mb-3">ADDRESS LINE 2 (OPTIONAL)</label>
            <input id="signup-address2" name="address2" type="text" 
                   class="form-input text-base" 
                   placeholder="Apt, Suite, Unit, etc."
                   autocomplete="address-line2">
          </div>
          
          <div>
            <label for="signup-phone" class="text-label block mb-3">PHONE NUMBER (OPTIONAL)</label>
            <div class="flex gap-3">
              <select id="signup-country-code" name="countryCode" class="form-input text-base w-32">
                <option value="+64">+64 NZ</option>
                <option value="+61">+61 AU</option>
                <option value="+1">+1 US</option>
                <option value="+44">+44 UK</option>
              </select>
              <input id="signup-phone" name="phone" type="tel" 
                     class="form-input text-base flex-1" 
                     placeholder="123 456 7890"
                     autocomplete="tel">
            </div>
          </div>
          
          <div>
            <label for="signup-password" class="text-label block mb-3">PASSWORD *</label>
            <div class="relative">
              <input id="signup-password" name="password" type="password" 
                     class="form-input text-base pr-12" 
                     required 
                     placeholder="Min 6 characters">
              <button type="button" 
                      id="toggle-signup-password"
                      class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-primary transition-colors">
                <i data-lucide="eye" class="w-5 h-5" id="signup-eye-icon"></i>
              </button>
            </div>
            <div class="text-red-500 text-sm mt-2 hidden" id="signup-password-error">Min 6 characters required</div>
          </div>
          
          <div>
            <label for="signup-password-confirm" class="text-label block mb-3">CONFIRM PASSWORD *</label>
            <div class="relative">
              <input id="signup-password-confirm" name="password-confirm" type="password" 
                     class="form-input text-base pr-12" 
                     required 
                     placeholder="Re-enter password">
              <button type="button" 
                      id="toggle-signup-confirm"
                      class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-primary transition-colors">
                <i data-lucide="eye" class="w-5 h-5" id="signup-confirm-icon"></i>
              </button>
            </div>
            <div class="text-red-500 text-sm mt-2 hidden" id="signup-confirm-error">Passwords must match</div>
          </div>
          
          <div class="flex items-start gap-3">
            <input type="checkbox" id="agree-terms" required class="w-4 h-4 border-2 border-border mt-1">
            <label for="agree-terms" class="text-sm text-secondary">
              I agree to the <a href="#" class="text-primary hover:underline">Terms of Service</a> and 
              <a href="#" class="text-primary hover:underline">Privacy Policy</a>
            </label>
          </div>
          <div class="text-red-500 text-sm hidden" id="signup-terms-error">You must agree to continue</div>
          
          <button type="submit" class="btn-primary w-full text-lg">
            Create Account
          </button>
          
          <div id="signup-feedback" class="hidden p-4 border-l-4" role="alert"></div>
        </form>
        
        <div class="mt-8 pt-8 border-t-2 border-border text-center">
          <p class="text-secondary">
            Already have an account? 
            <a href="#" id="show-login-modal" class="text-primary hover:underline font-semibold uppercase text-sm tracking-wider">
              Sign in here
            </a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- FORGOT PASSWORD MODAL --}}
<div id="forgot-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm" tabindex="-1">
  <div class="relative w-full max-w-md mx-4">
    <div class="bg-white border-2 border-primary shadow-2xl">
      {{-- Header --}}
      <div class="border-b-2 border-primary p-8">
        <div class="flex items-center justify-between">
          <h2 class="text-4xl uppercase tracking-tighter font-impact text-primary">Reset Password</h2>
          <button type="button" class="text-primary hover:text-secondary transition-colors" id="forgot-close">
            <i data-lucide="x" class="w-8 h-8"></i>
          </button>
        </div>
      </div>
      
      {{-- Body --}}
      <div class="p-8">
        <p class="text-secondary mb-6">Enter your email and we'll send you a reset link.</p>
        
        <form id="forgot-form" class="space-y-6">
          <div>
            <label for="forgot-email" class="text-label block mb-3">EMAIL ADDRESS *</label>
            <input id="forgot-email" name="email" type="email" 
                   class="form-input text-base" 
                   required 
                   placeholder="your.email@example.com"
                   autocomplete="email">
            <div class="text-red-500 text-sm mt-2 hidden" id="forgot-email-error">Please enter a valid email</div>
          </div>
          
          <button type="submit" class="btn-primary w-full text-lg">
            Send Reset Link
          </button>
          
          <div id="forgot-feedback" class="hidden p-4 border-l-4" role="alert"></div>
        </form>
        
        <div class="mt-8 pt-8 border-t-2 border-border text-center">
          <p class="text-secondary">
            Remembered your password? 
            <a href="#" id="show-login-from-forgot" class="text-primary hover:underline font-semibold uppercase text-sm tracking-wider">
              Back to sign in
            </a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- SIGN OUT MODAL --}}
<div id="signout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm" tabindex="-1">
  <div class="relative w-full max-w-md mx-4">
    <div class="bg-white border-2 border-primary shadow-2xl">
      {{-- Header --}}
      <div class="border-b-2 border-primary p-8">
        <div class="flex items-center justify-between">
          <h2 class="text-4xl uppercase tracking-tighter font-impact text-primary">Sign Out</h2>
          <button type="button" class="text-primary hover:text-secondary transition-colors" id="signout-close">
            <i data-lucide="x" class="w-8 h-8"></i>
          </button>
        </div>
      </div>
      
      {{-- Body --}}
      <div class="p-8">
        <p class="text-secondary mb-2">You're currently signed in as <strong id="signout-identity" class="text-primary">user</strong>.</p>
        <p class="text-secondary mb-6">Are you sure you want to sign out?</p>
        
        <div class="flex gap-4">
          <button type="button" class="btn-secondary flex-1" id="signout-cancel">
            Cancel
          </button>
          <button type="button" class="btn-primary flex-1" id="signout-confirm">
            Sign Out
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Modal functionality adapter for login.js
document.addEventListener('DOMContentLoaded', function() {
  // Expose global EshopModals for backward compatibility (used by navbar)
  window.EshopModals = {
    show: function(modalId) {
      if (window.LoginHandler) {
        if (modalId === 'login-modal') window.LoginHandler.showLoginModal();
        else if (modalId === 'signup-modal') window.LoginHandler.showSignupModal();
        else {
           // Fallback for generic modals
           const el = document.getElementById(modalId);
           if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
        }
      } else {
        // Fallback checks
        const el = document.getElementById(modalId);
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
      }
    },
    hide: function(modalId) {
       if (window.LoginHandler && (modalId === 'login-modal' || modalId === 'signup-modal')) {
           if (modalId === 'login-modal') window.LoginHandler.hideLoginModal();
           else window.LoginHandler.hideSignupModal();
       } else {
           const el = document.getElementById(modalId);
           if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
       }
    },
    showSignout: function() {
      if (window.LoginHandler && window.LoginHandler.showSignoutModal) {
        window.LoginHandler.showSignoutModal();
      }
    }
  };
  
  // Initialize Lucide icons if not already handled
  if (window.lucide) window.lucide.createIcons();
});
</script>
