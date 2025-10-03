<?php
session_start();
header('Content-Type: application/json');
require_once 'db.php';
if(!isset($_SESSION['user_id'])){ echo json_encode(['success'=>false,'error'=>'Not logged']); exit; }
$id = intval($_POST['id'] ?? 0);
$type = $_POST['type'] ?? 'like';
if(!in_array($type,['like','dislike'])){ echo json_encode(['success'=>false,'error'=>'Invalid type']); exit; }

if($type==='like'){
    $stmt=$conn->prepare("UPDATE posts SET likes=likes+1 WHERE id=?");
} else {
    $stmt=$conn->prepare("UPDATE posts SET dislikes=dislikes+1 WHERE id=?");
}
$stmt->bind_param('i',$id);
if($stmt->execute()){
    $stmt2=$conn->prepare("SELECT likes,dislikes FROM posts WHERE id=?");
    $stmt2->bind_param('i',$id);
    $stmt2->execute();
    $stmt2->bind_result($likes,$dislikes);
    if($stmt2->fetch()){
        echo json_encode(['success'=>true,'likes'=>$likes,'dislikes'=>$dislikes]);
    } else echo json_encode(['success'=>false,'error'=>'Fetch error']);
    $stmt2->close();
} else echo json_encode(['success'=>false,'error'=>'Update error']);
$stmt->close();
