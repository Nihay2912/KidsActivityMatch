<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: add_child.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$interests = $_POST['interests'];
$city = $_POST['city'];
$notes = $_POST['notes'];
if (empty($name) || empty($age) || empty($gender) || empty($city)) {
    header("Location: add_child.html?msg=missing_fields");
    exit();
}
$check_sql = "SELECT * FROM children
              WHERE user_id='$user_id'
              AND name='$name'
              AND age='$age'";

$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    header("Location: my_children.php?msg=child_exists");
    exit();
}
$sql = "INSERT INTO children
(user_id, name, age, gender, interests, city, notes)
VALUES
('$user_id', '$name', '$age', '$gender',
 '$interests', '$city', '$notes')";

if ($conn->query($sql) === TRUE) {
    header("Location: my_children.php?msg=child_added");
    exit();
} else {
    header("Location: add_child.html?msg=error");
    exit();
}
?>