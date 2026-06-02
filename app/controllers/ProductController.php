
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Danh sách sản phẩm
    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    // Chi tiết sản phẩm
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    // Form thêm sản phẩm
    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include 'app/views/product/add.php';
    }

    // Lưu sản phẩm
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = '';

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {
                $image = $this->uploadImage($_FILES['image']);
            }

            $result = $this->productModel->addProduct(
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if (is_array($result)) {

                $errors = $result;
                $categories = (new CategoryModel($this->db))
                    ->getCategories();

                include 'app/views/product/add.php';

            } else {

                header('Location: /webbanhang/Product');
                exit();
            }
        }
    }

    // Form sửa sản phẩm
    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);

        $categories = (new CategoryModel($this->db))
            ->getCategories();

        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    // Cập nhật sản phẩm
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] == 0
            ) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'];
            }

            $result = $this->productModel->updateProduct(
                $id,
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if ($result) {
                header('Location: /webbanhang/Product');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi cập nhật sản phẩm.";
            }
        }
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        $result = $this->productModel->deleteProduct($id);

        if ($result) {
            header('Location: /webbanhang/Product');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    // Upload hình ảnh
    private function uploadImage($file)
    {
        $target_dir = "uploads/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $fileName = time() . "_" . basename($file["name"]);
        $target_file = $target_dir . $fileName;

        $imageFileType = strtolower(
            pathinfo($target_file, PATHINFO_EXTENSION)
        );

        $check = getimagesize($file["tmp_name"]);

        if ($check === false) {
            throw new Exception("File không phải hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Kích thước ảnh quá lớn.");
        }

        if (
            $imageFileType != "jpg" &&
            $imageFileType != "jpeg" &&
            $imageFileType != "png" &&
            $imageFileType != "gif"
        ) {
            throw new Exception(
                "Chỉ hỗ trợ JPG, JPEG, PNG, GIF."
            );
        }

        if (
            !move_uploaded_file(
                $file["tmp_name"],
                $target_file
            )
        ) {
            throw new Exception(
                "Không thể tải ảnh lên."
            );
        }

        return $target_file;
    }

    // Thêm vào giỏ hàng
    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]['quantity']++;

        } else {

            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        header('Location: /webbanhang/Product/cart');
        exit();
    }

    // Hiển thị giỏ hàng
    public function cart()
    {
        $cart = isset($_SESSION['cart'])
            ? $_SESSION['cart']
            : [];

        include 'app/views/product/Cart.php';
    }

    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
                foreach ($_POST['quantities'] as $product_id => $quantity) {
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id]['quantity'] = max(1, (int) $quantity);
                    }
                }
            }
        }

        header('Location: /webbanhang/Product/cart');
        exit();
    }

    // Trang thanh toán
    public function checkout()
    {
        $cart = isset($_SESSION['cart'])
            ? $_SESSION['cart']
            : [];

        include 'app/views/product/Checkout.php';
    }

    // Xử lý thanh toán
    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
                foreach ($_POST['quantities'] as $product_id => $quantity) {
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id]['quantity'] = max(1, (int) $quantity);
                    }
                }
            }

            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

            if (
                !isset($_SESSION['cart']) ||
                empty($_SESSION['cart'])
            ) {
                echo "Giỏ hàng trống.";
                return;
            }

            $this->db->beginTransaction();

            try {

                $query = "INSERT INTO orders
                          (name, phone, address)
                          VALUES
                          (:name, :phone, :address)";

                $stmt = $this->db->prepare($query);

                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);

                $stmt->execute();

                $order_id = $this->db->lastInsertId();

                foreach ($_SESSION['cart'] as $product_id => $item) {

                    $query = "INSERT INTO order_details
                              (order_id, product_id,
                               quantity, price)
                              VALUES
                              (:order_id, :product_id,
                               :quantity, :price)";

                    $stmt = $this->db->prepare($query);

                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);

                    $stmt->execute();
                }

                unset($_SESSION['cart']);

                $this->db->commit();

                header('Location: /webbanhang/Product/orderConfirmation');
                exit();

            } catch (Exception $e) {

                $this->db->rollBack();

                echo "Đã xảy ra lỗi khi xử lý đơn hàng: "
                    . $e->getMessage();
            }
        }
    }

    // Trang xác nhận đơn hàng
    public function orderConfirmation()
    {
        include 'app/views/product/orderConfirmation.php';
    }
}
