<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$tid = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$tid) { header('Location: manage-teacher.php'); exit(); }

// Load teacher
$stmt = $dbh->prepare("SELECT * FROM teachers WHERE id = :id");
$stmt->execute([':id' => $tid]);
$teacher = $stmt->fetch(PDO::FETCH_OBJ);
if (!$teacher) { header('Location: manage-teacher.php'); exit(); }

// Load assigned subject
$subStmt = $dbh->prepare("SELECT subject_id FROM teacher_subject WHERE teacher_id = :tid");
$subStmt->execute([':tid' => $tid]);
$assignedSub = $subStmt->fetch(PDO::FETCH_OBJ);

$flash = '';

if (isset($_POST['update'])) {
    $name     = trim($_POST['fname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $subid    = intval($_POST['subid']);
    $newpass  = $_POST['new_password'];

    // Check email duplicate (exclude self)
    $chk = $dbh->prepare("SELECT id FROM teachers WHERE email = :email AND id != :tid");
    $chk->execute([':email' => $email, ':tid' => $tid]);

    if ($chk->rowCount() > 0) {
        $flash = '<div class="alert alert-danger">Email already used by another teacher.</div>';
    } else {
        $params = [':name' => $name, ':email' => $email, ':phone' => $phone, ':tid' => $tid];
        $passClause = '';

        if (!empty($newpass)) {
            if (strlen($newpass) < 6) {
                $flash = '<div class="alert alert-danger">New password must be at least 6 characters.</div>';
                goto render;
            }
            $passClause  = ', password = :pass';
            $params[':pass'] = password_hash($newpass, PASSWORD_BCRYPT);
        }

        $upd = $dbh->prepare("UPDATE teachers SET name=:name, email=:email, phone=:phone $passClause WHERE id=:tid");
        $upd->execute($params);

        // Update subject mapping
        $delSub = $dbh->prepare("DELETE FROM teacher_subject WHERE teacher_id = :tid");
        $delSub->execute([':tid' => $tid]);
        $insSub = $dbh->prepare("INSERT INTO teacher_subject (teacher_id, subject_id) VALUES (:tid, :sid)");
        $insSub->execute([':tid' => $tid, ':sid' => $subid]);

        $flash = '<div class="alert alert-success">Teacher updated successfully.</div>';
        // Reload
        $stmt->execute([':id' => $tid]);
        $teacher = $stmt->fetch(PDO::FETCH_OBJ);
        $subStmt->execute([':tid' => $tid]);
        $assignedSub = $subStmt->fetch(PDO::FETCH_OBJ);
    }
}

render:
$subjects = $dbh->query("SELECT * FROM subjects ORDER BY name")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Teacher — TTG Admin</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include_once('includes/sidebar.php'); ?>
<?php include_once('includes/header.php'); ?>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header"><div class="page-title"><h1>Edit Teacher</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="manage-teacher.php">Manage Teachers</a></li>
                            <li class="active">Edit Teacher</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">
                <?php echo $flash; ?>

                <div class="card alert">
                    <div class="card-body">
                        <form method="post">
                            <div class="card-header m-b-20"><h4>Edit: <?php echo htmlentities($teacher->name); ?></h4></div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control border-none input-flat bg-ash"
                                               name="fname" required value="<?php echo htmlentities($teacher->name); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control border-none input-flat bg-ash"
                                               name="email" required value="<?php echo htmlentities($teacher->email ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control border-none input-flat bg-ash"
                                               name="phone" value="<?php echo htmlentities($teacher->phone ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
                                        <input type="password" class="form-control border-none input-flat bg-ash"
                                               name="new_password" placeholder="Min. 6 characters" minlength="6">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Assigned Subject</label>
                                        <select class="form-control border-none input-flat bg-ash" name="subid" required>
                                            <?php foreach ($subjects as $s): ?>
                                                <option value="<?php echo $s->id; ?>"
                                                    <?php if ($assignedSub && $assignedSub->subject_id == $s->id) echo 'selected'; ?>>
                                                    <?php echo htmlentities($s->name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-warning m-b-10 m-r-5" type="submit" name="update">
                                <i class="ti-save"></i> Update Teacher
                            </button>
                            <a href="manage-teacher.php" class="btn btn-default m-b-10">Cancel</a>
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
