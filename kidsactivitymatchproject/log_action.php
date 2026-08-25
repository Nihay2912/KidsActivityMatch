<?php

/*
    רישום פעולה שבוצעה על ידי משתמש
    בטבלת logs.
*/

function logAction($conn, $user_id, $action)
{
    $sql = "INSERT INTO logs (user_id, action)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return;
    }

    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
    $stmt->close();
}

?>