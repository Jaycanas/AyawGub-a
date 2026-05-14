<?php $__env->startSection('content'); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.projects-wrap {
    font-family: 'Sora', sans-serif;
    max-width: 1100px;
    margin: 0 auto;
    padding: 1.5rem;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid #e5e7eb;
}

.page-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #111827;
}

.page-sub {
    font-size: 0.82rem;
    color: #6b7280;
    margin-top: 2px;
}

.filter-bar {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.4rem 1rem;
    border-radius: 100px;
    border: 1px solid #e5e7eb;
    background: white;
    font-size: 0.8rem;
    font-weight: 500;
    color: #6b7280;
    cursor: pointer;
    text-decoration: none;
}

.filter-btn.active {
    background: #4f46e5;
    color: white;
    border-color: #4f46e5;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1rem;
}

.project-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    transition: box-shadow 0.15s;
}

.project-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
}

.project-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.project-title {
    font-weight: 700;
    font-size: 0.95rem;
    color: #111827;
}

.project-teacher {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 2px;
}

.status-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 100px;
    font-size: 0.7rem;
    font-weight: 700;
    flex-shrink: 0;
}

.status-badge.graded {
    background: #dcfce7;
    color: #166534;
}

.status-badge.submitted {
    background: #ede9fe;
    color: #5b21b6;
}

.status-badge.assigned {
    background: #fef3c7;
    color: #92400e;
}

.project-desc {
    font-size: 0.82rem;
    color: #6b7280;
    line-height: 1.5;
}

.project-meta-row {
    display: flex;
    justify-content: space-between;
    font-size: 0.78rem;
    color: #9ca3af;
    padding-top: 0.75rem;
    border-top: 1px solid #f3f4f6;
}

.meta-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.meta-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.meta-val {
    font-weight: 600;
    color: #374151;
}

.due-overdue {
    color: #dc2626 !important;
}

.project-actions {
    display: flex;
    gap: 0.5rem;
    padding-top: 0.5rem;
}

.btn-view {
    flex: 1;
    text-align: center;
    padding: 0.5rem;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    font-size: 0.8rem;
    font-weight: 600;
    color: #374151;
    text-decoration: none;
}

.btn-submit {
    flex: 1;
    text-align: center;
    padding: 0.5rem;
    border-radius: 8px;
    background: #4f46e5;
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
}

.btn-view:hover {
    background: #f9fafb;
}

.btn-submit:hover {
    background: #4338ca;
}

.score-chip {
    font-weight: 700;
    font-size: 0.8rem;
    color: #16a34a;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #9ca3af;
}

.empty-state .icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.empty-state h3 {
    font-size: 1.1rem;
    color: #374151;
}
</style>

