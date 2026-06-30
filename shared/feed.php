<!-- FEED VIEW -->
<div class="max-w-3xl mx-auto">
  <h2 class="text-2xl font-bold mb-6">Club Activities & Announcements</h2>
  
  <?php if ($current_user['role'] === 'director' || $current_user['role'] === 'coach'): ?>
  <div class="bg-white p-4 rounded-xl shadow-sm mb-8 border border-slate-200">
    <form method="POST" action="index.php" enctype="multipart/form-data">
      <input type="hidden" name="action" value="post_activity">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <textarea name="content" class="w-full p-3 border border-slate-200 rounded-lg resize-none focus:ring-2 focus:ring-indigo-500 outline-none mb-3" rows="3" placeholder="Share an announcement or update with the club..." required></textarea>
      <div class="flex items-center justify-between">
        <input type="file" name="image" accept="image/*" class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">Post Update</button>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <div class="space-y-4">
    <?php foreach ($activities as $activity): ?>
      <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100">
        <div class="flex justify-between items-start mb-3">
          <div>
            <span class="font-semibold text-slate-800"><?= htmlspecialchars($activity['author']) ?></span>
            <span class="ml-2 text-xs px-2 py-0.5 rounded-full capitalize <?= $activity['role'] === 'director' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>">
              <?= htmlspecialchars($activity['role']) ?>
            </span>
          </div>
          <span class="text-xs text-slate-400"><?= date('M j, Y', strtotime($activity['created_at'])) ?></span>
        </div>
      
      <?php if (!empty($activity['image'])): ?>
        <img src="<?= htmlspecialchars($activity['image']) ?>" alt="Activity Image" class="w-full h-auto max-h-96 object-cover rounded-lg mb-4">
      <?php endif; ?>
        <p class="text-slate-600 mb-4"><?= nl2br(htmlspecialchars($activity['content'])) ?></p>

        <!-- Comments Section -->
        <div class="mt-4 pt-4 border-t border-slate-100">
          <h4 class="text-sm font-semibold text-slate-700 mb-3">Comments (<?= count($activity['comments']) ?>)</h4>
          
          <?php if (!empty($activity['comments'])): ?>
            <div class="space-y-3 mb-4">
              <?php foreach ($activity['comments'] as $comment): ?>
                <div class="bg-slate-50 p-3 rounded-lg text-sm">
                  <div class="flex justify-between items-center mb-1">
                    <div>
                      <span class="font-semibold text-slate-800"><?= htmlspecialchars($comment['author']) ?></span>
                      <span class="ml-2 text-xs px-2 py-0.5 rounded-full capitalize <?= $comment['role'] === 'artist' ? 'bg-emerald-100 text-emerald-700' : ($comment['role'] === 'director' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700') ?>">
                        <?= htmlspecialchars($comment['role']) ?>
                      </span>
                    </div>
                    <div class="flex items-center space-x-3">
                      <span class="text-xs text-slate-400"><?= date('M j, Y g:i A', strtotime($comment['created_at'])) ?></span>
                      <?php if ($currentUserId === (int)$comment['user_id']): ?>
                        <form method="POST" action="index.php" onsubmit="return confirm('Are you sure you want to delete this comment?');" class="inline-block leading-none">
                            <input type="hidden" name="action" value="delete_comment">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:underline" title="Delete comment"><i class="fas fa-trash"></i></button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </div>
                  <p class="text-slate-600"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                  <?php if (!empty($comment['image'])): ?>
                    <img src="<?= htmlspecialchars($comment['image']) ?>" alt="Comment Image" class="mt-2 max-w-xs rounded-lg shadow-sm border border-slate-200">
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          
          <!-- Add Comment Form -->
          <form method="POST" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="post_comment">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="activity_id" value="<?= $activity['id'] ?>">
            <div class="flex gap-2 mb-2">
              <input type="text" name="content" class="flex-1 p-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="Write a comment..." required>
              <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-900 transition">Post</button>
            </div>
            <input type="file" name="image" accept="image/*" class="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>