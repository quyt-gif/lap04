<?php
require_once "Product.php";

// 1. Dữ liệu mẫu ban đầu để web không bị trống
$defaultData = "P001-Rice Cooker-120-2;P002-Kettle-45-1;P003-Blender-80-3;P004-Toaster-30-0";
$rawData = $_POST['data'] ?? $defaultData;
$minPrice = isset($_POST['minPrice']) ? (float)$_POST['minPrice'] : 0;
$sortAmount = isset($_POST['sort_amount']);

$products = [];
$errors = [];

// 2. Parse dữ liệu
if (!empty($rawData)) {
    $rows = explode(";", trim($rawData));
    foreach ($rows as $row) {
        $fields = explode("-", trim($row));
        if (count($fields) == 4) {
            $id = $fields[0];
            $name = $fields[1];
            $price = $fields[2];
            $qty = $fields[3];

            if (is_numeric($price) && is_numeric($qty)) {
                $products[] = new Product($id, $name, $price, $qty);
            }
        }
    }
}

// 3. Bộ lọc & Sắp xếp
if ($minPrice > 0) {
    $products = array_filter($products, fn($p) => $p->getPrice() >= $minPrice);
}

if ($sortAmount) {
    usort($products, fn($a, $b) => $b->getAmount() <=> $a->getAmount());
}

// 4. Thống kê
$totalRevenue = array_reduce($products, fn($carry, $p) => $carry + $p->getAmount(), 0);
$maxProduct = null;
if (!empty($products)) {
    $maxProduct = array_reduce($products, fn($carry, $p) => ($carry === null || $p->getAmount() > $carry->getAmount()) ? $p : $carry);
}

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mini Sales Manager</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #1a73e8; border-bottom: 2px solid #1a73e8; padding-bottom: 10px; }
        textarea { width: 100%; height: 100px; padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-family: monospace; }
        .controls { background: #e8f0fe; padding: 15px; border-radius: 8px; margin: 15px 0; display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #1a73e8; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .invalid-qty { color: #d93025; font-weight: bold; background: #fce8e6; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px; }
        .stat-card { background: #34a853; color: white; padding: 15px; border-radius: 8px; text-align: center; }
        .btn { background: #1a73e8; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #1557b0; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-shopping-cart"></i> Mini Sales Manager</h2>
    
    <form method="POST">
        <label>Dữ liệu (Định dạng: ID-Name-Price-Qty;):</label>
        <textarea name="data" placeholder="P001-Sản phẩm A-100-2;..."><?= h($rawData) ?></textarea>
        
        <div class="controls">
            <div>Giá tối thiểu: <input type="number" name="minPrice" value="<?= h($minPrice) ?>" style="width: 80px;"></div>
            <div><input type="checkbox" name="sort_amount" <?= $sortAmount ? 'checked' : '' ?>> Sắp xếp Thành tiền giảm dần</div>
            <button type="submit" class="btn">Cập nhật dữ liệu</button>
        </div>
    </form>

    <?php if (empty($products)): ?>
        <p style="text-align: center; color: #666;">Không tìm thấy sản phẩm nào.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $i => $p): ?>
                <tr class="<?= $p->getQty() <= 0 ? 'invalid-qty' : '' ?>">
                    <td><?= $i + 1 ?></td>
                    <td><?= h($p->getId()) ?></td>
                    <td><?= h($p->getName()) ?></td>
                    <td>$<?= number_format($p->getPrice(), 2) ?></td>
                    <td><?= $p->getQty() <= 0 ? "Invalid qty (".$p->getQty().")" : $p->getQty() ?></td>
                    <td>$<?= number_format($p->getAmount(), 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="stats">
            <div class="stat-card">
                <small>Tổng doanh thu</small>
                <h3>$<?= number_format($totalRevenue, 2) ?></h3>
            </div>
            <div class="stat-card" style="background: #fbbc05;">
                <small>Sản phẩm bán chạy nhất</small>
                <h3><?= $maxProduct ? h($maxProduct->getName()) : 'N/A' ?></h3>
            </div>
            <div class="stat-card" style="background: #4285f4;">
                <small>Giá trung bình</small>
                <h3>$<?= count($products) > 0 ? number_format(array_sum(array_map(fn($p) => $p->getPrice(), $products)) / count($products), 2) : 0 ?></h3>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>