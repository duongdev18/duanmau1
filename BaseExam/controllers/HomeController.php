<?php

class HomeController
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
        
        $title = 'Trang chủ - Fashion Store';
        $view = 'home/index';
        require_once PATH_VIEW_MAIN;
    }
}