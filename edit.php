<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM wppk_posts WHERE ID = $id");
$post = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = $_POST['post_title'];
    $content = $_POST['post_content'];
    $type    = $_POST['post_type'];
    $status  = $_POST['post_status'];

    $sql = "UPDATE wppk_posts 
            SET post_title='$title',
                post_content='$content',
                post_type='$type',
                post_status='$status'
            WHERE ID=$id";

    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
</head>
<body>

<h2>SỬA BÀI VIẾT</h2>

<form method="post">
    Tiêu đề:<br>
    <input type="text" name="post_title"
           value="<?= htmlspecialchars($post['post_title']) ?>" required><br><br>

    Nội dung:<br>
    <textarea name="post_content" rows="5" cols="50"><?= htmlspecialchars($post['post_content']) ?></textarea><br><br>

    Loại bài viết:<br>
    <select name="post_type">
        <option value="post" <?= $post['post_type']=='post'?'selected':'' ?>>Post</option>
        <option value="page" <?= $post['post_type']=='page'?'selected':'' ?>>Page</option>
    </select><br><br>

    Trạng thái:<br>
    <select name="post_status">
        <option value="publish" <?= $post['post_status']=='publish'?'selected':'' ?>>Publish</option>
        <option value="draft" <?= $post['post_status']=='draft'?'selected':'' ?>>Draft</option>
    </select><br><br>

    <button type="submit">Cập nhật</button>
    <a href="index.php">Quay lại</a>
</form>

</body>
</html>
