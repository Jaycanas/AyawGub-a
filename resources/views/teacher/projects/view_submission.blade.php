@extends('layouts.app')

@section('content')

<style>
.wrap{
    max-width:900px;
    margin:auto;
    padding:2rem;
    font-family:'Sora',sans-serif;
}

.card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:2rem;
    margin-bottom:1.5rem;
}

.title{
    font-size:1.4rem;
    font-weight:700;
    margin-bottom:1rem;
    color:#111827;
}

.label{
    font-size:.8rem;
    color:#6b7280;
    margin-bottom:5px;
}

.value{
    font-size:.95rem;
    color:#111827;
    font-weight:600;
}

.section{
    margin-bottom:1.5rem;
}

.btn{
    display:inline-block;
    padding:.8rem 1.2rem;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

.btn-primary{
    background:#4f46e5;
    color:white;
}

.btn-outline{
    border:1px solid #d1d5db;
    color:#374151;
}

textarea,
input{
    width:100%;
    border:1px solid #d1d5db;
    border-radius:10px;
    padding:.8rem;
    font-family:inherit;
}

.grade-box{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:1rem;
}

@media(max-width:768px){

    .grade-box{
        grid-template-columns:1fr;
    }

}
</style>

<div class="wrap">

    <div class="card">

        <div class="title">
            📄 Student Submission
        </div>

        <div class="section">
            <div class="label">Student</div>
            <div class="value">
                {{ $submission->student->name ?? 'Unknown' }}
            </div>
        </div>

        <div class="section">
            <div class="label">Task</div>
            <div class="value">
                {{ $submission->task->title ?? 'General Submission' }}
            </div>
        </div>

        <div class="section">
            <div class="label">Submitted At</div>
            <div class="value">
                {{ $submission->submitted_at
                    ? $submission->submitted_at->format('M d, Y h:i A')
                    : '—'
                }}
            </div>
        </div>

        <div class="section">
            <div class="label">Content</div>

            <div style="padding:1rem;border:1px solid #e5e7eb;border-radius:12px;background:#fafafa;white-space:pre-wrap;">
                {{ $submission->content ?: 'No written content submitted.' }}
            </div>
        </div>

        <div class="section">
            <div class="label">Attached File</div>

            @if($submission->file_path)

                <a href="{{ asset('storage/' . $submission->file_path) }}"
                   target="_blank"
                   class="btn btn-primary">

                    📎 Open File

                </a>

            @else

                <div class="value">
                    No file uploaded.
                </div>

            @endif
        </div>

    </div>

    <div class="card">

        <div class="title">
            📝 Grade Submission
        </div>

        <form method="POST"
              action="{{ route('teacher.grades.store', [$project->id, $submission->student_id]) }}">

            @csrf

            <input type="hidden"
                   name="submission_id"
                   value="{{ $submission->id }}">

            <div class="grade-box">

                <div class="section">

                    <div class="label">
                        Score
                    </div>

                    <input type="number"
                           name="score"
                           min="0"
                           max="{{ $project->max_score }}"
                           value="{{ $submission->score ?? 0 }}"
                           required>

                </div>

                <div class="section">

                    <div class="label">
                        Status
                    </div>

                    <input type="text"
                           value="graded"
                           disabled>

                </div>

            </div>

            <div class="section">

                <div class="label">
                    Feedback
                </div>

                <textarea name="feedback"
                          rows="5">{{ $submission->feedback }}</textarea>

            </div>

            <div style="display:flex;gap:10px;">

                <button type="submit"
                        class="btn btn-primary">

                    ✅ Save Grade

                </button>

                <a href="{{ route('teacher.projects.show', $project->id) }}"
                   class="btn btn-outline">

                    ← Back

                </a>

            </div>

        </form>

    </div>

</div>

@endsection