<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.submit-wrap{
    max-width:800px;
    margin:0 auto;
    padding:1.5rem;
    font-family:'Sora',sans-serif;
}

.page-back{
    display:inline-flex;
    align-items:center;
    gap:6px;
    color:#6b7280;
    text-decoration:none;
    margin-bottom:1rem;
    font-size:.85rem;
}

.project-banner{
    background:linear-gradient(135deg,#eef2ff,#faf5ff);
    border:1px solid #e0e7ff;
    border-radius:14px;
    padding:1.25rem;
    margin-bottom:1.25rem;
    display:flex;
    gap:1rem;
}

.project-banner-title{
    font-size:1.1rem;
    font-weight:700;
    color:#111827;
}

.project-banner-meta{
    font-size:.8rem;
    color:#6b7280;
    margin-top:4px;
}

.card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    overflow:hidden;
    margin-bottom:1.25rem;
}

.card-header{
    padding:1rem 1.5rem;
    border-bottom:1px solid #e5e7eb;
    font-weight:700;
    color:#111827;
}

.card-body{
    padding:1.5rem;
}

.form-group{
    margin-bottom:1.25rem;
}

.form-label{
    display:block;
    margin-bottom:6px;
    font-size:.82rem;
    font-weight:600;
    color:#374151;
}

.form-textarea{
    width:100%;
    min-height:160px;
    border:1.5px solid #d1d5db;
    border-radius:10px;
    padding:12px 14px;
    resize:vertical;
    font-family:'Sora',sans-serif;
    font-size:.875rem;
    box-sizing:border-box;
}

.form-textarea:focus{
    outline:none;
    border-color:#6366f1;
    box-shadow:0 0 0 3px rgba(99,102,241,.1);
}

.file-upload-area{
    border:2px dashed #d1d5db;
    border-radius:10px;
    padding:1.5rem;
    text-align:center;
    background:#fafafa;
    cursor:pointer;
}

.file-upload-area:hover{
    border-color:#6366f1;
    background:#f5f3ff;
}

.file-name-display{
    margin-top:8px;
    font-size:.78rem;
    color:#4f46e5;
    font-weight:600;
}

.alert-success{
    background:#dcfce7;
    border:1px solid #bbf7d0;
    color:#166534;
    border-radius:8px;
    padding:.8rem 1rem;
    margin-bottom:1rem;
    font-size:.83rem;
}

.alert-error{
    background:#fee2e2;
    border:1px solid #fecaca;
    color:#991b1b;
    border-radius:8px;
    padding:.8rem 1rem;
    margin-bottom:1rem;
    font-size:.83rem;
}

.alert-warning{
    background:#fff7ed;
    border:1px solid #fdba74;
    color:#9a3412;
    border-radius:8px;
    padding:.8rem 1rem;
    margin-bottom:1rem;
    font-size:.83rem;
}

.btn-row{
    display:flex;
    gap:12px;
}

.btn-submit{
    flex:1;
    border:none;
    border-radius:12px;
    padding:.95rem;
    color:#fff;
    font-weight:700;
    cursor:pointer;
    font-family:'Sora',sans-serif;
    transition:.15s;
    background:#4f46e5;
}

.btn-submit:hover{
    background:#4338ca;
}

.state-card{
    border-radius:14px;
    padding:2rem;
    text-align:center;
}

.state-card.submitted{
    background:#f0f9ff;
    border:1px solid #bae6fd;
    color:#0369a1;
}

.state-card.graded{
    background:#f0fdf4;
    border:1px solid #bbf7d0;
    color:#166534;
}

.state-icon{
    font-size:2.5rem;
    margin-bottom:.5rem;
}

.state-title{
    font-size:1.1rem;
    font-weight:700;
}

.feedback-box{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:10px;
    padding:1rem;
    margin-top:1rem;
    text-align:left;
    color:#374151;
}
</style>

