<!-- PROFILE VIEW -->
<div class="max-w-4xl mx-auto space-y-6">
  <h2 class="text-2xl font-bold mb-6">Personal Profile</h2>
  
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col md:flex-row gap-8">
    <div class="flex flex-col items-center justify-center md:w-1/3 border-b md:border-b-0 md:border-r border-slate-100 pb-6 md:pb-0 md:pr-6">
      <?php if (!empty($current_user['avatar'])): ?>
        <img src="<?= htmlspecialchars($current_user['avatar']) ?>" alt="Avatar" class="w-24 h-24 rounded-full object-cover mb-4 border-4 border-indigo-50">
      <?php else: ?>
        <div class="w-24 h-24 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 mb-4 border-4 border-indigo-50">
          <i class="fas fa-user fa-3x"></i>
        </div>
      <?php endif; ?>
      <h3 class="text-xl font-bold"><?= htmlspecialchars($current_user['name']) ?></h3>
      <p class="text-slate-500 capitalize"><?= htmlspecialchars($current_user['role']) ?></p>
      
      <form method="POST" action="index.php" enctype="multipart/form-data" class="mt-4 w-full max-w-[200px] flex flex-col items-center">
        <input type="hidden" name="action" value="upload_avatar">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 mb-2 cursor-pointer" required>
        <button type="submit" class="w-full bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg font-medium hover:bg-slate-900 transition">Update Avatar</button>
      </form>
    </div>
    
    <div class="md:w-2/3 grid grid-cols-2 gap-4">
      <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Age</p>
        <p class="font-bold text-slate-800"><?= htmlspecialchars($current_user['age']) ?></p>
      </div>
      <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Primary Style</p>
        <p class="font-bold text-slate-800"><?= htmlspecialchars($current_user['style']) ?></p>
      </div>
      <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Skill Level</p>
        <p class="font-bold text-slate-800"><?= htmlspecialchars($current_user['level']) ?></p>
      </div>
      <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Attendance Rate</p>
        <p class="font-bold text-slate-800"><?= htmlspecialchars($current_user['attendance']) ?>%</p>
      </div>
    </div>
  </div>

  <!-- Edit Profile Form -->
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h3 class="text-lg font-bold mb-4">Edit Profile Information</h3>
    <form method="POST" action="index.php">
      <input type="hidden" name="action" value="update_profile">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($current_user['name']) ?>" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
        </div>
        <div>
          <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($current_user['email'] ?? '') ?>" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
        </div>
        <div>
          <label for="age" class="block text-sm font-medium text-slate-700 mb-1">Age</label>
          <input type="number" id="age" name="age" value="<?= htmlspecialchars($current_user['age']) ?>" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" min="7" max="70" required>
        </div>
        <div>
          <label for="style" class="block text-sm font-medium text-slate-700 mb-1">Primary Style</label>
          <input type="text" id="style" name="style" value="<?= htmlspecialchars($current_user['style']) ?>" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Ballet, Hip Hop" required>
        </div>
        <div class="md:col-span-2">
          <label for="level" class="block text-sm font-medium text-slate-700 mb-1">Skill Level</label>
          <select id="level" name="level" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
            <?php 
            $levels = ['Beginner', 'Intermediate', 'Advanced', 'Expert', 'Master'];
            foreach ($levels as $level): ?>
              <option value="<?= $level ?>" <?= ($current_user['level'] ?? '') == $level ? 'selected' : '' ?>><?= $level ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      
      <div class="mt-6">
        <button type="submit" class="bg-indigo-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-indigo-700 transition-colors">
          Save Changes
        </button>
      </div>
    </form>
  </div>

  <!-- Change Password Form -->
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h3 class="text-lg font-bold mb-4">Change Password</h3>
    <form method="POST" action="index.php">
      <input type="hidden" name="action" value="change_password">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <div class="space-y-4 max-w-sm">
        <div>
          <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Current Password</label>
          <input type="password" id="current_password" name="current_password" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
          <p class="text-xs text-slate-500 mt-1">Leave blank if setting a password for the first time (e.g., after signing up with Google).</p>
        </div>
        <div>
          <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1">New Password</label>
          <input type="password" id="new_password" name="new_password" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
          <p class="text-xs text-slate-500 mt-1">Must be at least 8 characters and contain a special character.</p>
        </div>
        <div>
          <label for="confirm_password" class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
          <input type="password" id="confirm_password" name="confirm_password" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
        </div>
      </div>
      <div class="mt-6">
        <button type="submit" class="bg-slate-800 text-white font-semibold py-2 px-6 rounded-lg hover:bg-slate-900 transition-colors">Update Password</button>
      </div>
    </form>
  </div>

  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h3 class="text-lg font-bold mb-4 flex items-center text-red-600">
      <i class="fas fa-exclamation-circle mr-2"></i> Medical & Injury History
    </h3>
    <?php if (empty($current_user['injuries'])): ?>
      <p class="text-slate-500 italic">No recorded injuries. Great job staying safe!</p>
    <?php else: ?>
      <ul class="space-y-3">
        <?php foreach ($current_user['injuries'] as $inj): ?>
          <li class="flex items-start p-3 bg-red-50 rounded-lg border border-red-100">
            <div class="mr-4 mt-1">
              <?= $inj['cleared'] ? '<i class="fas fa-check text-green-500"></i>' : '<i class="fas fa-exclamation-circle text-red-500"></i>' ?>
            </div>
            <div>
              <p class="font-medium text-slate-800"><?= htmlspecialchars($inj['description']) ?></p>
              <p class="text-xs text-slate-500">Date logged: <?= $inj['date'] ?> • Status: <?= $inj['cleared'] ? 'Cleared' : 'Active/Recovering' ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>