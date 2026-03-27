<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid = $_SESSION['teacher_id'];

// Today's schedule
$today = date('l'); // e.g., "Monday"
$todayStmt = $dbh->prepare(
    "SELECT ts.start_time, ts.end_time, c.name AS class_name, s.name AS subject_name
     FROM timetable tt
     JOIN timeslots ts ON ts.id = tt.timeslot_id
     JOIN classes c ON c.id = tt.class_id
     JOIN subjects s ON s.id = tt.subject_id
     WHERE tt.teacher_id = :tid AND ts.day = :day
     ORDER BY ts.start_time"
);
$todayStmt->execute([':tid' => $tid, ':day' => $today]);
$todaySchedule = $todayStmt->fetchAll(PDO::FETCH_OBJ);

// Recent leaves
$leaveStmt = $dbh->prepare(
    "SELECT leave_date, status, reason FROM leaves WHERE teacher_id = :tid ORDER BY applied_at DESC LIMIT 5"
);
$leaveStmt->execute([':tid' => $tid]);
$recentLeaves = $leaveStmt->fetchAll(PDO::FETCH_OBJ);

// Upcoming substitute duties (this week)
$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd   = date('Y-m-d', strtotime('sunday this week'));
$subStmt   = $dbh->prepare(
    "SELECT s.sub_date, ts.start_time, ts.end_time, c.name AS class_name,
            sub.name AS subject_name, ot.name AS original_teacher, ts.day
     FROM substitutions s
     JOIN timeslots ts ON ts.id = s.timeslot_id
     JOIN classes c ON c.id = s.class_id
     JOIN subjects sub ON sub.id = s.subject_id
     JOIN teachers ot ON ot.id = s.original_teacher_id
     WHERE s.substitute_teacher_id = :tid
       AND s.sub_date BETWEEN :ws AND :we
       AND s.status = 'assigned'
     ORDER BY s.sub_date, ts.start_time"
);
$subStmt->execute([':tid' => $tid, ':ws' => $weekStart, ':we' => $weekEnd]);
$subDuties = $subStmt->fetchAll(PDO::FETCH_OBJ);

// Pending leave count
$pendCount = $dbh->prepare("SELECT COUNT(*) FROM leaves WHERE teacher_id=:tid AND status='pending'");
$pendCount->execute([':tid' => $tid]);
$pendingLeaves = $pendCount->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Teacher Dashboard — TTG</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .stat-card { border-left: 4px solid; padding: 16px; border-radius: 6px; background:#fff; margin-bottom:16px; }
        .stat-card.blue   { border-color: #3498db; }
        .stat-card.green  { border-color: #27ae60; }
        .stat-card.orange { border-color: #f39c12; }
        .stat-card h2 { font-size:2rem; font-weight:700; margin:0; }
        .stat-card p  { margin:0; color:#777; font-size:13px; }
        .badge-pending  { background:#f0ad4e; color:#fff; padding:3px 9px; border-radius:10px; font-size:12px; }
        .badge-approved { background:#5cb85c; color:#fff; padding:3px 9px; border-radius:10px; font-size:12px; }
        .badge-rejected { background:#d9534f; color:#fff; padding:3px 9px; border-radius:10px; font-size:12px; }
    </style>
</head>
<body>
<?php include_once('includes/sidebar.php'); ?>
<?php include_once('includes/header.php'); ?>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Welcome, <?php echo htmlentities($_SESSION['teacher_name']); ?> 👋</h1>
                            <p style="color:#777;margin-top:-8px;"><?php echo date('l, d F Y'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="main-content">

                <!-- Stats Row -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card blue">
                            <h2><?php echo count($todaySchedule); ?></h2>
                            <p>Classes Today (<?php echo $today; ?>)</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card orange">
                            <h2><?php echo $pendingLeaves; ?></h2>
                            <p>Pending Leave Requests</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card green">
                            <h2><?php echo count($subDuties); ?></h2>
                            <p>Substitute Duties This Week</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Today's Schedule -->
                    <div class="col-md-6">
                        <div class="card alert">
                            <div class="card-header pr">
                                <h4>📅 Today's Schedule — <?php echo $today; ?></h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($todaySchedule)): ?>
                                    <p class="text-muted">No classes scheduled today.</p>
                                <?php else: ?>
                                    <table class="table table-striped table-sm">
                                        <thead><tr><th>Time</th><th>Subject</th><th>Class</th></tr></thead>
                                        <tbody>
                                        <?php foreach ($todaySchedule as $p): ?>
                                            <tr>
                                                <td><?php echo substr($p->start_time,0,5) . '–' . substr($p->end_time,0,5); ?></td>
                                                <td><strong><?php echo htmlentities($p->subject_name); ?></strong></td>
                                                <td><?php echo htmlentities($p->class_name); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                                <a href="my-timetable.php" class="btn btn-primary btn-sm">Full Timetable</a>
                            </div>
                        </div>
                    </div>

                    <!-- This week's substitute duties -->
                    <div class="col-md-6">
                        <div class="card alert">
                            <div class="card-header pr">
                                <h4>🔄 Substitute Duties This Week</h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($subDuties)): ?>
                                    <p class="text-muted">No substitute duties assigned this week.</p>
                                <?php else: ?>
                                    <table class="table table-striped table-sm">
                                        <thead><tr><th>Date</th><th>Time</th><th>Class</th><th>For</th></tr></thead>
                                        <tbody>
                                        <?php foreach ($subDuties as $d): ?>
                                            <tr>
                                                <td><?php echo htmlentities($d->sub_date); ?></td>
                                                <td><?php echo substr($d->start_time,0,5).'–'.substr($d->end_time,0,5); ?></td>
                                                <td><?php echo htmlentities($d->class_name); ?></td>
                                                <td><small><?php echo htmlentities($d->original_teacher); ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                                <a href="my-substitutions.php" class="btn btn-info btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Leaves -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card alert">
                            <div class="card-header pr"><h4>🗒 Recent Leave Requests</h4></div>
                            <div class="card-body">
                                <?php if (empty($recentLeaves)): ?>
                                    <p class="text-muted">No leave requests yet. <a href="apply-leave.php">Apply for leave</a></p>
                                <?php else: ?>
                                    <table class="table table-striped table-sm">
                                        <thead><tr><th>Date</th><th>Reason</th><th>Status</th></tr></thead>
                                        <tbody>
                                        <?php foreach ($recentLeaves as $l): ?>
                                            <tr>
                                                <td><?php echo htmlentities($l->leave_date); ?></td>
                                                <td><?php echo htmlentities($l->reason ?? '—'); ?></td>
                                                <td><span class="badge-<?php echo $l->status; ?>"><?php echo ucfirst($l->status); ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <a href="my-leaves.php" class="btn btn-warning btn-sm">View All Leaves</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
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