<div class="projects-wrap">

    <div class="page-header">

        <div>

            <div class="page-title">
                📂 My Projects
            </div>

            <div class="page-sub">
                <?php echo e($assignedProjects->count()); ?> project(s) assigned to you
            </div>

        </div>

        <a href="<?php echo e(route('student.dashboard')); ?>"
           style="font-size:0.85rem;color:#6b7280;text-decoration:none;">

            ← Dashboard

        </a>

    </div>

    
    <div class="filter-bar">

        <a href="<?php echo e(route('student.projects.index')); ?>"
           class="filter-btn <?php echo e(!request('status') ? 'active' : ''); ?>">

            All

        </a>

        <a href="<?php echo e(route('student.projects.index', ['status' => 'assigned'])); ?>"
           class="filter-btn <?php echo e(request('status') === 'assigned' ? 'active' : ''); ?>">

            ⏳ Pending

        </a>

        <a href="<?php echo e(route('student.projects.index', ['status' => 'submitted'])); ?>"
           class="filter-btn <?php echo e(request('status') === 'submitted' ? 'active' : ''); ?>">

            📤 Submitted

        </a>

        <a href="<?php echo e(route('student.projects.index', ['status' => 'graded'])); ?>"
           class="filter-btn <?php echo e(request('status') === 'graded' ? 'active' : ''); ?>">

            ✅ Graded

        </a>

    </div>

    <?php

        /*
        |--------------------------------------------------------------------------
        | FILTER PROJECTS CORRECTLY
        |--------------------------------------------------------------------------
        */

        $filtered = collect();

        foreach($assignedProjects as $project){

            /*
            |--------------------------------------------------------------------------
            | DEFAULT STATUS FROM PIVOT
            |--------------------------------------------------------------------------
            */

            $status =
                $project->pivot->assignment_status
                ?? 'assigned';

            /*
            |--------------------------------------------------------------------------
            | KEEP GRADED STATUS
            |--------------------------------------------------------------------------
            */

            if($status !== 'graded'){

                /*
                |--------------------------------------------------------------------------
                | GROUP SUBMISSION CHECK
                |--------------------------------------------------------------------------
                */

                $groupSubmitted = false;

                if($project->group_id){

                    $groupStudentIds =
                        \DB::table('group_student')
                            ->where(
                                'group_id',
                                $project->group_id
                            )
                            ->pluck('student_id');

                    $groupSubmitted =
                        \App\Models\ProjectSubmission::where(
                            'project_id',
                            $project->id
                        )
                        ->whereIn(
                            'student_id',
                            $groupStudentIds
                        )
                        ->whereIn('status', [
                            'submitted',
                            'graded',
                            'reviewed'
                        ])
                        ->exists();
                }

                /*
                |--------------------------------------------------------------------------
                | AUTO STATUS
                |--------------------------------------------------------------------------
                */

                if($groupSubmitted){
                    $status = 'submitted';
                }
            }

            /*
            |--------------------------------------------------------------------------
            | FILTER LOGIC
            |--------------------------------------------------------------------------
            */

            if(!request('status')){

                $filtered->push($project);

            }elseif(request('status') === $status){

                $filtered->push($project);
            }
        }

    ?>

    <?php if($filtered->isEmpty()): ?>

        <div class="empty-state">

            <div class="icon">
                📭
            </div>

            <h3>
                No projects found
            </h3>

            <p>

                <?php if(request('status') === 'assigned'): ?>
                    No pending projects found.
                <?php elseif(request('status') === 'submitted'): ?>
                    No submitted projects found.
                <?php elseif(request('status') === 'graded'): ?>
                    No graded projects found.
                <?php else: ?>
                    No projects have been assigned to you yet.
                <?php endif; ?>

            </p>

        </div>

    <?php else: ?>

        <div class="projects-grid">

            <?php $__currentLoopData = $filtered; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php

                    /*
                    |--------------------------------------------------------------------------
                    | REAL STATUS
                    |--------------------------------------------------------------------------
                    */

                    $status =
                        $project->pivot->assignment_status
                        ?? 'assigned';

                    $score =
                        $project->pivot->score
                        ?? null;

                    /*
                    |--------------------------------------------------------------------------
                    | DO NOT OVERRIDE GRADED
                    |--------------------------------------------------------------------------
                    */

                    if($status !== 'graded'){

                        $groupSubmitted = false;

                        if($project->group_id){

                            $groupStudentIds =
                                \DB::table('group_student')
                                    ->where(
                                        'group_id',
                                        $project->group_id
                                    )
                                    ->pluck('student_id');

                            $groupSubmitted =
                                \App\Models\ProjectSubmission::where(
                                    'project_id',
                                    $project->id
                                )
                                ->whereIn(
                                    'student_id',
                                    $groupStudentIds
                                )
                                ->whereIn('status', [
                                    'submitted',
                                    'graded',
                                    'reviewed'
                                ])
                                ->exists();
                        }

                        if($groupSubmitted){
                            $status = 'submitted';
                        }
                    }

                    $dueDate =
                        \Carbon\Carbon::parse(
                            $project->due_date
                        );

                    $isOverdue =
                        $dueDate->isPast()
                        && $status === 'assigned';

                ?>

                <div class="project-card">

                    <div class="project-card-header">

                        <div>

                            <div class="project-title">
                                <?php echo e($project->title); ?>

                            </div>

                            <div class="project-teacher">

                                by
                                <?php echo e($project->teacher->name ?? '—'); ?>


                            </div>

                        </div>

                        <span class="status-badge <?php echo e($status); ?>">

                            <?php if($status === 'graded'): ?>

                                ✅ Graded

                            <?php elseif($status === 'submitted'): ?>

                                📤 Submitted

                            <?php else: ?>

                                ⏳ Pending

                            <?php endif; ?>

                        </span>

                    </div>

                    <?php if($project->description): ?>

                        <div class="project-desc">

                            <?php echo e(\Illuminate\Support\Str::limit(
                                $project->description,
                                100
                            )); ?>


                        </div>

                    <?php endif; ?>

                    <div class="project-meta-row">

                        <div class="meta-item">

                            <span class="meta-label">
                                Due Date
                            </span>

                            <span class="meta-val <?php echo e($isOverdue ? 'due-overdue' : ''); ?>">

                                <?php echo e($dueDate->format('M d, Y')); ?>


                                <?php if($isOverdue): ?>
                                    ⚠️
                                <?php endif; ?>

                            </span>

                        </div>

                        <div class="meta-item">

                            <span class="meta-label">
                                Max Score
                            </span>

                            <span class="meta-val">
                                <?php echo e($project->max_score); ?>

                            </span>

                        </div>

                        <?php if($status === 'graded' && $score !== null): ?>

                            <div class="meta-item">

                                <span class="meta-label">
                                    Your Score
                                </span>

                                <span class="score-chip">

                                    <?php echo e($score); ?>/<?php echo e($project->max_score); ?>


                                </span>

                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="project-actions">

                        <a href="<?php echo e(route('student.projects.show', $project->id)); ?>"
                           class="btn-view">

                            👁 View

                        </a>

                        <?php if($status === 'assigned'): ?>

                            <a href="<?php echo e(route('student.projects.submit', $project->id)); ?>"
                               class="btn-submit">

                                📤 Submit

                            </a>

                        <?php elseif($status === 'graded'): ?>

                            <div class="btn-submit"
                                 style="background:#16a34a;cursor:default;pointer-events:none;">

                                ✅ Graded

                            </div>

                        <?php else: ?>

                            <div class="btn-submit"
                                 style="background:#7c3aed;cursor:default;pointer-events:none;">

                                📤 Submitted

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/projects/index.blade.php ENDPATH**/ ?>