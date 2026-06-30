<!-- MANAGEMENT TEAMS VIEW -->
<div class="max-w-4xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Team Management</h2>
  </div>

  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8">
    <h3 class="font-bold text-lg mb-4">Create New Team</h3>
    <form method="POST" action="index.php" class="space-y-4">
      <input type="hidden" name="action" value="create_team">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Team Name</label>
        <input type="text" name="name" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g., Varsity Hip Hop" required />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Select Artists</label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 border border-slate-200 p-3 rounded-lg max-h-48 overflow-y-auto">
          <?php foreach ($artists as $artist): ?>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input type="checkbox" name="artist_ids[]" value="<?= $artist['id'] ?>" class="rounded text-indigo-600 focus:ring-indigo-500">
              <span class="text-sm text-slate-700"><?= htmlspecialchars($artist['name']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
      
      <button type="submit" class="w-full md:w-auto px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium transition">
        Create Team
      </button>
    </form>
  </div>

  <h3 class="font-bold text-lg mb-4">Existing Teams</h3>
  <div class="grid gap-6 md:grid-cols-2">
    <?php if (empty($teams)): ?>
      <div class="col-span-full p-8 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
        No teams have been created yet.
      </div>
    <?php else: ?>
        <?php foreach ($teams as $team): ?>
          <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-4 border-b border-slate-100 pb-3">
              <div>
                <h4 class="font-bold text-slate-800 text-lg"><?= htmlspecialchars($team['name']) ?></h4>
                <p class="text-xs text-slate-500">Coach: <?= htmlspecialchars($team['coach_name']) ?></p>
              </div>
              <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-1 rounded-full font-medium"><?= count($team['members']) ?> members</span>
            </div>
            <ul class="space-y-2">
              <?php foreach ($team['members'] as $member): ?>
                <li class="flex items-center justify-between text-sm bg-slate-50 p-2 rounded"><span class="font-medium text-slate-700"><?= htmlspecialchars($member['name']) ?></span><span class="text-xs text-slate-500"><?= htmlspecialchars($member['style']) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>