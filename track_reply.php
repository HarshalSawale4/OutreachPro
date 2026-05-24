<?php
include "db.php";

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    // When someone clicks the reply link, mark both opened and replied as 1
    $update = mysqli_query($conn, "UPDATE mail_logs SET opened = 1, replied = 1 WHERE id = $id AND replied = 0");
    
    if(!$update){
        error_log("track_reply.php failed: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Reply Recorded</title></head>
<body style="font-family: Arial; text-align: center; padding: 50px;">
    <h2>✅ Thank you for your interest!</h2>
    <p>Your reply has been recorded. You can now reply directly to the original email.</p>
</body>
</html>