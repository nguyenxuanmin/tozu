<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SystemAuth;
use App\Http\Middleware\CheckSystemAuth;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\LoginAuth;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductDetailController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SummernoteController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Client\StorefrontController;

Route::group(['middleware' => [SystemAuth::class]], function () {
    Route::group(['middleware' => [AdminAuth::class]], function () {
        Route::get('/admin', [DashboardController::class, 'index'])->name('admin');
        Route::get('/admin/logout', [AdminController::class, 'logout'])->name('logout');
        // Slider
        Route::get('/slider', [SliderController::class, 'show'])->name('list_slider');
        Route::get('/slider/add', [SliderController::class, 'add'])->name('add_slider');
        Route::post('/slider/save', [SliderController::class, 'save'])->name('save_slider');
        Route::post('/slider/delete', [SliderController::class, 'delete'])->name('delete_slider');
        Route::get('/slider/edit/{id}', [SliderController::class, 'edit'])->name('edit_slider');
        // About
        Route::get('/about', [AboutController::class, 'show'])->name('show_about');
        Route::post('/about/save', [AboutController::class, 'save'])->name('save_about');
        // Category
        Route::get('/category', [CategoryController::class, 'show'])->name('list_category');
        Route::get('/category/add', [CategoryController::class, 'add'])->name('add_category');
        Route::post('/category/save', [CategoryController::class, 'save'])->name('save_category');
        Route::post('/category/delete', [CategoryController::class, 'delete'])->name('delete_category');
        Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('edit_category');
        Route::get('/category/search', [CategoryController::class, 'search'])->name('search_category');
        // Product
        Route::get('/product', [ProductController::class, 'show'])->name('list_product');
        Route::get('/product/add', [ProductController::class, 'add'])->name('add_product');
        Route::post('/product/save', [ProductController::class, 'save'])->name('save_product');
        Route::post('/product/delete', [ProductController::class, 'delete'])->name('delete_product');
        Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('edit_product');
        Route::get('/product/search', [ProductController::class, 'search'])->name('search_product');
        Route::post('/product/delete-product-image', [ProductController::class, 'deleteProductImage'])->name('delete_product_image');
        Route::get('/product/product-detail/{id}', [ProductDetailController::class, 'show'])->name('product_detail');
        Route::post('/product/save-product-detail', [ProductDetailController::class, 'save'])->name('save_product_detail');
        Route::post('/product/delete-product-detail', [ProductDetailController::class, 'delete'])->name('delete_product_detail');
        Route::get('/product/copy/{id}', [ProductController::class, 'copy'])->name('copy_product');
        // Dự án
        Route::get('/project', [ProjectController::class, 'show'])->name('list_project');
        Route::get('/project/add', [ProjectController::class, 'add'])->name('add_project');
        Route::post('/project/save', [ProjectController::class, 'save'])->name('save_project');
        Route::post('/project/delete', [ProjectController::class, 'delete'])->name('delete_project');
        Route::get('/project/edit/{id}', [ProjectController::class, 'edit'])->name('edit_project');
        Route::get('/project/search', [ProjectController::class, 'search'])->name('search_project');
        // Tin tức
        Route::get('/article', [ArticleController::class, 'show'])->name('list_article');
        Route::get('/article/add', [ArticleController::class, 'add'])->name('add_article');
        Route::post('/article/save', [ArticleController::class, 'save'])->name('save_article');
        Route::post('/article/delete', [ArticleController::class, 'delete'])->name('delete_article');
        Route::get('/article/edit/{id}', [ArticleController::class, 'edit'])->name('edit_article');
        Route::get('/article/search', [ArticleController::class, 'search'])->name('search_article');
        // Liên hệ
        Route::get('/contact', [ContactController::class, 'show'])->name('list_contact');
        Route::get('/contact/view/{id}', [ContactController::class, 'view'])->name('view_contact');
        Route::post('/contact/delete', [ContactController::class, 'delete'])->name('delete_contact');
        Route::get('/contact/search', [ContactController::class, 'search'])->name('search_contact');
        // Đơn hàng
        Route::get('/order', [OrderController::class, 'show'])->name('list_order');
        Route::get('/order/view/{id}', [OrderController::class, 'view'])->name('view_order');
        Route::get('/order/search', [OrderController::class, 'search'])->name('search_order');
        // Liên hệ
        Route::get('/subscriber', [SubscriberController::class, 'show'])->name('list_subscriber');
        Route::post('/subscriber/delete', [SubscriberController::class, 'delete'])->name('delete_subscriber');
        Route::get('/subscriber/search', [SubscriberController::class, 'search'])->name('search_subscriber');
        // Company
        Route::get('/company', [CompanyController::class, 'show'])->name('company');
        Route::post('/company', [CompanyController::class, 'save'])->name('save_company');
        // Summernote
        Route::post('/upload-image', [SummernoteController::class, 'upload'])->name('upload_image');
    });
    Route::group(['middleware' => [LoginAuth::class]], function () {
        Route::get('/admin/login', function () {return view('admin.login');})->name('login');
        Route::post('/admin/login', [AdminController::class, 'login'])->name('login');
    });

    Route::get('/', [StorefrontController::class, 'home'])->name('index');
    Route::get('/gioi-thieu', [StorefrontController::class, 'about'])->name('client.about');
    Route::get('/san-pham', [StorefrontController::class, 'products'])->name('client.products');
    Route::get('/san-pham/{slug}', [StorefrontController::class, 'productDetail'])->name('client.product_detail');
    Route::get('/gio-hang', [StorefrontController::class, 'cart'])->name('client.cart');
    Route::get('/dat-hang', [StorefrontController::class, 'checkout'])->name('client.checkout');
    Route::get('/dat-hang/thanh-cong', [StorefrontController::class, 'orderSuccess'])->name('client.order_success');
    Route::post('/dat-hang', [StorefrontController::class, 'processOrder'])->name('client.process_order');
    Route::get('/du-an', [StorefrontController::class, 'projects'])->name('client.projects');
    Route::get('/du-an/{slug}', [StorefrontController::class, 'projectDetail'])->name('client.project_detail');
    Route::get('/tin-tuc', [StorefrontController::class, 'news'])->name('client.news');
    Route::get('/tin-tuc/{slug}', [StorefrontController::class, 'articleDetail'])->name('client.article_detail');
    Route::get('/lien-he', [StorefrontController::class, 'contact'])->name('client.contact');
    Route::post('/lien-he', [StorefrontController::class, 'processContact'])->name('client.process_contact');
    Route::post('/', [StorefrontController::class, 'processSubscriber'])->name('client.process_subscriber');
});

Route::group(['middleware' => [CheckSystemAuth::class]], function () {
    Route::get('/system', [SystemController::class, 'index'])->name('system');
    Route::post('/system', [SystemController::class, 'save'])->name('save_system');
});
