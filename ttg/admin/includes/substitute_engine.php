<?php
/**
 * Substitute Assignment Engine
 * Called when admin approves a teacher leave request.
 *
 * Logic:
 *  1. Get the leave record (teacher + date)
 *  2. Determine the day of week from the leave date
 *  3. Find ALL timeslots for that day
 *  4. For each timeslot, check if the on-leave teacher is scheduled
 *  5. If yes, find a FREE teacher (not already teaching that period, not on approved leave)
 *  6. Assign substitute or mark period as no_sub_available
 *
 * @param  int $leave_id  ID from the leaves table
 * @param  PDO $dbh       Active database connection
 * @return array          ['successes' => int, 'warnings' => string[]]
 */
function assignSubstitutes(int $leave_id, PDO $dbh): array
{
    $successes = 0;
    $warnings  = [];

    // --- 1. Load the leave record ---
    $stmt = $dbh->prepare("SELECT l.*, t.name AS teacher_name
                           FROM leaves l
                           JOIN teachers t ON t.id = l.teacher_id
                           WHERE l.id = :lid");
    $stmt->execute([':lid' => $leave_id]);
    $leave = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$leave) {
        return ['successes' => 0, 'warnings' => ['Leave record not found.']];
    }

    $teacher_id = (int)$leave->teacher_id;
    $leave_date = $leave->leave_date;

    // --- 2. Day of week from date (e.g. "Monday") ---
    $dayName = date('l', strtotime($leave_date));

    // --- 3. Get all timeslots for this day ---
    $stmt = $dbh->prepare("SELECT * FROM timeslots WHERE day = :day ORDER BY start_time");
    $stmt->execute([':day' => $dayName]);
    $timeslots = $stmt->fetchAll(PDO::FETCH_OBJ);

    if (empty($timeslots)) {
        return ['successes' => 0, 'warnings' => ["No timeslots found for $dayName. Timetable may not cover this day."]];
    }

    // Prepare reusable statements
    $ttStmt   = $dbh->prepare(
        "SELECT tt.*, c.name AS class_name, s.name AS subject_name
         FROM timetable tt
         JOIN classes c ON c.id = tt.class_id
         JOIN subjects s ON s.id = tt.subject_id
         WHERE tt.teacher_id = :tid AND tt.timeslot_id = :slotid"
    );

    $freeStmt = $dbh->prepare(
        "SELECT t.id, t.name
         FROM teachers t
         WHERE t.id != :tid
           AND t.id NOT IN (
               SELECT DISTINCT teacher_id FROM timetable WHERE timeslot_id = :slotid
           )
           AND t.id NOT IN (
               SELECT l2.teacher_id FROM leaves l2
               WHERE l2.leave_date = :ldate AND l2.status = 'approved'
           )
         LIMIT 1"
    );

    $insStmt  = $dbh->prepare(
        "INSERT INTO substitutions
             (leave_id, original_teacher_id, substitute_teacher_id,
              class_id, timeslot_id, subject_id, sub_date, status)
         VALUES
             (:lid, :otid, :stid, :cid, :tsid, :sid, :sdate, :status)"
    );

    // --- 4. Process each timeslot ---
    foreach ($timeslots as $slot) {
        // Check if the on-leave teacher is scheduled for this period
        $ttStmt->execute([':tid' => $teacher_id, ':slotid' => $slot->id]);
        $entries = $ttStmt->fetchAll(PDO::FETCH_OBJ);

        foreach ($entries as $entry) {
            // --- 5. Find a free teacher ---
            $freeStmt->execute([
                ':tid'    => $teacher_id,
                ':slotid' => $slot->id,
                ':ldate'  => $leave_date,
            ]);
            $sub = $freeStmt->fetch(PDO::FETCH_OBJ);

            if ($sub) {
                // --- 6. Assign substitute ---
                $insStmt->execute([
                    ':lid'    => $leave_id,
                    ':otid'   => $teacher_id,
                    ':stid'   => $sub->id,
                    ':cid'    => $entry->class_id,
                    ':tsid'   => $slot->id,
                    ':sid'    => $entry->subject_id,
                    ':sdate'  => $leave_date,
                    ':status' => 'assigned',
                ]);
                $successes++;
            } else {
                // --- No substitute available ---
                $insStmt->execute([
                    ':lid'    => $leave_id,
                    ':otid'   => $teacher_id,
                    ':stid'   => null,
                    ':cid'    => $entry->class_id,
                    ':tsid'   => $slot->id,
                    ':sid'    => $entry->subject_id,
                    ':sdate'  => $leave_date,
                    ':status' => 'no_sub_available',
                ]);
                $warnings[] = "⚠️ No substitute available for <strong>{$entry->class_name}</strong>"
                            . " at <strong>{$slot->start_time} – {$slot->end_time}</strong>."
                            . " Period left unassigned.";
            }
        }
    }

    return ['successes' => $successes, 'warnings' => $warnings];
}
