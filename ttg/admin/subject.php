<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}

// Add new subject
if(isset($_POST['submit'])) {
  $scode = trim($_POST['subjectcode']);
  $sname = trim($_POST['sfname']);
  $semid = intval($_POST['semester_id']);
  $islab = isset($_POST['is_lab']) ? 1 : 0;

  // Check duplicate code
  $ret = $dbh->prepare("SELECT id FROM subjects WHERE code=:scode");
  $ret->bindParam(':scode', $scode, PDO::PARAM_STR);
  $ret->execute();

  if($ret->rowCount() == 0) {
    $sql = "INSERT INTO subjects(code, name, semester_id, is_lab) VALUES(:scode, :sname, :semid, :islab)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':scode', $scode, PDO::PARAM_STR);
    $query->bindParam(':sname', $sname, PDO::PARAM_STR);
    $query->bindParam(':semid', $semid, PDO::PARAM_INT);
    $query->bindParam(':islab', $islab, PDO::PARAM_INT);
    $query->execute();
    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
      echo '<script>alert("Subject has been added.")</script>';
      echo "<script>window.location.href='subject.php'</script>";
    } else {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
  } else {
    echo '<script>alert("Subject with this code already exists.")</script>';
    echo "<script>window.location.href='subject.php'</script>";
  }
}

// Delete subject
if(isset($_GET['delid'])) {
  $rid = intval($_GET['delid']);
  $sql = "DELETE FROM subjects WHERE id=:rid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':rid', $rid, PDO::PARAM_INT);
  $query->execute();
  echo "<script>alert('Subject deleted');</script>";
  echo "<script>window.location.href = 'subject.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : Manage Subjects</title>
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
                                <h1>Manage Subjects</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Subject</li>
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
                                    <h4>Add New Subject</h4>
                                    <form method="post">
                                        <div class="basic-form m-t-20">
                                            <div class="form-group">
                                                <label>Degree</label>
                                                <select class="form-control border-none input-flat bg-ash" name="degree_id" id="degree_id" required onchange="loadSemesters(this.value)">
                                                    <option value="">Select Degree</option>
<?php
$sql = "SELECT * FROM degrees ORDER BY name";
$query = $dbh->prepare($sql);
$query->execute();
$degrees = $query->fetchAll(PDO::FETCH_OBJ);
foreach($degrees as $deg) { ?>
                                                    <option value="<?php echo $deg->id;?>"><?php echo htmlentities($deg->name);?></option>
<?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Semester</label>
                                                <select class="form-control border-none input-flat bg-ash" name="semester_id" id="semester_id" required>
                                                    <option value="">Select Degree First</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Subject Code</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" placeholder="e.g. BCA101" name="subjectcode" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Subject Name</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" placeholder="Subject Full Name" name="sfname" required>
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    <input type="checkbox" name="is_lab" value="1"> &nbsp;This is a Lab / Practical subject
                                                </label>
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
                                    <h4>All Subjects</h4>
                                    <!-- Filter -->
                                    <form method="get" class="form-inline m-t-10">
                                        <select class="form-control input-sm" name="filter_degree" onchange="this.form.submit()">
                                            <option value="">All Degrees</option>
<?php foreach($degrees as $deg) { ?>
                                            <option value="<?php echo $deg->id;?>" <?php if(isset($_GET['filter_degree']) && $_GET['filter_degree'] == $deg->id) echo 'selected'; ?>><?php echo htmlentities($deg->name);?></option>
<?php } ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table student-data-table m-t-20">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Code</th>
                                                    <th>Subject Name</th>
                                                    <th>Degree</th>
                                                    <th>Semester</th>
                                                    <th>Type</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
<?php
$filterSql = "";
$params = [];
if(isset($_GET['filter_degree']) && $_GET['filter_degree'] != '') {
  $filterSql = " AND d.id = :fdeg";
  $params[':fdeg'] = intval($_GET['filter_degree']);
}

$sql = "SELECT s.*, sem.name as sem_name, sem.semester_no, d.name as degree_name 
        FROM subjects s 
        JOIN semesters sem ON s.semester_id = sem.id 
        JOIN degrees d ON sem.degree_id = d.id 
        WHERE 1=1 $filterSql
        ORDER BY d.name, sem.semester_no, s.code";
$query = $dbh->prepare($sql);
foreach($params as $k => $v) {
  $query->bindValue($k, $v, PDO::PARAM_INT);
}
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
  foreach($results as $row) { ?>
                                                <tr>
                                                    <td><?php echo htmlentities($cnt);?></td>
                                                    <td><strong><?php echo htmlentities($row->code);?></strong></td>
                                                    <td><?php echo htmlentities($row->name);?></td>
                                                    <td><?php echo htmlentities($row->degree_name);?></td>
                                                    <td><?php echo htmlentities($row->sem_name);?></td>
                                                    <td>
                                                      <?php if($row->is_lab) { ?>
                                                        <span class="badge" style="background:#e74c3c;color:#fff;">Lab</span>
                                                      <?php } else { ?>
                                                        <span class="badge" style="background:#3498db;color:#fff;">Theory</span>
                                                      <?php } ?>
                                                    </td>
                                                    <td>
                                                        <a href="edit-subject.php?editid=<?php echo htmlentities($row->id);?>" class="btn btn-info btn-xs">Edit</a>
                                                        <a href="subject.php?delid=<?php echo ($row->id);?>" onclick="return confirm('Do you really want to Delete this subject?');" class="btn btn-danger btn-xs">Delete</a>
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
    <script>
    function loadSemesters(degreeId) {
        if(degreeId == '') {
            $('#semester_id').html('<option value="">Select Degree First</option>');
            return;
        }
        $.ajax({
            type: "POST",
            url: "get_semesters.php",
            data: 'degree_id=' + degreeId,
            success: function(data) {
                $("#semester_id").html(data);
            }
        });
    }
    </script>
</body>
</html>