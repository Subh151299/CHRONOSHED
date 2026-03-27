<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$flash = '';

if (isset($_POST['submit'])) {
    $fname   = trim($_POST['fname']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $subid   = intval($_POST['subid']);
    $rawpass = $_POST['password'];

    // Validate password length
    if (strlen($rawpass) < 6) {
        $flash = '<div class="alert alert-danger">Password must be at least 6 characters.</div>';
    } else {
        // Check duplicate name
        $chkName = $dbh->prepare("SELECT id FROM teachers WHERE name = :name");
        $chkName->execute([':name' => $fname]);

        // Check duplicate email
        $chkEmail = $dbh->prepare("SELECT id FROM teachers WHERE email = :email");
        $chkEmail->execute([':email' => $email]);

        if ($chkName->rowCount() > 0) {
            $flash = '<div class="alert alert-danger">Teacher with this name already exists.</div>';
        } elseif ($chkEmail->rowCount() > 0) {
            $flash = '<div class="alert alert-danger">This email is already registered.</div>';
        } else {
            $hashedPass = password_hash($rawpass, PASSWORD_BCRYPT);

            $ins = $dbh->prepare(
                "INSERT INTO teachers (name, email, password, phone) VALUES (:name, :email, :pass, :phone)"
            );
            $ins->execute([
                ':name'  => $fname,
                ':email' => $email,
                ':pass'  => $hashedPass,
                ':phone' => $phone,
            ]);
            $newId = $dbh->lastInsertId();

            if ($newId > 0) {
                // Map teacher to subject
                $mapStmt = $dbh->prepare(
                    "INSERT INTO teacher_subject (teacher_id, subject_id) VALUES (:tid, :sid)"
                );
                $mapStmt->execute([':tid' => $newId, ':sid' => $subid]);
                echo "<script>alert('Teacher added successfully with login credentials.'); window.location.href='manage-teacher.php';</script>";
            } else {
                $flash = '<div class="alert alert-danger">Something went wrong. Please try again.</div>';
            }
        }
    }
}

// Load subjects for dropdown
$subjects = $dbh->query("SELECT * FROM subjects ORDER BY name")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Teacher — TTG Admin</title>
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
                    <div class="page-header"><div class="page-title"><h1>Add Teacher</h1></div></div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header"><div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Add Teacher</li>
                        </ol>
                    </div></div>
                </div>
            </div>

            <div id="main-content">
                <?php echo $flash; ?>

                <div class="card alert">
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="card-header m-b-20"><h4>Teacher Information & Login Credentials</h4></div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control border-none input-flat bg-ash"
                                               name="fname" required placeholder="e.g. Dr. Sharma">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control border-none input-flat bg-ash"
                                               name="email" required placeholder="teacher@college.com">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control border-none input-flat bg-ash"
                                               name="phone" placeholder="Optional">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Login Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control border-none input-flat bg-ash"
                                               name="password" required placeholder="Min. 6 characters"
                                               minlength="6">
                                        <small class="text-muted">Teacher will use this to log in.</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Assign Subject <span class="text-danger">*</span></label>
                                        <select class="form-control border-none input-flat bg-ash" name="subid" required>
                                            <option value="">— Select Subject —</option>
                                            <?php foreach ($subjects as $s): ?>
                                                <option value="<?php echo $s->id; ?>">
                                                    <?php echo htmlentities($s->name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-warning m-b-10 m-r-5" type="submit" name="submit">
                                <i class="ti-save"></i> Save Teacher
                            </button>
                            <button class="btn btn-default m-b-10" type="reset">Reset</button>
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