<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form GET - Tìm kiếm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .form-container { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="text"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 3px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Form Tìm kiếm</h2>
        
        <form method="GET" action="">
            <label for="keyword">Từ khóa tìm kiếm:</label>
            <input type="text" id="keyword" name="keyword" placeholder="Nhập từ khóa..." required>
            <input type="submit" value="Tìm kiếm">
        </form>
        
        <?php
        if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
            $keyword = htmlspecialchars($_GET['keyword']);
            echo "<div class='result'>";
            echo "<strong>Bạn đang tìm kiếm từ khóa: " . $keyword . "</strong>";
            echo "</div>";
        }
        ?>        
    </div>
</body>
</html>