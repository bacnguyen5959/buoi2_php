<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .form-container { max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
        .success { margin-top: 20px; padding: 15px; background-color: #d4edda; border: 1px solid #c3e6cb; border-radius: 3px; color: #155724; }
        .error { margin-top: 20px; padding: 15px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 3px; color: #721c24; }
        label { display: block; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Thêm sinh viên mới</h2>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Nhúng file db_connect.php
            include 'db_connect.php';
            
            // Lấy dữ liệu từ $_POST
            $fullname = trim($_POST['fullname']);
            $student_code = trim($_POST['student_code']);
            $email = trim($_POST['email']);
            
            if (!empty($fullname) && !empty($student_code) && !empty($email)) {
                try {
                    // Viết câu lệnh INSERT sử dụng Prepared Statement dùng ?
                    $sql = "INSERT INTO students (fullname, student_code, email) VALUES (?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    
                    // Thực thi (execute)
                    $stmt->execute([$fullname, $student_code, $email]);
                    
                    // Thông báo: "Thêm sinh viên thành công!"
                    echo "<div class='success'>";
                    echo "<strong>Thêm sinh viên thành công!</strong>";
                    echo "<br>Họ tên: " . htmlspecialchars($fullname);
                    echo "<br>Mã SV: " . htmlspecialchars($student_code);
                    echo "<br>Email: " . htmlspecialchars($email);
                    echo "</div>";
                    
                } catch(PDOException $e) {
                    echo "<div class='error'>";
                    echo "<strong>Lỗi:</strong> Không thể thêm sinh viên. Vui lòng thử lại!";
                    echo "</div>";
                }
            } else {
                echo "<div class='error'>";
                echo "<strong>Lỗi:</strong> Vui lòng điền đầy đủ thông tin!";
                echo "</div>";
            }
        }
        ?>
        
        <form method="POST" action="">
            <label for="fullname">Họ tên:</label>
            <input type="text" id="fullname" name="fullname" placeholder="Nhập họ tên đầy đủ..." required>
            
            <label for="student_code">Mã sinh viên:</label>
            <input type="text" id="student_code" name="student_code" placeholder="Nhập mã sinh viên..." required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Nhập email..." required>
            
            <br><br>
            <input type="submit" value="Thêm mới">
        </form>        
        <p><a href="list_students.php">Xem danh sách sinh viên</a></p> 
    </div>
</body>
</html>