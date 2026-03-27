<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid = $_SESSION['teacher_id'];

$stmt = $dbh->prepare(
    "SELECT s.sub_date, s.status, s.notes,
            ts.day, ts.start_time, ts.end_time,
            c.name AS class_name, sub.name AS subject_name,
            ot.name AS original_teacher,
            l.leave_date, l.reason AS leave_reason
     FROM substitutions s
     JOIN timeslots ts ON ts.id = s.timeslot_id
     JOIN classes c ON c.id = s.class_id
     JOIN subjects sub ON sub.id = s.subject_id
     JOIN teachers ot ON ot.id = s.original_teacher_id
     JOIN leaves l ON l.id = s.leave_id
     WHERE s.substitute_teacher_id = :tid
     ORDER BY s.sub_date DESC, ts.start_time ASC"
);
$stmt->execute([':tid' => $tid]);
$duties = $stmt->fetchAll(PDO::FETCH_OBJ);

// Count upcoming duties
$today = date('Y-m-d');
$upcoming = array_filter($duties, fn($d) => $d->sub_date >= $today);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Substitute Duties — TTG Teacher</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .upcoming-badge { background:#2980b9; color:#fff; padding:3px 9px; border-radius:10px; font-size:11px; }
        .past-badge     { background:#bdc3c7; color:#fff; padding:3px 9px; border-radius:10px; font-size:11px; }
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
                    <div class="page-header"><div class="page-title"><h1>My Substitute Duties</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Substitute Duties</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">

                <?php if (!empty($upcoming)): ?>
                <div class="alert alert-info">
                    📌 You have <strong><?php echo count($upcoming); ?></strong> upcoming substitute duty(ies).
                </div>
                <?php endif; ?>

                <div class="card alert">
                    <div class="card-header pr"><h4>All Substitute Assignments</h4></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Day & Time</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Covering For</th>
                                        <th>When</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($duties)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No substitute duties assigned yet.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $n = 1; foreach ($duties as $d): $isUpcoming = ($d->sub_date >= $today); ?>
                                    <tr>
                                        <td><?php echo $n++; ?></td>
                                        <td><strong><?php echo htmlentities($d->sub_date); ?></strong></td>
                                        <td>
                                            <?php echo htmlentities($d->day); ?><br>
                                            <small><?php echo substr($d->start_time,0,5).'–'.substr($d->end_time,0,5); ?></small>
                                        </td>
                                        <td><?php echo htmlentities($d->class_name); ?></td>
                                        <td><?php echo htmlentities($d->subject_name); ?></td>
                                        <td>
                                            <span class="text-danger"><?php echo htmlentities($d->original_teacher); ?></span>
                                            <br><small class="text-muted"><?php echo htmlentities($d->leave_reason ?? ''); ?></small>
                                        </td>
                                        <td>
                                            <?php if ($isUpcoming): ?>
                                                <span class="upcoming-badge">Upcoming</span>
                                            <?php else: ?>
                                                <span class="past-badge">Past</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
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
