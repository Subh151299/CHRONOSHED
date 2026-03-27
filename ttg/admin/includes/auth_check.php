<?php
// Admin session guard — include at top of every admin page
if (empty($_SESSION['ttgaid'])) {
    header('Location: logout.php');
    exit();
}
