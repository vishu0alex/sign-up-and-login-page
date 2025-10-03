<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) exit;

$uid = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, description, image, likes, dislikes, created_at FROM posts WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i",$uid);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
    echo '<div class="post" id="post-'.$row['id'].'">';
    echo '<div class="small">'.$row['created_at'].'</div>';
    echo '<p>'.nl2br(htmlspecialchars($row['description'])).'</p>';
    if($row['image']) echo '<img src="uploads/'.htmlspecialchars($row['image']).'">';
    echo '<div style="margin-top:8px;">';
    echo '<button class="btn btn-like" data-id="'.$row['id'].'">Like (<span class="likes-count">'.$row['likes'].'</span>)</button>';
    echo '<button class="btn btn-dislike" data-id="'.$row['id'].'">Dislike (<span class="dislikes-count">'.$row['dislikes'].'</span>)</button>';
    echo '<button class="btn delete-post" data-id="'.$row['id'].'">Delete</button>';
    echo '</div></div>';
}
$stmt->close();
