<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once 'db.php';

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT fullname, email, age, profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $email, $age, $profile_pic);
$stmt->fetch();
$stmt->close();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Profile</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="css/style.css">
<style>
body { font-family: Arial; margin: 20px; }
img { max-width: 120px; border-radius: 5px; }
.post { border:1px solid #ccc; padding:10px; margin:10px 0; }
.btn { margin-right: 10px; cursor:pointer; }
textarea { width: 300px; height: 60px; }
</style>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($fullname) ?></h2>
<p>Email: <?= htmlspecialchars($email) ?></p>
<p>Age: <?= htmlspecialchars($age) ?></p>
<?php if ($profile_pic): ?>
<img src="uploads/<?= htmlspecialchars($profile_pic) ?>" alt="Profile Pic">
<?php endif; ?>
<br><a href="logout.php">Logout</a>

<hr>

<h3>Edit Profile</h3>
<form action="edit_profile.php" method="post" enctype="multipart/form-data">
  Full name: <input name="fullname" value="<?= htmlspecialchars($fullname) ?>"><br>
  Age: <input type="number" name="age" value="<?= htmlspecialchars($age) ?>"><br>
  Profile picture: <input type="file" name="profile_pic"><br>
  <button type="submit">Save</button>
</form>

<hr>

<h3>Add Post</h3>
<form id="postForm" enctype="multipart/form-data">
  <textarea name="description" placeholder="Write something..."></textarea><br>
  <input type="file" name="image"><br>
  <button type="submit">Post</button>
</form>

<hr>

<div id="posts">
  <h3>Your Posts</h3>
</div>

<script>
$(function(){

    // Load all posts
    function loadPosts(){
        $.get("get_posts.php", function(html){
            $("#posts").html('<h3>Your Posts</h3>'+html);
        });
    }
    loadPosts();

    // Add post
    $("#postForm").submit(function(e){
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: "add_post.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(res){
                if(res.success){
                    $("#posts").prepend(res.html);
                    $("#postForm")[0].reset();
                } else {
                    alert('Error: '+res.error);
                }
            },
            error: function(){ alert('Something went wrong!'); }
        });
    });

    // Like
    $(document).on("click", ".btn-like", function(){
        var id = $(this).data("id");
        $.post("like_post.php", {id:id, type:'like'}, function(res){
            if(res.success){
                $("#post-" + id + " .likes-count").text(res.likes);
                $("#post-" + id + " .dislikes-count").text(res.dislikes);
            }
        }, 'json');
    });

    // Dislike
    $(document).on("click", ".btn-dislike", function(){
        var id = $(this).data("id");
        $.post("like_post.php", {id:id, type:'dislike'}, function(res){
            if(res.success){
                $("#post-" + id + " .likes-count").text(res.likes);
                $("#post-" + id + " .dislikes-count").text(res.dislikes);
            }
        }, 'json');
    });

    // Delete
    $(document).on("click", ".delete-post", function(){
        if(confirm("Delete this post?")){
            var id = $(this).data("id");
            $.post("delete_post.php", {id:id}, function(res){
                if(res.success){
                    $("#post-" + id).remove();
                } else {
                    alert(res.error);
                }
            }, 'json');
        }
    });

});
</script>

</body>
</html>
