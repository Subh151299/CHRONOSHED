<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}

// Add new degree
if(isset($_POST['submit'])) {
  $dname = trim($_POST['degreename']);
  $totsem = intval($_POST['totalsemesters']);

  $ret = $dbh->prepare("SELECT id FROM degrees WHERE name=:dname");
  $ret->bindParam(':dname', $dname, PDO::PARAM_STR);
  $ret->execute();

  if($ret->rowCount() == 0) {
    $sql = "INSERT INTO degrees(name, total_semesters) VALUES(:dname, :totsem)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':dname', $dname, PDO::PARAM_STR);
    $query->bindParam(':totsem', $totsem, PDO::PARAM_INT);
    $query->execute();
    $degreeId = $dbh->lastInsertId();

    if ($degreeId > 0) {
      // Auto-create semesters
      $semStmt = $dbh->prepare("INSERT INTO semesters(degree_id, semester_no, name) VALUES(:did, :sno, :sname)");
      for ($i = 1; $i <= $totsem; $i++) {
        $semName = "Semester " . $i;
        $semStmt->execute(['did' => $degreeId, 'sno' => $i, 'sname' => $semName]);
      }
      echo '<script>alert("Degree has been added with ' . $totsem . ' semesters.")</script>';
      echo "<script>window.location.href='degree.php'</script>";
    } else {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
  } else {
    echo '<script>alert("This Degree already exists.")</script>';
    echo "<script>window.location.href='degree.php'</script>";
  }
}

// Delete degree (cascade deletes semesters and subjects)
if(isset($_GET['delid'])) {
  $rid = intval($_GET['delid']);
  $sql = "DELETE FROM degrees WHERE id=:rid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':rid', $rid, PDO::PARAM_INT);
  $query->execute();
  echo "<script>alert('Degree and all related data deleted');</script>";
  echo "<script>window.location.href = 'degree.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : Manage Degrees</title>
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
                                <h1>Manage Degrees</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Degrees</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="main-content">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card alert">
                                <div class="card-header pr">
                                    <h4>Add New Degree</h4>
                                    <form method="post">
                                        <div class="basic-form m-t-20">
                                            <div class="form-group">
                                                <label>Degree Name</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" placeholder="e.g. BCA, MCA, BCA-MCA" name="degreename" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Total Semesters</label>
                                                <input type="number" class="form-control border-none input-flat bg-ash" placeholder="e.g. 6, 8, 10" name="totalsemesters" min="1" max="12" required>
                                            </div>
                                        </div>
                                </div>
                                <button class="btn btn-default btn-lg m-b-10 bg-warning border-none m-r-5 sbmt-btn" type="submit" name="submit">Save</button>
                                <button class="btn btn-default btn-lg m-b-10 m-l-5 sbmt-btn" type="reset">Reset</button>
                            </form>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card alert">
                                <div class="card-header pr">
                                    <h4>All Degrees</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table student-data-table m-t-20">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Degree Name</th>
                                                    <th>Total Semesters</th>
                                                    <th>Subjects</th>
                                                    <th>Created</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
<?php
$sql = "SELECT d.*, 
        (SELECT COUNT(*) FROM subjects s JOIN semesters sem ON s.semester_id = sem.id WHERE sem.degree_id = d.id) as subject_count 
        FROM degrees d ORDER BY d.name";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
  foreach($results as $row) { ?>
                                                <tr>
                                                    <td><?php echo htmlentities($cnt);?></td>
                                                    <td><strong><?php echo htmlentities($row->name);?></strong></td>
                                                    <td><?php echo htmlentities($row->total_semesters);?></td>
                                                    <td><span class="badge badge-info"><?php echo htmlentities($row->subject_count);?></span></td>
                                                    <td><?php echo htmlentities($row->creationDate);?></td>
                                                    <td>
                                                        <a href="edit-degree.php?editid=<?php echo htmlentities($row->id);?>" class="btn btn-info btn-xs">Edit</a>
                                                        <a href="degree.php?delid=<?php echo ($row->id);?>" onclick="return confirm('This will DELETE this degree and ALL its semesters & subjects. Continue?');" class="btn btn-danger btn-xs">Delete</a>
                                                    </td>
                                                </tr>
<?php $cnt++; }} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Semesters Overview -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card alert">
                                <div class="card-header pr">
                                    <h4>Semesters & Subject Count</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table student-data-table m-t-20">
                                            <thead>
                                                <tr>
                                                    <th>Degree</th>
                                                    <th>Semester</th>
                                                    <th>Theory Subjects</th>
                                                    <th>Lab Subjects</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
<?php
$sql2 = "SELECT d.name as degree_name, sem.semester_no, sem.name as sem_name, sem.id as sem_id,
         (SELECT COUNT(*) FROM subjects WHERE semester_id = sem.id AND is_lab = 0) as theory_count,
         (SELECT COUNT(*) FROM subjects WHERE semester_id = sem.id AND is_lab = 1) as lab_count,
         (SELECT COUNT(*) FROM subjects WHERE semester_id = sem.id) as total_count
         FROM semesters sem JOIN degrees d ON sem.degree_id = d.id
         ORDER BY d.name, sem.semester_no";
$query2 = $dbh->prepare($sql2);
$query2->execute();
$results2 = $query2->fetchAll(PDO::FETCH_OBJ);
if($query2->rowCount() > 0) {
  foreach($results2 as $row2) { ?>
                                                <tr>
                                                    <td><?php echo htmlentities($row2->degree_name);?></td>
                                                    <td><?php echo htmlentities($row2->sem_name);?></td>
                                                    <td><?php echo htmlentities($row2->theory_count);?></td>
                                                    <td><?php echo htmlentities($row2->lab_count);?></td>
                                                    <td><strong><?php echo htmlentities($row2->total_count);?></strong></td>
                                                </tr>
<?php }} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
