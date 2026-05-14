<?php $__env->startSection('title', 'My Groups'); ?>

<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.pms-page{
    font-family:'Sora',sans-serif;
    padding:1.5rem;
    max-width:1200px;
    margin:0 auto;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:1.75rem;
    padding-bottom:1.25rem;
    border-bottom:1px solid #e5e7eb;
}

.page-title{
    font-size:1.4rem;
    font-weight:700;
    color:#111827;
}

.page-subtitle{
    font-size:.85rem;
    color:#6b7280;
}

.btn-primary{
    padding:.7rem 1.2rem;
    background:#4f46e5;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:.85rem;
    font-weight:600;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}

.btn-primary:hover{ opacity:.9; color:#fff; }

.btn-outline{
    padding:.55rem 1rem;
    background:#fff;
    color:#374151;
    border:1px solid #d1d5db;
    border-radius:8px;
    text-decoration:none;
    font-size:.8rem;
    font-weight:600;
    cursor:pointer;
    display:inline-block;
}

.btn-danger{
    padding:.55rem 1rem;
    background:#fee2e2;
    color:#dc2626;
    border:none;
    border-radius:8px;
    font-size:.8rem;
    font-weight:600;
    cursor:pointer;
}

.groups-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
    gap:1.2rem;
}

.group-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
    padding:1.4rem;
}

.group-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:1rem;
}

.group-icon{
    width:46px;
    height:46px;
    border-radius:12px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.badge{
    background:#dcfce7;
    color:#166534;
    padding:4px 10px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    height:fit-content;
}

.group-name{ font-size:1rem; font-weight:700; margin-bottom:6px; }
.group-desc{ font-size:.82rem; color:#6b7280; margin-bottom:1rem; line-height:1.5; }

.group-stats{
    display:flex;
    gap:1rem;
    background:#f9fafb;
    border-radius:10px;
    padding:.9rem;
    margin-bottom:1rem;
}

.stat{ flex:1; text-align:center; }
.stat-value{ font-size:1.1rem; font-weight:700; }
.stat-label{ font-size:.72rem; color:#9ca3af; }

.group-actions{ display:flex; gap:.5rem; flex-wrap:wrap; }

.empty-state{
    background:#fff;
    border:1px dashed #d1d5db;
    border-radius:16px;
    padding:4rem 2rem;
    text-align:center;
    grid-column:1/-1;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
    padding:1rem;
    border-radius:10px;
    margin-bottom:1rem;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    padding:1rem;
    border-radius:10px;
    margin-bottom:1rem;
}

/* ── MODAL ── */
#createGroupModal {
    display: none;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.55);
    z-index: 99999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

#createGroupModal.open {
    display: flex !important;
}

.modal-box {
    background: #fff;
    width: 100%;
    max-width: 560px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    max-height: 90vh;
    overflow-y: auto;
}

.modal-head {
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 1;
}

.modal-head-title { font-weight: 700; font-size: 1rem; }

.modal-close-btn {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    line-height: 1;
    color: #6b7280;
    padding: 0 4px;
}

.modal-close-btn:hover { color: #111; }

.modal-body { padding: 1.5rem; }

.form-group { margin-bottom: 1rem; }

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: .85rem;
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    padding: .7rem 1rem;
    font-size: .9rem;
    font-family: 'Sora', sans-serif;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,.15);
}

.student-checklist {
    border: 1px solid #d1d5db;
    border-radius: 10px;
    max-height: 200px;
    overflow-y: auto;
}

.student-check-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: .75rem 1rem;
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
}

