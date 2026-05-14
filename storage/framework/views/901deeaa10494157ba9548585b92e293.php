<?php $__env->startSection('title', $group->name); ?>

<?php $__env->startSection('styles'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');
    .pms-page { font-family: 'Sora', sans-serif; padding: 1.5rem; max-width: 1100px; margin: 0 auto; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; padding-bottom: 1.25rem; border-bottom: 1px solid #e5e7eb; }
    .page-title { font-size: 1.4rem; font-weight: 700; color: #111827; letter-spacing: -0.02em; }
    .page-subtitle { font-size: 0.85rem; color: #6b7280; margin-top: 2px; }
    .breadcrumb { font-size: 0.8rem; color: #9ca3af; margin-bottom: 0.5rem; }
    .breadcrumb a { color: #4f46e5; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }

    .btn-primary { padding: 0.625rem 1.25rem; background: #4f46e5; color: white; border: none; border-radius: 10px; font-family: 'Sora', sans-serif; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: opacity 0.2s; }
    .btn-primary:hover { opacity: 0.88; color: white; }
    .btn-outline { padding: 0.5rem 1rem; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.8rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: background 0.2s; }
    .btn-outline:hover { background: #f9fafb; color: #111827; }
    .btn-danger { padding: 0.5rem 1rem; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.8rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
    .btn-danger:hover { background: #fee2e2; }

    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.25rem; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.25rem; }

    .info-card { background: white; border: 1px solid #e5e7eb; border-radius: 14px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .info-card h3 { font-size: 0.95rem; font-weight: 700; color: #111827; margin-bottom: 1rem; }

    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
    .stat-card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.25rem; text-align: center; }
    .stat-card .value { font-size: 1.8rem; font-weight: 700; color: #4f46e5; }
    .stat-card .label { font-size: 0.78rem; color: #9ca3af; margin-top: 4px; }

    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    @media (max-width: 700px) { .two-col { grid-template-columns: 1fr; } .stats-row { grid-template-columns: repeat(2,1fr); } }

    .student-list { }
    .student-row { display: flex; align-items: center; justify-content: space-between; padding: 0.875rem 0; border-bottom: 1px solid #f3f4f6; }
    .student-row:last-child { border-bottom: none; }
    .student-avatar { width: 36px; height: 36px; background: #eef2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; color: #4f46e5; flex-shrink: 0; }
    .student-info { flex: 1; margin-left: 0.75rem; }
    .student-name { font-size: 0.9rem; font-weight: 600; color: #111827; }
    .student-meta { font-size: 0.75rem; color: #9ca3af; margin-top: 2px; }

    .add-student-form { display: flex; gap: 0.75rem; margin-top: 1rem; align-items: flex-end; }
    .add-student-form select { flex: 1; padding: 0.625rem 0.875rem; border: 1px solid #d1d5db; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.875rem; }
    .add-student-form select:focus { outline: none; border-color: #4f46e5; }

    .badge { font-size: 0.7rem; font-weight: 600; padding: 3px 10px; border-radius: 100px; }
    .badge-active { background: #dcfce7; color: #166534; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }

    .empty-note { color: #9ca3af; font-size: 0.85rem; text-align: center; padding: 2rem 0; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="pms-page">
    <div class="breadcrumb">
        <a href="<?php echo e(route('teacher.dashboard')); ?>">Dashboard</a> ›
        <a href="<?php echo e(route('teacher.groups.index')); ?>">Groups</a> ›
        <?php echo e($group->name); ?>

    </div>

    <div class="page-header">
        <div>
            <div class="page-title"><?php echo e($group->name); ?></div>
            <div class="page-subtitle">
                <?php echo e($group->description ?? 'No description'); ?> &nbsp;·&nbsp;
                <span class="badge <?php echo e($group->status === 'active' ? 'badge-active' : 'badge-inactive'); ?>"><?php echo e(ucfirst($group->status)); ?></span>
            </div>
        </div>
        <div style="display:flex;gap:0.75rem;">
            <a href="<?php echo e(route('teacher.groups.edit', $group->id)); ?>" class="btn-outline">✏️ Edit Group</a>
            <a href="<?php echo e(route('teacher.groups.index')); ?>" class="btn-outline">← Back</a>
        </div>
    </div>

    <?php if(session('success')): ?>
    <div class="alert-success">✅ <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="alert-error">⚠️ <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="stats-row">
        <div class="stat-card">
            <div class="value"><?php echo e($students->total()); ?></div>
            <div class="label">Students</div>
        </div>
        <div class="stat-card">
            <div class="value"><?php echo e($group->projects()->count()); ?></div>
            <div class="label">Projects</div>
        </div>
        <div class="stat-card">
            <div class="value"><?php echo e($group->created_at->format('M d')); ?></div>
            <div class="label">Created</div>
        </div>
    </div>

    
    <div class="info-card" style="margin-bottom:1.5rem;background:linear-gradient(135deg,#eef2ff,#f5f3ff);border-color:#c7d2fe;">

        <h3 style="color:#4338ca;margin-bottom:1rem;">🔑 Group Join Code</h3>

        <p style="font-size:.85rem;color:#6b7280;margin-bottom:1.25rem;">
            Share this code with your students. They enter it on their dashboard to join this group
            and get access to all assigned projects.
        </p>

        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">

            
            <div id="joinCodeDisplay"
                 style="font-size:2.2rem;font-weight:800;letter-spacing:.3em;color:#4f46e5;
                        background:white;border:2px solid #c7d2fe;border-radius:14px;
                        padding:.75rem 1.75rem;font-family:monospace;cursor:pointer;
                        user-select:all;"
                 onclick="copyCode()"
                 title="Click to copy">
                <?php echo e($group->join_code ?? '------'); ?>

            </div>

            
            <button onclick="copyCode()"
                    id="copyBtn"
                    type="button"
                    style="padding:.7rem 1.2rem;background:#4f46e5;color:white;border:none;
                           border-radius:10px;font-weight:600;font-size:.85rem;cursor:pointer;">
                📋 Copy Code
            </button>

            
            <form method="POST"
                  action="<?php echo e(route('teacher.groups.regenerateCode', $group->id)); ?>"
                  onsubmit="return confirm('Generate a new join code? The old code will stop working immediately.')">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        style="padding:.7rem 1.2rem;background:white;color:#6b7280;
                               border:1px solid #d1d5db;border-radius:10px;
                               font-weight:600;font-size:.85rem;cursor:pointer;">
                    🔄 New Code
                </button>
            </form>

        </div>

        <div id="copyConfirm"
             style="display:none;margin-top:.75rem;font-size:.82rem;color:#166534;font-weight:600;">
            ✅ Code copied to clipboard!
        </div>

    </div>

    <div class="two-col">
        <!-- Students Panel -->
        <div class="info-card">
            <h3>👤 Students in this Group</h3>
            <div class="student-list">
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="student-row">
                    <div class="student-avatar"><?php echo e(strtoupper(substr($student->name, 0, 1))); ?></div>
                    <div class="student-info">
                        <div class="student-name"><?php echo e($student->name); ?></div>
                        <div class="student-meta"><?php echo e($student->student_id ?? 'No ID'); ?> · <?php echo e($student->department ?? 'No course'); ?></div>
                    </div>
                    <form method="POST" action="<?php echo e(route('teacher.groups.removeStudent', [$group->id, $student->id])); ?>"
                          onsubmit="return confirm('Remove <?php echo e($student->name); ?> from this group?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-danger" style="padding:4px 10px;font-size:0.75rem;">Remove</button>
                    </form>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-note">No students in this group yet.</div>
                <?php endif; ?>
            </div>

            <?php if($students->hasPages()): ?>
            <div style="margin-top:1rem;"><?php echo e($students->links()); ?></div>
            <?php endif; ?>

            <!-- Add Student -->
            <?php if($availableStudents->count() > 0): ?>
            <form method="POST" action="<?php echo e(route('teacher.groups.addStudent', $group->id)); ?>" class="add-student-form">
                <?php echo csrf_field(); ?>
                <select name="student_id" required>
                    <option value="">— Select student to add —</option>
                    <?php $__currentLoopData = $availableStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?> (<?php echo e($s->student_id ?? 'No ID'); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn-primary" style="white-space:nowrap;">+ Add</button>
            </form>
            <?php else: ?>
            <p style="font-size:0.8rem;color:#9ca3af;margin-top:1rem;">All registered students are already in this group.</p>
            <?php endif; ?>
        </div>

        <!-- Projects Panel -->
        <div class="info-card">
            <h3>📁 Projects Assigned to Group</h3>
            <?php $__empty_1 = true; $__currentLoopData = $group->projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="student-row">
                <div class="student-avatar" style="background:#fef3c7;color:#d97706;">📁</div>
                <div class="student-info">
                    <div class="student-name"><?php echo e($project->title); ?></div>
                    <div class="student-meta">Due <?php echo e($project->due_date ? $project->due_date->format('M d, Y') : '—'); ?> · <?php echo e(ucfirst($project->status)); ?></div>
                </div>
                <a href="<?php echo e(route('teacher.projects.show', $project->id)); ?>" class="btn-outline" style="padding:4px 10px;font-size:0.75rem;">View</a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-note">No projects assigned to this group yet.</div>
            <?php endif; ?>

            <div style="margin-top:1.25rem;">
                <a href="<?php echo e(route('teacher.projects.create')); ?>" class="btn-primary" style="width:100%;justify-content:center;">+ Create Project for Group</a>
            </div>
        </div>
    </div>
</div>

<script>
function copyCode() {
    const code = '<?php echo e($group->join_code ?? ""); ?>';
    navigator.clipboard.writeText(code).then(() => {
        const confirm = document.getElementById('copyConfirm');
        const btn = document.getElementById('copyBtn');
        confirm.style.display = 'block';
        btn.textContent = '✅ Copied!';
        setTimeout(() => {
            confirm.style.display = 'none';
            btn.textContent = '📋 Copy Code';
        }, 2500);
    });
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/group/show.blade.php ENDPATH**/ ?>