<?php
require_once "Student.php";

if (!function_exists('h')) {
    function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

// 1. Dữ liệu mặc định (Lấy từ nhóm của bạn)
$defaultString = "SV001-Nguyễn Mạnh-3.8;SV002-Trần Tùng-3.1;SV003-Lê Việt-2.9;SV004-Hoàng Quyết-3.5;SV005-Phạm Vũ-2.2";
$rawData = $_POST['raw_data'] ?? $defaultString;
$threshold = $_POST['threshold'] ?? 0;
$isSort = isset($_POST['sort_desc']);

$students = [];

// 2. Parse chuỗi thành mảng Student
if (!empty($rawData)) {
    $records = explode(";", trim($rawData));
    foreach ($records as $rec) {
        $parts = explode("-", trim($rec));
        if (count($parts) === 3 && is_numeric($parts[2])) {
            $s = new Student($parts[0], $parts[1], $parts[2]);
            // Lọc GPA
            if ($s->getGpa() >= $threshold) {
                $students[] = $s;
            }
        }
    }
}

// 3. Sắp xếp nếu được chọn
if ($isSort) {
    usort($students, fn($a, $b) => $b->getGpa() <=> $a->getGpa());
}

// 4. Tính toán thống kê (Giữ nguyên logic array_map như bạn muốn)
$avgGpa = 0;
$stats = ["Giỏi" => 0, "Khá" => 0, "Trung bình" => 0];

if (count($students) > 0) {
    $gpas = array_map(fn($s) => $s->getGpa(), $students);
    $avgGpa = array_sum($gpas) / count($students);
    foreach ($students as $s) {
        $stats[$s->rank()]++;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 5: Quản lý sinh viên POST</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f8f9fa; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: center; }
        th { background-color: #28a745; color: white; } /* Đổi màu xanh lá cho khác câu 4 */
        .rank-gioi { color: #28a745; font-weight: bold; }
        .rank-kha { color: #007bff; font-weight: bold; }
        .rank-trungbinh { color: #6c757d; }
        .summary { margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 5px; }
        textarea { width: 100%; height: 80px; margin-bottom: 10px; }
        .form-group { margin-bottom: 15px; background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 5px;}
    </style>
</head>
<body>

<div class="table-container">
    <h2>QUẢN LÝ SINH VIÊN (CÂU 5)</h2>
    
    <form method="POST">
        <div class="form-group">
            <strong>Nhập dữ liệu:</strong><br>
            <textarea name="raw_data"><?= h($rawData) ?></textarea><br>
            Lọc GPA >=: <input type="number" step="0.1" name="threshold" value="<?= h($threshold) ?>">
            <input type="checkbox" name="sort_desc" <?= $isSort ? 'checked' : '' ?>> Sắp xếp GPA giảm dần
            <button type="submit" style="padding: 5px 15px; cursor: pointer;">Parse & Show</button>
        </div>
    </form>

    <?php if (empty($students)): ?>
        <p style="color:red">Chưa có dữ liệu hợp lệ.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ Tên</th>
                <th>GPA</th>
                <th>Xếp loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $s): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= h($s->getId()) ?></td>
                <td><?= h($s->getName()) ?></td>
                <td><?= number_format($s->getGpa(), 2) ?></td>
                <td class="rank-<?= strtolower(str_replace(' ', '', $s->rank())) ?>">
                    <?= $s->rank() ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <p><strong>GPA Trung bình lớp:</strong> <?= number_format($avgGpa, 2) ?></p>
        <p><strong>Thống kê xếp loại:</strong> 
            Giỏi: <?= $stats['Giỏi'] ?> | 
            Khá: <?= $stats['Khá'] ?> | 
            Trung bình: <?= $stats['Trung bình'] ?>
        </p>
    </div>
    <?php endif; ?>
</div>

</body>
</html>