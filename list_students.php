<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Danh sách sinh viên</h2>
        
        <a href="add_student.php" class="btn btn-success mb-3">+ Thêm sinh viên mới</a>
        
        <?php
        //Kết nối DB
        include 'db_connect.php';
        
        try {
            // Viết câu lệnh SELECT * FROM students
            $sql = "SELECT * FROM students";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            
            // Sử dụng fetchAll(PDO::FETCH_ASSOC) để lấy dữ liệu về mảng
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($students) > 0) {
                // Dùng vòng lặp foreach để đổ dữ liệu ra một bảng HTML (<table>) đẹp mắt
                echo '<table class="table table-striped table-bordered">';
                echo '<thead class="table-dark">';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Họ tên</th>';
                echo '<th>Mã sinh viên</th>';
                echo '<th>Email</th>';
                echo '<th>Hành động</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($students as $student) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($student['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($student['fullname']) . '</td>';
                    echo '<td>' . htmlspecialchars($student['student_code']) . '</td>';
                    echo '<td>' . htmlspecialchars($student['email']) . '</td>';
                    // fake button
                    echo '<td>';
                    echo '<a href="#" class="btn btn-warning btn-sm me-1">Sửa</a>';
                    echo '<a href="#" class="btn btn-danger btn-sm">Xóa</a>';
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
            
                echo '<p class="text-muted">Tổng cộng: ' . count($students) . ' sinh viên</p>';
                
            } else {
                echo '<div class="alert alert-info text-center">';
                echo '<h5>Chưa có sinh viên nào trong hệ thống</h5>';
                echo '<a href="add_student.php" class="btn btn-primary">Thêm sinh viên đầu tiên</a>';
                echo '</div>';
            }
            
        } catch(PDOException $e) {
            echo '<div class="alert alert-danger">';
            echo '<strong>Lỗi:</strong> Không thể lấy danh sách sinh viên!';
            echo '</div>';
        }
        ?>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>