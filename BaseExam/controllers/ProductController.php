<?php

class ProductController
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $products = $this->productModel->getAll();
        $categories = $this->categoryModel->getAll();
        
        $title = 'Sản phẩm';
        $view = 'products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function detail($id)
    {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            header('Location: ' . BASE_URL . '?action=404');
            exit;
        }

        $title = $product['name'];
        $view = 'products/detail';
        require_once PATH_VIEW_MAIN;
    }

    public function category($categoryId)
    {
        $products = $this->productModel->getByCategory($categoryId);
        $category = $this->categoryModel->getById($categoryId);
        $categories = $this->categoryModel->getAll();
        
        $title = $category ? $category['name'] : 'Danh mục';
        $view = 'products/category';
        require_once PATH_VIEW_MAIN;
    }

    public function search()
    {
        $keyword = $_GET['q'] ?? '';
        $products = [];
        $categories = $this->categoryModel->getAll();
        
        if (!empty($keyword)) {
            $products = $this->productModel->search($keyword);
        }
        
        $title = 'Tìm kiếm: ' . $keyword;
        $view = 'products/search';
        require_once PATH_VIEW_MAIN;
    }
} 