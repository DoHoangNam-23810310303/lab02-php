<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form POST</title>
</head>
<body>

<h2>Đăng ký (POST)</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Tên"><br><br>
    <input type="password" name="password" placeholder="Mật khẩu"><br><br>
    <button type="submit">Gửi</button>
</form>

<?php
if (isset($_POST['name'])) {
    echo "Đã nhận thông tin của " . $_POST['name'];
}
?>

</body>
</html>
