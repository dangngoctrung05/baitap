<?php include 'app/views/shares/header.php'; ?>

<div class="page-head">
    <div>
        <h1>Thanh toán</h1>
        <p>Nhập thông tin nhận hàng và xác nhận số lượng sản phẩm.</p>
    </div>
    <a href="/webbanhang/Product/cart" class="btn btn-secondary">Quay lại giỏ hàng</a>
</div>

<?php if (empty($cart)): ?>
    <div class="empty-state">
        <h2>Giỏ hàng đang trống</h2>
        <p>Bạn cần có sản phẩm trong giỏ hàng trước khi thanh toán.</p>
        <a href="/webbanhang/Product" class="btn btn-primary">Tiếp tục mua sắm</a>
    </div>
<?php else: ?>
    <form method="POST" action="/webbanhang/Product/processCheckout" class="checkout-grid">
        <section class="panel">
            <h2 class="h4 mb-3">Thông tin khách hàng</h2>

            <div class="form-group">
                <label for="name">Họ tên</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="text" id="phone" name="phone" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <textarea id="address" name="address" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Đặt hàng</button>
        </section>

        <aside class="panel">
            <h2 class="h4 mb-3">Đơn hàng</h2>

            <?php $total = 0; ?>
            <?php foreach ($cart as $id => $item): ?>
                <?php
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                ?>

                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <span class="subtotal"><?php echo number_format((float) $subtotal); ?> VND</span>
                    </div>

                    <div class="form-group mt-2 mb-0">
                        <label for="checkout-quantity-<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
                            Số lượng
                        </label>
                        <input type="number"
                               id="checkout-quantity-<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                               name="quantities[<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>]"
                               class="form-control"
                               data-price="<?php echo htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8'); ?>"
                               min="1"
                               value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>"
                               required>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Tổng tiền</span>
                <strong class="price" id="cart-total"><?php echo number_format((float) $total); ?> VND</strong>
            </div>
        </aside>
    </form>

    <script>
    document.querySelectorAll('input[name^="quantities"]').forEach(function (input) {
        input.addEventListener('input', function () {
            var total = 0;

            document.querySelectorAll('input[name^="quantities"]').forEach(function (quantityInput) {
                var quantity = Math.max(1, parseInt(quantityInput.value, 10) || 1);
                var price = parseFloat(quantityInput.dataset.price) || 0;
                var subtotal = quantity * price;
                var group = quantityInput.closest('.border-bottom');

                total += subtotal;

                if (group) {
                    group.querySelector('.subtotal').textContent = subtotal.toLocaleString('vi-VN') + ' VND';
                }
            });

            document.getElementById('cart-total').textContent = total.toLocaleString('vi-VN') + ' VND';
        });
    });
    </script>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
