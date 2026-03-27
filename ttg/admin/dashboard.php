<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CHRONOSHED Admin : Dashboard</title>
    <link href="../assets/css/lib/chartist/chartist.min.css" rel="stylesheet">
    <link href="../assets/css/lib/owl.carousel.min.css" rel="stylesheet" />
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
                                <h1>Dashboard</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Home</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="main-content">
                    <div class="row">
                        <!-- Total Degrees -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-bookmark-alt f-s-22 color-primary border-primary round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sql1 = "SELECT COUNT(*) FROM degrees";
$query1 = $dbh->prepare($sql1);
$query1->execute();
$totdegrees = $query1->fetchColumn();
?>
                                        <h4 style="color: blue">Total Degrees</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($totdegrees);?></h4>
                                        <a href="degree.php"><h5>View Detail</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Subjects -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-file f-s-22 color-warning border-warning round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sql2 = "SELECT COUNT(*) FROM subjects";
$query2 = $dbh->prepare($sql2);
$query2->execute();
$totsub = $query2->fetchColumn();
?>
                                        <h4 style="color: blue">Total Subjects</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($totsub);?></h4>
                                        <a href="subject.php"><h5>View Detail</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Teachers -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-user f-s-22 color-success border-success round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sql3 = "SELECT COUNT(*) FROM teachers";
$query3 = $dbh->prepare($sql3);
$query3->execute();
$totteacher = $query3->fetchColumn();
?>
                                        <h4 style="color: blue">Total Teachers</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($totteacher);?></h4>
                                        <a href="manage-teacher.php"><h5>View Detail</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Class Rooms -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-file f-s-22 color-danger border-danger round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sql4 = "SELECT COUNT(*) FROM classrooms";
$query4 = $dbh->prepare($sql4);
$query4->execute();
$totclassrooms = $query4->fetchColumn();
?>
                                        <h4 style="color: blue">Total Class Rooms</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($totclassrooms);?></h4>
                                        <a href="class-rooms.php"><h5>View Detail</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Time Slots -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-time f-s-22 color-info border-info round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sql5 = "SELECT COUNT(*) FROM timeslots";
$query5 = $dbh->prepare($sql5);
$query5->execute();
$tottimeslots = $query5->fetchColumn();
?>
                                        <h4 style="color: blue">Total Time Slots</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($tottimeslots);?></h4>
                                        <a href="time-slots.php"><h5>View Detail</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Leaves -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-agenda f-s-22 color-warning border-warning round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sqlLeaves = "SELECT COUNT(*) FROM leaves WHERE status='pending'";
$queryLeaves = $dbh->prepare($sqlLeaves);
$queryLeaves->execute();
$pendingLeaves = $queryLeaves->fetchColumn();
?>
                                        <h4 style="color: blue">Pending Leaves</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($pendingLeaves);?></h4>
                                        <a href="manage-leaves.php"><h5>Review Now</h5></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Substitutions -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="media">
                                    <div class="media-left meida media-middle">
                                        <span><i class="ti-exchange-vertical f-s-22 color-success border-success round-widget"></i></span>
                                    </div>
                                    <div class="media-body media-text-right">
<?php 
$sqlSubs = "SELECT COUNT(*) FROM substitutions WHERE sub_date >= CURDATE()";
$querySubs = $dbh->prepare($sqlSubs);
$querySubs->execute();
$upcomingSubs = $querySubs->fetchColumn();
?>
                                        <h4 style="color: blue">Upcoming Substitutions</h4>
                                        <h4 style="color: blue"><?php echo htmlentities($upcomingSubs);?></h4>
                                        <a href="substitution-log.php"><h5>View Log</h5></a>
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
    <script src="../assets/js/lib/bootstrap.min.js"></script>
    <script src="../assets/js/lib/circle-progress/circle-progress.min.js"></script>
    <script src="../assets/js/lib/circle-progress/circle-progress-init.js"></script>
    <script src="../assets/js/lib/chartist/chartist.min.js"></script>
    <script src="../assets/js/lib/chartist/chartist-init.js"></script>
    <script src="../assets/js/lib/sparklinechart/jquery.sparkline.min.js"></script>
    <script src="../assets/js/lib/sparklinechart/sparkline.init.js"></script>
    <script src="../assets/js/lib/peitychart/jquery.peity.min.js"></script>
    <script src="../assets/js/lib/peitychart/peitychart.init.js"></script>
    <script src="../assets/js/lib/datamap/d3.min.js"></script>
    <script src="../assets/js/lib/datamap/topojson.js"></script>
    <script src="../assets/js/lib/datamap/datamaps.world.min.js"></script>
    <script src="../assets/js/lib/datamap/datamap-init.js"></script>
    <script src="../assets/js/lib/owl-carousel/owl.carousel.min.js"></script>
    <script src="../assets/js/lib/owl-carousel/owl.carousel-init.js"></script>
    <script src="../assets/js/lib/morris-chart/raphael-min.js"></script>
    <script src="../assets/js/lib/morris-chart/morris.js"></script>
    <script src="../assets/js/lib/morris-chart/morris-init.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>
</html>