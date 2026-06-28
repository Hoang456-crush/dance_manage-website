<!-- MANAGEMENT DASHBOARD -->
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-bold mb-6">Management Dashboard</h2>
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <p class="text-slate-600 mb-4">Welcome back, <?= htmlspecialchars($current_user['name']) ?>!</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
      <!-- Placeholders for future widgets -->
      <div class="p-4 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-100 font-medium text-center">Roster Overview (Coming Soon)</div>
    </div>

    <div class="mt-8">
      <h3 class="text-lg font-bold mb-4">Teams Overview</h3>
      <div class="grid gap-4 md:grid-cols-2">
        <?php if (empty($teams)): ?>
          <div class="col-span-full p-4 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
            No teams created yet.
          </div>
        <?php else: ?>
          <?php foreach ($teams as $team): ?>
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