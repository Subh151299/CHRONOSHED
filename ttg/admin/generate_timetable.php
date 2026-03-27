<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

// Get all semesters (grouped by degree)
$semesters = $dbh->query("SELECT sem.id, sem.semester_no, sem.name as sem_name, d.name as degree_name 
                           FROM semesters sem 
                           JOIN degrees d ON sem.degree_id = d.id 
                           ORDER BY d.name, sem.semester_no")->fetchAll(PDO::FETCH_ASSOC);

$classrooms = $dbh->query("SELECT id FROM classrooms")->fetchAll(PDO::FETCH_ASSOC);
$timeslots  = $dbh->query("SELECT id FROM timeslots")->fetchAll(PDO::FETCH_ASSOC);

// Clear previous timetable
$dbh->exec("DELETE FROM timetable");

// Prepared statements
$subjectStmt  = $dbh->prepare("SELECT id as subject_id FROM subjects WHERE semester_id = :semester_id");
$teacherStmt  = $dbh->prepare("SELECT teacher_id FROM teacher_subject WHERE subject_id = :subject_id LIMIT 1");
$checkTeacher = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_id = :teacher_id AND timeslot_id = :timeslot_id");
$checkRoom    = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE classroom_id = :classroom_id AND timeslot_id = :timeslot_id");
$checkEntry   = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE semester_id = :semester_id AND timeslot_id = :timeslot_id");
$insertStmt   = $dbh->prepare(
    "INSERT INTO timetable (semester_id, subject_id, teacher_id, classroom_id, timeslot_id)
     VALUES (:semester_id, :subject_id, :teacher_id, :classroom_id, :timeslot_id)"
);

$conflicts = [];
$assigned  = 0;

foreach ($semesters as $semester) {
    $semester_id = $semester['id'];

    $subjectStmt->execute(['semester_id' => $semester_id]);
    $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($subjects)) continue;

    foreach ($timeslots as $timeslot) {
        $timeslot_id = $timeslot['id'];

        // Skip if this semester already has something in this slot
        $checkEntry->execute(['semester_id' => $semester_id, 'timeslot_id' => $timeslot_id]);
        if ($checkEntry->fetchColumn() > 0) continue;

        shuffle($subjects);

        foreach ($subjects as $subject) {
            $subject_id = $subject['subject_id'];

            $teacherStmt->execute(['subject_id' => $subject_id]);
            $teacher = $teacherStmt->fetch(PDO::FETCH_ASSOC);
            if (!$teacher) continue;
            $teacher_id = $teacher['teacher_id'];

            // Conflict: teacher already teaching another semester at this slot
            $checkTeacher->execute(['teacher_id' => $teacher_id, 'timeslot_id' => $timeslot_id]);
            if ($checkTeacher->fetchColumn() > 0) {
                $conflicts[] = "Teacher conflict at timeslot #$timeslot_id (teacher #$teacher_id)";
                continue;
            }

            // Find an available classroom
            $freeRoom = null;
            shuffle($classrooms);
            foreach ($classrooms as $room) {
                $checkRoom->execute(['classroom_id' => $room['id'], 'timeslot_id' => $timeslot_id]);
                if ($checkRoom->fetchColumn() == 0) {
                    $freeRoom = $room['id'];
                    break;
                }
            }

            if (!$freeRoom) {
                $conflicts[] = "No free classroom at timeslot #$timeslot_id for semester #$semester_id";
                continue;
            }

            $insertStmt->execute([
                'semester_id'  => $semester_id,
                'subject_id'   => $subject_id,
                'teacher_id'   => $teacher_id,
                'classroom_id' => $freeRoom,
                'timeslot_id'  => $timeslot_id,
            ]);
            $assigned++;
            break; // one entry per semester per timeslot
        }
    }
}

$summary = "Timetable generated: <strong>$assigned</strong> entries assigned.";
if (!empty($conflicts)) {
    $summary .= " <strong>" . count($conflicts) . " conflict(s) detected</strong> (skipped).";
}

echo "<script>alert('$summary'); window.location.href='time-table.php';</script>";
?>
