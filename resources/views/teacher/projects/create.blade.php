@extends('layouts.app')

@section('content')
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

            {{-- ERRORS --}}
            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('teacher.projects.store') }}"
                enctype="multipart/form-data"
            >
                @csrf

                {{-- TITLE --}}
                <div class="field">
                    <label>Project Title</label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                    >
                </div>

                {{-- DESCRIPTION --}}
                <div class="field">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                {{-- INSTRUCTION FILE / LINK --}}
                <div class="field">

                    <label>Instruction File <span style="color:#9ca3af;font-weight:400;">(optional)</span></label>

                    {{-- TAB SWITCHER --}}
                    <div style="display:flex;gap:0;margin-bottom:.75rem;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;width:fit-content;">
                        <button type="button" id="tab-file-create"
                                onclick="switchTab('create','file')"
                                style="padding:.5rem 1.1rem;font-size:.82rem;font-weight:600;border:none;cursor:pointer;background:#4f46e5;color:white;">
                            📎 Upload File
                        </button>
                        <button type="button" id="tab-link-create"
                                onclick="switchTab('create','link')"
                                style="padding:.5rem 1.1rem;font-size:.82rem;font-weight:600;border:none;cursor:pointer;background:white;color:#6b7280;">
                            🔗 Paste Link
                        </button>
                    </div>

                    {{-- FILE UPLOAD --}}
                    <div id="panel-file-create">
                        <div class="file-box">
                            <input type="file" name="instruction_file">
                            <div class="file-help">
                                Upload PDF, DOCX, PPT, ZIP, Images or any project instructions. Maximum file size: 20MB
                            </div>
                        </div>
                    </div>

                    {{-- LINK INPUT --}}
                    <div id="panel-link-create" style="display:none;">
                        <input type="url"
                               name="instruction_link"
                               placeholder="https://drive.google.com/... or any URL"
                               value="{{ old('instruction_link') }}"
                               style="width:100%;padding:.75rem 1rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.9rem;box-sizing:border-box;">
                        <div class="file-help" style="margin-top:6px;">
                            Paste a Google Drive, Dropbox, OneDrive link, or any URL.
                        </div>
                    </div>

                </div>

                {{-- MAX SCORE --}}
                <div class="field">
                    <label>Max Score</label>

                    <input
                        type="number"
                        name="max_score"
                        min="1"
                        max="1000"
                        value="{{ old('max_score') }}"
                        required
                    >
                </div>

                {{-- GROUP --}}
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

                        @foreach(auth()->user()->groups()->get() as $group)

                            <option
                                value="{{ $group->id }}"
                                {{ old('group_id') == $group->id ? 'selected' : '' }}
                            >
                                {{ $group->name }}
                            </option>

                        @endforeach
                    </select>
                </div>

                {{-- START DATE --}}
                <div class="field">

                    <label>Start Date</label>

                    <input
                        type="datetime-local"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        required
                    >
                </div>

                {{-- DUE DATE --}}
                <div class="field">

                    <label>Due Date</label>

                    <input
                        type="datetime-local"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        required
                    >
                </div>

                {{-- STATUS --}}
                <div class="field">

                    <label>Status</label>

                    <select
                        name="status"
                        required
                    >
                        <option
                            value="draft"
                            {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}
                        >
                            Draft
                        </option>

                        <option
                            value="published"
                            {{ old('status') == 'published' ? 'selected' : '' }}
                        >
                            Published
                        </option>

                        <option
                            value="ongoing"
                            {{ old('status') == 'ongoing' ? 'selected' : '' }}
                        >
                            Ongoing
                        </option>

                        <option
                            value="completed"
                            {{ old('status') == 'completed' ? 'selected' : '' }}
                        >
                            Completed
                        </option>

                    </select>
                </div>

                {{-- TASKS SECTION --}}
                <hr style="margin:2rem 0;border:none;border-top:1px solid #e5e7eb;">

                <div class="field">

                    <label style="font-size:1rem;font-weight:700;">
                        📋 Assign Tasks
                    </label>

                    <div id="task-wrapper">

                        {{-- FIRST TASK --}}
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
                                <input type="datetime-local" name="tasks[0][due_date]">
                            </div>

                            <div class="field">
                                <label>Max Points
                                    <span style="color:#9ca3af;font-weight:400;">(default: 100)</span>
                                </label>
                                <input type="number"
                                       name="tasks[0][max_points]"
                                       min="1"
                                       max="10000"
                                       placeholder="100"
                                       value="{{ old('tasks.0.max_points', 100) }}"
                                       style="width:100%;">
                            </div>

                        </div>

                    </div>

                    {{-- ADD TASK BUTTON --}}
                    <button
                        type="button"
                        class="btn btn-add"
                        id="add-task-btn"
                    >
                        ➕ Add Another Task
                    </button>

                </div>

                {{-- BUTTON --}}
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

            <div class="field">
                <label>Max Points <span style="color:#9ca3af;font-weight:400;">(default: 100)</span></label>
                <input type="number"
                       name="tasks[${taskIndex}][max_points]"
                       min="1"
                       max="10000"
                       placeholder="100"
                       value="100"
                       style="width:100%;">
            </div>

        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', taskHTML);

    taskIndex++;
});
</script>


<script>
function switchTab(form, tab) {
    var filePanel  = document.getElementById('panel-file-' + form);
    var linkPanel  = document.getElementById('panel-link-' + form);
    var fileBtn    = document.getElementById('tab-file-' + form);
    var linkBtn    = document.getElementById('tab-link-' + form);

    if (tab === 'file') {
        filePanel.style.display = 'block';
        linkPanel.style.display = 'none';
        fileBtn.style.background = '#4f46e5';
        fileBtn.style.color      = 'white';
        linkBtn.style.background = 'white';
        linkBtn.style.color      = '#6b7280';
    } else {
        filePanel.style.display = 'none';
        linkPanel.style.display = 'block';
        linkBtn.style.background = '#4f46e5';
        linkBtn.style.color      = 'white';
        fileBtn.style.background = 'white';
        fileBtn.style.color      = '#6b7280';
    }
}
</script>
@endsection