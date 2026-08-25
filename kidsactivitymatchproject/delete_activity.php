<?php
session_start();
include "db.php";
include "log_action.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION['role'] != "instructor") {
    echo "אין לך הרשאה לבצע פעולה זו";
    exit();
}

$instructor_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: my_activities.php");
    exit();
}

$id = $_GET['id'];

/* מחיקת התאמות של החוג קודם */
$conn->query("DELETE FROM matching WHERE activity_id='$id'");

/* מחיקת החוג רק אם הוא שייך למדריך המחובר */
$sql = "DELETE FROM activities
        WHERE id='$id' AND instructor_id='$instructor_id'";

if ($conn->query($sql) === TRUE) {
logAction($conn, $_SESSION['user_id'], "מחיקת חוג");
    header("Location: my_activities.php?msg=activity_deleted");
    exit();
} else {
    echo "שגיאה במחיקת החוג: " . $conn->error;
}
?>