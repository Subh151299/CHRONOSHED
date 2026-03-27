<?php
include('includes/dbconnection.php');

// Return subjects for a given semester_id
if(isset($_POST['semester_id'])) {
  $semester_id = intval($_POST['semester_id']);
  $sql = "SELECT id, code, name, is_lab FROM subjects WHERE semester_id=:sid ORDER BY code";
  $query = $dbh->prepare($sql);
  $query->bindParam(':sid', $semester_id, PDO::PARAM_INT);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);

  echo '<option value="">Select Subject</option>';
  foreach($results as $row) {
    $label = htmlentities($row->code . ' - ' . $row->name);
    if($row->is_lab) $label .= ' [LAB]';
    echo '<option value="' . $row->id . '">' . $label . '</option>';
  }
}
?>
