<!-- ROSTER VIEW -->
<div>
  <h2 class="text-2xl font-bold mb-6">Artist Roster</h2>
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
          <tr>
            <th class="p-4 font-medium">Name</th>
            <th class="p-4 font-medium">Age</th>
            <th class="p-4 font-medium">Style</th>
            <th class="p-4 font-medium">Level</th>
            <th class="p-4 font-medium">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($artists as $artist): 
            $has_active_injury = false;
            foreach($artist['injuries'] as $i) if (!$i['cleared']) $has_active_injury = true;
          ?>
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="p-4 font-medium text-slate-800"><?= htmlspecialchars($artist['name']) ?></td>
              <td class="p-4"><?= htmlspecialchars($artist['age']) ?></td>
              <td class="p-4"><?= htmlspecialchars($artist['style']) ?></td>
              <td class="p-4"><span class="px-2 py-1 bg-slate-100 rounded text-xs"><?= htmlspecialchars($artist['level']) ?></span></td>
              <td class="p-4">
                <?php if ($has_active_injury): ?>
                  <span class="inline-flex items-center text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full font-medium">
                    <i class="fas fa-exclamation-circle mr-1"></i> Injured
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full font-medium">
                    <i class="fas fa-check mr-1"></i> Active
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>