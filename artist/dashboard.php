<!-- ARTIST DASHBOARD -->
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-bold mb-6">My Artist Dashboard</h2>
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <p class="text-slate-600 mb-4">Welcome back, <?= htmlspecialchars($current_user['name']) ?>!</p>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
      <!-- Placeholders for future widgets -->
      <div class="p-4 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100 font-medium text-center">My Practice Schedule (Coming Soon)</div>
    </div>

    <?php
      $my_teams = array_filter($teams, function($t) use ($current_user) {
          foreach($t['members'] as $m) {
              if ((int)$m['artist_id'] === (int)$current_user['id']) return true;
          }
          return false;
      });
    ?>
    <div class="mt-8">
      <h3 class="text-lg font-bold mb-4">My Teams</h3>
      <div class="grid gap-4 md:grid-cols-2">
        <?php if (empty($my_teams)): ?>
          <div class="col-span-full p-4 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
            You are not assigned to any teams yet.
          </div>
        <?php else: ?>
          <?php foreach ($my_teams as $team): ?>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
              <div class="flex justify-between items-center mb-2 border-b border-slate-100 pb-2">
                <h4 class="font-bold text-slate-800"><?= htmlspecialchars($team['name']) ?></h4>
                <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-1 rounded-full font-medium"><?= count($team['members']) ?> members</span>
              </div>
              <p class="text-sm text-slate-500">Coach: <?= htmlspecialchars($team['coach_name']) ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>