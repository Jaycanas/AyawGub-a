<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme custom-navbar"
     id="layout-navbar">

    <style>
        .custom-navbar{
            border-radius:18px;
            backdrop-filter:blur(18px);
            background:rgba(255,255,255,.92)!important;
            box-shadow:0 4px 20px rgba(0,0,0,.04);
            border:1px solid #eef2f7;
            padding:.7rem 1rem;
        }

        /*
        |--------------------------------------------------------------------------
        | Animated Avatar
        |--------------------------------------------------------------------------
        */
        .avatar-face{
            width:46px;
            height:46px;
            border-radius:50%;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            position:relative;
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:.3s ease;
            box-shadow:0 6px 16px rgba(99,102,241,.25);
        }

        .avatar-face:hover{
            transform:scale(1.08) rotate(2deg);
        }

        .face{
            width:26px;
            height:26px;
            position:relative;
        }

        .eye{
            width:6px;
            height:6px;
            background:#111827;
            border-radius:50%;
            position:absolute;
            top:7px;
            animation:blink 4s infinite;
        }

        .eye.left{
            left:3px;
        }

        .eye.right{
            right:3px;
        }

        .mouth{
            width:14px;
            height:7px;
            border-bottom:3px solid #111827;
            border-radius:0 0 20px 20px;
            position:absolute;
            bottom:2px;
            left:50%;
            transform:translateX(-50%);
        }

        @keyframes blink{
            0%,45%,47%,100%{
                transform:scaleY(1);
            }
            46%{
                transform:scaleY(0.1);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Dropdown
        |--------------------------------------------------------------------------
        */
        .dropdown-menu{
            border:none;
            border-radius:18px;
            box-shadow:0 10px 35px rgba(0,0,0,.08);
            padding:.7rem;
            min-width:260px;
            margin-top:14px;
        }

        .dropdown-item{
            border-radius:12px;
            padding:.85rem 1rem;
            transition:.2s ease;
        }

        .dropdown-item:hover{
            background:#f3f4f6;
        }

        .profile-box{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .profile-info h6{
            margin:0;
            font-size:14px;
            font-weight:700;
            color:#111827;
        }

        .profile-info small{
            color:#6b7280;
            font-size:12px;
        }

        .menu-icon{
            font-size:1.1rem;
        }

        .logout-btn:hover{
            background:#fef2f2!important;
        }

        .theme-toggle{
            width:42px;
            height:42px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            transition:.25s;
            margin-right:10px;
        }

        .theme-toggle:hover{
            background:#f3f4f6;
        }
    </style>

    <!-- Mobile Menu -->
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4"
           href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center ms-auto"
         id="navbar-collapse">

        <ul class="navbar-nav flex-row align-items-center ms-auto">

            <!-- Theme Toggle -->
            <li class="nav-item">
                <a class="nav-link theme-toggle hide-arrow"
                   href="javascript:void(0);">

                    <i class="bx bx-sun bx-sm"></i>

                </a>
            </li>

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">

                <a class="nav-link dropdown-toggle hide-arrow p-0"
                   href="javascript:void(0);"
                   data-bs-toggle="dropdown">

                    <!-- Animated Face -->
                    <div class="avatar-face">

                        <div class="face">

                            <div class="eye left"></div>

                            <div class="eye right"></div>

                            <div class="mouth"></div>

                        </div>

                    </div>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <?php if(auth()->guard()->check()): ?>

                    <!-- User Info -->
                    <li>

                        <a class="dropdown-item"
                           href="javascript:void(0);">

                            <div class="profile-box">

                                <div class="avatar-face">

                                    <div class="face">

                                        <div class="eye left"></div>

                                        <div class="eye right"></div>

                                        <div class="mouth"></div>

                                    </div>

                                </div>

                                <div class="profile-info">

                                    <h6>
                                        <?php echo e(Auth::user()->name); ?>

                                    </h6>

                                    <small>
                                        <?php echo e(ucfirst(Auth::user()->role)); ?>

                                    </small>

                                </div>

                            </div>

                        </a>

                    </li>

                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>

                    <!-- Profile -->
                    <li>

                        <a class="dropdown-item"
                           href="#">

                            <i class="bx bx-user me-2 menu-icon"></i>

                            <span class="align-middle">
                                My Profile
                            </span>

                        </a>

                    </li>

                    <!-- Settings -->
                    <li>

                        <a class="dropdown-item"
                           href="#">

                            <i class="bx bx-cog me-2 menu-icon"></i>

                            <span class="align-middle">
                                Settings
                            </span>

                        </a>

                    </li>

                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>

                    <!-- Logout -->
                    <li>

                        <form method="POST"
                              action="<?php echo e(Auth::user()->role === 'teacher'
                                    ? route('teacher.logout')
                                    : route('student.logout')); ?>"
                              id="navbar-logout-form">

                            <?php echo csrf_field(); ?>

                            <a class="dropdown-item logout-btn"
                               href="#"
                               onclick="event.preventDefault();
                               document.getElementById('navbar-logout-form').submit();">

                                <i class="bx bx-power-off me-2 text-danger"></i>

                                <span class="align-middle text-danger">
                                    Log Out
                                </span>

                            </a>

                        </form>

                    </li>

                    <?php else: ?>

                    <!-- Login -->
                    <li>

                        <a class="dropdown-item"
                           href="<?php echo e(route('login')); ?>">

                            <i class="bx bx-log-in me-2"></i>

                            Login

                        </a>

                    </li>

                    <!-- Register Teacher -->
                    <li>

                        <a class="dropdown-item"
                           href="<?php echo e(route('teacher.register')); ?>">

                            <i class="bx bx-user-plus me-2"></i>

                            Register as Teacher

                        </a>

                    </li>

                    <!-- Register Student -->
                    <li>

                        <a class="dropdown-item"
                           href="<?php echo e(route('student.register')); ?>">

                            <i class="bx bx-user-plus me-2"></i>

                            Register as Student

                        </a>

                    </li>

                    <?php endif; ?>

                </ul>

            </li>

        </ul>

    </div>

</nav><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>