.student-check-item:last-child { border-bottom: none; }
.student-check-item:hover { background: #f9fafb; }

.modal-foot {
    display: flex;
    justify-content: flex-end;
    gap: .7rem;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #f3f4f6;
}
</style>

<div class="pms-page">

    <div class="page-header">
        <div>
            <div class="page-title">👥 My Groups</div>
            <div class="page-subtitle">Organize your students into groups</div>
        </div>

        
        <button class="btn-primary" id="openCreateModal">+ New Group</button>
    </div>

    <?php if(session('success')): ?>
        <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert-error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="groups-grid">

        <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="group-card">

                <div class="group-header">
                    <div class="group-icon">👥</div>
                    <span class="badge">ACTIVE</span>
                </div>

                <div class="group-name"><?php echo e($group->name); ?></div>

                <div class="group-desc">
                    <?php echo e($group->description ?: 'No description available.'); ?>

                </div>

                <div class="group-stats">
                    <div class="stat">
                        <div class="stat-value"><?php echo e($group->students->count()); ?></div>
                        <div class="stat-label">Students</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value"><?php echo e($group->projects()->count()); ?></div>
                        <div class="stat-label">Projects</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value"><?php echo e($group->created_at->format('M d')); ?></div>
                        <div class="stat-label">Created</div>
                    </div>
                </div>

                <div class="group-actions">
                    <a href="<?php echo e(route('teacher.groups.show', $group->id)); ?>" class="btn-outline">👁 View</a>
                    <a href="<?php echo e(route('teacher.groups.edit', $group->id)); ?>" class="btn-outline">✏️ Edit</a>
                    <form method="POST"
                          action="<?php echo e(route('teacher.groups.destroy', $group->id)); ?>"
                          onsubmit="return confirm('Delete this group?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-danger">🗑 Delete</button>
                    </form>
                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="empty-state">
                <div style="font-size:60px;">👥</div>
                <h3>No groups yet</h3>
                <p>Create your first student group.</p>
                <button class="btn-primary" id="openCreateModal2">+ Create Group</button>
            </div>

        <?php endif; ?>

    </div>

</div>


<div id="createGroupModal">
    <div class="modal-box" id="createGroupModalBox">

        <div class="modal-head">
            <div class="modal-head-title">👥 Create New Group</div>
            <button type="button" class="modal-close-btn" id="closeModalBtn">×</button>
        </div>

        <div class="modal-body">

            <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:.75rem 1rem;border-radius:8px;font-size:.82rem;margin-bottom:1rem;">
                <strong>Please fix the following:</strong>
                <ul style="margin:.4rem 0 0;padding-left:1.2rem;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($e); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('teacher.groups.store')); ?>" id="createGroupForm">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label>Group Name <span style="color:#ef4444;">*</span></label>
                    <input type="text"
                           name="name"
                           id="groupNameInput"
                           value="<?php echo e(old('name')); ?>"
                           placeholder="e.g. BSIT 3A — Group Alpha"
                           required>
                </div>

                <div class="form-group">
                    <label>Description <span style="color:#9ca3af;font-weight:400;">(optional)</span></label>
                    <textarea name="description"
                              rows="2"
                              placeholder="Brief description of this group..."><?php echo e(old('description')); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Add Students <span style="color:#9ca3af;font-weight:400;">(optional — you can add later)</span></label>

                    <?php
                        $allStudents = \App\Models\User::where('role', 'student')->orderBy('name')->get();
                    ?>

                    <?php if($allStudents->isEmpty()): ?>
                        <div style="padding:.85rem;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;color:#9ca3af;font-size:.82rem;text-align:center;">
                            No students registered yet.
                        </div>
                    <?php else: ?>
                        <input type="text"
                               id="studentSearchInput"
                               placeholder="🔍 Search by name or ID..."
                               style="margin-bottom:8px;"
                               oninput="filterStudents(this.value)">

                        <div class="student-checklist" id="studentList">
                            <?php $__currentLoopData = $allStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="student-check-item"
                                   data-name="<?php echo e(strtolower($s->name)); ?>"
                                   data-sid="<?php echo e(strtolower($s->student_id ?? '')); ?>">
                                <input type="checkbox"
                                       name="students[]"
                                       value="<?php echo e($s->id); ?>"
                                       style="accent-color:#4f46e5;flex-shrink:0;"
                                       <?php echo e(in_array($s->id, old('students', [])) ? 'checked' : ''); ?>>
                                <div>
                                    <div style="font-weight:600;font-size:.85rem;"><?php echo e($s->name); ?></div>
                                    <div style="font-size:.72rem;color:#9ca3af;">
                                        ID: <?php echo e($s->student_id ?? '—'); ?> &nbsp;·&nbsp; <?php echo e($s->department ?? 'No course'); ?>

                                    </div>
                                </div>
                            </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div style="font-size:.72rem;color:#9ca3af;margin-top:5px;">
                            <?php echo e($allStudents->count()); ?> student(s) available
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn-outline" id="cancelModalBtn">Cancel</button>
                    <button type="submit" class="btn-primary">✅ Create Group</button>
                </div>

            </form>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
(function () {
    var modal    = document.getElementById('createGroupModal');
    var modalBox = document.getElementById('createGroupModalBox');

    function openModal() {
        modal.style.display = 'flex';
        // Prevent body scroll while modal is open
        document.body.style.overflow = 'hidden';
        // Focus name field
        setTimeout(function () {
            var f = document.getElementById('groupNameInput');
            if (f) f.focus();
        }, 80);
    }

    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    // Open buttons
    var btn1 = document.getElementById('openCreateModal');
    var btn2 = document.getElementById('openCreateModal2');
    if (btn1) btn1.addEventListener('click', function(e){ e.stopPropagation(); openModal(); });
    if (btn2) btn2.addEventListener('click', function(e){ e.stopPropagation(); openModal(); });

    // Close buttons
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelModalBtn').addEventListener('click', closeModal);

    // Click backdrop to close
    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });

    // Escape key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    // Student search filter
    window.filterStudents = function(q) {
        q = q.toLowerCase().trim();
        document.querySelectorAll('#studentList .student-check-item').forEach(function(item) {
            var match = !q
                || item.dataset.name.includes(q)
                || item.dataset.sid.includes(q);
            item.style.display = match ? '' : 'none';
        });
    };

    // Auto-reopen modal if there were validation errors on POST
    <?php if($errors->any()): ?>
    openModal();
    <?php endif; ?>

})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/group/index_group.blade.php ENDPATH**/ ?>