<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
 header("Location: match_activities.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$activity_id = $_POST['activity_id'];
$child_id = $_POST['child_id'];

/* בדיקה אם החוג כבר במועדפים */
$check_sql = "SELECT * FROM favorites
              WHERE user_id='$user_id'
              AND activity_id='$activity_id'";

$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    header("Location: match_activities.php?child_id=$child_id&msg=favorite_exists");
    exit();
}

/* הוספה למועדפים */
$sql = "INSERT INTO favorites (user_id, activity_id)
        VALUES ('$user_id', '$activity_id')";

if ($conn->query($sql) === TRUE) {
    header("Location: match_activities.php?child_id=$child_id&msg=favorite_added");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>