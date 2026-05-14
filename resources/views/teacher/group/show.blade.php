@extends('layouts.app')

@section('title', $group->name)

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');
    .pms-page { font-family: 'Sora', sans-serif; padding: 1.5rem; max-width: 1100px; margin: 0 auto; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; padding-bottom: 1.25rem; border-bottom: 1px solid #e5e7eb; }
    .page-title { font-size: 1.4rem; font-weight: 700; color: #111827; letter-spacing: -0.02em; }
    .page-subtitle { font-size: 0.85rem; color: #6b7280; margin-top: 2px; }
    .breadcrumb { font-size: 0.8rem; color: #9ca3af; margin-bottom: 0.5rem; }
    .breadcrumb a { color: #4f46e5; text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }

    .btn-primary { padding: 0.625rem 1.25rem; background: #4f46e5; color: white; border: none; border-radius: 10px; font-family: 'Sora', sans-serif; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: opacity 0.2s; }
    .btn-primary:hover { opacity: 0.88; color: white; }
    .btn-outline { padding: 0.5rem 1rem; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.8rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: background 0.2s; }
    .btn-outline:hover { background: #f9fafb; color: #111827; }
    .btn-danger { padding: 0.5rem 1rem; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.8rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
    .btn-danger:hover { background: #fee2e2; }

    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.25rem; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.25rem; }

    .info-card { background: white; border: 1px solid #e5e7eb; border-radius: 14px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .info-card h3 { font-size: 0.95rem; font-weight: 700; color: #111827; margin-bottom: 1rem; }

    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
    .stat-card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.25rem; text-align: center; }
    .stat-card .value { font-size: 1.8rem; font-weight: 700; color: #4f46e5; }
    .stat-card .label { font-size: 0.78rem; color: #9ca3af; margin-top: 4px; }

    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    @media (max-width: 700px) { .two-col { grid-template-columns: 1fr; } .stats-row { grid-template-columns: repeat(2,1fr); } }

    .student-list { }
    .student-row { display: flex; align-items: center; justify-content: space-between; padding: 0.875rem 0; border-bottom: 1px solid #f3f4f6; }
    .student-row:last-child { border-bottom: none; }
    .student-avatar { width: 36px; height: 36px; background: #eef2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; color: #4f46e5; flex-shrink: 0; }
    .student-info { flex: 1; margin-left: 0.75rem; }
    .student-name { font-size: 0.9rem; font-weight: 600; color: #111827; }
    .student-meta { font-size: 0.75rem; color: #9ca3af; margin-top: 2px; }

    .add-student-form { display: flex; gap: 0.75rem; margin-top: 1rem; align-items: flex-end; }
    .add-student-form select { flex: 1; padding: 0.625rem 0.875rem; border: 1px solid #d1d5db; border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.875rem; }
    .add-student-form select:focus { outline: none; border-color: #4f46e5; }

    .badge { font-size: 0.7rem; font-weight: 600; padding: 3px 10px; border-radius: 100px; }
    .badge-active { background: #dcfce7; color: #166534; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }

    .empty-note { color: #9ca3af; font-size: 0.85rem; text-align: center; padding: 2rem 0; }
</style>
@endsection

@section('content')
<div class="pms-page">
    <div class="breadcrumb">
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a> ›
        <a href="{{ route('teacher.groups.index') }}">Groups</a> ›
        {{ $group->name }}
    </div>

    <div class="page-header">
        <div>
            <div class="page-title">{{ $group->name }}</div>
            <div class="page-subtitle">
                {{ $group->description ?? 'No description' }} &nbsp;·&nbsp;
                <span class="badge {{ $group->status === 'active' ? 'badge-active' : 'badge-inactive' }}">{{ ucfirst($group->status) }}</span>
            </div>
        </div>
        <div style="display:flex;gap:0.75rem;">
            <a href="{{ route('teacher.groups.edit', $group->id) }}" class="btn-outline">✏️ Edit Group</a>
            <a href="{{ route('teacher.groups.index') }}" class="btn-outline">← Back</a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <div class="stats-row">
        <div class="stat-card">
            <div class="value">{{ $students->total() }}</div>
            <div class="label">Students</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $group->projects()->count() }}</div>
            <div class="label">Projects</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $group->created_at->format('M d') }}</div>
            <div class="label">Created</div>
        </div>
    </div>

    {{-- JOIN CODE CARD --}}
    <div class="info-card" style="margin-bottom:1.5rem;background:linear-gradient(135deg,#eef2ff,#f5f3ff);border-color:#c7d2fe;">

        <h3 style="color:#4338ca;margin-bottom:1rem;">🔑 Group Join Code</h3>

        <p style="font-size:.85rem;color:#6b7280;margin-bottom:1.25rem;">
            Share this code with your students. They enter it on their dashboard to join this group
            and get access to all assigned projects.
        </p>

        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">

            {{-- CODE DISPLAY --}}
            <div id="joinCodeDisplay"
                 style="font-size:2.2rem;font-weight:800;letter-spacing:.3em;color:#4f46e5;
                        background:white;border:2px solid #c7d2fe;border-radius:14px;
                        padding:.75rem 1.75rem;font-family:monospace;cursor:pointer;
                        user-select:all;"
                 onclick="copyCode()"
                 title="Click to copy">
                {{ $group->join_code ?? '------' }}
            </div>

            {{-- COPY BUTTON --}}
            <button onclick="copyCode()"
                    id="copyBtn"
                    type="button"
                    style="padding:.7rem 1.2rem;background:#4f46e5;color:white;border:none;
                           border-radius:10px;font-weight:600;font-size:.85rem;cursor:pointer;">
                📋 Copy Code
            </button>

            {{-- REGENERATE BUTTON --}}
            <form method="POST"
                  action="{{ route('teacher.groups.regenerateCode', $group->id) }}"
                  onsubmit="return confirm('Generate a new join code? The old code will stop working immediately.')">
                @csrf
                <button type="submit"
                        style="padding:.7rem 1.2rem;background:white;color:#6b7280;
                               border:1px solid #d1d5db;border-radius:10px;
                               font-weight:600;font-size:.85rem;cursor:pointer;">
                    🔄 New Code
                </button>
            </form>

        </div>

        <div id="copyConfirm"
             style="display:none;margin-top:.75rem;font-size:.82rem;color:#166534;font-weight:600;">
            ✅ Code copied to clipboard!
        </div>

    </div>

    <div class="two-col">
        <!-- Students Panel -->
        <div class="info-card">
            <h3>👤 Students in this Group</h3>
            <div class="student-list">
                @forelse($students as $student)
                <div class="student-row">
                    <div class="student-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                    <div class="student-info">
                        <div class="student-name">{{ $student->name }}</div>
                        <div class="student-meta">{{ $student->student_id ?? 'No ID' }} · {{ $student->department ?? 'No course' }}</div>
                    </div>
                    <form method="POST" action="{{ route('teacher.groups.removeStudent', [$group->id, $student->id]) }}"
                          onsubmit="return confirm('Remove {{ $student->name }} from this group?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger" style="padding:4px 10px;font-size:0.75rem;">Remove</button>
                    </form>
                </div>
                @empty
                <div class="empty-note">No students in this group yet.</div>
                @endforelse
            </div>

            @if($students->hasPages())
            <div style="margin-top:1rem;">{{ $students->links() }}</div>
            @endif

            <!-- Add Student -->
            @if($availableStudents->count() > 0)
            <form method="POST" action="{{ route('teacher.groups.addStudent', $group->id) }}" class="add-student-form">
                @csrf
                <select name="student_id" required>
                    <option value="">— Select student to add —</option>
                    @foreach($availableStudents as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->student_id ?? 'No ID' }})</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary" style="white-space:nowrap;">+ Add</button>
            </form>
            @else
            <p style="font-size:0.8rem;color:#9ca3af;margin-top:1rem;">All registered students are already in this group.</p>
            @endif
        </div>

        <!-- Projects Panel -->
        <div class="info-card">
            <h3>📁 Projects Assigned to Group</h3>
            @forelse($group->projects as $project)
            <div class="student-row">
                <div class="student-avatar" style="background:#fef3c7;color:#d97706;">📁</div>
                <div class="student-info">
                    <div class="student-name">{{ $project->title }}</div>
                    <div class="student-meta">Due {{ $project->due_date ? $project->due_date->format('M d, Y') : '—' }} · {{ ucfirst($project->status) }}</div>
                </div>
                <a href="{{ route('teacher.projects.show', $project->id) }}" class="btn-outline" style="padding:4px 10px;font-size:0.75rem;">View</a>
            </div>
            @empty
            <div class="empty-note">No projects assigned to this group yet.</div>
            @endforelse

            <div style="margin-top:1.25rem;">
                <a href="{{ route('teacher.projects.create') }}" class="btn-primary" style="width:100%;justify-content:center;">+ Create Project for Group</a>
            </div>
        </div>
    </div>
</div>

<script>
function copyCode() {
    const code = '{{ $group->join_code ?? "" }}';
    navigator.clipboard.writeText(code).then(() => {
        const confirm = document.getElementById('copyConfirm');
        const btn = document.getElementById('copyBtn');
        confirm.style.display = 'block';
        btn.textContent = '✅ Copied!';
        setTimeout(() => {
            confirm.style.display = 'none';
            btn.textContent = '📋 Copy Code';
        }, 2500);
    });
}
</script>

@endsection