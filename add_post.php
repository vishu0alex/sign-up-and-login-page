<?php
session_start();
header('Content-Type: application/json');
require_once 'db.php';
if(!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'error'=>'Not logged']); exit; }
$uid = $_SESSION['user_id'];

$description = trim($_POST['description'] ?? '');
$image_name = null;

if(isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE){
    $f = $_FILES['image'];
    $allowed = ['image/jpeg','image/png','image/gif'];
    if($f['error']!==0){ echo json_encode(['success'=>false,'error'=>'Upload error']); exit; }
    if(!in_array(mime_content_type($f['tmp_name']),$allowed)){ echo json_encode(['success'=>false,'error'=>'Invalid file type']); exit; }
    if($f['size']>3*1024*1024){ echo json_encode(['success'=>false,'error'=>'Max 3MB']); exit; }
    $ext = pathinfo($f['name'],PATHINFO_EXTENSION);
    $image_name = uniqid('post_',true).'.'.$ext;
    move_uploaded_file($f['tmp_name'],__DIR__.'/uploads/'.$image_name);
}

$stmt = $conn->prepare("INSERT INTO posts (user_id, description, image) VALUES (?,?,?)");
$stmt->bind_param('iss',$uid,$description,$image_name);
if($stmt->execute()){
    $id = $stmt->insert_id;
    $html = '<div class="post" id="post-'.$id.'">'
          . '<div class="small">'.date('Y-m-d H:i:s').'</div>'
          . '<p>'.nl2br(htmlspecialchars($description)).'</p>';
    if($image_name) $html .= '<img src="uploads/'.htmlspecialchars($image_name).'">';
    $html .= '<div style="margin-top:8px;">'
          . '<button class="btn btn-like" data-id="'.$id.'">Like (<span class="likes-count">0</span>)</button> '
          . '<button class="btn btn-dislike" data-id="'.$id.'">Dislike (<span class="dislikes-count">0</span>)</button> '
          . '<button class="btn delete-post" data-id="'.$id.'">Delete</button>'
          . '</div></div>';
    echo json_encode(['success'=>true,'html'=>$html]);
} else echo json_encode(['success'=>false,'error'=>'DB error']);
$stmt->close();
