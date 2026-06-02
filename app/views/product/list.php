<?php include 'app/views/shares/header.php'; ?>

<div class="page-head">
    <div>
        <h1>Danh sách sản phẩm</h1>
        <p>Quản lý sản phẩm, giá bán và giỏ hàng trong một màn hình gọn gàng.</p>
    </div>
    <a href="/webbanhang/Product/add" class="btn btn-success">Thêm sản phẩm</a>
</div>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <h2>Chưa có sản phẩm</h2>
        <p>Hãy thêm sản phẩm đầu tiên để bắt đầu bán hàng.</p>
        <a href="/webbanhang/Product/add" class="btn btn-primary">Thêm sản phẩm</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <?php if ($product->image): ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                         class="product-image">
                <?php else: ?>
                    <div class="product-image-placeholder">No image</div>
                <?php endif; ?>

                <div class="product-card-body">
                    <h2>
                        <a href="/webbanhang/Product/show/<?php echo $product->id; ?>">
                            <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h2>

                    <p class="product-description">
                        <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <div class="meta-row">
                        <span class="price">
                            <?php echo number_format((float) $product->price); ?> VND
                        </span>
                        <span class="badge-soft">
                            <?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                    <div class="action-row">
                        <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>"
                           class="btn btn-primary btn-sm">Thêm vào giỏ</a>
                        <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
