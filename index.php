<?php
include "db.php";

$sql = "SELECT ID, post_title, post_status, post_type 
        FROM wppk_posts 
        ORDER BY ID DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách bài viết</title>
</head>
<body>

<h2>DANH SÁCH BÀI VIẾT (wppk_posts)</h2>

<a href="add.php">➕ Thêm bài viết</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Tiêu đề</th>
        <th>Loại</th>
        <th>Trạng thái</th>
        <th>Hành động</th>
    </tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['ID'] ?></td>
        <td><?= htmlspecialchars($row['post_title']) ?></td>
        <td><?= $row['post_type'] ?></td>
        <td><?= $row['post_status'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['ID'] ?>">Sửa</a> |
            <a href="delete.php?id=<?= $row['ID'] ?>"
               onclick="return confirm('Bạn có chắc muốn xóa?')">
               Xóa
            </a>
        </td>
    </tr>
<?php } ?>

</table>

</body>
</html>
