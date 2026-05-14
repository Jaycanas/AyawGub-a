@extends('layouts.app')

@section('content')

<style>
.page{
    max-width:1400px;
    margin:auto;
    padding:2rem;
    font-family:'Sora',sans-serif;
}

.title{
    font-size:2rem;
    font-weight:700;
    margin-bottom:6px;
}

.subtitle{
    color:#6b7280;
    margin-bottom:2rem;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(340px,1fr));
    gap:1.5rem;
}

.card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
    overflow:hidden;
}

.body{
    padding:1.5rem;
}

.badge{
    display:inline-block;
    background:#dcfce7;
    color:#166534;
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    margin-bottom:1rem;
}

.name{
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:10px;
}

.desc{
    color:#6b7280;
    line-height:1.6;
    font-size:14px;
}

.stats{
    margin-top:1rem;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.pill{
    background:#eef2ff;
    color:#4338ca;
    padding:7px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.btn{
    display:inline-block;
    margin-top:1rem;
    padding:10px 16px;
    border-radius:10px;
    background:#111827;
    color:#fff;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.empty{
    background:#fff;
    border:1px dashed #d1d5db;
    padding:4rem;
    border-radius:16px;
    text-align:center;
}
</style>

<div class="page">

    <div class="title">
        ✅ Graded Projects
    </div>

    <div class="subtitle">
        Projects with graded student submissions
    </div>

    @if($gradedSubmissions->count())

        <div class="grid">

            @foreach($gradedSubmissions as $project)

                @php

                    $gradedCount = $project->assignments
                        ->where('pivot.assignment_status', 'graded')
                        ->count();

                @endphp

                <div class="card">

                    <div class="body">

                        <div class="badge">
                            GRADED
                        </div>

                        <div class="name">
                            {{ $project->title }}
                        </div>

                        <div class="desc">
                            {{ $project->description }}
                        </div>

                        <div class="stats">

                            <div class="pill">
                                👥 {{ $gradedCount }} Graded
                            </div>

                            <div class="pill">
                                🏆 {{ $project->max_score }} Max Score
                            </div>

                        </div>

                        <a href="{{ route('teacher.projects.show', $project->id) }}"
                           class="btn">

                            👁 View Project

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

        <div style="margin-top:2rem;">
            {{ $gradedSubmissions->links() }}
        </div>

    @else

        <div class="empty">

            <div style="font-size:60px;">
                📄
            </div>

            <h2>No graded projects yet</h2>

            <p style="color:#6b7280;">
                Once you grade student submissions,
                projects will appear here.
            </p>

        </div>

    @endif

</div>

@endsection