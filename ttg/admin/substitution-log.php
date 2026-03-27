<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

// --- Manual override of substitute ---
if (isset($_POST['override'])) {
    $sub_id    = intval($_POST['sub_id']);
    $new_teach = intval($_POST['new_teacher_id']);
    $upd = $dbh->prepare(
        "UPDATE substitutions
         SET substitute_teacher_id = :new_tid, status = 'override',
             override_by_admin = 1, notes = 'Manual admin override'
         WHERE id = :sid"
    );
    $upd->execute([':new_tid' => $new_teach, ':sid' => $sub_id]);
    $flash = "Substitution updated successfully.";
}

// Optional: filter by leave_id or date
$filterLeaveId = isset($_GET['leave_id']) ? intval($_GET['leave_id']) : null;
$filterDate    = isset($_GET['date']) ? $_GET['date'] : null;

$where = "WHERE 1=1";
$params = [];
if ($filterLeaveId) {
    $where .= " AND s.leave_id = :lid";
    $params[':lid'] = $filterLeaveId;
}
if ($filterDate) {
    $where .= " AND s.sub_date = :sdate";
    $params[':sdate'] = $filterDate;
}

$sql = "SELECT s.*,
               ot.name AS original_teacher,
               st.name AS substitute_teacher,
               c.name  AS class_name,
               sub.name AS subject_name,
               ts.day, ts.start_time, ts.end_time,
               l.leave_date, l.reason
        FROM substitutions s
        JOIN teachers ot ON ot.id = s.original_teacher_id
        LEFT JOIN teachers st ON st.id = s.substitute_teacher_id
        JOIN classes c ON c.id = s.class_id
        JOIN subjects sub ON sub.id = s.subject_id
        JOIN timeslots ts ON ts.id = s.timeslot_id
        JOIN leaves l ON l.id = s.leave_id
        $where
        ORDER BY s.sub_date DESC, ts.start_time ASC";

$query = $dbh->prepare($sql);
$query->execute($params);
$subs = $query->fetchAll(PDO::FETCH_OBJ);

// All teachers for override dropdown
$allTeachers = $dbh->query("SELECT id, name FROM teachers ORDER BY name")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Substitution Log — TTG Admin</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .status-assigned       { color:#27ae60; font-weight:600; }
        .status-no_sub_available { color:#e67e22; font-weight:600; }
        .status-override       { color:#2980b9; font-weight:600; }
        .override-form select  { display:inline; width:auto; height:28px; font-size:12px; }
        .override-form button  { margin-left:4px; }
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
                    <div class="page-header"><div class="page-title"><h1>Substitution Log</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="manage-leaves.php">Leaves</a></li>
                            <li class="active">Substitution Log</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">

                <?php if (!empty($flash)): ?>
                    <div class="alert alert-success"><?php echo $flash; ?></div>
                <?php endif; ?>

                <!-- Date Filter -->
                <div class="card alert" style="padding:12px 16px; margin-bottom:12px;">
                    <form method="get" class="form-inline">
                        <label>Filter by Date:</label>
                        <input type="date" name="date" class="form-control" style="margin:0 8px; width:180px;"
                               value="<?php echo htmlentities($filterDate ?? ''); ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        <a href="substitution-log.php" class="btn btn-default btn-sm">Clear</a>
                    </form>
                </div>

                <div class="card alert">
                    <div class="card-header pr"><h4>All Substitution Records</h4></div>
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
                                        <th>On Leave</th>
                                        <th>Substitute</th>
                                        <th>Status</th>
                                        <th>Override</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (count($subs) === 0): ?>
                                    <tr><td colspan="9" class="text-center">No substitution records found.</td></tr>
                                <?php else: ?>
                                    <?php $n = 1; foreach ($subs as $s): ?>
                                    <tr>
                                        <td><?php echo $n++; ?></td>
                                        <td><?php echo htmlentities($s->sub_date); ?></td>
                                        <td><?php echo htmlentities($s->day . ' ' . substr($s->start_time,0,5) . '–' . substr($s->end_time,0,5)); ?></td>
                                        <td><?php echo htmlentities($s->class_name); ?></td>
                                        <td><?php echo htmlentities($s->subject_name); ?></td>
                                        <td><span class="text-danger"><?php echo htmlentities($s->original_teacher); ?></span></td>
                                        <td>
                                            <?php if ($s->substitute_teacher): ?>
                                                <span class="text-success"><?php echo htmlentities($s->substitute_teacher); ?></span>
                                                <?php if ($s->override_by_admin): echo ' <small><em>(Admin override)</em></small>'; endif; ?>
                                            <?php else: ?>
                                                <span class="text-warning">⚠ None</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-<?php echo $s->status; ?>">
                                                <?php echo ($s->status === 'no_sub_available') ? 'No Sub' : ucfirst($s->status); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="post" class="override-form form-inline">
                                                <input type="hidden" name="sub_id" value="<?php echo $s->id; ?>">
                                                <select name="new_teacher_id" class="form-control" required>
                                                    <option value="">Select...</option>
                                                    <?php foreach ($allTeachers as $t): ?>
                                                        <option value="<?php echo $t->id; ?>"
                                                            <?php if ((int)$s->substitute_teacher_id === (int)$t->id) echo 'selected'; ?>>
                                                            <?php echo htmlentities($t->name); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" name="override" class="btn btn-warning btn-xs">Set</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <?php include_once('includes/footer.php'); ?>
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
