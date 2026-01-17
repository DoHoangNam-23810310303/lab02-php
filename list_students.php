<?php require "db_connect.php"; ?>
<!DOCTYPE html>
<html>
<body>

<h2>Danh sách sinh viên</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Họ tên</th>
    <th>Mã SV</th>
    <th>Email</th>
    <th>Hành động</th>
</tr>

<?php
$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $sv) {
    echo "<tr>";
    echo "<td>{$sv['id']}</td>";
    echo "<td>{$sv['fullname']}</td>";
    echo "<td>{$sv['student_code']}</td>";
    echo "<td>{$sv['email']}</td>";
    echo "<td>Sửa | Xóa</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
