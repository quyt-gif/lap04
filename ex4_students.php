<?php
require_once "Student.php";

// 3. Tạo danh sách 5 sinh viên với tên nhóm của bạn
$students = [
    new Student("SV001", "Nguyễn Mạnh", 3.8),
    new Student("SV002", "Trần Tùng", 3.1),
    new Student("SV003", "Lê Việt", 2.9),
    new Student("SV004", "Hoàng Quyết", 3.5),
    new Student("SV005", "Phạm Vũ", 2.2),
];

// 5. Tính GPA trung bình lớp
$gpas = array_map(fn($s) => $s->getGpa(), $students);
$avgGpa = count($gpas) > 0 ? array_sum($gpas) / count($students) : 0;

// Thống kê số lượng theo rank
$stats = ["Giỏi" => 0, "Khá" => 0, "Trung bình" => 0];
foreach ($students as $s) {
    $stats[$s->rank()]++;
}

// Dùng function_exists để tránh lỗi redeclare nếu include nhiều nơi
if (!function_exists('h')) {
    function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 4: Danh sách sinh viên nhóm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f8f9fa; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: center; }
        th { background-color: #007bff; color: white; }
        .rank-gioi { color: #28a745; font-weight: bold; }
        .rank-kha { color: #007bff; font-weight: bold; }
        .rank-trungbinh { color: #6c757d; }
        .summary { margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 5px; }
    </style>
</head>
<body>
<div class="table-container">
    <h2>DANH SÁCH SINH VIÊN NHÓM (CÂU 4)</h2>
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
</div>
</body>
</html>