<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.pms-dash{
    font-family:'Sora',sans-serif;
    padding:1.5rem;
    max-width:1400px;
    margin:auto;
}
.dash-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:2rem;
    padding-bottom:1rem;
    border-bottom:1px solid #e5e7eb;
}
.dash-greeting h2{ font-size:1.5rem; font-weight:700; }
.dash-greeting p{ color:#6b7280; font-size:.9rem; }
.role-pill{
    background:#eef2ff;
    color:#4f46e5;
    padding:.4rem 1rem;
    border-radius:999px;
    font-size:.75rem;
    font-weight:600;
}
.header-actions{ display:flex; gap:.75rem; }
.btn-primary,.btn-outline{
    padding:.65rem 1.2rem;
    border-radius:10px;
    text-decoration:none;
    font-size:.85rem;
    font-weight:600;
}
.btn-primary{ background:#4f46e5; color:white; }
.btn-outline{ border:1px solid #d1d5db; color:#374151; }
.stats-row{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:1rem;
    margin-bottom:2rem;
}
.stat-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:1.25rem;
}
.panel{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    margin-bottom:1.5rem;
}
.panel-header{
    padding:1rem 1.5rem;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.panel-title{ font-weight:700; }
.panel-action{ color:#4f46e5; font-size:.85rem; text-decoration:none; }
table{ width:100%; border-collapse:collapse; }
th,td{ padding:1rem; border-top:1px solid #f3f4f6; font-size:.85rem; }
th{
    text-align:left;
    background:#f9fafb;
    color:#9ca3af;
    font-size:.75rem;
    text-transform:uppercase;
}
.action-btn{
    padding:.35rem .75rem;
    border:1px solid #e5e7eb;
    border-radius:8px;
    text-decoration:none;
    color:#374151;
    font-size:.75rem;
}
.action-btn:hover{ background:#f3f4f6; }
.badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}
.badge-success{ background:#dcfce7; color:#166534; }
.badge-warning{ background:#fef3c7; color:#92400e; }
</style>

<div class="pms-dash">

    
    <div class="dash-header">
        <div class="dash-greeting">
            <h2>Good day, <?php echo e(Auth::user()->name); ?> 👋</h2>
            <p>Here's what's happening in your classroom</p>
        </div>
        <div class="header-actions">
            <span class="role-pill">🎓 Teacher</span>
            <span style="background:#eef2ff;border:1px solid #c7d2fe;padding:.4rem .9rem;
                         border-radius:999px;font-size:.75rem;font-weight:700;
                         letter-spacing:.15em;color:#4f46e5;font-family:monospace;
                         cursor:pointer;" onclick="copyTeacherCode()" title="Click to copy">
                🔑 <?php echo e(Auth::user()->teacher_code ?? 'N/A'); ?>

            </span>
            <a href="<?php echo e(route('teacher.students.index')); ?>" class="btn-outline">🧑‍🎓 My Students</a>
            <a href="<?php echo e(route('teacher.groups.create')); ?>" class="btn-outline">＋ New Group</a>
            <a href="<?php echo e(route('teacher.projects.create')); ?>" class="btn-primary">＋ New Project</a>
        </div>
    </div>

    
    <div class="stats-row">

        <div class="stat-card">
            📁 <strong><?php echo e($totalProjects); ?></strong> Projects
        </div>

        <div class="stat-card">
            👥 <strong><?php echo e($totalGroups); ?></strong> Groups
        </div>

        <div class="stat-card">
            🧑‍🎓 <strong><?php echo e($totalStudents); ?></strong> Students
        </div>

        <div class="stat-card">
            ⏳ <strong><?php echo e($pendingGrades); ?></strong> Pending Grades
        </div>

    </div>

    <div style="display:grid;grid-template-columns:1fr 360px;gap:1.5rem;">

        
        <div>

            
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📂 Your Projects</div>
                    <a href="<?php echo e(route('teacher.projects.index')); ?>" class="panel-action">View all →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Group</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($project->title); ?></strong></td>
                                <td><?php echo e($project->group->name ?? '—'); ?></td>
                                <td><?php echo e(ucfirst($project->status)); ?></td>
                                <td>
                                    <a href="<?php echo e(route('teacher.projects.show', $project->id)); ?>" class="action-btn">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4">No projects yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">✅ Recently Graded</div>
                    <a href="<?php echo e(route('teacher.graded.index')); ?>" class="panel-action">View all →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Project</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentlyGraded; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($submission->student->name ?? 'Unknown'); ?></td>
                                <td><?php echo e($submission->project->title ?? 'Project'); ?></td>
                                <td><span class="badge badge-success">Graded</span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3">No graded submissions yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">👥 Your Groups</div>
                    <a href="<?php echo e(route('teacher.groups.index')); ?>" class="panel-action">Manage →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($group->name); ?></td>
                                <td><?php echo e($group->students_count); ?></td>
                                <td>
                                    <a href="<?php echo e(route('teacher.groups.show', $group->id)); ?>" class="action-btn">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3">No groups yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

        
        <div>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🧑‍🎓 Students</div>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = $students->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="padding:1rem;border-top:1px solid #f3f4f6;">
                        <?php echo e($student->name); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="padding:1.5rem;color:#9ca3af;text-align:center;">No students yet.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<script>
function copyTeacherCode() {
    const code = '<?php echo e(Auth::user()->teacher_code ?? ""); ?>';
    navigator.clipboard.writeText(code).then(() => {
        alert('Teacher code ' + code + ' copied!');
    });
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/dashboard.blade.php ENDPATH**/ ?>