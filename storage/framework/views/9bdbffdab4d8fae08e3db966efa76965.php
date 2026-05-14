<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <title>PMS — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --teacher-accent: #4f46e5;
            --teacher-light: #eef2ff;
            --student-accent: #0ea5e9;
            --student-light: #e0f2fe;
            --bg: #f8f7ff;
            --surface: #ffffff;
            --border: #e5e7eb;
            --text: #111827;
            --muted: #6b7280;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --radius: 14px;
            --shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        body {
            font-family: 'Sora', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(79,70,229,0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(14,165,233,0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        .wrapper { position: relative; z-index: 1; width: 100%; max-width: 480px; }
        .brand { text-align: center; margin-bottom: 2rem; }
        .brand-logo {
            display: inline-flex; align-items: center; justify-content: center;
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--teacher-accent), var(--student-accent));
            border-radius: 16px; margin-bottom: 1rem;
        }
        .brand-logo svg { width: 28px; height: 28px; fill: none; stroke: white; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .brand h1 { font-size: 1.5rem; font-weight: 700; color: var(--text); letter-spacing: -0.02em; }
        .brand p { font-size: 0.85rem; color: var(--muted); margin-top: 0.25rem; }
        .card { background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border); overflow: hidden; }
        .role-toggle { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid var(--border); }
        .role-btn {
            padding: 1.1rem 1rem; border: none; background: transparent; cursor: pointer;
            font-family: 'Sora', sans-serif; font-size: 0.875rem; font-weight: 500; color: var(--muted);
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all 0.25s ease; position: relative;
        }
        .role-btn::after {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0;
            height: 2.5px; border-radius: 2px 2px 0 0; background: transparent; transition: background 0.25s ease;
        }
        .role-btn.active[data-role="teacher"] { color: var(--teacher-accent); background: var(--teacher-light); }
        .role-btn.active[data-role="teacher"]::after { background: var(--teacher-accent); }
        .role-btn.active[data-role="student"] { color: var(--student-accent); background: var(--student-light); }
        .role-btn.active[data-role="student"]::after { background: var(--student-accent); }
        .mode-strip { display: flex; gap: 4px; padding: 1rem 1.5rem 0; }
        .mode-btn {
            padding: 0.4rem 1rem; border: 1px solid var(--border); background: transparent;
            border-radius: 8px; font-family: 'Sora', sans-serif; font-size: 0.8rem;
            font-weight: 500; color: var(--muted); cursor: pointer; transition: all 0.2s;
        }
        .mode-btn.active { color: var(--text); background: var(--bg); border-color: var(--text); }
        .form-body { padding: 1.5rem; }
        .form-section { display: none; }
        .form-section.active { display: block; }
        .alert {
            background: var(--danger-bg); border: 1px solid #fecaca; border-radius: 10px;
            padding: 0.875rem 1rem; font-size: 0.825rem; color: var(--danger);
            margin-bottom: 1.25rem; display: flex; gap: 8px;
        }
        .alert-success { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
        .role-badge {
            display: flex; align-items: center; gap: 8px; padding: 0.75rem 1rem;
            border-radius: 10px; font-size: 0.825rem; font-weight: 500; margin-bottom: 1.25rem;
        }
        .role-badge.teacher { background: var(--teacher-light); color: var(--teacher-accent); border: 1px solid rgba(79,70,229,0.2); }
        .role-badge.student { background: var(--student-light); color: var(--student-accent); border: 1px solid rgba(14,165,233,0.2); }
        .teacher-hint {
            display: none; align-items: center; gap: 6px; padding: 0.65rem 0.875rem;
            background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px;
            font-size: 0.775rem; color: #92400e; margin-bottom: 1rem; font-family: 'JetBrains Mono', monospace;
        }
        .teacher-hint.show { display: flex; }
        .field { margin-bottom: 1.1rem; }
        .field label { display: block; font-size: 0.825rem; font-weight: 500; color: var(--text); margin-bottom: 0.45rem; }
        .field input, .field select {
            width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border);
            border-radius: 10px; font-family: 'Sora', sans-serif; font-size: 0.875rem;
            color: var(--text); background: var(--bg); transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .field input:focus, .field select:focus { border-color: var(--teacher-accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
        body.student-mode .field input:focus, body.student-mode .field select:focus {
            border-color: var(--student-accent); box-shadow: 0 0 0 3px rgba(14,165,233,0.12);
        }
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 3rem; }
        .pw-toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: var(--muted); font-size: 1rem; padding: 4px;
        }
        .extras { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; font-size: 0.8rem; }
        .extras label { display: flex; align-items: center; gap: 6px; color: var(--muted); cursor: pointer; }
        .extras input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--teacher-accent); }
        body.student-mode .extras input[type="checkbox"] { accent-color: var(--student-accent); }
        .submit-btn {
            width: 100%; padding: 0.875rem; border: none; border-radius: 10px;
            font-family: 'Sora', sans-serif; font-size: 0.925rem; font-weight: 600; color: white;
            cursor: pointer; transition: opacity 0.2s, transform 0.15s;
            background: linear-gradient(135deg, var(--teacher-accent), #7c3aed);
        }
        .submit-btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .submit-btn:active { transform: translateY(0); opacity: 1; }
        body.student-mode .submit-btn { background: linear-gradient(135deg, var(--student-accent), #0284c7); }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .info-notice {
            font-size: 0.775rem; color: var(--muted); display: flex; gap: 6px; align-items: flex-start;
            padding: 0.625rem 0.875rem; background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: 8px; margin-bottom: 1.1rem;
        }
        .card-footer {
            padding: 1rem 1.5rem; border-top: 1px solid var(--border); background: #fafafa;
            text-align: center; font-size: 0.8rem; color: var(--muted);
        }
        .card-footer a { font-weight: 600; color: var(--teacher-accent); text-decoration: none; cursor: pointer; }
        body.student-mode .card-footer a { color: var(--student-accent); }
    </style>
</head>
<body id="bodyEl">
    <div class="wrapper">
        <div class="brand">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h1>Project Management System</h1>
            <p>One portal for teachers &amp; students</p>
        </div>

        <div class="card" id="mainCard">
            <div class="role-toggle">
                <button class="role-btn active" data-role="teacher" onclick="switchRole('teacher')">
                    <span>🎓</span> Teacher
                </button>
                <button class="role-btn" data-role="student" onclick="switchRole('student')">
                    <span>👨‍💻</span> Student
                </button>
            </div>

            <div class="mode-strip">
                <button class="mode-btn active" id="loginModeBtn" onclick="switchMode('login')">Sign In</button>
                <button class="mode-btn" id="registerModeBtn" onclick="switchMode('register')">Create Account</button>
            </div>

            <div class="form-body">
                <?php if($errors->any()): ?>
                <div class="alert">
                    ⚠️
                    <div>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($error); ?><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                <div class="alert alert-success">
                    ✅ <?php echo e(session('success')); ?>

                </div>
                <?php endif; ?>

                <!-- TEACHER LOGIN -->
                <div class="form-section active" id="teacher-login">
                    <div class="role-badge teacher">🎓 &nbsp;Signing in as <strong>Teacher</strong></div>
                    <div class="teacher-hint show">⚡ Teacher accounts use institutional email (e.g. j.smith@school.edu)</div>
                    <form method="POST" action="<?php echo e(route('teacher.login')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="field">
                            <label for="tl-email">Institutional Email</label>
                            <input type="email" id="tl-email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="yourname@school.edu" autocomplete="email" />
                        </div>
                        <div class="field">
                            <label for="tl-password">Password</label>
                            <div class="pw-wrap">
                                <input type="password" id="tl-password" name="password" required placeholder="Your password" />
                                <button type="button" class="pw-toggle" onclick="togglePw('tl-password',this)">👁</button>
                            </div>
                        </div>
                        <div class="extras">
                            <label><input type="checkbox" name="remember" /> Remember me</label>
                        </div>
                        <button type="submit" class="submit-btn">Sign In as Teacher →</button>
                    </form>
                </div>

                <!-- STUDENT LOGIN -->
                <div class="form-section" id="student-login">
                    <div class="role-badge student">👨‍💻 &nbsp;Signing in as <strong>Student</strong></div>
                    <form method="POST" action="<?php echo e(route('student.login')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="field">
                            <label for="sl-email">Student Email</label>
                            <input type="email" id="sl-email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="yourname@student.edu" autocomplete="email" />
                        </div>
                        <div class="field">
                            <label for="sl-password">Password</label>
                            <div class="pw-wrap">
                                <input type="password" id="sl-password" name="password" required placeholder="Your password" />
                                <button type="button" class="pw-toggle" onclick="togglePw('sl-password',this)">👁</button>
                            </div>
                        </div>
                        <div class="extras">
                            <label><input type="checkbox" name="remember" /> Remember me</label>
                        </div>
                        <button type="submit" class="submit-btn">Sign In as Student →</button>
                    </form>
                </div>

                <!-- TEACHER REGISTER -->
                <div class="form-section" id="teacher-register">
                    <div class="role-badge teacher">🎓 &nbsp;Creating a <strong>Teacher Account</strong></div>
                    <div class="info-notice">📋 Students will see your name when you create groups and assign projects.</div>
                    <form method="POST" action="<?php echo e(route('teacher.register')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="field">
                            <label for="tr-name">Full Name</label>
                            <input type="text" id="tr-name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Prof. Maria Santos" />
                        </div>
                        <div class="field">
                            <label for="tr-email">Institutional Email</label>
                            <input type="email" id="tr-email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="m.santos@school.edu" />
                        </div>
                        <div class="field">
                            <label for="tr-dept">Department / Subject</label>
                            <select id="tr-dept" name="department">
                                <option value="">— Select Department —</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Information Technology">Information Technology</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Natural Sciences">Natural Sciences</option>
                                <option value="Business Administration">Business Administration</option>
                                <option value="Social Sciences">Social Sciences</option>
                                <option value="Arts and Humanities">Arts and Humanities</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="tr-password">Password</label>
                                <div class="pw-wrap">
                                    <input type="password" id="tr-password" name="password" required placeholder="Min. 8 chars" />
                                    <button type="button" class="pw-toggle" onclick="togglePw('tr-password',this)">👁</button>
                                </div>
                            </div>
                            <div class="field">
                                <label for="tr-confirm">Confirm Password</label>
                                <input type="password" id="tr-confirm" name="password_confirmation" required placeholder="Repeat password" />
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Create Teacher Account →</button>
                    </form>
                </div>

                <!-- STUDENT REGISTER -->
                <div class="form-section" id="student-register">
                    <div class="role-badge student">👨‍💻 &nbsp;Creating a <strong>Student Account</strong></div>
                    <div class="info-notice">🔍 Your teacher gains access to your name, student ID, and course once you register.</div>
                    <form method="POST" action="<?php echo e(route('student.register')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="field">
                            <label for="sr-name">Full Name</label>
                            <input type="text" id="sr-name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Juan Dela Cruz" />
                        </div>
                        <div class="field">
                            <label for="sr-email">Student Email</label>
                            <input type="email" id="sr-email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="juandelacruz@student.edu" />
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="sr-sid">Student ID</label>
                                <input type="text" id="sr-sid" name="student_id" value="<?php echo e(old('student_id')); ?>" placeholder="2024-00001" />
                            </div>
                            <div class="field">
                                <label for="sr-course">Course / Program</label>
                                <select id="sr-course" name="department">
                                    <option value="">— Select Course —</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSEE">BS Electrical Engineering</option>
                                    <option value="BSCE">BS Civil Engineering</option>
                                    <option value="BSME">BS Mechanical Engineering</option>
                                    <option value="BSBA">BS Business Administration</option>
                                    <option value="BSMath">BS Mathematics</option>
                                    <option value="BSED">BS Education</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="sr-password">Password</label>
                                <div class="pw-wrap">
                                    <input type="password" id="sr-password" name="password" required placeholder="Min. 8 chars" />
                                    <button type="button" class="pw-toggle" onclick="togglePw('sr-password',this)">👁</button>
                                </div>
                            </div>
                            <div class="field">
                                <label for="sr-confirm">Confirm Password</label>
                                <input type="password" id="sr-confirm" name="password_confirmation" required placeholder="Repeat password" />
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Create Student Account →</button>
                    </form>
                </div>
            </div>

            <div class="card-footer" id="cardFooter">
                Don't have an account? <a onclick="switchMode('register')">Register here</a>
            </div>
        </div>
    </div>

    <script>
        let currentRole = 'teacher';
        let currentMode = 'login';

        function switchRole(role) {
            currentRole = role;
            document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
            document.querySelector('[data-role="' + role + '"]').classList.add('active');
            document.getElementById('bodyEl').classList.toggle('student-mode', role === 'student');
            showSection();
            updateFooter();
        }

        function switchMode(mode) {
            currentMode = mode;
            document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(mode + 'ModeBtn').classList.add('active');
            showSection();
            updateFooter();
        }

        function showSection() {
            document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
            const el = document.getElementById(currentRole + '-' + currentMode);
            if (el) el.classList.add('active');
        }

        function updateFooter() {
            const footer = document.getElementById('cardFooter');
            if (currentMode === 'login') {
                footer.innerHTML = "Don't have an account? <a onclick=\"switchMode('register')\">Register here</a>";
            } else {
                footer.innerHTML = "Already have an account? <a onclick=\"switchMode('login')\">Sign in here</a>";
            }
        }

        function togglePw(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') { input.type = 'text'; btn.textContent = '🙈'; }
            else { input.type = 'password'; btn.textContent = '👁'; }
        }
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\BROKEN_SYSTEM\resources\views/auth/login.blade.php ENDPATH**/ ?>