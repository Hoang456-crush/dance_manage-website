<!-- Sidebar Navigation -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white transform -translate-x-full md:relative md:translate-x-0 sidebar-transition">
  <div class="flex items-center justify-between p-4 border-b border-slate-800">
    <div class="flex items-center space-x-2">
      <i class="fas fa-heartbeat text-indigo-400 text-2xl"></i>
      <span class="text-xl font-bold tracking-wider">P&D CORE</span>
    </div>
    <button class="md:hidden text-gray-300" onclick="toggleSidebar()">
      <i class="fas fa-times text-xl"></i>
    </button>
  </div>
  
  <div class="p-4">
    <div class="mb-8 px-2">
      <p class="text-sm text-slate-400 uppercase tracking-wider">Logged in as</p>
      <p class="font-semibold text-lg"><?= htmlspecialchars($current_user['name']) ?></p>
      <span class="inline-block px-2 py-1 mt-1 text-xs rounded-full capitalize <?= $current_user['role'] === 'artist' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-indigo-500/20 text-indigo-300' ?>">
        <?= htmlspecialchars($current_user['role']) ?>
      </span>
    </div>

    <nav class="space-y-2">
      <a href="index.php?page=dashboard" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'dashboard' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
        <i class="fas fa-home w-6"></i> Dashboard
      </a>
      <a href="index.php?page=feed" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'feed' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
        <i class="fas fa-comment-alt w-6"></i> Club Feed
      </a>
      <a href="index.php?page=profile" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'profile' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
        <i class="fas fa-user w-6"></i> My Profile
      </a>
      
      <?php if ($current_user['role'] === 'artist'): ?>
          <div class="pt-4 pb-2">
            <p class="text-xs text-slate-500 uppercase font-semibold px-2">My Activities</p>
          </div>
          <a href="index.php?page=teams" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'teams' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-layer-group w-6"></i> My Teams
          </a>
          <a href="index.php?page=attendance" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'attendance' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-calendar-alt w-6"></i> Schedules
          </a>
      <?php endif; ?>
      
      <?php if ($current_user['role'] === 'director' || $current_user['role'] === 'coach'): ?>
          <div class="pt-4 pb-2">
            <p class="text-xs text-slate-500 uppercase font-semibold px-2">Management</p>
          </div>
          <?php if ($current_user['role'] === 'director'): ?>
          <a href="index.php?page=authorization" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'authorization' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-user-check w-6"></i> Approvals
          </a>
          <?php endif; ?>
          <a href="index.php?page=roster" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'roster' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-users w-6"></i> Artist Roster
          </a>
          <a href="index.php?page=attendance" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'attendance' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-calendar-alt w-6"></i> Attendance
          </a>
          <a href="index.php?page=injuries" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'injuries' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-exclamation-circle w-6"></i> Medical & Injuries
          </a>
          <a href="index.php?page=teams" class="w-full flex items-center px-4 py-3 rounded-lg transition-colors <?= $page == 'teams' ? 'bg-indigo-600 text-white font-medium shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <i class="fas fa-layer-group w-6"></i> Teams
          </a>
      <?php endif; ?>
    </nav>
  </div>

  <div class="absolute bottom-0 w-full p-4 border-t border-slate-800">
      <form method="POST" action="index.php">
          <input type="hidden" name="action" value="logout">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
          <button type="submit" class="flex items-center w-full px-4 py-2 text-slate-300 hover:text-white hover:bg-slate-800 rounded-lg transition-colors">
              <i class="fas fa-sign-out-alt w-6"></i> Sign Out
          </button>
      </form>
  </div>
</aside>