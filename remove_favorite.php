<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: my_favorites.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$favorite_id = $_POST['favorite_id'];

$sql = "DELETE FROM favorites 
        WHERE id='$favorite_id' 
        AND user_id='$user_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: my_favorites.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>