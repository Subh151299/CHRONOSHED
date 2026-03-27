<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid  = $_SESSION['teacher_id'];
$flash = '';

if (isset($_POST['apply'])) {
    $leave_date = $_POST['leave_date'];
    $reason     = trim($_POST['reason']);

    // Validate date is not in the past
    if (strtotime($leave_date) < strtotime(date('Y-m-d'))) {
        $flash = '<div class="alert alert-danger">Cannot apply leave for a past date.</div>';
    } else {
        // Check for duplicate (pending or approved for same date)
        $chk = $dbh->prepare(
            "SELECT id FROM leaves WHERE teacher_id = :tid AND leave_date = :d AND status != 'rejected'"
        );
        $chk->execute([':tid' => $tid, ':d' => $leave_date]);

        if ($chk->rowCount() > 0) {
            $flash = '<div class="alert alert-warning">You already have a leave request for this date.</div>';
        } else {
            $ins = $dbh->prepare(
                "INSERT INTO leaves (teacher_id, leave_date, reason) VALUES (:tid, :d, :reason)"
            );
            $ins->execute([':tid' => $tid, ':d' => $leave_date, ':reason' => $reason]);

            if ($dbh->lastInsertId() > 0) {
                echo "<script>alert('Leave applied successfully! Awaiting admin approval.'); window.location.href='my-leaves.php';</script>";
            } else {
                $flash = '<div class="alert alert-danger">Something went wrong. Please try again.</div>';
            }
        }
    }
}

// Count existing pending leaves
$pendCount = $dbh->prepare("SELECT COUNT(*) FROM leaves WHERE teacher_id=:tid AND status='pending'");
$pendCount->execute([':tid' => $tid]);
$pending = $pendCount->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Apply for Leave — TTG Teacher</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .leave-info-box { background:#eaf4fb; border-left:4px solid #3498db;
                          padding:12px 16px; border-radius:4px; margin-bottom:20px; font-size:13px; }
        .form-card { max-width: 600px; }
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
                    <div class="page-header"><div class="page-title"><h1>Apply for Leave</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Apply Leave</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">
                <?php echo $flash; ?>

                <?php if ($pending > 0): ?>
                <div class="leave-info-box">
                    ℹ️ You have <strong><?php echo $pending; ?></strong> pending leave request(s) awaiting admin approval.
                    <a href="my-leaves.php">View them here</a>.
                </div>
                <?php endif; ?>

                <div class="card alert form-card">
                    <div class="card-header pr"><h4>Full Day Leave Application</h4></div>
                    <div class="card-body">
                        <p class="text-muted" style="font-size:13px;">
                            Applying for a full-day leave will cover <strong>all periods</strong> on the selected date.
                            The system will automatically find a substitute teacher for each period when your leave is approved.
                        </p>
                        <form method="post">
                            <div class="form-group">
                                <label>Leave Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="leave_date"
                                       required min="<?php echo date('Y-m-d'); ?>"
                                       value="<?php echo isset($_POST['leave_date']) ? htmlentities($_POST['leave_date']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label>Reason <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="reason" rows="4" required
                                          placeholder="Please provide a reason for your leave..."><?php echo isset($_POST['reason']) ? htmlentities($_POST['reason']) : ''; ?></textarea>
                            </div>
                            <button type="submit" name="apply" class="btn btn-warning m-b-10 m-r-5">
                                <i class="ti-check"></i> Submit Leave Application
                            </button>
                            <button type="reset" class="btn btn-default m-b-10">Clear</button>
                        </form>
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
