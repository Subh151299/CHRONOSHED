<?php
// Teacher session guard — include at top of every teacher page
if (empty($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}
