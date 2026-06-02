<?php include 'app/views/shares/header.php'; ?>

<div class="page-head">
    <div>
        <h1>Giỏ hàng</h1>
        <p>Kiểm tra sản phẩm và điều chỉnh số lượng trước khi thanh toán.</p>
    </div>
    <a href="/webbanhang/Product" class="btn btn-secondary">Tiếp tục mua sắm</a>
</div>

<?php if (empty($cart)): ?>
    <div class="empty-state">
        <h2>Giỏ hàng đang trống</h2>
        <p>Chọn sản phẩm bạn muốn mua để tạo đơn hàng mới.</p>
        <a href="/webbanhang/Product" class="btn btn-primary">Xem sản phẩm</a>
    </div>
<?php else: ?>
    <form method="POST" action="/webbanhang/Product/updateCart" class="panel">
        <?php $total = 0; ?>

        <?php foreach ($cart as $id => $item): ?>
            <?php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            ?>

            <div class="cart-item">
                <?php if ($item['image']): ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>"
                         class="cart-thumb">
                <?php else: ?>
                    <div class="cart-thumb product-image-placeholder">No image</div>
                <?php endif; ?>

                <div>
                    <h2><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="mb-1 price"><?php echo number_format((float) $item['price']); ?> VND</p>
                    <p class="mb-0 text-muted">Tạm tính: <?php echo number_format((float) $subtotal); ?> VND</p>
                </div>

                <div class="form-group mb-0">
                    <label for="quantity-<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
                        Số lượng
                    </label>
                    <input type="number"
                           id="quantity-<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                           name="quantities[<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>]"
                           class="form-control"
                           min="1"
                           value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>"
                           required>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="summary-bar">
            <div>
                <span class="text-muted">Tổng tiền</span>
                <div class="price"><?php echo number_format((float) $total); ?> VND</div>
            </div>

            <div class="action-row">
                <button type="submit" class="btn btn-primary">Cập nhật số lượng</button>
                <a href="/webbanhang/Product/checkout" class="btn btn-success">Thanh toán</a>
            </div>
        </div>
    </form>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
