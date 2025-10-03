<?php
session_start();
header('Content-Type: application/json');
require_once 'db.php';
if(!isset($_SESSION['user_id'])){ echo json_encode(['success'=>false,'error'=>'Not logged']); exit; }
$uid = $_SESSION['user_id'];
$id = intval($_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT image FROM posts WHERE id=? AND user_id=?");
$stmt->bind_param('ii',$id,$uid);
$stmt->execute();
$stmt->bind_result($img);
if($stmt->fetch()){
    $stmt->close();
    $stmt2=$conn->prepare("DELETE FROM posts WHERE id=?");
    $stmt2->bind_param('i',$id);
    if($stmt2->execute()){
        if($img && file_exists(__DIR__.'/uploads/'.$img)) unlink(__DIR__.'/uploads/'.$img);
        echo json_encode(['success'=>true]);
    } else echo json_encode(['success'=>false,'error'=>'DB delete error']);
    $stmt2->close();
} else {
    echo json_encode(['success'=>false,'error'=>'Post not found or not yours']);
    $stmt->close();
}
