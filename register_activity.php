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

$child_id = $_POST['child_id'];
$activity_id = $_POST['activity_id'];

// בדיקה אם כבר קיימת בקשה
$check_sql = "SELECT * FROM matching 
              WHERE child_id = '$child_id' 
              AND activity_id = '$activity_id'";

$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    header("Location: match_activities.php?child_id=$child_id&msg=already_exists");
    exit();
}

// שמירת בקשת הרשמה / התאמה
$sql = "INSERT INTO matching (child_id, activity_id)
        VALUES ('$child_id', '$activity_id')";

if ($conn->query($sql) === TRUE) {
    header("Location: match_activities.php?child_id=$child_id&msg=registration_sent");
    exit();
} else {
    echo "שגיאה בשמירה למסד הנתונים: " . $conn->error;
}
?>