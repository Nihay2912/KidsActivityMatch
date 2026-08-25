
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kids_activity_db";
// יצירת חיבור למסד הנתונים
$conn = new mysqli($servername, $username, $password, $dbname);
// בדיקה שהחיבור הצליח
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>