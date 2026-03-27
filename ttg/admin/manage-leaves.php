<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');
include_once('includes/substitute_engine.php');

$flash_success = '';
$flash_warnings = [];

// --- Approve Leave ---
if (isset($_GET['approve'])) {
    $lid = intval($_GET['approve']);

    // Check not already processed
    $chk = $dbh->prepare("SELECT status FROM leaves WHERE id = :id");
    $chk->execute([':id' => $lid]);
    $chkRow = $chk->fetch(PDO::FETCH_OBJ);

    if ($chkRow && $chkRow->status === 'pending') {
        $upd = $dbh->prepare("UPDATE leaves SET status='approved', processed_at=NOW() WHERE id=:id");
        $upd->execute([':id' => $lid]);

        $result = assignSubstitutes($lid, $dbh);
        $flash_success  = "Leave approved. " . $result['successes'] . " substitute(s) assigned.";
        $flash_warnings = $result['warnings'];
    } else {
        $flash_success = "Leave already processed.";
    }
}

// --- Reject Leave ---
if (isset($_GET['reject'])) {
    $lid    = intval($_GET['reject']);
    $note   = isset($_GET['note']) ? trim($_GET['note']) : '';
    $upd = $dbh->prepare("UPDATE leaves SET status='rejected', processed_at=NOW(), admin_note=:note WHERE id=:id AND status='pending'");
    $upd->execute([':id' => $lid, ':note' => $note]);
    $flash_success = "Leave request rejected.";
}

// --- Manual substitute override ---
if (isset($_POST['override_sub'])) {
    $sub_id  = intval($_POST['sub_id']);
    $new_tid = intval($_POST['new_teacher_id']);
    $upd = $dbh->prepare("UPDATE substitutions SET substitute_teacher_id=:tid, status='override', override_by_admin=1, notes=:notes WHERE id=:sid");
    $upd->execute([':tid' => $new_tid, ':notes' => 'Admin manual override', ':sid' => $sub_id]);
    $flash_success = "Substitution updated.";
}

// --- Filter ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'pending';
$allowed = ['pending', 'approved', 'rejected', 'all'];
if (!in_array($filter, $allowed)) $filter = 'pending';

$whereClause = ($filter !== 'all') ? "WHERE l.status = '$filter'" : "";

$sql = "SELECT l.id, l.leave_date, l.reason, l.status, l.applied_at, l.admin_note,
               t.id AS teacher_id, t.name AS teacher_name, t.email
        FROM leaves l
        JOIN teachers t ON t.id = l.teacher_id
        $whereClause
        ORDER BY l.applied_at DESC";
$query = $dbh->prepare($sql);
$query->execute();
$leaves = $query->fetchAll(PDO::FETCH_OBJ);

// Fetch all teachers for override dropdown
$allTeachers = $dbh->query("SELECT id, name FROM teachers ORDER BY name")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Leaves — TTG Admin</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .badge-pending  { background:#f0ad4e; color:#fff; padding:4px 10px; border-radius:12px; font-size:12px; }
        .badge-approved { background:#5cb85c; color:#fff; padding:4px 10px; border-radius:12px; font-size:12px; }
        .badge-rejected { background:#d9534f; color:#fff; padding:4px 10px; border-radius:12px; font-size:12px; }
        .badge-no-sub   { background:#e67e22; color:#fff; padding:3px 8px;  border-radius:12px; font-size:11px; }
        .warning-box    { background:#fff3cd; border:1px solid #ffc107; border-radius:6px; padding:12px 16px; margin-bottom:16px; }
        .subs-mini-table td, .subs-mini-table th { font-size:12px; padding:4px 8px; }
    </style>
</head>
<body>
<?php include_once('includes/sidebar.php'); ?>
<?php include_once('includes/header.php'); ?>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header"><div class="page-title"><h1>Manage Teacher Leaves</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Manage Leaves</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">

                <!-- Flash Messages -->
                <?php if ($flash_success): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?php echo $flash_success; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($flash_warnings)): ?>
                    <div class="warning-box">
                        <strong>⚠️ Warnings — No substitute available for the following periods:</strong><br>
                        <?php foreach ($flash_warnings as $w) echo "<div>$w</div>"; ?>
                    </div>
                <?php endif; ?>

                <!-- Filter Tabs -->
                <div class="card alert">
                    <div class="card-header">
                        <ul class="nav nav-tabs" role="tablist">
                            <?php foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label): ?>
                                <li role="presentation" <?php if ($filter === $key) echo 'class="active"'; ?>>
                                    <a href="?filter=<?php echo $key; ?>"><?php echo $label; ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Teacher</th>
                                        <th>Email</th>
                                        <th>Leave Date</th>
                                        <th>Day</th>
                                        <th>Reason</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (count($leaves) === 0): ?>
                                    <tr><td colspan="9" class="text-center">No leave requests found.</td></tr>
                                <?php else: ?>
                                    <?php $cnt = 1; foreach ($leaves as $row): ?>
                                    <tr>
                                        <td><?php echo $cnt++; ?></td>
                                        <td><strong><?php echo htmlentities($row->teacher_name); ?></strong></td>
                                        <td><?php echo htmlentities($row->email ?? '—'); ?></td>
                                        <td><?php echo htmlentities($row->leave_date); ?></td>
                                        <td><?php echo date('l', strtotime($row->leave_date)); ?></td>
                                        <td><?php echo htmlentities($row->reason ?? '—'); ?></td>
                                        <td><?php echo htmlentities(date('d M Y, h:i A', strtotime($row->applied_at))); ?></td>
                                        <td>
                                            <span class="badge-<?php echo $row->status; ?>">
                                                <?php echo ucfirst($row->status); ?>
                                            </span>
                                            <?php if ($row->admin_note): ?>
                                                <br><small class="text-muted"><?php echo htmlentities($row->admin_note); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row->status === 'pending'): ?>
                                                <a href="?approve=<?php echo $row->id; ?>&filter=<?php echo $filter; ?>"
                                                   class="btn btn-success btn-xs"
                                                   onclick="return confirm('Approve this leave and auto-assign substitutes?')">
                                                    ✔ Approve
                                                </a>
                                                <a href="?reject=<?php echo $row->id; ?>&filter=<?php echo $filter; ?>"
                                                   class="btn btn-danger btn-xs"
                                                   onclick="return confirm('Reject this leave request?')">
                                                    ✘ Reject
                                                </a>
                                            <?php elseif ($row->status === 'approved'): ?>
                                                <a href="substitution-log.php?leave_id=<?php echo $row->id; ?>"
                                                   class="btn btn-info btn-xs">
                                                    View Subs
                                                </a>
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

            </div><!-- /main-content -->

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
