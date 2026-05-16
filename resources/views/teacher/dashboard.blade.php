@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.pms-dash{
    font-family:'Sora',sans-serif;
    padding:1.5rem;
    max-width:1400px;
    margin:auto;
}
.dash-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:2rem;
    padding-bottom:1rem;
    border-bottom:1px solid #e5e7eb;
}
.dash-greeting h2{ font-size:1.5rem; font-weight:700; }
.dash-greeting p{ color:#6b7280; font-size:.9rem; }
.role-pill{
    background:#eef2ff;
    color:#4f46e5;
    padding:.4rem 1rem;
    border-radius:999px;
    font-size:.75rem;
    font-weight:600;
}
.header-actions{ display:flex; gap:.75rem; }
.btn-primary,.btn-outline{
    padding:.65rem 1.2rem;
    border-radius:10px;
    text-decoration:none;
    font-size:.85rem;
    font-weight:600;
}
.btn-primary{ background:#4f46e5; color:white; }
.btn-outline{ border:1px solid #d1d5db; color:#374151; }
.stats-row{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:1rem;
    margin-bottom:2rem;
}
.stat-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:1.25rem;
}
.panel{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:14px;
    margin-bottom:1.5rem;
}
.panel-header{
    padding:1rem 1.5rem;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.panel-title{ font-weight:700; }
.panel-action{ color:#4f46e5; font-size:.85rem; text-decoration:none; }
table{ width:100%; border-collapse:collapse; }
th,td{ padding:1rem; border-top:1px solid #f3f4f6; font-size:.85rem; }
th{
    text-align:left;
    background:#f9fafb;
    color:#9ca3af;
    font-size:.75rem;
    text-transform:uppercase;
}
.action-btn{
    padding:.35rem .75rem;
    border:1px solid #e5e7eb;
    border-radius:8px;
    text-decoration:none;
    color:#374151;
    font-size:.75rem;
}
.action-btn:hover{ background:#f3f4f6; }
.badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}
.badge-success{ background:#dcfce7; color:#166534; }
.badge-warning{ background:#fef3c7; color:#92400e; }
</style>

<div class="pms-dash">

    {{-- HEADER --}}
    <div class="dash-header">
        <div class="dash-greeting">
            <h2>Good day, {{ Auth::user()->name }} 👋</h2>
            <p>Here's what's happening in your classroom</p>
        </div>
        <div class="header-actions">
            <span class="role-pill">🎓 Teacher</span>
            <span style="background:#eef2ff;border:1px solid #c7d2fe;padding:.4rem .9rem;
                         border-radius:999px;font-size:.75rem;font-weight:700;
                         letter-spacing:.15em;color:#4f46e5;font-family:monospace;
                         cursor:pointer;" onclick="copyTeacherCode()" title="Click to copy">
                🔑 {{ Auth::user()->teacher_code ?? 'N/A' }}
            </span>
            <a href="{{ route('teacher.students.index') }}" class="btn-outline">🧑‍🎓 My Students</a>
            <a href="{{ route('teacher.groups.create') }}" class="btn-outline">＋ New Group</a>
            <a href="{{ route('teacher.projects.create') }}" class="btn-primary">＋ New Project</a>
        </div>
    </div>

    {{-- STATS — all passed from controller, no inline queries --}}
    <div class="stats-row">

        <div class="stat-card">
            📁 <strong>{{ $totalProjects }}</strong> Projects
        </div>

        <div class="stat-card">
            👥 <strong>{{ $totalGroups }}</strong> Groups
        </div>

        <div class="stat-card">
            🧑‍🎓 <strong>{{ $totalStudents }}</strong> Students
        </div>

        <div class="stat-card">
            ⏳ <strong>{{ $pendingGrades }}</strong> Pending Grades
        </div>

    </div>

    <div style="display:grid;grid-template-columns:1fr 360px;gap:1.5rem;">

        {{-- LEFT --}}
        <div>

            {{-- PROJECTS --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📂 Your Projects</div>
                    <a href="{{ route('teacher.projects.index') }}" class="panel-action">View all →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Group</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td><strong>{{ $project->title }}</strong></td>
                                <td>{{ $project->group->name ?? '—' }}</td>
                                <td>{{ ucfirst($project->status) }}</td>
                                <td>
                                    <a href="{{ route('teacher.projects.show', $project->id) }}" class="action-btn">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No projects yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- RECENTLY GRADED — passed from controller, scoped to this teacher --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">✅ Recently Graded</div>
                    <a href="{{ route('teacher.graded.index') }}" class="panel-action">View all →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Project</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentlyGraded as $submission)
                            <tr>
                                <td>{{ $submission->student->name ?? 'Unknown' }}</td>
                                <td>{{ $submission->project->title ?? 'Project' }}</td>
                                <td><span class="badge badge-success">Graded</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No graded submissions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- GROUPS — passed from controller, scoped to this teacher --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">👥 Your Groups</div>
                    <a href="{{ route('teacher.groups.index') }}" class="panel-action">Manage →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groups as $group)
                            <tr>
                                <td>{{ $group->name }}</td>
                                <td>{{ $group->students_count }}</td>
                                <td>
                                    <a href="{{ route('teacher.groups.show', $group->id) }}" class="action-btn">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No groups yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- RIGHT — students scoped to this teacher's groups --}}
        <div>
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🧑‍🎓 Students</div>
                </div>
                @forelse($students->take(10) as $student)
                    <div style="padding:1rem;border-top:1px solid #f3f4f6;">
                        {{ $student->name }}
                    </div>
                @empty
                    <div style="padding:1.5rem;color:#9ca3af;text-align:center;">No students yet.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>

<script>
function copyTeacherCode() {
    const code = '{{ Auth::user()->teacher_code ?? "" }}';
    navigator.clipboard.writeText(code).then(() => {
        alert('Teacher code ' + code + ' copied!');
    });
}
</script>

@endsection