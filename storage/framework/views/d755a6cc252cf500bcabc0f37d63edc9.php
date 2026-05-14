<?php $__env->startSection('title', 'Create Group'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');
    .pms-page { font-family: 'Sora', sans-serif; padding: 1.5rem; max-width: 720px; margin: 0 auto; }
    .breadcrumb { font-size: 0.8rem; color: #9ca3af; margin-bottom: 0.5rem; }
    .breadcrumb a { color: #4f46e5; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }
    .page-title { font-size: 1.4rem; font-weight: 700; color: #111827; margin-bottom: 1.75rem; }
    .card { background: white; border: 1px solid #e5e7eb; border-radius: 14px; padding: 2rem; }
    .form-field { margin-bottom: 1.25rem; }
    .form-field label { display: block; font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-field input, .form-field textarea, .form-field select {
        width: 100%; padding: 0.625rem 0.875rem;
        border: 1px solid #d1d5db; border-radius: 8px;
        font-family: 'Sora', sans-serif; font-size: 0.875rem; color: #111827;
        outline: none; transition: border-color 0.2s; box-sizing: border-box;
    }
    .form-field input:focus, .form-field textarea:focus, .form-field select:focus { border-color: #4f46e5; }
    .form-hint { font-size: 0.75rem; color: #9ca3af; margin-top: 4px; }
    .btn-primary { padding: 0.7rem 1.5rem; background: #4f46e5; color: white; border: none; border-radius: 10px; font-family: 'Sora', sans-serif; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: opacity 0.2s; }
    .btn-primary:hover { opacity: 0.88; }
    .btn-outline { padding: 0.7rem 1.5rem; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 10px; font-family: 'Sora', sans-serif; font-size: 0.875rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-outline:hover { background: #f9fafb; color: #111827; }
    .form-actions { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid #f3f4f6; }
    .student-dropdown { border: 1px solid #d1d5db; border-radius: 8px; max-height: 240px; overflow-y: auto; padding: 4px 0; }
    .student-option { display: flex; align-items: center; gap: 10px; padding: 8px 12px; cursor: pointer; font-size: 0.85rem; font-weight: 400; }
    .student-option:hover { background: #f9fafb; }
    .student-option input[type="checkbox"] { width: auto; accent-color: #4f46e5; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.25rem; }
    .field-error { font-size: 0.78rem; color: #dc2626; margin-top: 4px; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="pms-page">
    <div class="breadcrumb">
        <a href="<?php echo e(route('teacher.dashboard')); ?>">Dashboard</a> ›
        <a href="<?php echo e(route('teacher.groups.index')); ?>">Groups</a> › Create
    </div>
    <div class="page-title">👥 Create New Group</div>

    <?php if($errors->any()): ?>
    <div class="alert-error">
        <strong>Please fix the following:</strong>
        <ul style="margin:0.5rem 0 0;padding-left:1.25rem;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="<?php echo e(route('teacher.groups.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-field">
                <label>Group Name *</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="e.g. Group Alpha — BSIT 3A" />
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-field">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Brief description of this group..." style="resize:vertical;"><?php echo e(old('description')); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-field">
                <label>Add Students <span style="color:#9ca3af;font-weight:400;">(optional — can add later)</span></label>
                <?php if($students->isEmpty()): ?>
                <div style="padding:1rem;background:#f9fafb;border-radius:8px;color:#9ca3af;font-size:0.85rem;text-align:center;">
                    No students registered yet. You can add students after they register.
                </div>
                <?php else: ?>
                <div class="student-dropdown">
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="student-option">
                        <input type="checkbox" name="students[]" value="<?php echo e($student->id); ?>"
                               <?php echo e(in_array($student->id, old('students', [])) ? 'checked' : ''); ?> />
                        <div>
                            <div style="font-weight:500;"><?php echo e($student->name); ?></div>
                            <div style="font-size:0.75rem;color:#9ca3af;"><?php echo e($student->student_id ?? 'No ID'); ?> · <?php echo e($student->email); ?> · <?php echo e($student->department ?? 'No course'); ?></div>
                        </div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="form-hint"><?php echo e($students->count()); ?> student(s) available</div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('teacher.groups.index')); ?>" class="btn-outline">Cancel</a>
                <button type="submit" class="btn-primary">Create Group</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/group/create_group.blade.php ENDPATH**/ ?>