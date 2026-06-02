<?php include 'app/views/shares/header.php'; ?>

<div class="page-head">
    <div>
        <h1>Chi tiết sản phẩm</h1>
        <p>Xem thông tin và thêm sản phẩm vào giỏ hàng.</p>
    </div>
    <a href="/webbanhang/Product" class="btn btn-secondary">Quay lại</a>
</div>

<div class="panel">
    <div class="row">
        <div class="col-md-5 mb-3 mb-md-0">
            <?php if (!empty($product->image)): ?>
                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                     class="product-image">
            <?php else: ?>
                <div class="product-image-placeholder">No image</div>
            <?php endif; ?>
        </div>

        <div class="col-md-7">
            <h2><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p class="product-description">
                <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <p class="price"><?php echo number_format((float) $product->price); ?> VND</p>

            <div class="action-row">
                <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>"
                   class="btn btn-primary">Thêm vào giỏ</a>
                <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>"
                   class="btn btn-warning">Sửa sản phẩm</a>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
