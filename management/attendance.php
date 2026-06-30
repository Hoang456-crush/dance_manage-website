<?php $isManagement = in_array($current_user['role'], ['director', 'coach']); ?>
<!-- ATTENDANCE VIEW -->
<div class="max-w-4xl mx-auto">
  <?php if ($isManagement): ?>
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Today's Attendance</h2>
    <span class="text-sm font-medium text-slate-500"><?= date('M j, Y') ?></span>
  </div>
  
  <div class="grid gap-4">
    <?php foreach ($artists as $artist): ?>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
          <p class="font-bold text-slate-800 text-lg"><?= htmlspecialchars($artist['name']) ?></p>
          <p class="text-sm text-slate-500">Current Rate: 
            <span class="<?= $artist['attendance'] < 80 ? 'text-red-500 font-bold' : 'text-green-500 font-bold' ?>">
                <?= $artist['attendance'] ?>%
            </span>
          </p>
        </div>
        <div class="flex space-x-2">
          <form method="POST" action="index.php" class="inline">
            <input type="hidden" name="action" value="mark_attendance">
            <input type="hidden" name="target_id" value="<?= $artist['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="present" value="1">
            <button type="submit" class="flex items-center px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition font-medium">
              <i class="fas fa-check mr-2"></i> Present
            </button>
          </form>
          <form method="POST" action="index.php" class="inline">
            <input type="hidden" name="action" value="mark_attendance">
            <input type="hidden" name="target_id" value="<?= $artist['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="present" value="0">
            <button type="submit" class="flex items-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition font-medium">
              <i class="fas fa-times mr-2"></i> Absent
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Training Schedule & Progress -->
  <div class="<?= $isManagement ? 'mt-12' : 'mt-4' ?>">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold">Training Schedule & Progress</h2>
      <?php if ($isManagement): ?>
      <button onclick="openAddScheduleModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-sm">
        <i class="fas fa-plus mr-1"></i> Add Session
      </button>
      <?php endif; ?>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-full">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm uppercase tracking-wider">
            <th class="p-4 font-medium whitespace-nowrap">Date</th>
            <th class="p-4 font-medium whitespace-nowrap">Activity / Session</th>
            <th class="p-4 font-medium whitespace-nowrap">Artist</th>
            <th class="p-4 font-medium whitespace-nowrap">Progress</th>
            <th class="p-4 font-medium whitespace-nowrap">Status</th>
            <th class="p-4 font-medium text-right whitespace-nowrap">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 text-sm">
          <?php if (!empty($schedules)): ?>
            <?php foreach ($schedules as $schedule): ?>
              <tr>
                <td class="p-4 text-slate-800 font-medium whitespace-nowrap"><?= htmlspecialchars(date('M j, Y', strtotime($schedule['date']))) ?></td>
                <td class="p-4 text-slate-600"><?= htmlspecialchars($schedule['activity']) ?></td>
                <td class="p-4 text-slate-600">
                  <?= !empty($schedule['artist_name']) ? htmlspecialchars($schedule['artist_name']) : '<span class="text-slate-400 italic">Entire Group</span>' ?>
                  <?php
                  $accepted = array_filter($schedule['applications'] ?? [], fn($a) => $a['status'] === 'accepted');
                  if (!empty($accepted)): ?>
                    <div class="text-xs text-indigo-600 mt-1 font-medium">+ Joined: <?= implode(', ', array_map(fn($a) => htmlspecialchars($a['artist_name']), $accepted)) ?></div>
                  <?php endif; ?>
                </td>
                <td class="p-4 min-w-[200px]">
                  <div class="w-full bg-slate-200 rounded-full h-2">
                    <div class="<?= $schedule['progress'] == 100 ? 'bg-indigo-500' : ($schedule['progress'] > 0 ? 'bg-emerald-500' : 'bg-slate-400') ?> h-2 rounded-full" style="width: <?= (int)$schedule['progress'] ?>%"></div>
                  </div>
                  <span class="text-xs text-slate-500 mt-1 inline-block"><?= (int)$schedule['progress'] ?>% Complete</span>
                </td>
                <td class="p-4 whitespace-nowrap">
                  <?php if ($schedule['status'] === 'Completed'): ?>
                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs font-medium">Completed</span>
                  <?php elseif ($schedule['status'] === 'In Progress'): ?>
                    <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs font-medium">In Progress</span>
                  <?php else: ?>
                    <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded-full text-xs font-medium">Scheduled</span>
                  <?php endif; ?>
                </td>
                <td class="p-4 text-right whitespace-nowrap">
                  <?php if ($isManagement): ?>
                    <button type="button" onclick="openUpdateModal(<?= $schedule['id'] ?>, <?= $schedule['progress'] ?>, '<?= htmlspecialchars($schedule['status']) ?>')" class="text-indigo-600 hover:text-indigo-900 font-medium transition-colors mb-2">Update</button>
                    <?php foreach($schedule['applications'] ?? [] as $app): ?>
                      <?php if ($app['status'] === 'pending'): ?>
                        <div class="text-xs mt-1 bg-yellow-50 p-2 border border-yellow-200 rounded text-left">
                          <span class="font-medium"><?= htmlspecialchars($app['artist_name']) ?></span> requested to join
                          <form method="POST" action="index.php" class="flex gap-2 mt-1">
                            <input type="hidden" name="action" value="handle_application">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                            <button type="submit" name="status" value="accepted" class="text-green-600 hover:underline font-bold">Accept</button>
                            <button type="submit" name="status" value="rejected" class="text-red-600 hover:underline">Reject</button>
                          </form>
                        </div>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <?php
                    $my_app = null;
                    foreach($schedule['applications'] ?? [] as $app) {
                      if ((int)$app['artist_id'] === $currentUserId) {
                        $my_app = $app;
                        break;
                      }
                    }
                    ?>
                    <?php if ($my_app): ?>
                      <div class="flex items-center justify-end space-x-2">
                        <span class="text-xs px-2 py-1 rounded-full <?= $my_app['status'] === 'accepted' ? 'bg-green-100 text-green-700' : ($my_app['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                          <?= ucfirst($my_app['status']) ?>
                        </span>
                        <?php if ($my_app['status'] === 'pending'): ?>
                          <form method="POST" action="index.php" class="inline">
                            <input type="hidden" name="action" value="withdraw_application">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="application_id" value="<?= $my_app['id'] ?>">
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:underline font-medium">Withdraw</button>
                          </form>
                        <?php endif; ?>
                      </div>
                    <?php else: ?>
                      <?php if ((int)$schedule['artist_id'] !== $currentUserId): ?>
                        <form method="POST" action="index.php">
                          <input type="hidden" name="action" value="apply_schedule">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                          <input type="hidden" name="schedule_id" value="<?= $schedule['id'] ?>">
                          <button type="submit" class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded hover:bg-indigo-200 transition shadow-sm">Join</button>
                        </form>
                      <?php endif; ?>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-4 text-center text-slate-500 font-medium">No training sessions scheduled.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($isManagement): ?>
  <!-- Update Schedule Modal -->
  <div id="updateModal" class="hidden fixed inset-0 bg-slate-900/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-slate-800">Update Training Progress</h3>
        <button type="button" onclick="closeUpdateModal()" class="text-slate-400 hover:text-slate-600">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <form method="POST" action="index.php">
        <input type="hidden" name="action" value="update_schedule">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="schedule_id" id="modal_schedule_id" value="">
        
        <div class="mb-4">
          <label class="block text-sm font-medium text-slate-700 mb-1">Progress (%)</label>
          <input type="number" id="modal_schedule_progress" name="progress" min="0" max="100" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g., 50" required>
        </div>
        
        <div class="mb-6">
          <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
          <select name="status" id="modal_schedule_status" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
            <option value="Scheduled">Scheduled</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
          </select>
        </div>
        
        <div class="flex justify-end space-x-2">
          <button type="button" onclick="closeUpdateModal()" class="px-4 py-2 text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition font-medium">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Add Schedule Modal -->
  <div id="addScheduleModal" class="hidden fixed inset-0 bg-slate-900/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-slate-800">Add Training Session</h3>
        <button type="button" onclick="closeAddScheduleModal()" class="text-slate-400 hover:text-slate-600">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <form method="POST" action="index.php">
        <input type="hidden" name="action" value="create_schedule">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        
        <div class="mb-4">
          <label class="block text-sm font-medium text-slate-700 mb-1">Date</label>
          <input type="date" name="date" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
        </div>

        <div class="mb-4">
          <label class="block text-sm font-medium text-slate-700 mb-1">Assign to Artist (Optional)</label>
          <select name="artist_id" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">-- Entire Group --</option>
            <?php foreach ($artists as $artist): ?>
              <option value="<?= $artist['id'] ?>"><?= htmlspecialchars($artist['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="mb-6">
          <label class="block text-sm font-medium text-slate-700 mb-1">Activity / Session Name</label>
          <input type="text" name="activity" class="w-full p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g., Dress Rehearsal" required>
        </div>
        
        <div class="flex justify-end space-x-2">
          <button type="button" onclick="closeAddScheduleModal()" class="px-4 py-2 text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition font-medium">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Create Session</button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>
</div>