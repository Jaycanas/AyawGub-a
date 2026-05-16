<?php $__env->startSection('content'); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root{
    --bg:#f4f7fb;
    --card:#ffffff;
    --border:#e5e7eb;
    --text:#0f172a;
    --muted:#64748b;
    --primary:#6366f1;
    --primary-dark:#4f46e5;
    --success:#10b981;
    --warning:#f59e0b;
    --danger:#ef4444;
    --shadow:0 10px 30px rgba(15,23,42,.06);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:var(--bg);
}

.student-dashboard{
    padding:2rem;
    max-width:1400px;
    margin:auto;
}

/* ===================================================== */
/* HERO */
/* ===================================================== */

.hero{
    position:relative;
    overflow:hidden;
    border-radius:28px;
    padding:2.2rem;
    margin-bottom:2rem;
    background:
        radial-gradient(circle at top right, rgba(255,255,255,.18), transparent 25%),
        linear-gradient(135deg,#4f46e5 0%,#7c3aed 50%,#2563eb 100%);
    color:#fff;
    box-shadow:0 20px 40px rgba(79,70,229,.22);
}

.hero::after{
    content:'';
    position:absolute;
    right:-40px;
    top:-40px;
    width:220px;
    height:220px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.hero-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:1rem;
    position:relative;
    z-index:2;
}

.hero-title{
    font-size:2.2rem;
    font-weight:800;
    margin-bottom:.4rem;
}

.hero-sub{
    color:rgba(255,255,255,.85);
    font-size:14px;
}

.student-badge{
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.15);
    padding:.85rem 1.2rem;
    border-radius:16px;
    font-weight:700;
    font-size:13px;
}

/* ===================================================== */
/* STATS */
/* ===================================================== */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:1.2rem;
    margin-top:2rem;
}

.stat-card{
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.14);
    backdrop-filter:blur(12px);
    border-radius:22px;
    padding:1.2rem;
    transition:.25s ease;
}

.stat-card:hover{
    transform:translateY(-4px);
}

.stat-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:1rem;
}

.stat-icon{
    width:50px;
    height:50px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    background:rgba(255,255,255,.15);
}

.stat-value{
    font-size:2rem;
    font-weight:800;
}

.stat-label{
    font-size:13px;
    color:rgba(255,255,255,.8);
}

/* ===================================================== */
/* MAIN GRID */
/* ===================================================== */

.dashboard-grid{
    display:grid;
    grid-template-columns:1fr 350px;
    gap:1.5rem;
}

