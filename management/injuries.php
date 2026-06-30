<!-- INJURIES VIEW -->
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-bold mb-6 text-red-600">Medical & Injury Management</h2>
  
  <div class="bg-white p-6 rounded-xl shadow-sm border border-red-200 mb-8">
    <h3 class="font-bold text-lg mb-4">Log New Injury</h3>
    <form method="POST" action="index.php" class="space-y-4">
      <input type="hidden" name="action" value="add_injury">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Select Artist</label>
          <select name="target_id" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none" required>
            <option value="">-- Select an artist --</option>
            <?php foreach ($artists as $a): ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?> (Age <?= $a['age'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Injury Description</label>
          <input type="text" name="description" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none" placeholder="e.g., Sprained right ankle" required />
        </div>
      </div>
      <button type="submit" class="w-full md:w-auto px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition">
        Log Medical Event
      </button>
    </form>
  </div>

  <h3 class="font-bold text-lg mb-4">Active Artist Injuries</h3>
  <div class="grid gap-4 md:grid-cols-2">
    <?php 
    $any_active = false;
    foreach ($artists as $artist): 
      $active_injuries = array_filter($artist['injuries'], function($i) { return !$i['cleared']; });
      if (count($active_injuries) > 0): $any_active = true;
    ?>
        <div class="bg-red-50 p-4 rounded-xl border border-red-100 flex items-start">
          <i class="fas fa-exclamation-circle text-red-500 text-2xl mr-3 mt-1"></i>
          <div>
            <p class="font-bold text-slate-800"><?= htmlspecialchars($artist['name']) ?></p>
            <ul class="mt-2 space-y-1">
              <?php foreach ($active_injuries as $inj): ?>
                <li class="text-sm text-red-800 bg-red-100/50 px-2 py-1 rounded">
                  <?= htmlspecialchars($inj['description']) ?> <span class="text-xs opacity-70 ml-2">(<?= $inj['date'] ?>)</span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
    <?php 
      endif;
    endforeach; 
    if (!$any_active): 
    ?>
      <div class="col-span-full p-8 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
        No active injuries reported.
      </div>
    <?php endif; ?>
  </div>
</div>