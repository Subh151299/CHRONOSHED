<?php
session_start();
include('includes/dbconnection.php');

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $dbh->prepare("SELECT id, name, password FROM teachers WHERE email = :email AND password IS NOT NULL");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $teacher = $stmt->fetch(PDO::FETCH_OBJ);

    if ($teacher && password_verify($password, $teacher->password)) {
        $_SESSION['teacher_id']   = $teacher->id;
        $_SESSION['teacher_name'] = $teacher->name;
        echo "<script>document.location = 'dashboard.php';</script>";
    } else {
        $error = "Invalid email or password. Contact admin if you don't have login credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Teacher Login — Time Table Generator</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-primary">
<div class="unix-login">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-lg-offset-3">
                <div class="login-content">
                    <div class="login-logo">
                        <a href="../index.php"><span>Teacher Portal — TTG</span></a>
                    </div>
                    <div class="login-form">
                        <h4>Teacher Login</h4>
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" placeholder="your@email.com"
                                       name="email" required value="<?php echo isset($_POST['email']) ? htmlentities($_POST['email']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" placeholder="Password" name="password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary btn-flat m-b-30 m-t-30">
                                Sign In
                            </button>
                            <br>
                            <label><a href="../index.php">← Back to Home</a></label>
                            <label class="pull-right"><a href="../admin/login.php">Admin Login</a></label>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/lib/jquery.min.js"></script>
<script src="../assets/js/lib/bootstrap.min.js"></script>
</body>
</html>
