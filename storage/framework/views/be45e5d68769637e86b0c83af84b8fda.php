<?php $__env->startSection('content'); ?>
<style>
    .wrap { max-width: 900px; margin: auto; padding: 1.5rem; font-family: 'Sora', sans-serif; }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .header {
        padding: 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .body { padding: 1.5rem; }

    .field { margin-bottom: 1rem; }

    label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    input, textarea, select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 10px;
    }

    .btn {
        padding: 0.75rem 1.2rem;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-primary { background: #4f46e5; color: white; }
</style>

<div class="wrap">

    <div class="card">

        <div class="header">✏️ Edit Group</div>

        <div class="body">

            <form method="POST" action="<?php echo e(route('teacher.groups.update', $group->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- GROUP NAME -->
                <div class="field">
                    <label>Group Name</label>
                    <input type="text" name="name" value="<?php echo e($group->name); ?>" required>
                </div>

                <!-- DESCRIPTION -->
                <div class="field">
                    <label>Description</label>
                    <textarea name="description" rows="3" required><?php echo e($group->description); ?></textarea>
                </div>

                <!-- STATUS -->
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo e($group->status == 'active' ? 'selected' : ''); ?>>Active</option>
                        <option value="inactive" <?php echo e($group->status == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                    </select>
                </div>

                <!-- STUDENTS (if you want to assign users) -->
                <div class="field">
                    <label>Students</label>
                    <select name="students[]" multiple>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($student->id); ?>"
                                <?php echo e($group->students->contains($student->id) ? 'selected' : ''); ?>>
                                <?php echo e($student->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <button class="btn btn-primary">Update Group</button>

            </form>

        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/group/edit_group.blade.php ENDPATH**/ ?>