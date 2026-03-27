<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ttgaid'])) {
  header('location:logout.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED : View Timetable</title>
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
                                <h1>Timetable</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Time Table</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="main-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card alert">
                                <div class="card-body">
                                    <a href="generate_timetable.php" class="btn btn-primary">Generate New Timetable</a>
                                    <br />
                                    <small style="color:red;">Once new timetable is generated, the old one will be deleted</small>
                                    <br /><br />

                                    <!-- Filters -->
                                    <form method="get" class="form-inline m-b-20">
                                        <select class="form-control input-sm m-r-10" name="filter_degree" onchange="this.form.submit()">
                                            <option value="">All Degrees</option>
<?php
$dq = $dbh->prepare("SELECT * FROM degrees ORDER BY name");
$dq->execute();
$degrees = $dq->fetchAll(PDO::FETCH_OBJ);
foreach($degrees as $deg) { ?>
                                            <option value="<?php echo $deg->id;?>" <?php if(isset($_GET['filter_degree']) && $_GET['filter_degree'] == $deg->id) echo 'selected'; ?>><?php echo htmlentities($deg->name);?></option>
<?php } ?>
                                        </select>
<?php if(isset($_GET['filter_degree']) && $_GET['filter_degree'] != '') { ?>
                                        <select class="form-control input-sm" name="filter_semester" onchange="this.form.submit()">
                                            <option value="">All Semesters</option>
<?php
$sq = $dbh->prepare("SELECT * FROM semesters WHERE degree_id=:did ORDER BY semester_no");
$sq->bindParam(':did', $_GET['filter_degree'], PDO::PARAM_INT);
$sq->execute();
$sems = $sq->fetchAll(PDO::FETCH_OBJ);
foreach($sems as $sem) { ?>
                                            <option value="<?php echo $sem->id;?>" <?php if(isset($_GET['filter_semester']) && $_GET['filter_semester'] == $sem->id) echo 'selected'; ?>><?php echo htmlentities($sem->name);?></option>
<?php } ?>
                                        </select>
<?php } ?>
                                    </form>

                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" border="1">
                                            <tr>
                                                <th>Degree</th>
                                                <th>Semester</th>
                                                <th>Day</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Subject</th>
                                                <th>Teacher</th>
                                                <th>Classroom</th>
                                            </tr>
<?php
$filterWhere = "";
$params = [];
if(isset($_GET['filter_degree']) && $_GET['filter_degree'] != '') {
  $filterWhere .= " AND d.id = :fdeg";
  $params[':fdeg'] = intval($_GET['filter_degree']);
}
if(isset($_GET['filter_semester']) && $_GET['filter_semester'] != '') {
  $filterWhere .= " AND sem.id = :fsem";
  $params[':fsem'] = intval($_GET['filter_semester']);
}

$sql = "SELECT 
    d.name AS degree_name,
    sem.name AS semester_name,
    timeslots.day, timeslots.start_time, timeslots.end_time, 
    CONCAT(subjects.code, ' - ', subjects.name) AS subject, 
    teachers.name AS teacher, 
    classrooms.room_no 
FROM timetable 
JOIN semesters sem ON timetable.semester_id = sem.id
JOIN degrees d ON sem.degree_id = d.id
JOIN timeslots ON timetable.timeslot_id = timeslots.id
JOIN subjects ON timetable.subject_id = subjects.id
JOIN teachers ON timetable.teacher_id = teachers.id
JOIN classrooms ON timetable.classroom_id = classrooms.id
WHERE 1=1 $filterWhere
ORDER BY d.name, sem.semester_no, timeslots.day, timeslots.start_time";

$query = $dbh->prepare($sql);
foreach($params as $k => $v) {
  $query->bindValue($k, $v, PDO::PARAM_INT);
}
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
  foreach($results as $row) { ?>
                                            <tr>
                                                <td><?php echo htmlentities($row->degree_name); ?></td>
                                                <td><?php echo htmlentities($row->semester_name); ?></td>
                                                <td><?php echo htmlentities($row->day); ?></td>
                                                <td><?php echo htmlentities($row->start_time); ?></td>
                                                <td><?php echo htmlentities($row->end_time); ?></td>
                                                <td><?php echo htmlentities($row->subject); ?></td>
                                                <td><?php echo htmlentities($row->teacher); ?></td>
                                                <td><?php echo htmlentities($row->room_no); ?></td>
                                            </tr>
<?php }} else { ?>
                                            <tr>
                                                <td colspan="8">No timetable generated yet</td>
                                            </tr>
<?php } ?>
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