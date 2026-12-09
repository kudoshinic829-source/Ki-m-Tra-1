<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController {
    private Product $product;
    private Category $category;

    public function __construct(PDO $db) {
        $this->product = new Product($db);
        $this->category = new Category($db);
    }

    public function index(): void {
        $rawCategoryId = $_GET['category_id'] ?? '';
        $categoryId = null;

        if ($rawCategoryId !== '') {
            $value = filter_var($rawCategoryId, FILTER_VALIDATE_INT);
            if ($value !== false && $value > 0 && $this->category->exists((int)$value)) {
                $categoryId = (int)$value;
            }
        }

        $categories = $this->category->getAll();
        $products = $this->product->getAll($categoryId);
        $selectedCategoryId = $categoryId;
        $pageTitle = 'Quản lý sản phẩm';

        require __DIR__ . '/../views/products/index.php';
    }

    public function create(): void {
        $categories = $this->category->getAll();
        $errors = [];
        $old = [
            'name' => '',
            'price' => '',
            'quantity' => '',
            'category_id' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'name' => trim($_POST['name'] ?? ''),
                'price' => trim($_POST['price'] ?? ''),
                'quantity' => trim($_POST['quantity'] ?? ''),
                'category_id' => trim($_POST['category_id'] ?? '')
            ];

            $price = filter_var($old['price'], FILTER_VALIDATE_FLOAT);
            $quantity = filter_var($old['quantity'], FILTER_VALIDATE_INT);
            $categoryId = filter_var($old['category_id'], FILTER_VALIDATE_INT);

            if ($old['name'] === '') {
                $errors[] = 'Vui lòng nhập tên sản phẩm.';
            }
            if ($price === false || $price < 0) {
                $errors[] = 'Giá phải là số không âm.';
            }
            if ($quantity === false || $quantity < 0) {
                $errors[] = 'Số lượng phải là số nguyên không âm.';
            }
            if ($categoryId === false || $categoryId <= 0 ||
                !$this->category->exists((int)$categoryId)) {
                $errors[] = 'Vui lòng chọn danh mục hợp lệ.';
            }

            if (!$errors) {
                $this->product->add(
                    $old['name'],
                    (float)$price,
                    (int)$quantity,
                    (int)$categoryId
                );
                $_SESSION['success'] = 'Thêm sản phẩm thành công.';
                header('Location: index.php');
                exit;
            }
        }

        $pageTitle = 'Thêm sản phẩm';
        require __DIR__ . '/../views/products/create.php';
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

        if ($id !== false && $id > 0) {
            $this->product->delete((int)$id);
            $_SESSION['success'] = 'Xóa sản phẩm thành công.';
        } else {
            $_SESSION['error'] = 'ID sản phẩm không hợp lệ.';
        }

        header('Location: index.php');
        exit;
    }
}
