<?php

function show404() {
    $title = '404 - Không tìm thấy trang';
    $view = 'error/404';
    require_once PATH_VIEW_MAIN;
}

$action = $_GET['action'] ?? '/';

switch ($action) {
    case '/':
        (new HomeController)->index();
        break;
    case 'products':
        (new ProductController)->index();
        break;
    case 'product-detail':
        (new ProductController)->detail($_GET['id'] ?? 0);
        break;
    case 'product-category':
        (new ProductController)->category($_GET['id'] ?? 0);
        break;
    case 'search':
        (new ProductController)->search();
        break;
    case 'login':
        (new AuthController)->login();
        break;
    case 'register':
        (new AuthController)->register();
        break;
    case 'logout':
        (new AuthController)->logout();
        break;
    case 'cart':
        (new CartController)->index();
        break;
    case 'cart-add':
        (new CartController)->add();
        break;
    case 'cart-update':
        (new CartController)->update();
        break;
    case 'cart-remove':
        (new CartController)->remove();
        break;
    case 'cart-clear':
        (new CartController)->clear();
        break;
    case 'checkout':
        (new OrderController)->checkout();
        break;
    case 'order-success':
        (new OrderController)->success();
        break;
    case 'order-history':
        (new OrderController)->history();
        break;
    case 'order-detail':
        (new OrderController)->detail($_GET['id'] ?? 0);
        break;
    // Admin routes
    case 'admin':
        (new AdminController)->index();
        break;
    case 'admin-products':
        (new AdminController)->products();
        break;
    case 'admin-product-create':
        (new AdminController)->productCreate();
        break;
    case 'admin-product-edit':
        (new AdminController)->productEdit($_GET['id'] ?? 0);
        break;
    case 'admin-product-delete':
        (new AdminController)->productDelete($_GET['id'] ?? 0);
        break;
    case 'admin-categories':
        (new AdminController)->categories();
        break;
    case 'admin-category-create':
        (new AdminController)->categoryCreate();
        break;
    case 'admin-category-edit':
        (new AdminController)->categoryEdit($_GET['id'] ?? 0);
        break;
    case 'admin-category-delete':
        (new AdminController)->categoryDelete($_GET['id'] ?? 0);
        break;
    case 'admin-orders':
        (new AdminController)->orders();
        break;
    case 'admin-order-detail':
        (new AdminController)->orderDetail($_GET['id'] ?? 0);
        break;
    case 'admin-order-update-status':
        (new AdminController)->orderUpdateStatus($_GET['id'] ?? 0);
        break;
    case '404':
        show404();
        break;
    default:
        show404();
        break;
}