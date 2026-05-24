<?php
include "db.php";

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    // Update opened status (only if not already opened)
    $update = mysqli_query($conn, "UPDATE mail_logs SET opened = 1 WHERE id = $id AND opened = 0");
    
    // Optional: log error if query fails
    if(!$update){
        error_log("track.php failed: " . mysqli_error($conn));
    }
}
// Send a 1x1 transparent pixel
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
?>