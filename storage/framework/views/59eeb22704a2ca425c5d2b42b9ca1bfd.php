<?php $__env->startSection('title', 'My Projects'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

    .pms-page {
        font-family: 'Sora', sans-serif;
        padding: 1.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .page-title { font-size: 1.4rem; font-weight: 700; color: #111827; }
    .page-subtitle { font-size: 0.85rem; color: #6b7280; margin-top: 2px; }

    .btn-primary {
        padding: 0.625rem 1.25rem;
        background: #4f46e5;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-primary:hover { opacity: 0.9; }

    .btn-outline {
        padding: 0.5rem 1rem;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.8rem;
        text-decoration: none;
        color: #374151;
    }

    .btn-outline:hover { background: #f9fafb; }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.25rem;
    }

    .project-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 1.5rem;
        transition: 0.2s;
    }

    .project-card:hover {
        border-color: #c7d2fe;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .project-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .project-icon {
        width: 42px;
        height: 42px;
        background: #eef2ff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .status-badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 100px;
        background: #f3f4f6;
        color: #6b7280;
    }

    .project-title { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
    .project-desc { font-size: 0.8rem; color: #6b7280; margin-bottom: 1rem; }

    .project-stats {
        display: flex;
        gap: 1rem;
        background: #f9fafb;
        padding: 0.75rem;
        border-radius: 10px;
        margin-bottom: 1rem;
    }

    .stat { flex: 1; text-align: center; }
    .stat .value { font-weight: 700; color: #111827; }
    .stat .label { font-size: 0.7rem; color: #9ca3af; }

    .project-actions { display: flex; gap: 0.5rem; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="pms-page">

    <div class="page-header">
        <div>
            <div class="page-title">📂 My Projects</div>
            <div class="page-subtitle">Manage all your classroom projects</div>
        </div>
        <a href="<?php echo e(route('teacher.projects.create')); ?>" class="btn-primary">+ New Project</a>
    </div>

    <div class="projects-grid">

        <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="project-card">

            <div class="project-header">
                <div class="project-icon">📂</div>
                <span class="status-badge"><?php echo e(ucfirst($project->status)); ?></span>
            </div>

            <div class="project-title"><?php echo e($project->title); ?></div>

            <div class="project-desc">
                <?php echo e(Str::limit($project->description, 80) ?? 'No description'); ?>

            </div>

            <div class="project-stats">

                <div class="stat">
                    <div class="value"><?php echo e($project->group->name ?? '—'); ?></div>
                    <div class="label">Group</div>
                </div>

                
                <div class="stat">
                    <div class="value">
                        <?php echo e($project->due_date
                            ? \Carbon\Carbon::parse($project->due_date)->format('M d')
                            : '—'); ?>

                    </div>
                    <div class="label">Due</div>
                </div>

                <div class="stat">
                    <div class="value"><?php echo e($project->max_score); ?></div>
                    <div class="label">Score</div>
                </div>

            </div>

            <div class="project-actions">
                <a href="<?php echo e(route('teacher.projects.show', $project->id)); ?>" class="btn-outline">👁 View</a>
                <a href="<?php echo e(route('teacher.projects.edit', $project->id)); ?>" class="btn-outline">✏️ Edit</a>
            </div>

        </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div style="grid-column:1/-1;text-align:center;padding:3rem;color:#9ca3af;">
            No projects yet. Create your first project.
        </div>

        <?php endif; ?>

    </div>

    <div style="margin-top:1.5rem;">
        <?php echo e($projects->links()); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/projects/index.blade.php ENDPATH**/ ?>