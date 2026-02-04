<?php
session_start();

$products = [
    1 => ['name' => 'Trà sữa Bá Vương', 'price' => 30000, 'img' => 'https://mixueviet.com/wp-content/uploads/2024/05/Tra-Sua-Ba-Vuong-Mixue.jpg'],
    2 => ['name' => 'Trà đào Tứ kỳ xuân',   'price' => 20000, 'img' => 'https://mixuediemdien.com/wp-content/uploads/2023/07/Tra-Dao-Tu-Ky-Xuan.jpg'],
    3 => ['name' => 'Hồng trà kem',   'price' => 25000, 'img' => 'https://mixueviet.com/wp-content/uploads/2024/05/Hong-Tra-Kem-Mixue.jpg'],
    4 => ['name' => 'Trà sữa chân trâu đường đen', 'price' => 25000,  'img' => 'https://mixueviet.com/wp-content/uploads/2024/05/Tra-Sua-Tran-Chau-Duong-Den-Mixue.jpg'],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['product_id'];
    if (isset($products[$id])) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['cart'][$id]);
    header('Location: giohang.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    unset($_SESSION['cart']);
    header('Location: giohang.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Giỏ Hàng</h1>

<div class="container">
    
    <div class="product-list">
        <h2>Sản phẩm</h2>
        <?php foreach ($products as $id => $product): ?>
            <div class="item">
                <div style="display: flex; align-items: center;">
                    <img src="<?php echo $product['img']; ?>" alt="img">
                    <div>
                        <strong><?php echo $product['name']; ?></strong><br>
                        <span><?php echo number_format($product['price']); ?> đ</span>
                    </div>
                </div>
                <form method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                    <button type="submit" name="add_to_cart" class="btn-add">+</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-area">
        <h2>Giỏ hàng của bạn</h2>
        
        <?php if (!empty($_SESSION['cart'])): ?>
            <form method="POST" action="">
                <table>
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>SL</th>
                            <th>Giá</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tongTien = 0;
                        foreach ($_SESSION['cart'] as $id => $qty): 
                            if (isset($products[$id])):
                                $p = $products[$id];
                                $thanhTien = $p['price'] * $qty;
                                $tongTien += $thanhTien;
                        ?>
                            <tr>
                                <td><?php echo $p['name']; ?></td>
                                <td>
                                    <input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $qty; ?>" min="1">
                                </td>
                                <td><?php echo number_format($p['price']); ?></td>
                                <td><?php echo number_format($thanhTien); ?></td>
                                <td><a href="?action=delete&id=<?php echo $id; ?>" class="btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm <?php echo $p['name']; ?>?');">X</a></td>
                            </tr>
                        <?php endif; endforeach; ?>
                        
                        <tr>
                            <td colspan="3" class="total-row">Tổng cộng:</td>
                            <td colspan="2" class="total-row" style="color: #d63333;">
                                <?php echo number_format($tongTien); ?> đ
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="margin-top: 15px; text-align: right;">
                    <button type="submit" name="update_cart" class="btn-update">Cập nhật số lượng</button>
                    <a href="?action=clear" style="margin-left: 10px; color: #666; font-size: 14px;">Xóa hết</a>
                </div>
            </form>
        <?php else: ?>
            <p class="empty-cart">Chưa có gì trong giỏ cả...</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>