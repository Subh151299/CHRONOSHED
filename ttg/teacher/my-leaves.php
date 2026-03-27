<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid = $_SESSION['teacher_id'];

$stmt = $dbh->prepare(
    "SELECT l.id, l.leave_date, l.reason, l.status, l.admin_note,
            l.applied_at, l.processed_at
     FROM leaves l
     WHERE l.teacher_id = :tid
     ORDER BY l.applied_at DESC"
);
$stmt->execute([':tid' => $tid]);
$leaves = $stmt->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Leaves — TTG Teacher</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .badge-pending  { background:#f0ad4e; color:#fff; padding:4px 12px; border-radius:12px; font-size:12px; }
        .badge-approved { background:#5cb85c; color:#fff; padding:4px 12px; border-radius:12px; font-size:12px; }
        .badge-rejected { background:#d9534f; color:#fff; padding:4px 12px; border-radius:12px; font-size:12px; }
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
                    <div class="page-header"><div class="page-title"><h1>My Leave Requests</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">My Leaves</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">
                <div class="card alert">
                    <div class="card-header pr">
                        <h4>All Leave Applications</h4>
                        <a href="apply-leave.php" class="btn btn-warning btn-sm pull-right" style="margin-top:-4px;">
                            + New Application
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Leave Date</th>
                                        <th>Day</th>
                                        <th>Reason</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                        <th>Admin Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($leaves)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No leave requests yet. <a href="apply-leave.php">Apply now</a>.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $n = 1; foreach ($leaves as $l): ?>
                                    <tr>
                                        <td><?php echo $n++; ?></td>
                                        <td><strong><?php echo htmlentities($l->leave_date); ?></strong></td>
                                        <td><?php echo date('l', strtotime($l->leave_date)); ?></td>
                                        <td><?php echo htmlentities($l->reason ?? '—'); ?></td>
                                        <td><?php echo date('d M Y', strtotime($l->applied_at)); ?></td>
                                        <td><span class="badge-<?php echo $l->status; ?>"><?php echo ucfirst($l->status); ?></span></td>
                                        <td>
                                            <?php if ($l->admin_note): ?>
                                                <em><?php echo htmlentities($l->admin_note); ?></em>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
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
