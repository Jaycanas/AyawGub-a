<?php $__env->startSection('title', 'My Grades'); ?>

<?php $__env->startSection('content'); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap');

.grades-wrap {
    font-family: 'Sora', sans-serif;
    max-width: 1100px;
    margin: 0 auto;
    padding: 1.5rem;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.75rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid #e5e7eb;
}

.page-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #111827;
}

.page-subtitle {
    font-size: 0.85rem;
    color: #6b7280;
    margin-top: 2px;
}

/* SUMMARY CARDS */
.summary-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.75rem;
}

.summary-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 1.2rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.summary-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}

.icon-blue { background: #dbeafe; }
.icon-green { background: #dcfce7; }
.icon-amber { background: #fef3c7; }

.summary-val {
    font-size: 1.6rem;
    font-weight: 700;
    color: #111827;
    line-height: 1;
}

.summary-label {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 2px;
}

/* TABLE */
.table-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    overflow: hidden;
}

.table-card table {
    width: 100%;
    border-collapse: collapse;
}

.table-card thead tr {
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.table-card th {
    padding: 0.75rem 1rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #6b7280;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.table-card td {
    padding: 0.85rem 1rem;
    font-size: 0.875rem;
    color: #374151;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.table-card tbody tr:last-child td {
    border-bottom: none;
}

.table-card tbody tr:hover {
    background: #f9fafb;
}

.project-name {
    font-weight: 600;
    color: #111827;
}

.teacher-name {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 2px;
}

.score-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    border-radius: 999px;
    padding: 3px 10px;
    font-weight: 700;
    font-size: 0.82rem;
}

.score-pill.low {
    background: #fef2f2;
    color: #991b1b;
    border-color: #fecaca;
}

.score-pill.mid {
    background: #fff7ed;
    color: #9a3412;
    border-color: #fdba74;
}

.remarks-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 10px;
    font-size: 0.8rem;
    color: #374151;
    max-width: 250px;
}

.status-chip {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 2px 9px;
    border-radius: 999px;
}

.chip-graded { background: #dcfce7; color: #166534; }
.chip-submitted { background: #dbeafe; color: #1e40af; }
.chip-pending { background: #f3f4f6; color: #6b7280; }

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #9ca3af;
}

.empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }
.empty-state h3 { font-size: 1.1rem; font-weight: 700; color: #374151; margin-bottom: 6px; }

@media (max-width: 768px) {
    .summary-row { grid-template-columns: 1fr; }
    .table-card { overflow-x: auto; }
    .table-card table { min-width: 600px; }
}
</style>

<div class="grades-wrap">

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <div class="page-title">🏆 My Grades</div>
            <div class="page-subtitle">
                View your scores and teacher feedback for all graded projects
            </div>
        </div>
        <a href="<?php echo e(route('student.projects.index')); ?>"
           style="padding:.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;font-size:.82rem;text-decoration:none;color:#374151;background:#fff;">
            ← My Projects
        </a>
    </div>

    <!-- SUMMARY -->
    <div class="summary-row">

        <div class="summary-card">
            <div class="summary-icon icon-blue">🎓</div>
            <div>
                <div class="summary-val"><?php echo e($gradedProjects->count()); ?></div>
                <div class="summary-label">Projects Graded</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-green">📊</div>
            <div>
                <div class="summary-val">
                    <?php echo e($averageScore !== null ? $averageScore : '—'); ?>

                </div>
                <div class="summary-label">Average Score</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-amber">🆔</div>
            <div>
                <div class="summary-val" style="font-size:1rem;">
                    <?php echo e($student->student_id ?? '—'); ?>

                </div>
                <div class="summary-label">Student ID</div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <?php if($gradedProjects->isEmpty()): ?>

            <div class="empty-state">
                <div class="icon">📭</div>
                <h3>No grades yet</h3>
                <p>Your grades will appear here once your teacher reviews your submissions.</p>
            </div>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Teacher</th>
                        <th>Score</th>
                        <th>Submission Status</th>
                        <th>Teacher Remarks</th>
                        <th>Graded At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $gradedProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $score      = $project->pivot->score ?? 0;
                        $maxScore   = $project->max_score ?? 100;
                        $feedback   = $project->pivot->feedback ?? null;
                        $gradedAt   = $project->pivot->graded_at ?? null;
                        $pct        = ($maxScore > 0 && $score !== null) ? round(($score / $maxScore) * 100) : 0;

                        if ($pct >= 75) $pillClass = '';
                        elseif ($pct >= 50) $pillClass = 'mid';
                        else $pillClass = 'low';
                    ?>
                    <tr>
                        <td style="color:#9ca3af;font-size:.78rem;"><?php echo e($index + 1); ?></td>

                        <td>
                            <div class="project-name"><?php echo e($project->title); ?></div>
                            <div class="teacher-name">
                                Due <?php echo e(\Carbon\Carbon::parse($project->due_date)->format('M d, Y')); ?>

                            </div>
                        </td>

                        <td>
                            <?php echo e($project->teacher->name ?? '—'); ?>

                        </td>

                        <td>
                            <span class="score-pill <?php echo e($pillClass); ?>">
                                <?php echo e($score); ?> / <?php echo e($maxScore); ?>

                                <span style="font-size:.7rem;opacity:.7;">(<?php echo e($pct); ?>%)</span>
                            </span>
                        </td>

                        <td>
                            <span class="status-chip chip-graded">✅ Graded</span>
                        </td>

                        <td>
                            <?php if($feedback): ?>
                                <div class="remarks-box"><?php echo e($feedback); ?></div>
                            <?php else: ?>
                                <span style="color:#9ca3af;font-size:.78rem;">No remarks</span>
                            <?php endif; ?>
                        </td>

                        <td style="font-size:.78rem;color:#6b7280;">
                            <?php if($gradedAt): ?>
                                <?php echo e(\Carbon\Carbon::parse($gradedAt)->format('M d, Y')); ?>

                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

        <?php endif; ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/student/grades.blade.php ENDPATH**/ ?>