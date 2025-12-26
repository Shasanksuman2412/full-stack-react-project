
<?php
include 'includes/session_check.php';
include 'includes/db.php';
$page_title = "Dashboard";

if ($_SESSION['role'] == 'student') {
    header("Location: student/dashboard.php");
} elseif ($_SESSION['role'] == 'admin') {
    header("Location: admin/dashboard.php");
}
exit();
?>
