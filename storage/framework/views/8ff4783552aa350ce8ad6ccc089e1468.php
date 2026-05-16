<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.wrap{
    max-width:1200px;
    margin:auto;
    padding:2rem;
    font-family:'Sora',sans-serif;
}

.card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:16px;
    overflow:hidden;
    margin-bottom:1.5rem;
}

.card-header{
    padding:1.25rem 1.5rem;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.card-title{
    font-size:1rem;
    font-weight:700;
}

.card-body{
    padding:1.5rem;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:1rem;
    margin-bottom:1.5rem;
}

.stat{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:1.25rem;
}

.stat-label{
    color:#9ca3af;
    font-size:.75rem;
}

.stat-value{
    margin-top:8px;
    font-size:1.5rem;
    font-weight:700;
    color:#111827;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f9fafb;
    color:#9ca3af;
    text-transform:uppercase;
    font-size:.75rem;
    text-align:left;
    padding:1rem;
}

td{
    padding:1rem;
    border-top:1px solid #f3f4f6;
    font-size:.875rem;
}

.student{
    font-weight:600;
    color:#111827;
}

.badge{
    display:inline-block;
    padding:.3rem .75rem;
    border-radius:999px;
    font-size:.72rem;
    font-weight:600;
}

.submitted{
    background:#dbeafe;
    color:#1d4ed8;
}

.reviewed{
    background:#dcfce7;
    color:#166534;
}

.draft{
    background:#fef3c7;
    color:#92400e;
}

.btn{
    display:inline-block;
    padding:.55rem 1rem;
    border-radius:10px;
    text-decoration:none;
    font-size:.8rem;
    font-weight:600;
}

.btn-primary{
    background:#4f46e5;
    color:white;
}

.btn-outline{
    border:1px solid #d1d5db;
    color:#374151;
    background:white;
}

.btn-primary:hover{
    background:#4338ca;
}

.btn-outline:hover{
    background:#f9fafb;
}

.empty{
    text-align:center;
    padding:3rem;
    color:#9ca3af;
}

.file-link{
    color:#4f46e5;
    text-decoration:none;
    font-weight:600;
}

.file-link:hover{
    text-decoration:underline;
}

.top-actions{
    display:flex;
    gap:10px;
    margin-bottom:1.5rem;
}

@media(max-width:768px){

    .stats{
        grid-template-columns:1fr 1fr;
    }

    .card-header{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }

}
</style>

<div class="wrap">

    
    <?php if(session('success')): ?>
        <div style="margin-bottom:1rem;padding:1rem;border-radius:10px;background:#dcfce7;color:#166534;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <?php if(session('error')): ?>
        <div style="margin-bottom:1rem;padding:1rem;border-radius:10px;background:#fee2e2;color:#991b1b;">
            ❌ <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <div class="top-actions">

        <a href="<?php echo e(route('teacher.projects.show', $project->id)); ?>"
           class="btn btn-outline">
            ← Back to Project
        </a>

    </div>

    
    <div class="stats">

        <div class="stat">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">
                <?php echo e($stats['total']); ?>

            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Submitted</div>
            <div class="stat-value">
                <?php echo e($stats['submitted']); ?>

            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Graded</div>
            <div class="stat-value">
                <?php echo e($stats['graded']); ?>

            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Pending</div>
            <div class="stat-value">
                <?php echo e($stats['pending']); ?>

            </div>
        </div>

    </div>

    
    <div class="card">

        <div class="card-header">

            <div class="card-title">
                👥 Student Submissions
            </div>

            <div style="font-size:.8rem;color:#9ca3af;">
                Max Score: <?php echo e($project->max_score); ?>

            </div>

        </div>

        <div class="card-body">

            <?php if($submissions->isEmpty()): ?>

                <div class="empty">
                    No student submissions yet.
                </div>

            <?php else: ?>

                <table>

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                            <th>File</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tr>

                                
                                <td>

                                    <div class="student">
                                        <?php echo e($submission->student->name); ?>

                                    </div>
                                    <?php if($submission->student->student_id): ?>
                                    <div style="font-size:.72rem;color:#6b7280;margin-top:2px;">
                                        🆔 <?php echo e($submission->student->student_id); ?>

                                    </div>
                                    <?php endif; ?>

                                </td>

                                
                                <td>

                                    <span class="badge

                                        <?php if($submission->status === 'submitted'): ?>
                                            submitted
                                        <?php elseif($submission->status === 'reviewed'): ?>
                                            reviewed
                                        <?php else: ?>
                                            draft
                                        <?php endif; ?>

                                    ">

                                        <?php echo e(ucfirst($submission->status)); ?>


                                    </span>

                                </td>

                                
                                <td>

                                    <?php echo e($submission->submitted_at
                                        ? $submission->submitted_at->format('M d, Y h:i A')
                                        : '—'); ?>


                                </td>

                                
                                <td>

                                    <?php if($submission->file_path): ?>

                                        <a href="<?php echo e(asset('storage/' . $submission->file_path)); ?>"
                                           target="_blank"
                                           class="file-link">

                                            📎 View File

                                        </a>

                                    <?php else: ?>
                                        —
                                    <?php endif; ?>

                                </td>

                                
                                <td>

                                    <a href="<?php echo e(route('teacher.grades.edit', [$project->id, $submission->student_id])); ?>"
                                       class="btn btn-primary">

                                        Grade

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/grade/project.blade.php ENDPATH**/ ?>