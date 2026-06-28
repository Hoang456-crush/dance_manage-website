<!-- ==================== AUTH SCREEN ==================== -->
<div class="min-h-screen flex items-center justify-center bg-slate-100 p-4 py-10">
  <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
    <div class="flex justify-center mb-6">
      <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
         <i class="fas fa-heartbeat fa-2x"></i>
      </div>
    </div>
    <h1 class="text-2xl font-bold text-center text-slate-800 mb-2">P&D Core Portal</h1>
    <p class="text-center text-slate-500 mb-6">Secure Performance Management</p>
    
    <?php
    $display_error = null;
    if (isset($error_message)) { // From reCAPTCHA failure in index.php
        $display_error = $error_message;
    } elseif (isset($_SESSION['error_message'])) { // From actions.php
        $display_error = $_SESSION['error_message'];
        unset($_SESSION['error_message']);
    }
    if ($display_error): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm text-center">
            <?= htmlspecialchars($display_error) ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm text-center">
            <?= htmlspecialchars($_SESSION['success_message']) ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <!-- Toggle Buttons -->
    <div class="flex p-1 bg-slate-100 rounded-lg mb-8">
      <button id="btn-show-login" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700" onclick="toggleAuth('login', this)">
        Sign In
      </button>
      <button id="btn-show-signup" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700" onclick="toggleAuth('signup', this)">
        Create Account
      </button>
    </div>

    <!-- LOGIN FORM -->
    <form id="form-login" method="POST" action="index.php" class="space-y-4">
        <input type="hidden" name="action" value="login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
          <input type="text" name="username" value="director_sarah" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
          <input type="password" name="password" value="password123" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required />
        </div>
        <div class="flex justify-center">
            <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"></div>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition-colors mt-2">
          Secure Login
        </button>
        <div class="mt-4 p-3 bg-slate-50 text-xs text-slate-500 rounded-lg border border-slate-100">
          <p class="font-semibold mb-1">Demo Accounts (PW: password123):</p>
          <ul class="list-disc pl-4 space-y-1">
            <li>director_sarah (Director)</li>
            <li>coach_mike (Coach)</li>
            <li>artist_tom (Artist)</li>
          </ul>
        </div>
        
        <!-- Google Login Divider -->
        <div class="relative mt-6">
          <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
          <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-slate-500">Or continue with</span></div>
        </div>
        <a href="google_auth.php" class="mt-4 w-full flex items-center justify-center gap-3 bg-white border border-slate-300 text-slate-700 font-semibold py-2.5 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
          <img src="https://www.google.com/favicon.ico" alt="Google" class="w-4 h-4">
          Sign in with Google
        </a>
    </form>

    <?php /*
    <!-- OTP REQUEST FORM (Currently not handled by config/actions.php) -->
    <form id="form-otp" method="POST" action="index.php" class="space-y-4 hidden">
        <input type="hidden" name="action" value="request_otp">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
          <input type="email" name="email" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="your.email@example.com" required />
        </div>
        <div class="flex justify-center">
            <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"></div>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition-colors mt-2">
          Send OTP
        </button>
        <p class="text-center text-xs text-slate-500">
          We'll send a one-time password to your email to log you in.
        </p>
    </form>
    */ ?>
    <!-- SIGN UP FORM -->
    <form id="form-signup" method="POST" action="index.php" class="space-y-4 hidden">
        <input type="hidden" name="action" value="signup">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
            <input type="text" name="name" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Jane Doe" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
            <input type="text" name="username" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="janedoe" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required />
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
            <input type="email" name="email" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="your.email@example.com" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
            <select name="role" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
              <option value="artist">Artist / Performer</option>
              <option value="coach">Coach</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Age</label>
            <input type="number" name="age" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="25" min="5" max="99" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Primary Style</label>
            <input type="text" name="style" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Ballet, Hip Hop" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Skill Level</label>
            <select name="level" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
              <option value="Beginner">Beginner</option>
              <option value="Intermediate">Intermediate</option>
              <option value="Advanced">Advanced</option>
              <option value="Expert">Expert</option>
              <option value="Master">Master</option>
            </select>
          </div>
        </div>
        <div class="flex justify-center">
            <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"></div>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition-colors mt-4">
          Create Account
        </button>
        
        <!-- Google Login Divider -->
        <div class="relative mt-6">
          <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
          <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-slate-500">Or continue with</span></div>
        </div>
        <a href="google_auth.php" class="mt-4 w-full flex items-center justify-center gap-3 bg-white border border-slate-300 text-slate-700 font-semibold py-2.5 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
          <img src="https://www.google.com/favicon.ico" alt="Google" class="w-4 h-4">
          Sign up with Google
        </a>
    </form>

    <div class="mt-6 text-center text-xs text-slate-400 flex items-center justify-center">
      <i class="fas fa-shield-alt mr-1"></i> End-to-End Encrypted Authentication
    </div>
  </div>
</div>