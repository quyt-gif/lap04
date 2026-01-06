<?php
// ex2_scores.php
$scores = [8.5, 7.0, 9.25, 6.5, 8.0, 5.75];

// Tính toán
$avg = array_sum($scores) / count($scores);
$highScores = array_filter($scores, fn($s) => $s >= 8.0);
$max = max($scores);
$min = min($scores);

// Sắp xếp (copy để không mất mảng gốc)
$ascScores = $scores; sort($ascScores);
$descScores = $scores; rsort($descScores);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thống kê điểm số</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        td, th { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #3498db; color: white; }
    </style>
</head>
<body>
    <h2>Kết quả thống kê điểm</h2>
    <ul>
        <li>Dãy điểm gốc: <?= implode(", ", $scores) ?></li>
        <li><strong>Điểm trung bình:</strong> <?= number_format($avg, 2) ?></li>
        <li><strong>Điểm cao (>= 8.0):</strong> <?= implode(", ", $highScores) ?> (<?= count($highScores) ?> môn)</li>
        <li><strong>Cao nhất:</strong> <?= $max ?> | <strong>Thấp nhất:</strong> <?= $min ?></li>
    </ul>

    <h3>Sắp xếp tăng dần:</h3>
    <p><?= implode(" → ", $ascScores) ?></p>

    <h3>Sắp xếp giảm dần:</h3>
    <p><?= implode(" ← ", $descScores) ?></p>
</body>
</html>