@media(max-width:1100px){

    .dashboard-grid{
        grid-template-columns:1fr;
    }

    .stats-grid{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:700px){

    .student-dashboard{
        padding:1rem;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

    .hero-title{
        font-size:1.7rem;
    }

    .hero-top{
        flex-direction:column;
    }

}

/* ===================================================== */
/* PANEL */
/* ===================================================== */

.panel{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:24px;
    overflow:hidden;
    margin-bottom:1.5rem;
    box-shadow:var(--shadow);
}

.panel-header{
    padding:1.4rem 1.5rem;
    border-bottom:1px solid #f1f5f9;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.panel-title{
    font-size:18px;
    font-weight:800;
    color:var(--text);
}

.panel-sub{
    font-size:13px;
    color:var(--muted);
    margin-top:4px;
}

/* ===================================================== */
/* PROJECT TABLE */
/* ===================================================== */

.project-table-wrap{
    overflow:auto;
}

.project-table{
    width:100%;
    border-collapse:collapse;
}

.project-table th{
    background:#f8fafc;
    color:#94a3b8;
    text-transform:uppercase;
    font-size:11px;
    letter-spacing:.05em;
    padding:1rem 1.4rem;
    text-align:left;
}

.project-table td{
    padding:1.2rem 1.4rem;
    border-top:1px solid #f1f5f9;
    vertical-align:middle;
}

.project-row{
    transition:.2s ease;
}

.project-row:hover{
    background:#fafbff;
}

.project-name{
    font-size:15px;
    font-weight:700;
    color:var(--text);
    margin-bottom:4px;
}

.project-teacher{
    font-size:12px;
    color:var(--muted);
}

/* ===================================================== */
/* STATUS */
/* ===================================================== */

.status{
    padding:.5rem .9rem;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.status.graded{
    background:#dcfce7;
    color:#166534;
}

.status.submitted{
    background:#dbeafe;
    color:#1d4ed8;
}

.status.pending{
    background:#f3f4f6;
    color:#6b7280;
}

/* ===================================================== */
/* SCORE */
/* ===================================================== */

.score-pill{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    padding:.55rem .8rem;
    border-radius:12px;
    font-weight:700;
    font-size:13px;
    display:inline-block;
}

/* ===================================================== */
/* BUTTONS */
/* ===================================================== */

.actions{
    display:flex;
    gap:.6rem;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    border:none;
    padding:.7rem 1rem;
    border-radius:12px;
    font-size:12px;
    font-weight:700;
    transition:.2s ease;
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-dark{
    background:#111827;
    color:#fff;
}

.btn-primary{
    background:linear-gradient(135deg,#6366f1,#4f46e5);
    color:#fff;
}

/* ===================================================== */
/* GROUPS */
/* ===================================================== */

.group-list{
    padding:1rem;
}

.group-item{
    background:#f8fafc;
    border:1px solid #eef2f7;
    border-radius:18px;
    padding:1rem;
    margin-bottom:1rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:1rem;
    transition:.2s ease;
}

.group-item:hover{
    transform:translateY(-2px);
    background:#fff;
}

.group-item:last-child{
    margin-bottom:0;
}

.group-name{
    font-size:16px;
    font-weight:700;
    color:var(--text);
    margin-bottom:4px;
}

.group-teacher{
    font-size:13px;
    color:var(--muted);
}

/* ===================================================== */
/* SIDE CARDS */
/* ===================================================== */

.summary-wrap{
    padding:1rem;
}

.summary-box{
    border-radius:20px;
    padding:1.2rem;
    margin-bottom:1rem;
    background:linear-gradient(135deg,#ffffff,#f8fafc);
    border:1px solid #edf2f7;
}

.summary-box:last-child{
    margin-bottom:0;
}

.summary-label{
    color:var(--muted);
    font-size:13px;
    margin-bottom:8px;
}

.summary-value{
    font-size:2rem;
    font-weight:800;
    color:var(--text);
}

/* ===================================================== */
/* RECENT */
/* ===================================================== */

.recent-wrap{
    padding:.5rem 0;
}

.recent-item{
    padding:1rem 1.4rem;
    border-bottom:1px solid #f1f5f9;
}

.recent-item:last-child{
    border-bottom:none;
}

.recent-title{
    font-weight:700;
    color:var(--text);
    margin-bottom:5px;
}

.recent-meta{
    font-size:12px;
    color:var(--muted);
}

.recent-grade{
    margin-top:8px;
    display:inline-block;
    background:#dcfce7;
    color:#166534;
    font-size:12px;
    font-weight:700;
    padding:.45rem .7rem;
    border-radius:999px;
}

/* ===================================================== */
/* EMPTY */
/* ===================================================== */

.empty{
    padding:3rem 2rem;
    text-align:center;
    color:#94a3b8;
    font-weight:600;
}
</style>

<div class="student-dashboard">

    <?php

        $gradedProjects = $assignedProjects->filter(function($project){
            return $project->pivot->assignment_status === 'graded';
        });

        $recentSubmissions = $assignedProjects
            ->sortByDesc('updated_at')
            ->take(5);

        $highestScore = $gradedProjects->max(function($project){
            return $project->pivot->score;
        });

        $lowestScore = $gradedProjects->min(function($project){
            return $project->pivot->score;
        });

    ?>

    <!-- HERO -->
    <div class="hero">

        <div class="hero-top">

            <div>

                <div class="hero-title">
                    Welcome back, <?php echo e(Auth::user()->name); ?> 👋
                </div>

                <div class="hero-sub">
                    <?php echo e(Auth::user()->student_id ?? 'Student ID'); ?>

                    •
                    <?php echo e(Auth::user()->department ?? 'Student Dashboard'); ?>

                </div>

            </div>

            <div class="student-badge">
                🎓 Student Portal
            </div>

        </div>

        <!-- STATS -->
        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        📂
                    </div>

                </div>

                <div class="stat-value">
                    <?php echo e($totalProjects); ?>

                </div>

                <div class="stat-label">
                    Total Projects
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        ⏳
                    </div>

                </div>

                <div class="stat-value">
                    <?php echo e($pendingCount); ?>

                </div>

                <div class="stat-label">
                    Pending Tasks
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        ✅
                    </div>

                </div>

                <div class="stat-value">
                    <?php echo e($submittedCount); ?>

                </div>

                <div class="stat-label">
                    Submitted
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        ⭐
                    </div>

                </div>

                <div class="stat-value">
                    <?php echo e($averageScore ?? 0); ?>%
                </div>

                <div class="stat-label">
                    Average Score
                </div>

            </div>

        </div>

    </div>

    <div class="dashboard-grid">

        <!-- LEFT -->
        <div>

            <!-- PROJECTS -->
            <div class="panel">

                <div class="panel-header">

                    <div>

                        <div class="panel-title">
                            📚 Assigned Projects
                        </div>

                        <div class="panel-sub">
                            Manage and submit your active school projects
                        </div>

                    </div>

                </div>

                <?php if($assignedProjects->isEmpty()): ?>

                    <div class="empty">
                        No assigned projects yet
                    </div>

                <?php else: ?>

                    <div class="project-table-wrap">

                        <table class="project-table">

                            <thead>

                                <tr>
                                    <th>Project</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Score</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php $__currentLoopData = $assignedProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <?php
                                    $pivotStatus = $project->pivot->assignment_status ?? 'assigned';
                                    $score = $project->pivot->score;
                                ?>

                                <tr class="project-row">

                                    <td>

                                        <div class="project-name">
                                            <?php echo e($project->title); ?>

                                        </div>

                                        <div class="project-teacher">
                                            <?php echo e($project->teacher->name ?? 'Teacher'); ?>

                                        </div>

                                    </td>

                                    <td>

                                        <?php echo e($project->due_date
                                            ? \Carbon\Carbon::parse($project->due_date)->format('M d, Y')
                                            : 'No deadline'); ?>


                                    </td>

                                    <td>

                                        <?php if($pivotStatus === 'graded'): ?>

                                            <span class="status graded">
                                                ✅ Graded
                                            </span>

                                        <?php elseif($pivotStatus === 'submitted'): ?>

                                            <span class="status submitted">
                                                📤 Submitted
                                            </span>

                                        <?php else: ?>

                                            <span class="status pending">
                                                ⏳ Pending
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <span class="score-pill">
                                            <?php echo e($score ?? '—'); ?>

                                            /
                                            <?php echo e($project->max_score); ?>

                                        </span>

                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a href="<?php echo e(route('student.projects.show',$project->id)); ?>"
                                               class="btn btn-dark">

                                                👁 View

                                            </a>

                                            <?php if($pivotStatus !== 'graded'): ?>

                                                <a href="<?php echo e(route('student.projects.submit',$project->id)); ?>"
                                                   class="btn btn-primary">

                                                    🚀 Submit

                                                </a>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </div>

            <!-- GROUPS -->
            <div class="panel">

                <div class="panel-header">

                    <div>

                        <div class="panel-title">
                            👥 My Groups
                        </div>

                        <div class="panel-sub">
                            Your joined academic groups and classes
                        </div>

                    </div>

                </div>

                <div style="margin-bottom:1rem;display:flex;gap:.75rem;flex-wrap:wrap;">
                    <a href="<?php echo e(route('student.teacher.join')); ?>"
                       style="display:inline-flex;align-items:center;gap:6px;
                              padding:.65rem 1.1rem;background:#7c3aed;color:white;
                              border-radius:10px;text-decoration:none;font-size:.82rem;
                              font-weight:700;">
                        🎓 Enter Teacher Code
                    </a>
                    <a href="<?php echo e(route('student.groups.join')); ?>"
                       style="display:inline-flex;align-items:center;gap:6px;
                              padding:.65rem 1.1rem;background:#4f46e5;color:white;
                              border-radius:10px;text-decoration:none;font-size:.82rem;
                              font-weight:700;">
                        🔑 Join a Group
                    </a>
                </div>

                <?php if($groups->isEmpty()): ?>

                    <div class="empty">
                        No groups joined yet.<br>
                        <span style="font-size:.82rem;color:#9ca3af;">
                            Ask your teacher for a join code.
                        </span>
                    </div>

                <?php else: ?>

                    <div class="group-list">

                        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div class="group-item">

                                <div>

                                    <div class="group-name">
                                        <?php echo e($group->name); ?>

                                    </div>

                                    <div class="group-teacher">
                                        <?php echo e($group->teacher->name ?? 'Teacher'); ?>

                                    </div>

                                </div>

                                <a href="<?php echo e(route('student.groups.show',$group->id)); ?>"
                                   class="btn btn-primary">

                                    👁 Open

                                </a>

                            </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

        <!-- RIGHT -->
        <div>

            <!-- SUMMARY -->
            <div class="panel">

                <div class="panel-header">

                    <div>

                        <div class="panel-title">
                            📊 Performance
                        </div>

                        <div class="panel-sub">
                            Academic overview and score insights
                        </div>

                    </div>

                </div>

                <div class="summary-wrap">

                    <div class="summary-box">

                        <div class="summary-label">
                            Average Score
                        </div>

                        <div class="summary-value">
                            <?php echo e($averageScore ?? 0); ?>%
                        </div>

                    </div>

                    <div class="summary-box">

                        <div class="summary-label">
                            Highest Score
                        </div>

                        <div class="summary-value">
                            <?php echo e($highestScore ?? 0); ?>

                        </div>

                    </div>

                    <div class="summary-box">

                        <div class="summary-label">
                            Lowest Score
                        </div>

                        <div class="summary-value">
                            <?php echo e($lowestScore ?? 0); ?>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RECENT -->
            <div class="panel">

                <div class="panel-header">

                    <div>

                        <div class="panel-title">
                            📤 Recent Activity
                        </div>

                        <div class="panel-sub">
                            Latest submissions and grading updates
                        </div>

                    </div>

                </div>

                <?php if($recentSubmissions->isEmpty()): ?>

                    <div class="empty">
                        No recent activity
                    </div>

                <?php else: ?>

                    <div class="recent-wrap">

                        <?php $__currentLoopData = $recentSubmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div class="recent-item">

                                <div class="recent-title">
                                    <?php echo e($project->title); ?>

                                </div>

                                <div class="recent-meta">

                                    <?php echo e($project->teacher->name ?? 'Teacher'); ?>

                                    •
                                    <?php echo e($project->updated_at->diffForHumans()); ?>


                                </div>

                                <?php if($project->pivot->assignment_status === 'graded'): ?>

                                    <div class="recent-grade">

                                        ⭐
                                        <?php echo e($project->pivot->score); ?>

                                        /
                                        <?php echo e($project->max_score); ?>


                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/dashboard.blade.php ENDPATH**/ ?>