<?php

require_once ROOT_PATH . '/app/config/database.php';
require_once ROOT_PATH . '/app/models/ProductModel.php';
require_once ROOT_PATH . '/app/models/CategoryModel.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();
        include ROOT_PATH . '/app/views/product/list.php';
    }

    public function list()
    {
        $this->index();
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {
            include ROOT_PATH . '/app/views/product/show.php';
        } else {
            echo 'Không thấy sản phẩm.';
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include ROOT_PATH . '/app/views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url('Product/add'));
            exit();
        }

        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? '';
        $category_id = $_POST['category_id'] ?? null;

        try {
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = '';
            }
        } catch (Exception $e) {
            $errors = ['image' => $e->getMessage()];
            $categories = (new CategoryModel($this->db))->getCategories();
            include ROOT_PATH . '/app/views/product/add.php';
            return;
        }

        $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

        if (is_array($result)) {
            $errors = $result;
            $categories = (new CategoryModel($this->db))->getCategories();
            include ROOT_PATH . '/app/views/product/add.php';
            return;
        }

        header('Location: ' . url('Product'));
        exit();
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();

        if ($product) {
            include ROOT_PATH . '/app/views/product/edit.php';
        } else {
            echo 'Không thấy sản phẩm.';
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url('Product'));
            exit();
        }

        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? '';
        $category_id = $_POST['category_id'] ?? null;

        try {
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'] ?? '';
            }
        } catch (Exception $e) {
            $product = $this->productModel->getProductById($id);
            $categories = (new CategoryModel($this->db))->getCategories();
            $errors = ['image' => $e->getMessage()];
            include ROOT_PATH . '/app/views/product/edit.php';
            return;
        }

        $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);

        if ($edit === true) {
            header('Location: ' . url('Product'));
            exit();
        }

        if (is_array($edit)) {
            $product = $this->productModel->getProductById($id);
            $product->name = $name;
            $product->description = $description;
            $product->price = $price;
            $product->category_id = $category_id;
            $categories = (new CategoryModel($this->db))->getCategories();
            $errors = $edit;
            include ROOT_PATH . '/app/views/product/edit.php';
            return;
        }

        echo 'Đã xảy ra lỗi khi lưu sản phẩm.';
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: ' . url('Product'));
            exit();
        }

        echo 'Đã xảy ra lỗi khi xóa sản phẩm.';
    }

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            echo 'Không tìm thấy sản phẩm.';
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
                'image' => $product->image ?? '',
            ];
        }

        header('Location: ' . url('Product/cart'));
        exit();
    }

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include ROOT_PATH . '/app/views/product/cart.php';
    }

    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header('Location: ' . url('Product/cart'));
        exit();
    }

    private function uploadImage($file)
    {
        $target_dir = ROOT_PATH . '/uploads/';

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $target_file = 'uploads/' . $fileName;
        $full_path = $target_dir . $fileName;
        $imageFileType = strtolower(pathinfo($full_path, PATHINFO_EXTENSION));

        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            throw new Exception('File không phải là hình ảnh.');
        }

        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception('Hình ảnh có kích thước quá lớn.');
        }

        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'], true)) {
            throw new Exception('Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.');
        }

        if (!move_uploaded_file($file['tmp_name'], $full_path)) {
            throw new Exception('Có lỗi xảy ra khi tải lên hình ảnh.');
        }

        return $target_file;
    }
}
