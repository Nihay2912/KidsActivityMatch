<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: my_children.php");
    exit();
}

$id = $_GET['id'];

/* בדיקה שהילד שייך להורה המחובר */
$check_sql = "SELECT * FROM children WHERE id='$id' AND user_id='$user_id'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows == 0) {
    echo "אין לך הרשאה למחוק ילד זה";
    exit();
}

/* מחיקת התאמות של הילד */
$conn->query("DELETE FROM matching WHERE child_id='$id'");

/* מחיקת הילד */
$conn->query("DELETE FROM children WHERE id='$id' AND user_id='$user_id'");

header("Location: my_children.php");
exit();
?>