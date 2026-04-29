<?php
use think\facade\Route;

// ====== 页面路由 ======
Route::get('/', 'IndexController/index');
Route::get('/items', 'ItemController/index');
Route::get('/items/:id', 'ItemController/detail');
Route::get('/item/create', 'ItemController/create');
Route::get('/item/my', 'ItemController/myItems');

// 认证页面
Route::get('/auth/login', 'AuthController/login');
Route::get('/auth/register', 'AuthController/register');
Route::get('/auth/logout', 'AuthController/logout');

// 用户中心
Route::get('/user/profile', 'UserController/profile');
Route::get('/user/bids', 'UserController/myBids');
Route::get('/user/watchlist', 'UserController/watchlist');
Route::get('/user/notifications', 'UserController/notifications');
Route::get('/user/orders', 'UserController/orders');

// 订单
Route::get('/order/detail/:id', 'OrderController/detail');
Route::get('/order/create/', 'OrderController/index');

// 管理后台
Route::get('/admin', 'AdminController/dashboard');
Route::get('/admin/users', 'AdminController/users');
Route::get('/admin/items', 'AdminController/items');
Route::get('/admin/orders', 'AdminController/orders');
Route::get('/admin/categories', 'AdminController/categories');

// ====== API 路由 ======
Route::post('/api/test', function () {
    return json(['ok' => true]);
});
Route::post('/api/auth/login', 'AuthController/doLogin');
Route::post('/api/auth/register', 'AuthController/doRegister');

Route::post('/api/item/save', 'ItemController/save');
Route::post('/api/item/upload', 'ItemController/upload');

Route::post('/api/bid/place', 'BidController/place');
Route::get('/api/bid/history/:itemId', 'BidController/history');

Route::post('/api/order/create', 'OrderController/create');
Route::post('/api/order/pay', 'OrderController/pay');
Route::post('/api/order/confirm', 'OrderController/confirm');

Route::post('/api/user/profile/update', 'UserController/updateProfile');
Route::post('/api/user/watchlist/toggle', 'UserController/toggleWatchlist');
Route::get('/api/user/unread-count', 'UserController/unreadCount');

Route::get('/api/address/list', 'AddressController/index');
Route::post('/api/address/save', 'AddressController/save');
Route::post('/api/address/delete', 'AddressController/delete');

// Admin API
Route::post('/api/admin/user/toggle-status', 'AdminController/toggleUserStatus');
Route::post('/api/admin/item/update-status', 'AdminController/updateItemStatus');
Route::post('/api/admin/order/update-status', 'AdminController/updateOrderStatus');
Route::post('/api/admin/category/save', 'AdminController/saveCategory');
Route::post('/api/admin/category/delete', 'AdminController/deleteCategory');

// ====== B2B 商城 API ======
// 商品
Route::get('/api/v1/products', 'B2bController/products');
Route::get('/api/v1/products/search', 'B2bController/search');
Route::get('/api/v1/products/recommended', 'B2bController/recommended');
Route::get('/api/v1/products/:id', 'B2bController/productDetail');

// 分类
Route::get('/api/v1/categories', 'B2bController/categories');
Route::get('/api/v1/categories/:categoryId/products', 'B2bController/categoryProducts');

// 认证
Route::post('/api/v1/auth/login', 'B2bController/login');
Route::post('/api/v1/auth/register', 'B2bController/register');

// 用户
Route::get('/api/v1/user/profile', 'B2bController/userProfile');
Route::put('/api/v1/user/profile', 'B2bController/updateProfile');

// 地址
Route::get('/api/v1/user/addresses', 'B2bController/addresses');
Route::post('/api/v1/user/addresses', 'B2bController/addAddress');

// 收藏
Route::get('/api/v1/user/favorites', 'B2bController/favorites');
Route::post('/api/v1/user/favorites', 'B2bController/addFavorite');
Route::post('/api/v1/user/favorites/remove', 'B2bController/removeFavorite');

// 购物车
Route::get('/api/v1/cart', 'B2bController/cartList');
Route::post('/api/v1/cart', 'B2bController/cartAdd');
Route::put('/api/v1/cart/:id', 'B2bController/cartUpdate');
Route::post('/api/v1/cart/remove', 'B2bController/cartRemove');
Route::post('/api/v1/cart/clear', 'B2bController/cartClear');
Route::post('/api/v1/cart/checkout', 'B2bController/cartCheckout');

// 订单
Route::post('/api/v1/orders', 'B2bController/createOrder');
Route::get('/api/v1/orders', 'B2bController/orderList');
Route::get('/api/v1/orders/:id', 'B2bController/orderDetail');
Route::post('/api/v1/orders/:id/cancel', 'B2bController/cancelOrder');
Route::post('/api/v1/orders/:id/confirm', 'B2bController/confirmOrder');
Route::post('/api/v1/orders/pay', 'B2bController/payOrder');
