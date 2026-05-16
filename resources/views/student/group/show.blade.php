@extends('layouts.app')


<link rel="stylesheet" href="{{ asset('assets/css/pages/student-group-show.css') }}">
@section('content')
<div class="page">

    <a href="{{ route('student.projects.index') }}"
       style="display:inline-block;margin-bottom:1rem;color:#374151;text-decoration:none;">
        ← Back
    </a>

    <div class="card">

        <!-- TITLE -->
        <div class="title">
            {{ $project->title }}
        </div>

        <!-- META -->
        <div class="meta">
            Teacher:
            {{ $project->teacher->name ?? 'Teacher' }}

            ·

            Due:
            {{ \Carbon\Carbon::parse($project->due_date)->format('M d, Y') }}
        </div>

        <!-- DESCRIPTION -->
        <div class="section">

            <div class="section-title">
                📌 Project Description
            </div>

            <div class="box">
                {{ $project->description }}
            </div>

        </div>

        <!-- REQUIREMENTS -->
        <div class="section">

            <div class="section-title">
                📝 Instructions
            </div>

            <div class="box">

                @if($project->requirements)
                    <div style="margin-bottom:1rem;">{{ $project->requirements }}</div>
                @else
                    <div style="margin-bottom:{{ $project->instruction_file ? '1rem' : '0' }};color:#6b7280;">
                        Follow teacher instructions carefully.
                    </div>
                @endif

                @if($project->instruction_file)
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                flex-wrap:wrap;gap:.75rem;padding:1rem;
                                background:#f5f3ff;border:1px solid #c7d2fe;
                                border-radius:10px;margin-top:.5rem;">
                        <div>
                            <div style="font-weight:700;color:#4338ca;margin-bottom:3px;">
                                📎 {{ $project->instruction_file_name ?? basename($project->instruction_file) }}
                            </div>
                            <div style="font-size:.75rem;color:#6b7280;">
                                @if($project->instruction_file_uploaded_at)
                                    Uploaded {{ \Carbon\Carbon::parse($project->instruction_file_uploaded_at)->format('M d, Y') }}
                                @else
                                    Uploaded by teacher
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ asset('storage/' . $project->instruction_file) }}"
                               target="_blank"
                               style="padding:.5rem 1rem;background:#eef2ff;color:#4338ca;
                                      border:1px solid #c7d2fe;border-radius:8px;
                                      text-decoration:none;font-size:.82rem;font-weight:600;">
                                👁 View
                            </a>
                            <a href="{{ asset('storage/' . $project->instruction_file) }}"
                               download="{{ $project->instruction_file_name ?? basename($project->instruction_file) }}"
                               style="padding:.5rem 1rem;background:#4f46e5;color:white;
                                      border-radius:8px;text-decoration:none;
                                      font-size:.82rem;font-weight:600;">
                                ⬇ Download
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>

        <!-- PROJECT TASKS -->
        <div class="section">

            <div class="section-title">
                📋 Assigned Tasks
            </div>

            @if($project->tasks && $project->tasks->count())

                <div class="tasks-wrap">

                    @foreach($project->tasks as $task)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | CHECK STUDENT SUBMISSION
                            |--------------------------------------------------------------------------
                            */

                            $taskSubmission = \App\Models\ProjectSubmission::where([
                                'project_id' => $project->id,
                                'task_id'    => $task->id,
                                'student_id' => auth()->id(),
                            ])->whereIn('status', [
                                'submitted',
                                'reviewed',
                                'graded'
                            ])->first();

                            $isCompleted = $taskSubmission ? true : false;

                        @endphp

                        <div class="task-card">

                            <div class="task-top">

                                <div>

                                    <div class="task-title">
                                        {{ $task->title }}
                                    </div>

                                    @if($task->description)

                                        <div class="task-desc">
                                            {{ $task->description }}
                                        </div>

                                    @endif

                                </div>

                                <div>

                                    <span class="status-pill
                                        {{ $isCompleted
                                            ? 'status-completed'
                                            : 'status-pending'
                                        }}">

                                        {{ $isCompleted ? 'Completed' : 'Pending' }}

                                    </span>

                                </div>

                            </div>

                            <!-- TASK META -->
                            <div class="task-meta">

                                @if($task->due_date)

                                    <div class="meta-pill">
                                        ⏰ Due:
                                        {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y h:i A') }}
                                    </div>

                                @endif

                                @if($taskSubmission && $taskSubmission->submitted_at)

                                    <div class="meta-pill"
                                         style="background:#dcfce7;color:#166534;">

                                        ✅ Submitted:
                                        {{ $taskSubmission->submitted_at->format('M d, Y h:i A') }}

                                    </div>

                                @endif

                            </div>

                            <!-- TASK ACTION -->
                            <div class="task-actions">

                                @if($taskSubmission)

                                    <button
                                        class="task-btn-closed"
                                        disabled>

                                        ✅ Task Closed

                                    </button>

                                @else

                                    <a
                                        href="{{ route('student.projects.submit', [$project->id, 'task' => $task->id]) }}"
                                        class="btn btn-primary"
                                    >
                                        📤 Submit Task
                                    </a>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-task">
                    No tasks assigned yet.
                </div>

            @endif

        </div>

        <!-- ATTACHED FILE -->
        @if($project->instruction_file)

        <div class="section">

            <div class="section-title">
                📎 Instruction File from Teacher
            </div>

            <div class="box"
                 style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">

                <div>

                    <div style="font-weight:600;color:#111827;margin-bottom:4px;">
                        📄 {{ $project->instruction_file_name ?? basename($project->instruction_file) }}
                    </div>

                    <div style="font-size:.78rem;color:#6b7280;">

                        @if($project->instruction_file_uploaded_at)

                            Uploaded
                            {{ \Carbon\Carbon::parse($project->instruction_file_uploaded_at)->format('M d, Y') }}

                        @else

                            Uploaded by teacher

                        @endif

                    </div>

                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap;">

                    <!-- VIEW -->
                    <a href="{{ asset('storage/' . $project->instruction_file) }}"
                       target="_blank"
                       class="btn"
                       style="background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;">
                        👁 View
                    </a>

                    <!-- DOWNLOAD -->
                    <a href="{{ asset('storage/' . $project->instruction_file) }}"
                       download="{{ $project->instruction_file_name ?? basename($project->instruction_file) }}"
                       class="btn btn-download">
                        ⬇ Download
                    </a>

                </div>

            </div>

        </div>

        @endif

    </div>

</div>

@endsection