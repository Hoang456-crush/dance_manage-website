// Authentication Toggle
function toggleAuth(type, clickedButton = null) { // Make clickedButton optional
  const loginForm = document.getElementById('form-login');
  const signupForm = document.getElementById('form-signup');
  const otpForm = document.getElementById('form-otp'); // This form is commented out in auth.php, so it might be null.
  const loginBtn = document.getElementById('btn-show-login');
  const signupBtn = document.getElementById('btn-show-signup');

  // Only return if the primary forms (login/signup) or their buttons are not found.
  // otpForm is optional, so it's not included in this critical check.
  if (!loginForm || !signupForm || !loginBtn || !signupBtn) {
    console.warn("toggleAuth: Missing one or more required elements (loginForm, signupForm, loginBtn, signupBtn).");
    return;
  }

  // Hide all relevant forms
  loginForm.classList.add('hidden');
  signupForm.classList.add('hidden');
  // If otpForm exists (i.e., uncommented in auth.php), hide it too.
  if (otpForm) otpForm.classList.add('hidden');

  // Show the selected form
  if (type === 'signup') {
    signupForm.classList.remove('hidden');
  } else if (type === 'login') {
    loginForm.classList.remove('hidden');
  } else if (type === 'otp' && otpForm) { // Only show otpForm if it actually exists and type is 'otp'
    otpForm.classList.remove('hidden');
  }

  // Update button styles
  // Reset both buttons to default style
  loginBtn.className = 'flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700';
  signupBtn.className = 'flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700';

  // Apply active style to the correct button
  if (clickedButton) { // If a button was clicked, use it directly
    clickedButton.className = 'flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700';
  } else { // Otherwise, find the button based on 'type' (for initial page load)
    if (type === 'signup') {
      signupBtn.className = 'flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700';
    } else if (type === 'login') {
      loginBtn.className = 'flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700';
    }
    // No button to style for 'otp' type, as it's not a toggle button.
  }
}

// Sidebar Toggle
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  if (!sidebar) return;
  if (sidebar.classList.contains('-translate-x-full')) {
      sidebar.classList.remove('-translate-x-full');
  } else {
      sidebar.classList.add('-translate-x-full');
  }
}


<!-- Thay thế cho <script src="js/main.js"></script> -->
<script>
function toggleAuth(type, element = null) {
    const loginForm = document.getElementById('form-login');
    const signupForm = document.getElementById('form-signup');
    const btnLogin = document.getElementById('btn-show-login');
    const btnSignup = document.getElementById('btn-show-signup');

    // Tự động bắt cặp nút nếu gọi từ DOMContentLoaded
    if (!element) {
        element = (type === 'login') ? btnLogin : btnSignup;
    }

    if (type === 'login') {
        if (loginForm) loginForm.classList.remove('hidden');
        if (signupForm) signupForm.classList.add('hidden');
        
        // Đổi trạng thái active cho nút bấm
        if (btnLogin) btnLogin.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700";
        if (btnSignup) btnSignup.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700";
    } else {
        if (loginForm) loginForm.classList.add('hidden');
        if (signupForm) signupForm.classList.remove('hidden');
        
        // Đổi trạng thái active cho nút bấm
        if (btnSignup) btnSignup.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700";
        if (btnLogin) btnLogin.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700";
    }
}

// Giữ nguyên đoạn code khởi tạo form ban đầu của bạn
document.addEventListener('DOMContentLoaded', () => {
    const initialAuthForm = '<?= $lastAuthForm ?>';
    toggleAuth(initialAuthForm);
});
</script>
// // Attendance Update Modal (Commented out as it was duplicated or not needed here)
// function openUpdateModal(id, currentProgress, currentStatus) {
//   document.getElementById('modal_schedule_id').value = id;
//   if (currentProgress !== undefined) {
//     document.getElementById('modal_schedule_progress').value = currentProgress;
//   }
//   if (currentStatus !== undefined) {
//     document.getElementById('modal_schedule_status').value = currentStatus;
//   }
//   document.getElementById('updateModal').classList.remove('hidden');
// }

// function closeUpdateModal() {
//   document.getElementById('updateModal').classList.add('hidden');
// }

// // Add Schedule Modal (Commented out as it was duplicated or not needed here)
// function openAddScheduleModal() {
//   document.getElementById('addScheduleModal').classList.remove('hidden');
// }

// function closeAddScheduleModal() {
//   document.getElementById('addScheduleModal').classList.add('hidden');
// }