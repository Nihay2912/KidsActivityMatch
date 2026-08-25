<?php
session_start();
include "db.php";
include "log_action.php";

if (isset($_SESSION['user_id'])) {
    logAction($conn, $_SESSION['user_id'], "יציאה מהמערכת");
}

session_destroy();

header("Location: login.html");
exit();
?>