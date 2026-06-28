<?php
$stmt = $pdo->prepare("SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC");
$stmt->execute();
$pending_users = $stmt->fetchAll();
?>

<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-bold mb-6">Pending Account Approvals</h2>

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse min-w-full">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm uppercase tracking-wider">
          <th class="p-4 font-medium">Name</th>
          <th class="p-4 font-medium">Role</th>
          <th class="p-4 font-medium">Email</th>
          <th class="p-4 font-medium">Date Registered</th>
          <th class="p-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200 text-sm">
        <?php if (empty($pending_users)): ?>
          <tr>
            <td colspan="5" class="p-4 text-center text-slate-500">No pending accounts to review.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($pending_users as $user): ?>
            <tr>
              <td class="p-4 font-medium text-slate-800"><?= htmlspecialchars($user['name']) ?></td>
              <td class="p-4 text-slate-600 capitalize"><?= htmlspecialchars($user['role']) ?></td>
              <td class="p-4 text-slate-600"><?= htmlspecialchars($user['email']) ?></td>
              <td class="p-4 text-slate-600"><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
              <td class="p-4 text-right space-x-2">
                <form method="POST" action="index.php" class="inline">
                  <input type="hidden" name="action" value="approve_user">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                  <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                  <button type="submit" class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded hover:bg-emerald-200 transition">Approve</button>
                </form>
                <form method="POST" action="index.php" class="inline">
                  <input type="hidden" name="action" value="reject_user">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                  <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                  <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded hover:bg-red-200 transition">Reject</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>