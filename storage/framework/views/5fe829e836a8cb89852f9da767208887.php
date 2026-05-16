

<?php $__env->startSection('content'); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.wrap {
    font-family: 'Sora', sans-serif;
    max-width: 520px;
    margin: 3rem auto;
    padding: 1.5rem;
}

.card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: 0 10px 40px rgba(0,0,0,.06);
    margin-bottom: 1.5rem;
}

.icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    margin-bottom: 1.25rem;
}

.title { font-size: 1.4rem; font-weight: 700; color: #111827; margin-bottom: .5rem; }
.sub   { color: #6b7280; font-size: .88rem; margin-bottom: 2rem; line-height: 1.6; }

.label {
    display: block;
    font-size: .82rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.code-input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-family: 'Sora', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
    letter-spacing: .25em;
    text-align: center;
    text-transform: uppercase;
    color: #111827;
    transition: border-color .15s;
    box-sizing: border-box;
}

.code-input:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79,70,229,.1);
}

.code-input::placeholder {
    color: #d1d5db;
    letter-spacing: .1em;
    font-weight: 400;
    font-size: 1rem;
}

.error { color: #dc2626; font-size: .8rem; margin-top: 6px; }

.btn-join {
    width: 100%;
    padding: 1rem;
    background: #4f46e5;
    color: white;
    border: none;
    border-radius: 12px;
    font-family: 'Sora', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 1.5rem;
    transition: background .15s;
}

.btn-join:hover { background: #4338ca; }

.back-link {
    display: block;
    text-align: center;
    margin-top: 1.25rem;
    color: #6b7280;
    font-size: .85rem;
    text-decoration: none;
}

.back-link:hover { color: #374151; }

.teacher-list { margin-top: .75rem; }

.teacher-row {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .875rem 1rem;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    margin-bottom: .5rem;
    background: #f9fafb;
}

.avatar {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: .9rem;
    flex-shrink: 0;
}

.t-name  { font-weight: 600; font-size: .88rem; color: #111827; }
.t-email { font-size: .75rem; color: #9ca3af; }
</style>

<div class="wrap">

    <?php if(session('success')): ?>
        <div style="margin-bottom:1.5rem;padding:1rem;background:#dcfce7;border:1px solid #bbf7d0;
                    color:#166534;border-radius:12px;font-size:.9rem;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="card">

        <div class="icon">🎓</div>
        <div class="title">Enter Teacher Code</div>
        <div class="sub">
            Ask your teacher for their 6-character personal code.
            Once entered, you'll appear in their student list and
            they can assign you to groups and projects.
        </div>

        <form method="POST" action="<?php echo e(route('student.teacher.join.store')); ?>">
            <?php echo csrf_field(); ?>

            <label class="label" for="teacher_code">Teacher Code</label>

            <input type="text"
                   id="teacher_code"
                   name="teacher_code"
                   class="code-input"
                   placeholder="ABC123"
                   maxlength="6"
                   value="<?php echo e(old('teacher_code')); ?>"
                   autocomplete="off"
                   autofocus
                   oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g,'')">

            <?php $__errorArgs = ['teacher_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error">⚠️ <?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <button type="submit" class="btn-join">
                ✅ Register with Teacher
            </button>

        </form>

        <a href="<?php echo e(route('student.dashboard')); ?>" class="back-link">← Back to Dashboard</a>

    </div>

    
    <?php if($myTeachers->isNotEmpty()): ?>
    <div class="card">
        <div style="font-weight:700;margin-bottom:1rem;">👩‍🏫 My Teachers</div>
        <div class="teacher-list">
            <?php $__currentLoopData = $myTeachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="teacher-row">
                    <div class="avatar"><?php echo e(strtoupper(substr($teacher->name, 0, 1))); ?></div>
                    <div>
                        <div class="t-name"><?php echo e($teacher->name); ?></div>
                        <div class="t-email"><?php echo e($teacher->email); ?></div>
                    </div>
                    <div style="margin-left:auto;">
                        <span style="background:#dcfce7;color:#166534;padding:.3rem .7rem;
                                     border-radius:999px;font-size:.72rem;font-weight:700;">
                            ✅ Registered
                        </span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/teacher/join.blade.php ENDPATH**/ ?>