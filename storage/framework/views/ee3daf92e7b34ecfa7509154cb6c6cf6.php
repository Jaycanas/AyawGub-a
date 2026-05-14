<?php $__env->startSection('content'); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.group-wrap {
    font-family: 'Sora', sans-serif;
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem;
}

.page-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6b7280;
    text-decoration: none;
    font-size: 0.85rem;
    margin-bottom: 1.25rem;
}
.page-back:hover { color: #374151; }

.card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    margin-bottom: 1.5rem;
    overflow: hidden;
}

.card-header {
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.card-title {
    font-weight: 700;
    font-size: 1rem;
    color: #111827;
}

.card-body { padding: 1.5rem; }

.group-hero {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.group-avatar {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    flex-shrink: 0;
}

.group-name {
    font-size: 1.4rem;
    font-weight: 700;
    color: #111827;
}

.group-meta {
    font-size: 0.82rem;
    color: #6b7280;
    margin-top: 2px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

.info-item {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 1rem;
}

.info-label {
    font-size: 0.73rem;
    color: #9ca3af;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
}

.info-value {
    font-size: 1rem;
    font-weight: 700;
    color: #111827;
}

.student-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.student-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.student-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #1d4ed8;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.student-name {
    font-weight: 600;
    font-size: 0.875rem;
    color: #111827;
}

.student-email {
    font-size: 0.72rem;
    color: #9ca3af;
}

.you-badge {
    display: inline-block;
    background: #dcfce7;
    color: #166534;
    padding: 0.15rem 0.5rem;
    border-radius: 100px;
    font-size: 0.65rem;
    font-weight: 700;
    margin-left: 4px;
}

.proj-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 0;
    border-bottom: 1px solid #f3f4f6;
}
.proj-row:last-child { border-bottom: none; }

.proj-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: #111827;
}

.proj-due {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 2px;
}

.status-pill {
    padding: 0.3rem 0.8rem;
    border-radius: 100px;
    font-size: 0.72rem;
    font-weight: 600;
}

.status-pill.graded { background: #dcfce7; color: #166534; }
.status-pill.submitted { background: #ede9fe; color: #5b21b6; }
.status-pill.assigned { background: #fef3c7; color: #92400e; }

.empty-state {
    padding: 2rem;
    text-align: center;
    color: #9ca3af;
    font-size: 0.875rem;
}
</style>

<div class="group-wrap">

    <a href="<?php echo e(route('student.dashboard')); ?>" class="page-back">← Back to Dashboard</a>

    
    <div class="card">
        <div class="card-body">
            <div class="group-hero">
                <div class="group-avatar">👥</div>
                <div>
                    <div class="group-name"><?php echo e($group->name); ?></div>
                    <div class="group-meta">Teacher: <?php echo e($group->teacher->name ?? '—'); ?></div>
                </div>
            </div>

            <?php if($group->description): ?>
            <p style="color:#6b7280; font-size:0.875rem; margin-bottom:1.25rem;"><?php echo e($group->description); ?></p>
            <?php endif; ?>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Members</div>
                    <div class="info-value"><?php echo e($group->students->count()); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Projects</div>
                    <div class="info-value"><?php echo e($group->projects->count()); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value" style="color:#16a34a;"><?php echo e(ucfirst($group->status ?? 'Active')); ?></div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <div class="card-title">👤 Group Members</div>
        </div>
        <div class="card-body">
            <?php if($group->students->isEmpty()): ?>
                <div class="empty-state">No members in this group yet.</div>
            <?php else: ?>
            <div class="student-grid">
                <?php $__currentLoopData = $group->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="student-card">
                    <div class="student-avatar"><?php echo e(strtoupper(substr($member->name, 0, 1))); ?></div>
                    <div>
                        <div class="student-name">
                            <?php echo e($member->name); ?>

                            <?php if($member->id === auth()->id()): ?>
                                <span class="you-badge">You</span>
                            <?php endif; ?>
                        </div>
                        <div class="student-email"><?php echo e($member->email); ?></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <div class="card-title">📂 Group Projects</div>
        </div>
        <div class="card-body" style="padding:0 1.5rem;">
            <?php if($group->projects->isEmpty()): ?>
                <div class="empty-state">No projects assigned to this group yet.</div>
            <?php else: ?>
                <?php $__currentLoopData = $group->projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $myAssignment = auth()->user()->assignedProjects()
                        ->where('projects.id', $project->id)->first();
                    $status = $myAssignment?->pivot?->assignment_status ?? 'assigned';
                ?>
                <div class="proj-row">
                    <div>
                        <div class="proj-title"><?php echo e($project->title); ?></div>
                        <div class="proj-due">Due: <?php echo e(\Carbon\Carbon::parse($project->due_date)->format('M d, Y')); ?></div>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <span class="status-pill <?php echo e($status); ?>"><?php echo e(ucfirst($status)); ?></span>
                        <a href="<?php echo e(route('student.projects.show', $project->id)); ?>"
                           style="font-size:0.8rem; color:#6366f1; text-decoration:none; font-weight:600;">
                            View →
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/group/show.blade.php ENDPATH**/ ?>