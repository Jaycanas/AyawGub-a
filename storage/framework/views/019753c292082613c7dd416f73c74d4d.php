

<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.join-wrap {
    font-family: 'Sora', sans-serif;
    max-width: 480px;
    margin: 4rem auto;
    padding: 1.5rem;
}

.join-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: 0 10px 40px rgba(0,0,0,.06);
}

.join-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
}

.join-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.5rem;
}

.join-sub {
    color: #6b7280;
    font-size: 0.9rem;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.form-label {
    display: block;
    font-size: 0.82rem;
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
    letter-spacing: 0.25em;
    text-align: center;
    text-transform: uppercase;
    color: #111827;
    transition: border-color 0.15s;
    box-sizing: border-box;
}

.code-input:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
}

.code-input::placeholder {
    color: #d1d5db;
    letter-spacing: 0.15em;
    font-weight: 400;
    font-size: 1rem;
}

.error-msg {
    color: #dc2626;
    font-size: 0.8rem;
    margin-top: 6px;
}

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
    transition: background 0.15s;
}

.btn-join:hover { background: #4338ca; }

.back-link {
    display: block;
    text-align: center;
    margin-top: 1.25rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
}

.back-link:hover { color: #374151; }

.how-it-works {
    margin-top: 2rem;
    padding: 1.25rem;
    background: #f9fafb;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.how-title {
    font-size: 0.78rem;
    font-weight: 700;
    color: #374151;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 0.75rem;
}

.how-step {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 0.6rem;
    font-size: 0.83rem;
    color: #6b7280;
    line-height: 1.5;
}

.how-num {
    width: 20px;
    height: 20px;
    background: #4f46e5;
    color: white;
    border-radius: 50%;
    font-size: 0.7rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}
</style>

<div class="join-wrap">

    <?php if(session('success')): ?>
        <div style="margin-bottom:1.5rem;padding:1rem;background:#dcfce7;border:1px solid #bbf7d0;color:#166534;border-radius:12px;font-size:.9rem;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="join-card">

        <div class="join-icon">🔑</div>

        <div class="join-title">Join a Group</div>

        <div class="join-sub">
            Enter the 6-character code your teacher gave you to join their group and access assigned projects.
        </div>

        <form method="POST" action="<?php echo e(route('student.groups.join.store')); ?>">
            <?php echo csrf_field(); ?>

            <label class="form-label" for="join_code">
                Group Join Code
            </label>

            <input type="text"
                   id="join_code"
                   name="join_code"
                   class="code-input"
                   placeholder="ABC123"
                   maxlength="6"
                   value="<?php echo e(old('join_code')); ?>"
                   autocomplete="off"
                   autofocus
                   oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g,'')">

            <?php $__errorArgs = ['join_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-msg">⚠️ <?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <button type="submit" class="btn-join">
                🚀 Join Group
            </button>

        </form>

        <a href="<?php echo e(route('student.dashboard')); ?>" class="back-link">
            ← Back to Dashboard
        </a>

        <div class="how-it-works">
            <div class="how-title">How it works</div>
            <div class="how-step">
                <div class="how-num">1</div>
                <span>Your teacher creates a group and shares the 6-character join code with the class.</span>
            </div>
            <div class="how-step">
                <div class="how-num">2</div>
                <span>Enter the code above — it's case-insensitive.</span>
            </div>
            <div class="how-step">
                <div class="how-num">3</div>
                <span>You're instantly added to the group and all its assigned projects appear in your dashboard.</span>
            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/group/join.blade.php ENDPATH**/ ?>