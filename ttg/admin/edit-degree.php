<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}

if(isset($_POST['submit'])) {
  $dname = trim($_POST['degreename']);
  $totsem = intval($_POST['totalsemesters']);
  $eid = intval($_GET['editid']);

  // Check if name already exists (excluding current)
  $ret = $dbh->prepare("SELECT id FROM degrees WHERE name=:dname AND id!=:eid");
  $ret->bindParam(':dname', $dname, PDO::PARAM_STR);
  $ret->bindParam(':eid', $eid, PDO::PARAM_INT);
  $ret->execute();

  if($ret->rowCount() == 0) {
    // Get current total semesters
    $curStmt = $dbh->prepare("SELECT total_semesters FROM degrees WHERE id=:eid");
    $curStmt->bindParam(':eid', $eid, PDO::PARAM_INT);
    $curStmt->execute();
    $curDegree = $curStmt->fetch(PDO::FETCH_OBJ);
    $oldTotal = $curDegree->total_semesters;

    // Update degree
    $sql = "UPDATE degrees SET name=:dname, total_semesters=:totsem WHERE id=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':dname', $dname, PDO::PARAM_STR);
    $query->bindParam(':totsem', $totsem, PDO::PARAM_INT);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();

    // If semesters increased, add new ones
    if ($totsem > $oldTotal) {
      $semStmt = $dbh->prepare("INSERT INTO semesters(degree_id, semester_no, name) VALUES(:did, :sno, :sname)");
      for ($i = $oldTotal + 1; $i <= $totsem; $i++) {
        $semName = "Semester " . $i;
        $semStmt->execute(['did' => $eid, 'sno' => $i, 'sname' => $semName]);
      }
    }
    // If semesters decreased, remove extras (cascade deletes their subjects)
    if ($totsem < $oldTotal) {
      $delStmt = $dbh->prepare("DELETE FROM semesters WHERE degree_id=:did AND semester_no > :maxsem");
      $delStmt->execute(['did' => $eid, 'maxsem' => $totsem]);
    }

    echo '<script>alert("Degree has been updated")</script>';
    echo "<script>window.location.href='degree.php'</script>";
  } else {
    echo '<script>alert("This Degree name already exists.")</script>';
    echo "<script>window.location.href='degree.php'</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : Edit Degree</title>
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include_once('includes/sidebar.php');?>
<?php include_once('includes/header.php');?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Edit Degree</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li><a href="degree.php">Degrees</a></li>
                                    <li class="active">Edit</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="main-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card alert">
                                <div class="card-header pr">
                                    <h4>Update Degree</h4>
                                    <form method="post">
<?php
$eid = intval($_GET['editid']);
$sql = "SELECT * FROM degrees WHERE id=:eid";
$query = $dbh->prepare($sql);
$query->bindParam(':eid', $eid, PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0) {
  foreach($results as $row) { ?>
                                        <div class="basic-form m-t-20">
                                            <div class="form-group">
                                                <label>Degree Name</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" name="degreename" required value="<?php echo htmlentities($row->name);?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Total Semesters</label>
                                                <input type="number" class="form-control border-none input-flat bg-ash" name="totalsemesters" min="1" max="12" required value="<?php echo htmlentities($row->total_semesters);?>">
                                                <small class="text-muted">Warning: Reducing semesters will delete the removed semesters and their subjects.</small>
                                            </div>
                                        </div>
<?php }} ?>
                                </div>
                                <button class="btn btn-default btn-lg m-b-10 bg-warning border-none m-r-5 sbmt-btn" type="submit" name="submit">Update</button>
                                <a href="degree.php" class="btn btn-default btn-lg m-b-10 m-l-5 sbmt-btn">Cancel</a>
                            </form>
                            </div>
                        </div>
                    </div>
                    <?php include_once('includes/footer.php');?>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/lib/jquery.min.js"></script>
    <script src="../assets/js/lib/jquery.nanoscroller.min.js"></script>
    <script src="../assets/js/lib/menubar/sidebar.js"></script>
    <script src="../assets/js/lib/preloader/pace.min.js"></script>
    <script src="../assets/js/lib/bootstrap.min.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>
</html>