<div class="submit-wrap">

    <a href="<?php echo e(route('student.projects.show', $project->id)); ?>"
       class="page-back">
        ← Back to Project
    </a>

    <?php if(session('success')): ?>
        <div class="alert-success">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert-error">
            ❌ <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php

        $task = $task ?? null;

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT FIX
        |--------------------------------------------------------------------------
        */

        $submission = \App\Models\ProjectSubmission::where([
            'project_id' => $project->id,
            'student_id' => auth()->id(),
            'task_id'    => $task?->id,
        ])->latest()->first();

        $due = $task && $task->due_date
            ? \Carbon\Carbon::parse($task->due_date)
            : \Carbon\Carbon::parse($project->due_date);

        /*
        |--------------------------------------------------------------------------
        | STATUS FIX
        |--------------------------------------------------------------------------
        */

        $isSubmitted = $submission &&
            in_array($submission->status, [
                'submitted',
                'reviewed',
                'graded'
            ]);

        $isGraded = $submission &&
            in_array($submission->status, [
                'graded',
                'reviewed'
            ]);

        $daysLeft = now()->diffInDays($due, false);

        $isOverdue = now()->isAfter($due);

    ?>

    
    <?php if(!$isSubmitted && !$isGraded): ?>

    <div style="padding:.75rem 1.1rem;border-radius:12px;margin-bottom:1.25rem;display:flex;align-items:center;gap:.75rem;
        <?php echo e($isOverdue ? 'background:#fef2f2;border:1px solid #fecaca;color:#991b1b;' : ($daysLeft <= 3 ? 'background:#fff7ed;border:1px solid #fdba74;color:#9a3412;' : 'background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;')); ?>">

        <span style="font-size:1.3rem;">
            <?php echo e($isOverdue ? '🔴' : ($daysLeft <= 3 ? '🟡' : '🟢')); ?>

        </span>

        <span style="font-weight:600;font-size:.875rem;">

            <?php if($isOverdue): ?>

                ⚠️ This task is overdue.

            <?php elseif($daysLeft === 0): ?>

                ⏰ Due today!

            <?php else: ?>

                ⏳ <?php echo e((int)$daysLeft); ?> day(s) left.

            <?php endif; ?>

        </span>

    </div>

    <?php endif; ?>

    
    <div class="project-banner">

        <div style="font-size:2rem;">📂</div>

        <div>

            <div class="project-banner-title">
                <?php echo e($project->title); ?>

            </div>

            <div class="project-banner-meta">

                Teacher:
                <?php echo e($project->teacher->name ?? '—'); ?>


                ·

                Max Score:
                <?php echo e($project->max_score); ?>


            </div>

            <?php if($task): ?>

            <div style="margin-top:10px;">

                <div style="font-weight:700;color:#4338ca;">
                    📋 Task:
                    <?php echo e($task->title); ?>

                </div>

                <?php if($task->description): ?>

                    <div style="font-size:.8rem;color:#6b7280;margin-top:4px;">
                        <?php echo e($task->description); ?>

                    </div>

                <?php endif; ?>

            </div>

            <?php endif; ?>

        </div>

    </div>

    
    <?php if($isSubmitted): ?>

        <div class="state-card submitted">

            <div class="state-icon">✅</div>

            <div class="state-title">
                Task Closed
            </div>

            <div style="margin-top:8px;font-size:.85rem;">
                You already submitted this task.
            </div>

            <?php if($submission->submitted_at): ?>

                <div style="margin-top:10px;font-size:.8rem;color:#0369a1;">

                    Submitted:
                    <?php echo e($submission->submitted_at->format('M d, Y h:i A')); ?>


                </div>

            <?php endif; ?>

        </div>

    
    <?php elseif($isGraded): ?>

        <div class="state-card graded">

            <div class="state-icon">🏆</div>

            <div style="font-size:2.5rem;font-weight:700;">

                <?php echo e($submission->score ?? 0); ?>


                <span style="font-size:1rem;">
                    / <?php echo e($project->max_score); ?>

                </span>

            </div>

            <div class="state-title">
                Task Graded
            </div>

            <?php if($submission->feedback): ?>

                <div class="feedback-box">

                    <strong>Teacher Feedback:</strong>
                    <br>

                    <?php echo e($submission->feedback); ?>


                </div>

            <?php endif; ?>

        </div>

    
    <?php else: ?>

        <div class="card">

            <div class="card-header">
                📝 Submit Task
            </div>

            <div class="card-body">

                <form method="POST"
                      action="<?php echo e(route('student.projects.finalize', $project->id)); ?>"
                      enctype="multipart/form-data">

                    <?php echo csrf_field(); ?>

                    <?php if($task): ?>
                        <input type="hidden"
                               name="task_id"
                               value="<?php echo e($task->id); ?>">
                    <?php endif; ?>

                    <div class="form-group">

                        <label class="form-label">
                            Message / Notes
                        </label>

                        <textarea
                            name="content"
                            class="form-textarea"
                            placeholder="Write your answer here..."
                        ></textarea>

                    </div>

                    <div class="form-group">

                        <label class="form-label">
                            Upload File
                        </label>

                        <div class="file-upload-area"
                             onclick="document.getElementById('fileInput').click()">

                            <div style="font-size:1.8rem;margin-bottom:8px;">
                                ☁️
                            </div>

                            <div style="font-size:.83rem;color:#6b7280;">

                                <strong style="color:#4f46e5;">
                                    Click to choose file
                                </strong>

                            </div>

                            <input type="file"
                                   name="file"
                                   id="fileInput"
                                   style="display:none"
                                   onchange="showFile(this)">

                        </div>

                        <div class="file-name-display"
                             id="fileName"></div>

                    </div>

                    <div class="alert-warning">
                        ⚠️ Once submitted, this task will close.
                    </div>

                    <div class="btn-row">

                        <button type="submit"
                                class="btn-submit"
                                onclick="return confirm('Submit this task?')">

                            🚀 Submit Task

                        </button>

                    </div>

                </form>

            </div>

        </div>

    <?php endif; ?>

</div>

<script>

function showFile(input){

    const fileName =
        document.getElementById('fileName');

    if(input.files.length > 0){

        fileName.textContent =
            '📄 ' + input.files[0].name;

    }else{

        fileName.textContent = '';

    }
}

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/projects/submit.blade.php ENDPATH**/ ?>