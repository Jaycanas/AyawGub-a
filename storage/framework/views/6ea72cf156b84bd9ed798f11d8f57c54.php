<?php $__env->startSection('content'); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.wrap {
    font-family: 'Sora', sans-serif;
    max-width: 900px;
    margin: auto;
    padding: 2rem;
}

.card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.03);
}

.header {
    padding: 1.4rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 700;
    font-size: 1.25rem;
}

.body {
    padding: 1.5rem;
}

.field {
    margin-bottom: 1.25rem;
}

label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 7px;
    color: #374151;
}

input,
textarea,
select {
    width: 100%;
    padding: 0.85rem;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    font-size: 0.9rem;
    transition: 0.2s ease;
    box-sizing: border-box;
}

input:focus,
textarea:focus,
select:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
}

textarea {
    resize: vertical;
}

.file-box {
    border: 2px dashed #d1d5db;
    padding: 1rem;
    border-radius: 12px;
    background: #f9fafb;
}

.file-help {
    margin-top: 8px;
    font-size: 0.75rem;
    color: #6b7280;
}

.btn {
    padding: 0.85rem 1.4rem;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
    transition: 0.2s ease;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover {
    background: #4338ca;
}

.btn-add {
    background: #eef2ff;
    color: #4338ca;
    margin-top: .5rem;
}

.btn-add:hover {
    background: #dbeafe;
}

.remove-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #fee2e2;
    color: #991b1b;
    border: none;
    border-radius: 8px;
    padding: .35rem .6rem;
    cursor: pointer;
}

.error-box {
    background: #fee2e2;
    color: #991b1b;
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}

.error-box ul {
    margin: 0;
    padding-left: 1.2rem;
}

.task-card {
    border: 1px solid #e5e7eb;
    padding: 1rem;
    border-radius: 14px;
    margin-bottom: 1rem;
    background: #f9fafb;
    position: relative;
}
</style>

<div class="wrap">

    <div class="card">

        <div class="header">
            ➕ Create New Project
        </div>

        <div class="body">

            
            <?php if($errors->any()): ?>
                <div class="error-box">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action="<?php echo e(route('teacher.projects.store')); ?>"
                enctype="multipart/form-data"
            >
                <?php echo csrf_field(); ?>

                
                <div class="field">
                    <label>Project Title</label>

                    <input
                        type="text"
                        name="title"
                        value="<?php echo e(old('title')); ?>"
                        required
                    >
                </div>

                
                <div class="field">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        required
                    ><?php echo e(old('description')); ?></textarea>
                </div>

                
                <div class="field">

                    <label>Instruction File</label>

                    <div class="file-box">

                        <input
                            type="file"
                            name="instruction_file"
                        >

                        <div class="file-help">
                            Upload PDF, DOCX, PPT, ZIP, Images or any project instructions.
                            Maximum file size: 20MB
                        </div>

                    </div>
                </div>

                
                <div class="field">
                    <label>Max Score</label>

                    <input
                        type="number"
                        name="max_score"
                        min="1"
                        max="1000"
                        value="<?php echo e(old('max_score')); ?>"
                        required
                    >
                </div>

                
                <div class="field">

                    <label>Assign to Group</label>

                    <select
                        name="group_id"
                        id="groupSelect"
                        required
                    >
                        <option value="">
                            -- Select Group --
                        </option>

                        <?php $__currentLoopData = auth()->user()->groups()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <option
                                value="<?php echo e($group->id); ?>"
                                <?php echo e(old('group_id') == $group->id ? 'selected' : ''); ?>

                            >
                                <?php echo e($group->name); ?>

                            </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="field">

                    <label>Start Date</label>

                    <input
                        type="datetime-local"
                        name="start_date"
                        value="<?php echo e(old('start_date')); ?>"
                        required
                    >
                </div>

                
                <div class="field">

                    <label>Due Date</label>

                    <input
                        type="datetime-local"
                        name="due_date"
                        value="<?php echo e(old('due_date')); ?>"
                        required
                    >
                </div>

                
                <div class="field">

                    <label>Status</label>

                    <select
                        name="status"
                        required
                    >
                        <option
                            value="draft"
                            <?php echo e(old('status', 'draft') == 'draft' ? 'selected' : ''); ?>

                        >
                            Draft
                        </option>

                        <option
                            value="published"
                            <?php echo e(old('status') == 'published' ? 'selected' : ''); ?>

                        >
                            Published
                        </option>

                        <option
                            value="ongoing"
                            <?php echo e(old('status') == 'ongoing' ? 'selected' : ''); ?>

                        >
                            Ongoing
                        </option>

                        <option
                            value="completed"
                            <?php echo e(old('status') == 'completed' ? 'selected' : ''); ?>

                        >
                            Completed
                        </option>

                    </select>
                </div>

                
                <hr style="margin:2rem 0;border:none;border-top:1px solid #e5e7eb;">

                <div class="field">

                    <label style="font-size:1rem;font-weight:700;">
                        📋 Assign Tasks
                    </label>

                    <div id="task-wrapper">

                        
                        <div class="task-card">

                            <div class="field">
                                <label>Task Title</label>

                                <input
                                    type="text"
                                    name="tasks[0][title]"
                                    placeholder="Enter task title"
                                >
                            </div>

                            <div class="field">
                                <label>Task Description</label>

                                <textarea
                                    name="tasks[0][description]"
                                    rows="3"
                                    placeholder="Enter task details"
                                ></textarea>
                            </div>

                            <div class="field">
                                <label>Task Due Date</label>

                                <input
                                    type="datetime-local"
                                    name="tasks[0][due_date]"
                                >
                            </div>

                        </div>

                    </div>

                    
                    <button
                        type="button"
                        class="btn btn-add"
                        id="add-task-btn"
                    >
                        ➕ Add Another Task
                    </button>

                </div>

                
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    🚀 Create Project
                </button>

            </form>

        </div>
    </div>
</div>

<script>
let taskIndex = 1;

document.getElementById('add-task-btn').addEventListener('click', function () {

    const wrapper = document.getElementById('task-wrapper');

    const taskHTML = `
        <div class="task-card">

            <button
                type="button"
                class="remove-btn"
                onclick="this.parentElement.remove()"
            >
                ✕
            </button>

            <div class="field">
                <label>Task Title</label>

                <input
                    type="text"
                    name="tasks[${taskIndex}][title]"
                    placeholder="Enter task title"
                >
            </div>

            <div class="field">
                <label>Task Description</label>

                <textarea
                    name="tasks[${taskIndex}][description]"
                    rows="3"
                    placeholder="Enter task details"
                ></textarea>
            </div>

            <div class="field">
                <label>Task Due Date</label>

                <input
                    type="datetime-local"
                    name="tasks[${taskIndex}][due_date]"
                >
            </div>

        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', taskHTML);

    taskIndex++;
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/teacher/projects/create_project.blade.php ENDPATH**/ ?>