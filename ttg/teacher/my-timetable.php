<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid  = $_SESSION['teacher_id'];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

// Fetch regular schedule organized by day
$stmt = $dbh->prepare(
    "SELECT ts.day, ts.start_time, ts.end_time, ts.period_no,
            c.name AS class_name, s.name AS subject_name, cr.room_no
     FROM timetable tt
     JOIN timeslots ts ON ts.id = tt.timeslot_id
     JOIN classes c ON c.id = tt.class_id
     JOIN subjects s ON s.id = tt.subject_id
     LEFT JOIN classrooms cr ON cr.id = tt.classroom_id
     WHERE tt.teacher_id = :tid
     ORDER BY ts.start_time"
);
$stmt->execute([':tid' => $tid]);
$rows = $stmt->fetchAll(PDO::FETCH_OBJ);

// Organize by day
$schedule = [];
foreach ($days as $d) $schedule[$d] = [];
foreach ($rows as $r) {
    if (isset($schedule[$r->day])) {
        $schedule[$r->day][] = $r;
    }
}

// Fetch substitute duties for today (to show banner if any)
$today      = date('Y-m-d');
$subToday   = $dbh->prepare(
    "SELECT s.sub_date, ts.day, ts.start_time, ts.end_time,
            c.name AS class_name, sub.name AS subject_name, ot.name AS for_teacher
     FROM substitutions s
     JOIN timeslots ts ON ts.id = s.timeslot_id
     JOIN classes c ON c.id = s.class_id
     JOIN subjects sub ON sub.id = s.subject_id
     JOIN teachers ot ON ot.id = s.original_teacher_id
     WHERE s.substitute_teacher_id = :tid
       AND s.sub_date = :today
       AND s.status = 'assigned'
     ORDER BY ts.start_time"
);
$subToday->execute([':tid' => $tid, ':today' => $today]);
$todaySubs = $subToday->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Timetable — TTG Teacher</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .day-card          { border-radius: 8px; margin-bottom: 16px; }
        .day-card .day-hdr { background: #2c3e50; color: #fff; padding: 8px 14px; border-radius: 8px 8px 0 0; font-weight: 600; }
        .day-card.today .day-hdr { background: #2980b9; }
        .period-row        { padding: 8px 14px; border-bottom: 1px solid #eee; }
        .period-row:last-child { border-bottom: none; }
        .sub-duty-banner   { background: #d4efdf; border: 1px solid #27ae60; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px; }
        .time-badge        { background: #ecf0f1; border-radius: 4px; padding: 2px 7px; font-size: 12px; color:#555; }
    </style>
</head>
<body>
<?php include_once('includes/sidebar.php'); ?>
<?php include_once('includes/header.php'); ?>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header"><div class="page-title"><h1>My Weekly Timetable</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">My Timetable</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">

                <?php if (!empty($todaySubs)): ?>
                <div class="sub-duty-banner">
                    <strong>🔔 Substitute Duties Today (<?php echo date('d M Y'); ?>)</strong><br>
                    <?php foreach ($todaySubs as $sd): ?>
                        <span>
                            <?php echo substr($sd->start_time,0,5).'–'.substr($sd->end_time,0,5); ?>
                            — <strong><?php echo htmlentities($sd->class_name); ?></strong>
                            (<?php echo htmlentities($sd->subject_name); ?>)
                            covering for <?php echo htmlentities($sd->for_teacher); ?>
                        </span><br>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="row">
                <?php
                $todayName = date('l');
                foreach ($days as $day):
                    $isToday = ($day === $todayName);
                    $periods = $schedule[$day];
                ?>
                    <div class="col-md-6">
                        <div class="card day-card <?php echo $isToday ? 'today' : ''; ?>">
                            <div class="day-hdr">
                                <?php echo $day; ?>
                                <?php if ($isToday): ?><span style="font-size:11px;opacity:.8;"> ← Today</span><?php endif; ?>
                            </div>
                            <div class="card-body" style="padding:0;">
                                <?php if (empty($periods)): ?>
                                    <div class="period-row text-muted">No classes scheduled.</div>
                                <?php else: ?>
                                    <?php foreach ($periods as $p): ?>
                                    <div class="period-row">
                                        <span class="time-badge">
                                            <?php echo substr($p->start_time,0,5).'–'.substr($p->end_time,0,5); ?>
                                        </span>
                                        &nbsp;
                                        <strong><?php echo htmlentities($p->subject_name); ?></strong>
                                        &nbsp;|&nbsp; <?php echo htmlentities($p->class_name); ?>
                                        <?php if ($p->room_no): ?>
                                            <span class="pull-right text-muted" style="font-size:12px;">Room <?php echo htmlentities($p->room_no); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>

                <?php include_once('includes/footer.php'); ?>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/lib/jquery.min.js"></script>
<script src="../assets/js/lib/jquery.nanoscroller.min.js"></script>
<script src="../assets/js/lib/menubar/sidebar.js"></script>
<script src="../assets/js/lib/bootstrap.min.js"></script>
<script src="../assets/js/scripts.js"></script>
</body>
</html>
