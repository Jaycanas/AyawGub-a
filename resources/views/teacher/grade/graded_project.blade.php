@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

*{
    font-family:'Sora',sans-serif;
}

.page-wrap{
    max-width:1200px;
    margin:auto;
    padding:2rem;
}

.panel{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    overflow:hidden;
}

.panel-header{
    padding:1.2rem 1.5rem;
    border-bottom:1px solid #e5e7eb;
    font-weight:700;
    font-size:18px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f9fafb;
    text-align:left;
    padding:1rem;
    font-size:12px;
    color:#9ca3af;
    text-transform:uppercase;
}

td{
    padding:1rem;
    border-top:1px solid #f3f4f6;
}

.grade-badge{
    background:#dcfce7;
    color:#166534;
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-block;
}

.score-pill{
    background:#eef2ff;
    color:#4338ca;
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.btn-view{
    background:#111827;
    color:#fff;
    text-decoration:none;
    padding:.65rem 1rem;
    border-radius:10px;
    font-size:13px;
    font-weight:600;
}

.empty-box{
    padding:4rem;
    text-align:center;
}

.pagination-wrap{
    margin-top:2rem;
}
</style>

<div class="page-wrap">

    <div style="margin-bottom:1.5rem;">

        <h2 style="font-size:1.8rem;font-weight:700;">
            ✅ Graded Projects
        </h2>

        <p style="color:#6b7280;">
            View all graded student submissions
        </p>

    </div>

    <div class="panel">

        <div class="panel-header">
            ✅ Recently Graded
        </div>

        @if($gradedSubmissions->count())

            <table>

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Project</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($gradedSubmissions as $submission)

                        @php

                            $assignment = DB::table('project_student')
                                ->where('project_id', $submission->project_id)
                                ->where('student_id', $submission->student_id)
                                ->first();

                            $score = $assignment->score ?? 0;

                        @endphp

                        <tr>

                            <td>
                                {{ $submission->student->name ?? 'Unknown' }}
                            </td>

                            <td>
                                {{ $submission->project->title ?? 'Untitled' }}
                            </td>

                            <td>

                                <span class="score-pill">

                                    {{ $score }}

                                    /

                                    {{ $submission->project->max_score ?? 0 }}

                                </span>

                            </td>

                            <td>

                                <span class="grade-badge">
                                    GRADED
                                </span>

                            </td>

                            <td>

                                <a href="{{ route('teacher.projects.show',$submission->project_id) }}"
                                   class="btn-view">

                                    👁 View

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty-box">

                <div style="font-size:60px;">
                    📄
                </div>

                <h3>
                    No graded submissions yet
                </h3>

                <p style="color:#6b7280;">
                    Graded student work will appear here.
                </p>

            </div>

        @endif

    </div>

    <div class="pagination-wrap">
        {{ $gradedSubmissions->links() }}
    </div>

</div>

@endsection