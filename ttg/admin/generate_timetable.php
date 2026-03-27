<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('includes/auth_check.php');

$classes    = $dbh->query("SELECT id FROM classes")->fetchAll(PDO::FETCH_ASSOC);
$classrooms = $dbh->query("SELECT id FROM classrooms")->fetchAll(PDO::FETCH_ASSOC);
$timeslots  = $dbh->query("SELECT id FROM timeslots")->fetchAll(PDO::FETCH_ASSOC);

// Clear previous timetable
$dbh->exec("DELETE FROM timetable");

// Prepared statements
$subjectStmt   = $dbh->prepare("SELECT subject_id FROM class_subject WHERE class_id = :class_id");
$teacherStmt   = $dbh->prepare("SELECT teacher_id FROM teacher_subject WHERE subject_id = :subject_id LIMIT 1");
$checkTeacher  = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_id = :teacher_id AND timeslot_id = :timeslot_id");
$checkRoom     = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE classroom_id = :classroom_id AND timeslot_id = :timeslot_id");
$checkEntry    = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE class_id = :class_id AND timeslot_id = :timeslot_id");
$insertStmt    = $dbh->prepare(
    "INSERT INTO timetable (class_id, subject_id, teacher_id, classroom_id, timeslot_id)
     VALUES (:class_id, :subject_id, :teacher_id, :classroom_id, :timeslot_id)"
);

$conflicts = [];
$assigned  = 0;

foreach ($classes as $class) {
    $class_id = $class['id'];

    $subjectStmt->execute(['class_id' => $class_id]);
    $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($subjects)) continue;

    foreach ($timeslots as $timeslot) {
        $timeslot_id = $timeslot['id'];

        // Skip if this class already has something in this slot
        $checkEntry->execute(['class_id' => $class_id, 'timeslot_id' => $timeslot_id]);
        if ($checkEntry->fetchColumn() > 0) continue;

        shuffle($subjects);

        foreach ($subjects as $subject) {
            $subject_id = $subject['subject_id'];

            $teacherStmt->execute(['subject_id' => $subject_id]);
            $teacher = $teacherStmt->fetch(PDO::FETCH_ASSOC);
            if (!$teacher) continue;
            $teacher_id = $teacher['teacher_id'];

            // Conflict: teacher already teaching another class at this slot
            $checkTeacher->execute(['teacher_id' => $teacher_id, 'timeslot_id' => $timeslot_id]);
            if ($checkTeacher->fetchColumn() > 0) {
                $conflicts[] = "Teacher conflict at timeslot #$timeslot_id (teacher #$teacher_id)";
                continue;
            }

            // Find an available classroom (not already booked at this timeslot)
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
                $conflicts[] = "No free classroom at timeslot #$timeslot_id for class #$class_id";
                continue;
            }

            $insertStmt->execute([
                'class_id'    => $class_id,
                'subject_id'  => $subject_id,
                'teacher_id'  => $teacher_id,
                'classroom_id'=> $freeRoom,
                'timeslot_id' => $timeslot_id,
            ]);
            $assigned++;
            break; // one entry per class per timeslot
        }
    }
}

$summary = "Timetable generated: <strong>$assigned</strong> entries assigned.";
if (!empty($conflicts)) {
    $summary .= " <strong>" . count($conflicts) . " conflict(s) detected</strong> (skipped).";
}

echo "<script>alert('$summary'); window.location.href='time-table.php';</script>";
?>
