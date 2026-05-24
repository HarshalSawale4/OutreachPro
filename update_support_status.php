<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false]);
    exit;
}
include "db.php";

$data = json_decode(file_get_contents('php://input'), true);
$id = (int)$data['id'];
$status = $data['status'];

if(mysqli_query($conn, "UPDATE support_requests SET status='$status' WHERE id=$id")) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>