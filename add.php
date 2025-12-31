<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = $_POST['post_title'];
    $content = $_POST['post_content'];
    $type    = $_POST['post_type'];
    $status  = $_POST['post_status'];

    $sql = "INSERT INTO wppk_posts 
            (post_title, post_content, post_type, post_status) 
            VALUES ('$title', '$content', '$type', '$status')";

    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm bài viết</title>
</head>
<body>

<h2>THÊM BÀI VIẾT</h2>

<form method="post">
    Tiêu đề:<br>
    <input type="text" name="post_title" required><br><br>

    Nội dung:<br>
    <textarea name="post_content" rows="5" cols="50"></textarea><br><br>

    Loại bài viết:<br>
    <select name="post_type">
        <option value="post">Post</option>
        <option value="page">Page</option>
    </select><br><br>

    Trạng thái:<br>
    <select name="post_status">
        <option value="publish">Publish</option>
        <option value="draft">Draft</option>
    </select><br><br>

    <button type="submit">Lưu</button>
    <a href="index.php">Quay lại</a>
</form>

</body>
</html>
