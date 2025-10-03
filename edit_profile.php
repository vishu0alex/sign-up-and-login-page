<?php
// edit_profile.php
session_start();
header('Content-Type: application/json');
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'error'=>'Not logged']); exit; }
$uid = $_SESSION['user_id'];
$fullname = trim($_POST['fullname'] ?? '');
$age = intval($_POST['age'] ?? 0);
if ($fullname === '') { echo json_encode(['success'=>false,'error'=>'Fullname required']); exit; }

$profile_pic_name = null;
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['profile_pic'];
    $allowed = ['image/jpeg','image/png','image/gif'];
    if ($f['error'] !== 0) { echo json_encode(['success'=>false,'error'=>'Upload error']); exit; }
    if (!in_array(mime_content_type($f['tmp_name']), $allowed)) { echo json_encode(['success'=>false,'error'=>'Invalid file type']); exit; }
    if ($f['size'] > 2*1024*1024) { echo json_encode(['success'=>false,'error'=>'Max 2MB']); exit; }
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $profile_pic_name = uniqid('p_', true) . '.' . $ext;
    move_uploaded_file($f['tmp_name'], __DIR__.'/uploads/'.$profile_pic_name);

    // delete old pic
    $stm = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stm->bind_param('i',$uid); $stm->execute(); $stm->bind_result($old); $stm->fetch(); $stm->close();
    if ($old && file_exists(__DIR__ . '/uploads/' . $old)) unlink(__DIR__ . '/uploads/' . $old);
}

if ($profile_pic_name) {
    $stmt = $conn->prepare("UPDATE users SET fullname = ?, age = ?, profile_pic = ? WHERE id = ?");
    $stmt->bind_param('sisi', $fullname, $age, $profile_pic_name, $uid);
} else {
    $stmt = $conn->prepare("UPDATE users SET fullname = ?, age = ? WHERE id = ?");
    $stmt->bind_param('sii', $fullname, $age, $uid);
}

if ($stmt->execute()) echo json_encode(['success'=>true]);
else echo json_encode(['success'=>false,'error'=>'DB error']);
$stmt->close();
