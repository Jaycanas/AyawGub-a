

<?php $__env->startSection('content'); ?>

<div style="max-width:700px;margin:auto;padding:2rem;">

    
    <?php if(session('success')): ?>
        <div style="margin-bottom:1rem;padding:1rem;border-radius:10px;background:#dcfce7;color:#166534;border:1px solid #bbf7d0;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <?php if($errors->any()): ?>
        <div style="margin-bottom:1rem;padding:1rem;border-radius:10px;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;">

            <strong>Please fix the following:</strong>

            <ul style="margin-top:10px;padding-left:20px;">

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ul>

        </div>
    <?php endif; ?>

    <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid #e5e7eb;">

        <h2 style="font-size:1.4rem;font-weight:700;margin-bottom:1.5rem;">
            ⭐ Grade Submission
        </h2>

        
        <div style="margin-bottom:1.5rem;padding:1rem;border-radius:12px;background:#f9fafb;border:1px solid #e5e7eb;">

            <div style="margin-bottom:.6rem;">
                <strong>Student:</strong>
                <?php echo e($submission->student->name ?? 'Unknown Student'); ?>

            </div>

            <div style="margin-bottom:.6rem;">
                <strong>Project:</strong>
                <?php echo e($submission->project->title ?? 'Unknown Project'); ?>

            </div>

            <div>
                <strong>Task:</strong>
                <?php echo e($submission->task->title ?? 'General Submission'); ?>

            </div>

        </div>

        <form method="POST"
              action="<?php echo e(route('teacher.submissions.grade.store', $submission->id)); ?>">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div style="margin-bottom:1rem;">

                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Score
                </label>

                <input type="number"
                       name="score"
                       min="0"
                       max="<?php echo e($submission->project->max_score); ?>"
                       value="<?php echo e(old('score', $submission->score)); ?>"
                       required
                       style="width:100%;padding:.8rem;border:1px solid #d1d5db;border-radius:10px;">

            </div>

            
            <div style="margin-bottom:1.5rem;">

                <label style="display:block;font-weight:600;margin-bottom:8px;">
                    Feedback
                </label>

                <textarea name="feedback"
                          rows="5"
                          style="width:100%;padding:.8rem;border:1px solid #d1d5db;border-radius:10px;"><?php echo e(old('feedback', $submission->feedback)); ?></textarea>

            </div>

            
            <div style="display:flex;gap:10px;flex-wrap:wrap;">

                <button type="submit"
                        style="background:#4f46e5;color:white;padding:.8rem 1.2rem;border:none;border-radius:10px;font-weight:600;cursor:pointer;">

                    💾 Save Grade

                </button>

                <a href="<?php echo e(route('teacher.submissions.show', $submission->id)); ?>"
                   style="border:1px solid #d1d5db;padding:.8rem 1.2rem;border-radius:10px;text-decoration:none;color:#374151;">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/submissions/grade.blade.php ENDPATH**/ ?>