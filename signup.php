<?php
session_start();
require_once 'db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $age = intval($_POST['age'] ?? 0);
    if ($fullname === '') $errors[] = "Full name required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
    if (strlen($password) < 6) $errors[] = "Password must be >=6 chars";
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "Email already registered";
    $stmt->close();
    $profile_pic_name = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['profile_pic'];
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $profile_pic_name = uniqid('p_', true) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $profile_pic_name);
    }
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (fullname,email,password,age,profile_pic) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssis', $fullname, $email, $hash, $age, $profile_pic_name);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            header('Location: profile.php'); exit;
        } else { $errors[] = "DB error"; }
        $stmt->close();
    }
}
?><!doctype html><html><head><meta charset="utf-8"><title>Signup</title><link rel="stylesheet" href="css/style.css"></head><body>
<h2>Signup</h2>
<?php if ($errors) echo implode('<br>', $errors); ?>
<form method="post" enctype="multipart/form-data">
<input name="fullname" placeholder="Full Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<input type="number" name="age" placeholder="Age"><br>
<input type="file" name="profile_pic"><br>
<button type="submit">Sign Up</button>
</form>
<a href="login.php">Login</a>
</body></html>