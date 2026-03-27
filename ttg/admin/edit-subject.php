<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}

if(isset($_POST['submit'])) {
  $scode = trim($_POST['subjectcode']);
  $sname = trim($_POST['sfname']);
  $semid = intval($_POST['semester_id']);
  $islab = isset($_POST['is_lab']) ? 1 : 0;
  $eid = intval($_GET['editid']);

  // Check duplicate code (excluding current)
  $ret = $dbh->prepare("SELECT id FROM subjects WHERE code=:scode AND id!=:eid");
  $ret->bindParam(':scode', $scode, PDO::PARAM_STR);
  $ret->bindParam(':eid', $eid, PDO::PARAM_INT);
  $ret->execute();

  if($ret->rowCount() == 0) {
    $sql = "UPDATE subjects SET code=:scode, name=:sname, semester_id=:semid, is_lab=:islab WHERE id=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':scode', $scode, PDO::PARAM_STR);
    $query->bindParam(':sname', $sname, PDO::PARAM_STR);
    $query->bindParam(':semid', $semid, PDO::PARAM_INT);
    $query->bindParam(':islab', $islab, PDO::PARAM_INT);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();
    echo '<script>alert("Subject has been updated")</script>';
    echo "<script>window.location.href='subject.php'</script>";
  } else {
    echo '<script>alert("A subject with this code already exists.")</script>';
    echo "<script>window.location.href='subject.php'</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : Edit Subject</title>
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
                                <h1>Edit Subject</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li><a href="subject.php">Subjects</a></li>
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
                                    <h4>Update Subject</h4>
                                    <form method="post">
<?php
$eid = intval($_GET['editid']);
$sql = "SELECT s.*, sem.degree_id, sem.semester_no 
        FROM subjects s 
        JOIN semesters sem ON s.semester_id = sem.id 
        WHERE s.id=:eid";
$query = $dbh->prepare($sql);
$query->bindParam(':eid', $eid, PDO::PARAM_INT);
$query->execute();
$subj = $query->fetch(PDO::FETCH_OBJ);
if($subj) {
  $currentDegreeId = $subj->degree_id;
  $currentSemId = $subj->semester_id;
?>
                                        <div class="basic-form m-t-20">
                                            <div class="form-group">
                                                <label>Degree</label>
                                                <select class="form-control border-none input-flat bg-ash" name="degree_id" id="degree_id" onchange="loadSemesters(this.value)">
                                                    <option value="">Select Degree</option>
<?php
$dq = $dbh->prepare("SELECT * FROM degrees ORDER BY name");
$dq->execute();
$allDegrees = $dq->fetchAll(PDO::FETCH_OBJ);
foreach($allDegrees as $deg) { ?>
                                                    <option value="<?php echo $deg->id;?>" <?php if($deg->id == $currentDegreeId) echo 'selected';?>><?php echo htmlentities($deg->name);?></option>
<?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Semester</label>
                                                <select class="form-control border-none input-flat bg-ash" name="semester_id" id="semester_id" required>
<?php
$sq = $dbh->prepare("SELECT * FROM semesters WHERE degree_id=:did ORDER BY semester_no");
$sq->bindParam(':did', $currentDegreeId, PDO::PARAM_INT);
$sq->execute();
$allSems = $sq->fetchAll(PDO::FETCH_OBJ);
foreach($allSems as $sem) { ?>
                                                    <option value="<?php echo $sem->id;?>" <?php if($sem->id == $currentSemId) echo 'selected';?>><?php echo htmlentities($sem->name);?></option>
<?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Subject Code</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" name="subjectcode" required value="<?php echo htmlentities($subj->code);?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Subject Name</label>
                                                <input type="text" class="form-control border-none input-flat bg-ash" name="sfname" required value="<?php echo htmlentities($subj->name);?>">
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    <input type="checkbox" name="is_lab" value="1" <?php if($subj->is_lab) echo 'checked';?>> &nbsp;This is a Lab / Practical subject
                                                </label>
                                            </div>
                                        </div>
<?php } ?>
                                </div>
                                <button class="btn btn-default btn-lg m-b-10 bg-warning border-none m-r-5 sbmt-btn" type="submit" name="submit">Update</button>
                                <a href="subject.php" class="btn btn-default btn-lg m-b-10 m-l-5 sbmt-btn">Cancel</a>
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