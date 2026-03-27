<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}

// Allocate teacher to subject
if(isset($_POST['submit'])) {
  $teacher_id = intval($_POST['teacher_id']);
  $subject_id = intval($_POST['subject_id']);

  // Check duplicate
  $ret = $dbh->prepare("SELECT id FROM teacher_subject WHERE teacher_id=:tid AND subject_id=:sid");
  $ret->bindParam(':tid', $teacher_id, PDO::PARAM_INT);
  $ret->bindParam(':sid', $subject_id, PDO::PARAM_INT);
  $ret->execute();

  if($ret->rowCount() == 0) {
    $sql = "INSERT INTO teacher_subject(teacher_id, subject_id) VALUES(:tid, :sid)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':tid', $teacher_id, PDO::PARAM_INT);
    $query->bindParam(':sid', $subject_id, PDO::PARAM_INT);
    $query->execute();
    $LastInsertId = $dbh->lastInsertId();
    if ($LastInsertId > 0) {
      echo '<script>alert("Teacher-Subject allocation done.")</script>';
      echo "<script>window.location.href='subjectclass-allocation.php'</script>";
    } else {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
  } else {
    echo '<script>alert("This teacher is already assigned to this subject.")</script>';
    echo "<script>window.location.href='subjectclass-allocation.php'</script>";
  }
}

// Delete allocation
if(isset($_GET['delid'])) {
  $rid = intval($_GET['delid']);
  $sql = "DELETE FROM teacher_subject WHERE id=:rid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':rid', $rid, PDO::PARAM_INT);
  $query->execute();
  echo "<script>alert('Allocation deleted');</script>";
  echo "<script>window.location.href = 'subjectclass-allocation.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : Teacher-Subject Allocation</title>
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
                                <h1>Teacher-Subject Allocation</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Teacher-Subject Allocation</li>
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
                                    <h4>Assign Teacher to Subject</h4>
                                    <form method="post">
                                        <div class="basic-form m-t-20">
                                            <div class="form-group">
                                                <label>Teacher</label>
                                                <select class="form-control border-none input-flat bg-ash" name="teacher_id" required>
                                                    <option value="">Select Teacher</option>
<?php
$sql = "SELECT * FROM teachers ORDER BY name";
$query = $dbh->prepare($sql);
$query->execute();
$teachers = $query->fetchAll(PDO::FETCH_OBJ);
foreach($teachers as $t) { ?>
                                                    <option value="<?php echo $t->id;?>"><?php echo htmlentities($t->name);?></option>
<?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Degree</label>
                                                <select class="form-control border-none input-flat bg-ash" id="degree_filter" onchange="loadSemesters(this.value)">
                                                    <option value="">Select Degree</option>
<?php
$dq = $dbh->prepare("SELECT * FROM degrees ORDER BY name");
$dq->execute();
$degrees = $dq->fetchAll(PDO::FETCH_OBJ);
foreach($degrees as $deg) { ?>
                                                    <option value="<?php echo $deg->id;?>"><?php echo htmlentities($deg->name);?></option>
<?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Semester</label>
                                                <select class="form-control border-none input-flat bg-ash" id="semester_filter" onchange="loadSubjects(this.value)">
                                                    <option value="">Select Degree First</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Subject</label>
                                                <select class="form-control border-none input-flat bg-ash" name="subject_id" id="subject_id" required>
                                                    <option value="">Select Semester First</option>
                                                </select>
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
                                    <h4>All Teacher-Subject Allocations</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table student-data-table m-t-20">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Teacher</th>
                                                    <th>Subject Code</th>
                                                    <th>Subject Name</th>
                                                    <th>Degree</th>
                                                    <th>Semester</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
<?php
$sql = "SELECT ts.id as rid, t.name as teacher_name, s.code as subject_code, s.name as subject_name,
        d.name as degree_name, sem.name as sem_name
        FROM teacher_subject ts
        JOIN teachers t ON ts.teacher_id = t.id
        JOIN subjects s ON ts.subject_id = s.id
        JOIN semesters sem ON s.semester_id = sem.id
        JOIN degrees d ON sem.degree_id = d.id
        ORDER BY t.name, d.name, sem.semester_no";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
  foreach($results as $row) { ?>
                                                <tr>
                                                    <td><?php echo htmlentities($cnt);?></td>
                                                    <td><?php echo htmlentities($row->teacher_name);?></td>
                                                    <td><strong><?php echo htmlentities($row->subject_code);?></strong></td>
                                                    <td><?php echo htmlentities($row->subject_name);?></td>
                                                    <td><?php echo htmlentities($row->degree_name);?></td>
                                                    <td><?php echo htmlentities($row->sem_name);?></td>
                                                    <td>
                                                        <a href="subjectclass-allocation.php?delid=<?php echo ($row->rid);?>" onclick="return confirm('Remove this allocation?');" class="btn btn-danger btn-xs">Delete</a>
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
            $('#semester_filter').html('<option value="">Select Degree First</option>');
            $('#subject_id').html('<option value="">Select Semester First</option>');
            return;
        }
        $.ajax({
            type: "POST",
            url: "get_semesters.php",
            data: 'degree_id=' + degreeId,
            success: function(data) {
                $("#semester_filter").html(data);
                $('#subject_id').html('<option value="">Select Semester</option>');
            }
        });
    }
    function loadSubjects(semesterId) {
        if(semesterId == '') {
            $('#subject_id').html('<option value="">Select Semester First</option>');
            return;
        }
        $.ajax({
            type: "POST",
            url: "get_subjects.php",
            data: 'semester_id=' + semesterId,
            success: function(data) {
                $("#subject_id").html(data);
            }
        });
    }
    </script>
</body>
</html>