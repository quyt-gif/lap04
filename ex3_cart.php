<?php
// ex3_cart.php
$products = [
    ['name' => 'iPhone 15', 'price' => 1200, 'qty' => 2],
    ['name' => 'Macbook Air', 'price' => 1500, 'qty' => 1],
    ['name' => 'AirPods Pro', 'price' => 250, 'qty' => 3],
];

// 2. Thêm cột amount
$products = array_map(function($p) {
    $p['amount'] = $p['price'] * $p['qty'];
    return $p;
}, $products);

// 4. Tính tổng tiền
$total = array_reduce($products, fn($sum, $p) => $sum + $p['amount'], 0);

// 5. Tìm sản phẩm max amount
$maxProduct = array_reduce($products, fn($carry, $item) => ($item['amount'] > ($carry['amount'] ?? 0)) ? $item : $carry);

// 6. Sort price giảm dần
$sortedProducts = $products;
usort($sortedProducts, fn($a, $b) => $b['price'] <=> $a['price']);

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Giỏ hàng</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .total-row { font-weight: bold; background: #eee; }
        .highlight { color: #e67e22; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Chi tiết đơn hàng</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th><th>Sản phẩm</th><th>Giá</th><th>SL</th><th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $index => $p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= h($p['name']) ?></td>
                <td>$<?= number_format($p['price']) ?></td>
                <td><?= $p['qty'] ?></td>
                <td>$<?= number_format($p['amount']) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" style="text-align:right">Tổng cộng:</td>
                <td>$<?= number_format($total) ?></td>
            </tr>
        </tbody>
    </table>

    <p>Sản phẩm có giá trị lớn nhất: <span class="highlight"><?= h($maxProduct['name']) ?> ($<?= number_format($maxProduct['amount']) ?>)</span></p>
</body>
</html>