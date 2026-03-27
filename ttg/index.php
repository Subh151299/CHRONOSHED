<?php include('admin/includes/dbconnection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="CHRONOSHED — Smart Scheduling. Zero Conflicts. Revolutonize your college timetable generation." />
    <meta name="keywords" content="timetable generator, SaaS, chronoshed, smart scheduling, automated timetable, substitution system" />
    <meta name="author" content="Divyank Sharma" />
    <title>CHRONOSHED — Smart Automated Time Table Generator</title>
    
    <!-- Favicon using the provided CHRONOSHED icon -->
    <link rel="icon" type="image/png" href="assets/images/CHRONOSHED_icon.png" />

    <!-- Premium Styles -->
    <link href="css/chronoshed.css" rel="stylesheet" />
</head>
<body>

    <!-- ABSTRACT BACKGROUND -->
    <div class="bg-ambient">
        <div class="bg-ambient-grain"></div>
    </div>

    <!-- ==========================================================================
         NAVBAR (Glass Header)
         ========================================================================== -->
    <nav class="c-nav" id="c-nav">
        <div class="c-container c-nav__inner">
            <a href="index.php" class="c-nav__brand">
                <img src="assets/images/CHRONOSHED_icon.png" alt="CHRONOSHED Icon" class="c-nav__logo" />
                CHRONOSHED
            </a>

            <button class="c-nav__toggle" id="nav-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>

            <div class="c-nav__links" id="nav-links">
                <a href="#home" class="c-nav__link">Overview</a>
                <a href="#features" class="c-nav__link">Platform</a>
                <a href="#preview" class="c-nav__link">Live Demo</a>
                <a href="#how" class="c-nav__link">Architecture</a>
                <a href="admin/login.php" class="c-nav__link">Admin Console</a>
                <a href="teacher/login.php" class="c-nav__login">Faculty Portal</a>
            </div>
        </div>
    </nav>

    <!-- ==========================================================================
         HERO SECTION (Layered Z-Depth Design)
         ========================================================================== -->
    <header class="s-hero" id="home">
        <!-- Massive Typographic Hook -->
        <div class="s-hero__bg-type">CHRONOS</div>

        <div class="s-hero__glass-plane"></div>

        <div class="c-container">
            <div class="s-hero__content">
                <div class="c-badge reveal-up d-100">
                    <span class="c-badge-dot"></span>
                    Next-Gen Engine v2.0
                </div>

                <h1 class="s-hero__h1 reveal-up d-200">
                    Revolutionize Your College Scheduling with <span class="t-gradient">CHRONOSHED</span>
                </h1>

                <p class="s-hero__sub reveal-up d-300">
                    Automated timetable generation with intelligent substitution and zero scheduling conflicts. Manage classes, faculty, and rooms from one unified SaaS dashboard.
                </p>

                <div class="s-hero__ctas reveal-up d-400">
                    <a href="admin/login.php" class="c-btn c-btn--primary">
                        Deploy Now
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="#preview" class="c-btn c-btn--ghost">
                        View Live Grid
                    </a>
                </div>

                <!-- Floating Date Widget -->
                <div class="s-hero__date">
                    <div class="icon-wrap">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                    <?php echo date('D, M d, Y'); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         FEATURES (Asymmetric Staggered Grid)
         ========================================================================== -->
    <section class="s-features" id="features">
        <div class="c-container">
            <div class="s-section-header reveal-up">
                <div class="c-badge"><span class="c-badge-dot"></span> Platforms</div>
                <h2>Zero Conflicts. Absolute Control.</h2>
                <p>An intelligent scheduling framework designed to handle the complexity of modern university timetables dynamically.</p>
            </div>

            <div class="grid-features">
                <!-- Card 1 -->
                <div class="card-feature reveal-up d-100">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    </div>
                    <h3>Automated Engine</h3>
                    <p>Generate highly optimized, constraint-based timetables instantly without human error.</p>
                </div>
                <!-- Card 2 -->
                <div class="card-feature reveal-up d-200">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </div>
                    <h3>Dynamic Leave Management</h3>
                    <p>Teachers submit leave requests via the portal. The matrix automatically recalculates availability.</p>
                </div>
                <!-- Card 3 -->
                <div class="card-feature reveal-up d-300">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.22-10.27l-5.32 5.32"></path></svg>
                    </div>
                    <h3>Smart Substitution</h3>
                    <p>The system cross-references free periods to autonomously assign the perfect substitute teacher.</p>
                </div>
                <!-- Card 4 -->
                <div class="card-feature reveal-up d-400">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <h3>Conflict-Free Matrix</h3>
                    <p>Architectural safeguards prevent any room or faculty member from double-booking.</p>
                </div>
                <!-- Card 5 -->
                <div class="card-feature reveal-up d-100">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <h3>Role-Based Access</h3>
                    <p>Distinct experiences for Administrators managing data, and Faculty viewing their schedules.</p>
                </div>
                <!-- Card 6 -->
                <div class="card-feature reveal-up d-200">
                    <div class="icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <h3>Real-Time Sync</h3>
                    <p>As soon as a substitution is routed, the global grid updates across all connected clients.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         LIVE TIMETABLE PREVIEW (Glassmorphic Table)
         ========================================================================== -->
    <section class="s-preview" id="preview">
        <div class="c-container">
            <div class="s-section-header reveal-up">
                <div class="c-badge"><span class="c-badge-dot"></span> Live Matrix</div>
                <h2>The Output Grid</h2>
                <p>Observe the calculated schedule. Elegant, readable, and highly organized using frosted UI components.</p>
            </div>

            <div class="table-glass-wrap reveal-up d-200">
            <?php
                // Fetch actual data from DB just like the old index.php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

                // 1) Get timeslots
                $slotQuery = $dbh->query("SELECT DISTINCT start_time, end_time FROM timeslots ORDER BY start_time");
                $timeSlots = $slotQuery->fetchAll(PDO::FETCH_OBJ);

                // 2) Get global timetable data
                $ttQuery = $dbh->query(
                    "SELECT ts.day, ts.start_time, ts.end_time,
                            c.name AS class_name, s.name AS subject_name,
                            t.name AS teacher_name, cr.room_no
                     FROM timetable tt
                     JOIN timeslots ts ON ts.id = tt.timeslot_id
                     JOIN classes c   ON c.id  = tt.class_id
                     JOIN subjects s  ON s.id  = tt.subject_id
                     JOIN teachers t  ON t.id  = tt.teacher_id
                     LEFT JOIN classrooms cr ON cr.id = tt.classroom_id
                     ORDER BY ts.start_time, ts.day"
                );
                $ttRows = $ttQuery->fetchAll(PDO::FETCH_OBJ);

                // 3) Get today's substitutions
                $today = date('Y-m-d');
                $subQuery = $dbh->prepare(
                    "SELECT sub.day, sub.start_time, sub.end_time,
                            c.name AS class_name, s.name AS sub_teacher
                     FROM substitutions subs
                     JOIN timeslots sub ON sub.id = subs.timeslot_id
                     JOIN classes c     ON c.id   = subs.class_id
                     JOIN teachers s    ON s.id   = subs.substitute_teacher_id
                     WHERE subs.sub_date = :today AND subs.status = 'assigned'"
                );
                $subQuery->execute([':today' => $today]);
                $todaySubs = $subQuery->fetchAll(PDO::FETCH_OBJ);

                // Map data
                $grid = [];
                $subGrid = [];
                foreach ($ttRows as $r) {
                    $grid[$r->day][$r->start_time][] = $r;
                }
                foreach ($todaySubs as $sr) {
                    $subGrid[$sr->day][$sr->start_time][$sr->class_name] = $sr->sub_teacher;
                }

                if (empty($timeSlots)) {
                    // Fallback to dummy data if DB is empty to display the beautiful UI
                    $timeSlots = [
                        (object)['start_time' => '09:00', 'end_time' => '10:00'],
                        (object)['start_time' => '10:00', 'end_time' => '11:00'],
                        (object)['start_time' => '11:15', 'end_time' => '12:15']
                    ];
                    foreach($days as $d) {
                        foreach($timeSlots as $ts) {
                            $grid[$d][$ts->start_time][] = (object)[
                                'subject_name' => 'Pending Auth',
                                'class_name' => 'Demo DB',
                                'teacher_name' => 'Awaiting Generation',
                                'room_no' => 'N/A'
                            ];
                        }
                    }
                }
            ?>
                <table class="tt-table">
                    <thead>
                        <tr>
                            <th style="width: 140px;">Period</th>
                            <?php 
                            $todayName = date('l');
                            foreach ($days as $d): 
                                $isTodayClass = ($d === $todayName) ? 'is-today' : '';
                            ?>
                                <th class="<?php echo $isTodayClass; ?>">
                                    <?php echo $d; ?>
                                    <?php if($d === $todayName) echo '<span style="opacity:0.6;font-size:0.75rem;margin-left:4px;">(Current)</span>'; ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $periodNum = 1;
                        foreach ($timeSlots as $slot): 
                            $startT = substr($slot->start_time, 0, 5);
                            $endT   = substr($slot->end_time, 0, 5);
                        ?>
                        <tr>
                            <td class="time-col">
                                Period <?php echo $periodNum++; ?>
                                <small><?php echo $startT . ' - ' . $endT; ?></small>
                            </td>
                            <?php foreach ($days as $d): 
                                $entries = $grid[$d][$slot->start_time] ?? [];
                                $isTodayCell = ($d === $todayName) ? 'is-today-col' : '';
                            ?>
                            <td>
                                <?php if (empty($entries)): ?>
                                    <div class="cell-empty">Open Block</div>
                                <?php else: ?>
                                    <?php foreach ($entries as $e): 
                                        $subTeacher = $subGrid[$d][$slot->start_time][$e->class_name] ?? null;
                                        $activeTeacher = $subTeacher ? $subTeacher : $e->teacher_name;
                                    ?>
                                        <div class="cell-block <?php echo $isTodayCell; ?>">
                                            <div class="cb-subject"><?php echo htmlentities($e->subject_name); ?></div>
                                            <div class="cb-room"><?php echo htmlentities($e->class_name); ?> · Rm <?php echo htmlentities($e->room_no ?? '--'); ?></div>
                                            
                                            <div class="cb-teacher">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--c-accent-blue)" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                                <?php echo htmlentities($activeTeacher); ?>
                                                <?php if($subTeacher): ?>
                                                    <span style="color:#06B6D4;font-size:0.7rem;font-weight:700;margin-left:auto;">[SUB]</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         HOW IT WORKS (Scroll Drawing SVG)
         ========================================================================== -->
    <section class="s-how" id="how">
        <div class="c-container">
            <div class="s-section-header reveal-up">
                <div class="c-badge"><span class="c-badge-dot"></span> Architecture</div>
                <h2>The Processing Pipeline</h2>
                <p>A logical 4-step sequence from raw data ingestion to intelligent timetable output and disruption management.</p>
            </div>

            <div class="how-container" id="how-section">
                <!-- SVG Connecting Line -->
                <div class="how-svg-bg"></div>
                <svg class="how-svg" preserveAspectRatio="none">
                    <line x1="1" y1="0" x2="1" y2="100%"></line>
                </svg>

                <div class="how-step">
                    <div class="empty"></div>
                    <div class="how-node">
                        <img src="assets/images/CHRONOSHED_icon.png" alt="Setup" />
                    </div>
                    <div class="content">
                        <span class="step-num">Step 01</span>
                        <h3>Data Ingestion</h3>
                        <p>Administrators configure the foundation: Faculty profiles, Subjects, physical Classrooms, and structural Time Slots into the chronometric database.</p>
                    </div>
                </div>

                <div class="how-step">
                    <div class="empty"></div>
                    <div class="how-node">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div class="content">
                        <span class="step-num">Step 02</span>
                        <h3>Matrix Generation</h3>
                        <p>The core engine compiles the constraints and auto-generates a globally optimized, 100% conflict-free timetable across all departments.</p>
                    </div>
                </div>

                <div class="how-step">
                    <div class="empty"></div>
                    <div class="how-node">
                        <img src="assets/images/CHRONOSHED_icon.png" alt="Leave" />
                    </div>
                    <div class="content">
                        <span class="step-num">Step 03</span>
                        <h3>Disruption Logging</h3>
                        <p>Faculty members encounter real-world absence. They utilize the Teacher Portal to flag unavailability dates within the system.</p>
                    </div>
                </div>

                <div class="how-step">
                    <div class="empty"></div>
                    <div class="how-node">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12A9 9 0 0 1 3 12"></path><path d="M21 12v-2"></path><path d="M16 2.5a9.05 9.05 0 0 0-4-.5 9 9 0 0 0-9 9"></path><path d="M3 12v2"></path><path d="M8 21.5a9.05 9.05 0 0 0 4 .5 9 9 0 0 0 9-9"></path><polygon points="12 2 12 12 19 12"></polygon></svg>
                    </div>
                    <div class="content">
                        <span class="step-num">Step 04</span>
                        <h3>Autonomous Routing</h3>
                        <p>CHRONOSHED instantly detects the scheduling gap, isolates available faculty, and routes a substitution assignment seamlessly.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         FOOTER (SaaS Minimal)
         ========================================================================== -->
    <footer class="s-footer">
        <div class="c-container">
            <div class="footer-inner">
                <div class="brand-footer">
                    <img src="assets/images/CHRONOSHED_full_logo.png" alt="CHRONOSHED Logo" />
                </div>
                
                <div class="footer-links">
                    <a href="#home">Platform Overview</a>
                    <a href="#features">Capabilities</a>
                    <a href="#preview">Live Data</a>
                    <a href="admin/login.php">Admin Sign In</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> CHRONOSHED. All rights reserved.</p>
                <p>System Engineered by <strong>Divyank Sharma</strong></p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/chronoshed.js"></script>
</body>
</html>
