<!-- ARTIST TEAMS VIEW -->
<div class="max-w-4xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">My Teams</h2>
  </div>

  <?php
    $my_teams = array_filter($teams, function($t) use ($current_user) {
        foreach($t['members'] as $m) {
            if ((int)$m['artist_id'] === (int)$current_user['id']) return true;
        }
        return false;
    });
  ?>

  <div class="grid gap-6 md:grid-cols-2">
    <?php if (empty($my_teams)): ?>
      <div class="col-span-full p-8 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
        You have not been assigned to any teams yet.
      </div>
    <?php else: ?>
        <?php foreach ($my_teams as $team): ?>
          <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-4 border-b border-slate-100 pb-3">
              <div>
                <h4 class="font-bold text-slate-800 text-lg"><?= htmlspecialchars($team['name']) ?></h4>
                <p class="text-xs text-slate-500">Coach: <?= htmlspecialchars($team['coach_name']) ?></p>
              </div>
              <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-1 rounded-full font-medium"><?= count($team['members']) ?> members</span>
            </div>
            <ul class="space-y-2">
              <?php foreach ($team['members'] as $member): 
                $is_me = (int)$member['artist_id'] === (int)$current_user['id'];
              ?>
                <li class="flex items-center justify-between text-sm <?= $is_me ? 'bg-indigo-50 border border-indigo-100' : 'bg-slate-50' ?> p-2 rounded"><span class="font-medium <?= $is_me ? 'text-indigo-800' : 'text-slate-700' ?>"><?= htmlspecialchars($member['name']) ?> <?= $is_me ? '(You)' : '' ?></span><span class="text-xs <?= $is_me ? 'text-indigo-500' : 'text-slate-500' ?>"><?= htmlspecialchars($member['style']) ?> • <?= htmlspecialchars($member['level']) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>