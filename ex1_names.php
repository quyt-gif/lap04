<?php
// 1. Nhận dữ liệu từ GET. Nếu không có thì mặc định là chuỗi rỗng
$rawNames = $_GET['names'] ?? '';
$namesArray = [];
$isValid = false;

if (!empty($rawNames)) {
    // 2. Xử lý chuỗi: Tách dấu phẩy -> Trim khoảng trắng -> Loại bỏ phần tử rỗng
    $parts = explode(",", $rawNames);
    $trimmed = array_map('trim', $parts);
    $namesArray = array_filter($trimmed, fn($value) => $value !== '');
    
    if (count($namesArray) > 0) {
        $isValid = true;
    }
}

// Hàm h() dùng htmlspecialchars để bảo mật theo yêu cầu bài tập
if (!function_exists('h')) {
    function h($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 1: Xử lý danh sách tên</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f6; padding: 40px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; text-align: center; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        
        .input-group { margin-bottom: 25px; background: #ebf5fb; padding: 15px; border-radius: 8px; border: 1px solid #d4e6f1; }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; margin-top: 10px; }
        .btn { background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; margin-top: 10px; width: 100%; font-weight: bold; }
        .btn:hover { background: #2980b9; }

        .result-box { background: #f9f9f9; padding: 20px; border-left: 5px solid #2ecc71; border-radius: 4px; }
        .error { color: #e74c3c; font-weight: bold; text-align: center; background: #fadbd8; padding: 10px; border-radius: 4px; }
        .info { color: #7f8c8d; font-size: 0.9em; }
        li { font-weight: 500; color: #34495e; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Quản lý danh sách tên</h2>

    <form method="GET" class="input-group">
        <label><strong>Nhập danh sách tên (cách nhau bằng dấu phẩy):</strong></label>
        <input type="text" name="names" value="<?= h($rawNames) ?>" placeholder="Ví dụ: An, Binh, Chi, ,Dung">
        <button type="submit" class="btn">Xử lý danh sách</button>
    </form>

    <?php if ($rawNames === ''): ?>
        <p class="info" style="text-align: center;">Vui lòng nhập tên vào ô phía trên hoặc thêm <code>?names=...</code> vào URL.</p>
    <?php elseif (!$isValid): ?>
        <p class="error">Chưa có dữ liệu hợp lệ.</p>
    <?php else: ?>
        <div class="result-box">
            <p class="info"><strong>Chuỗi gốc:</strong> "<?= h($rawNames) ?>"</p>
            <p><strong>Số lượng tên hợp lệ:</strong> <span style="color: #27ae60; font-size: 1.2em; font-weight: bold;"><?= count($namesArray) ?></span></p>
            <hr>
            <strong>Danh sách tên:</strong>
            <ol>
                <?php foreach ($namesArray as $name): ?>
                    <li><?= h($name) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
</div>

</body>
</html>