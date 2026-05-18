<?php

require_once ROOT_PATH . '/app/config/database.php';
require_once ROOT_PATH . '/app/models/CategoryModel.php';

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $categories = $this->categoryModel->getCategories();
        include ROOT_PATH . '/app/views/category/list.php';
    }

    public function add()
    {
        include ROOT_PATH . '/app/views/category/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url('Category/add'));
            exit();
        }

        $name = $_POST['name'] ?? '';
        $result = $this->categoryModel->addCategory($name);

        if (is_array($result)) {
            $errors = $result;
            include ROOT_PATH . '/app/views/category/add.php';
            return;
        }

        header('Location: ' . url('Category'));
        exit();
    }

    public function edit($id)
    {
        $category = $this->categoryModel->getCategoryById($id);

        if ($category) {
            include ROOT_PATH . '/app/views/category/edit.php';
        } else {
            echo 'Không thấy danh mục.';
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url('Category'));
            exit();
        }

        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $result = $this->categoryModel->updateCategory($id, $name);

        if (is_array($result)) {
            $category = (object) ['id' => $id, 'name' => $name];
            $errors = $result;
            include ROOT_PATH . '/app/views/category/edit.php';
            return;
        }

        header('Location: ' . url('Category'));
        exit();
    }

    public function delete($id)
    {
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: ' . url('Category'));
            exit();
        }

        echo 'Đã xảy ra lỗi khi xóa danh mục.';
    }
}
