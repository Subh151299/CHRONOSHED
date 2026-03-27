<?php
include('includes/dbconnection.php');

// Return semesters for a given degree_id
if(isset($_POST['degree_id'])) {
  $degree_id = intval($_POST['degree_id']);
  $sql = "SELECT id, semester_no, name FROM semesters WHERE degree_id=:did ORDER BY semester_no";
  $query = $dbh->prepare($sql);
  $query->bindParam(':did', $degree_id, PDO::PARAM_INT);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);

  echo '<option value="">Select Semester</option>';
  foreach($results as $row) {
    echo '<option value="' . $row->id . '">' . htmlentities($row->name) . '</option>';
  }
}
?>
