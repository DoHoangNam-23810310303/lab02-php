<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>

<h2>Thêm sinh viên</h2>

<form method="POST">
    <input type="text" name="fullname" placeholder="Họ tên" required><br><br>
    <input type="text" name="student_code" placeholder="Mã sinh viên" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <button type="submit">Thêm mới</button>
</form>

<?php
// Chỉ xử lý khi bấm nút submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1️⃣ Nhúng file kết nối DB
    require "db_connect.php";

    // 2️⃣ Lấy dữ liệu từ form
    $fullname = $_POST['fullname'];
    $student_code = $_POST['student_code'];
    $email = $_POST['email'];

    // 3️⃣ Câu lệnh SQL (KHÔNG nối chuỗi)
    $sql = "INSERT INTO students (fullname, student_code, email)
            VALUES (?, ?, ?)";

    // 4️⃣ Chuẩn bị câu lệnh
    $stmt = $conn->prepare($sql);

    // 5️⃣ Thực thi + truyền dữ liệu
    $stmt->execute([$fullname, $student_code, $email]);

    // 6️⃣ Thông báo
    echo "<p style='color:green;'>Thêm sinh viên thành công!</p>";
}
?>

</body>
</html>
