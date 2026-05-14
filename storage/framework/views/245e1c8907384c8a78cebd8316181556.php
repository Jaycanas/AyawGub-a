

<aside id="layout-menu"
       class="layout-menu menu-vertical menu bg-menu-theme">

<?php if(auth()->guard()->check()): ?>

<style>

.layout-menu{
    border-right:1px solid #e5e7eb;
    background:#ffffff !important;
    box-shadow:0 0 30px rgba(0,0,0,.03);
}

/* ===================================================== */
/* BRAND */
/* ===================================================== */

.app-brand{
    padding:1.2rem 1.4rem;
    border-bottom:1px solid #f3f4f6;
}

.brand-box{
    display:flex;
    align-items:center;
    gap:12px;
}

.brand-logo{
    width:44px;
    height:44px;
    border-radius:12px;
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:20px;
    font-weight:700;
    box-shadow:0 10px 20px rgba(79,70,229,.20);
}

.brand-text{
    display:flex;
    flex-direction:column;
    line-height:1.2;
}

.brand-title{
    font-size:18px;
    font-weight:700;
    color:#111827;
}

.brand-sub{
    font-size:11px;
    color:#6b7280;
    letter-spacing:1px;
    text-transform:uppercase;
}

/* ===================================================== */
/* MENU */
/* ===================================================== */

.menu-inner{
    padding:1rem .8rem;
}

.menu-section{
    font-size:11px;
    font-weight:700;
    color:#9ca3af;
    text-transform:uppercase;
    padding:1rem .9rem .5rem;
    letter-spacing:.5px;
}

.menu-item{
    margin-bottom:6px;
}

.menu-link{
    border-radius:12px !important;
    padding:.9rem 1rem !important;
    display:flex !important;
    align-items:center !important;
    gap:12px;
    transition:.2s ease;
    color:#374151 !important;
    font-weight:500;
}

.menu-link:hover{
    background:#f5f7ff !important;
    color:#4f46e5 !important;
}

.menu-link i{
    font-size:20px;
    color:#6b7280;
    transition:.2s ease;
}

.menu-link:hover i{
    color:#4f46e5 !important;
}

/* ACTIVE */

.menu-item.active .menu-link{
    background:#eef2ff !important;
    color:#4f46e5 !important;
    font-weight:600;
}

.menu-item.active .menu-link i{
    color:#4f46e5 !important;
}

/* BADGE */

.menu-badge{
    margin-left:auto;
    background:#4f46e5;
    color:#fff;
    font-size:11px;
    font-weight:700;
    padding:3px 8px;
    border-radius:999px;
}

/* LOGOUT */

.logout-link{
    color:#dc2626 !important;
}

.logout-link i{
    color:#dc2626 !important;
}

.logout-link:hover{
    background:#fef2f2 !important;
}

/* SCROLL */

.layout-menu{
    overflow-y:auto;
}

/* MOBILE */

@media(max-width:1200px){

    .layout-menu{
        box-shadow:none;
    }

}

</style>

<!-- BRAND -->
<div class="app-brand">

    <a href="<?php echo e(auth()->user()->role === 'teacher'
        ? route('teacher.dashboard')
        : route('student.dashboard')); ?>"
       class="app-brand-link text-decoration-none">

        <div class="brand-box">

            <div class="brand-logo">
                P
            </div>

            <div class="brand-text">

                <span class="brand-title">
                    PMS
                </span>

                <span class="brand-sub">
                    Project Portal
                </span>

            </div>

        </div>

    </a>

</div>

<ul class="menu-inner py-1">

    <!-- DASHBOARD -->
    <li class="menu-item
        <?php echo e(request()->routeIs('teacher.dashboard')
            || request()->routeIs('student.dashboard')
            ? 'active' : ''); ?>">

        <a href="<?php echo e(auth()->user()->role === 'teacher'
            ? route('teacher.dashboard')
            : route('student.dashboard')); ?>"
           class="menu-link">

            <i class="menu-icon tf-icons bx bx-home-alt"></i>

            <div>
                Dashboard
            </div>

        </a>

    </li>

    
    
    
    <?php if(auth()->user()->role === 'teacher'): ?>

        <li class="menu-section">
            Teacher Panel
        </li>

        <!-- PROJECTS -->
        <li class="menu-item
            <?php echo e(request()->routeIs('teacher.projects.*')
                ? 'active' : ''); ?>">

            <a href="<?php echo e(route('teacher.projects.index')); ?>"
               class="menu-link">

                <i class="menu-icon tf-icons bx bx-folder"></i>

                <div>
                    Projects
                </div>

            </a>

        </li>

        <!-- GROUPS -->
        <li class="menu-item
            <?php echo e(request()->routeIs('teacher.groups.*')
                ? 'active' : ''); ?>">

            <a href="<?php echo e(route('teacher.groups.index')); ?>"
               class="menu-link">

                <i class="menu-icon tf-icons bx bx-group"></i>

                <div>
                    Groups
                </div>

            </a>

        </li>

        <!-- GRADED -->
        <li class="menu-item
            <?php echo e(request()->routeIs('teacher.graded.index')
                ? 'active' : ''); ?>">

            <a href="<?php echo e(route('teacher.graded.index')); ?>"
               class="menu-link">

                <i class="menu-icon tf-icons bx bx-check-circle"></i>

                <div>
                    Graded Projects
                </div>

                <?php

                    $gradedCount = \App\Models\ProjectSubmission::where('status', 'reviewed')
                        ->whereHas('project', function ($query) {
                            $query->where('teacher_id', auth()->id());
                        })
                        ->count();

                ?>

                <?php if($gradedCount > 0): ?>

                    <span class="menu-badge">
                        <?php echo e($gradedCount); ?>

                    </span>

                <?php endif; ?>

            </a>

        </li>

    <?php endif; ?>

    
    
    
    <?php if(auth()->user()->role === 'student'): ?>

        <li class="menu-section">
            Student Panel
        </li>

        <!-- MY PROJECTS -->
        <li class="menu-item
            <?php echo e(request()->routeIs('student.projects.*')
                ? 'active' : ''); ?>">

            <a href="<?php echo e(route('student.projects.index')); ?>"
               class="menu-link">

                <i class="menu-icon tf-icons bx bx-folder-open"></i>

                <div>
                    My Projects
                </div>

            </a>

        </li>

        <!-- MY GRADES -->
        <li class="menu-item
            <?php echo e(request()->routeIs('student.grades')
                ? 'active' : ''); ?>">

            <a href="<?php echo e(route('student.grades')); ?>"
               class="menu-link">

                <i class="menu-icon tf-icons bx bx-award"></i>

                <div>
                    My Grades
                </div>

            </a>

        </li>

    <?php endif; ?>

    <!-- LOGOUT -->
    <li class="menu-section">
        Account
    </li>

    <li class="menu-item">

        <form method="POST"
              action="<?php echo e(auth()->user()->role === 'teacher'
                    ? route('teacher.logout')
                    : route('student.logout')); ?>">

            <?php echo csrf_field(); ?>

            <a href="#"
               class="menu-link logout-link"
               onclick="event.preventDefault();
                        this.closest('form').submit();">

                <i class="menu-icon tf-icons bx bx-log-out"></i>

                <div>
                    Logout
                </div>

            </a>

        </form>

    </li>

</ul>

<?php endif; ?>

</aside><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>