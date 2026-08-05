<?php

use App\Http\Controllers\Admin\CheckoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Rutas públicas y de tienda (sin middleware auth)
|--------------------------------------------------------------------------
*/

// Ruta raíz / que revisa rol y redirige o muestra bienvenida
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

// Otras rutas públicas
Route::get('/servicios', [HomeController::class, 'servicios'])->name('servicios');
Route::get('/tienda', [HomeController::class, 'tienda'])->name('tienda');
Route::get('/product_detail/{id}', [HomeController::class, 'product_detail'])->name('product_detail');
Route::get('/partes', [HomeController::class, 'partes'])->name('partes');

Route::post('/addCart', [HomeController::class, 'addCart'])->name('addCart');
Route::get('/getCart', [HomeController::class, 'getCart'])->name('getCart');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
Route::post('/update', [HomeController::class, 'update'])->name('update');
Route::post('/increase', [HomeController::class, 'increase'])->name('increase');
Route::post('/decrease', [HomeController::class, 'decrease'])->name('decrease');
Route::get('/cartSumary', [HomeController::class, 'cartSumary'])->name('cartSumary');
Route::get('/searchProducts', [HomeController::class, 'searchProducts'])->name('searchProducts');
Route::delete('/remove/{id}', [HomeController::class, 'remove'])->name('remove');
Route::post('/addToCart', [HomeController::class, 'addToCart'])->name('addToCart');
Route::post('/addToCartDetail', [HomeController::class, 'addToCartDetail'])->name('addToCartDetail');
Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/checkout/submit', [App\Http\Controllers\Admin\CheckoutController::class, 'submit'])->name('checkout.submit');
Route::get('/checkout/success', [App\Http\Controllers\Admin\CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/categorias/{id}', [HomeController::class, 'showCategory'])->name('categories.show');
Route::get('/marcas/{id}', [App\Http\Controllers\Admin\MarkController::class, 'show'])->name('show');
Route::delete('cartRemove/{id}', [HomeController::class, 'cartRemove'])->name('cartRemove');
Route::post('/subscribe', [HomeController::class, 'subscribe'])->name('subscribe');
Route::get('orders/{order}/ticket', [App\Http\Controllers\Admin\OrderController::class,'downloadTicket'])->name('orders.ticket');
Route::get('/checkout/capture', [CheckoutController::class, 'capture'])->name('checkout.capture');
Route::get('/checkout/cancel', fn() => redirect()->route('cart')->with('error', 'Pago cancelado.'))->name('checkout.cancel');
Route::post('/checkout/draft', [CheckoutController::class,'storeDraft'])->name('checkout.draft');
Route::post('/checkout/paypal/create', [CheckoutController::class, 'createPaypalOrder'])->name('checkout.paypalCreate');



/*
|--------------------------------------------------------------------------
| Rutas que requieren autenticación
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::get('/profile', 'ProfileController@index')->name('profile');
    Route::put('/profile', 'ProfileController@update')->name('profile.update');

    Route::get('/about', function () {
        return view('about');
    })->name('about');

    Route::resource('user', UserController::class);
    Route::resource('magang', MagangController::class);
    Route::get('/magang/skill', 'MagangController@skill')->name('magang.skill');
});

/*
|--------------------------------------------------------------------------
| Rutas para administrador (middleware role:administrador)
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth', 'role:administrador']], function () {
    // Admin Product Categories
    Route::get('/admin/products_categories', [App\Http\Controllers\Admin\ProductCategoryController::class, 'index'])->name('admin.product_category.index');
    Route::get('/admin/product_category/export', [App\Http\Controllers\Admin\ProductCategoryController::class, 'export'])->name('admin.product_category.export');
    Route::get('/admin/product_category/create', [App\Http\Controllers\Admin\ProductCategoryController::class, 'create'])->name('admin.product_category.create');
    Route::post('/admin/product_category/store', [App\Http\Controllers\Admin\ProductCategoryController::class, 'store'])->name('admin.product_category.store');
    Route::post('/admin/product_category/import', [App\Http\Controllers\Admin\ProductCategoryController::class, 'import'])->name('admin.product_category.import');
    Route::get('/admin/product_category/{id}/edit', [App\Http\Controllers\Admin\ProductCategoryController::class, 'edit'])->name('admin.product_category.edit');
    Route::put('/admin/product_category/update', [App\Http\Controllers\Admin\ProductCategoryController::class, 'update'])->name('admin.product_category.update');
    Route::delete('/admin/product_category/delete', [App\Http\Controllers\Admin\ProductCategoryController::class, 'delete'])->name('admin.product_category.delete');

    // Admin Marks
    Route::get('/admin/marks', [App\Http\Controllers\Admin\MarkController::class, 'index'])->name('admin.mark.index');
    Route::get('/admin/mark/create', [App\Http\Controllers\Admin\MarkController::class, 'create'])->name('admin.mark.create');
    Route::get('/admin/mark/export', [App\Http\Controllers\Admin\MarkController::class, 'export'])->name('admin.mark.export');
    Route::get('/admin/mark/{id}/edit', [App\Http\Controllers\Admin\MarkController::class, 'edit'])->name('admin.mark.edit');
    Route::post('/admin/mark/store', [App\Http\Controllers\Admin\MarkController::class, 'store'])->name('admin.mark.store');
    Route::post('/admin/mark/import', [App\Http\Controllers\Admin\MarkController::class, 'import'])->name('admin.mark.import');
    Route::put('/admin/mark/update', [App\Http\Controllers\Admin\MarkController::class, 'update'])->name('admin.mark.update');
    Route::delete('/admin/mark/delete', [App\Http\Controllers\Admin\MarkController::class, 'delete'])->name('admin.mark.delete');

    // Admin Products
    Route::get('/admin/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.product.index');
    Route::get('/admin/product/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('admin.product.create');
    Route::get('/admin/product/export', [App\Http\Controllers\Admin\ProductController::class, 'export'])->name('admin.product.export');
    Route::get('/admin/product/{id}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.product.edit');
    Route::get('/admin/product/{id}/details', [App\Http\Controllers\Admin\ProductController::class, 'details'])->name('admin.product.details');
    Route::post('/admin/product/store', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.product.store');
    Route::post('/admin/product/import', [App\Http\Controllers\Admin\ProductController::class, 'import'])->name('admin.product.import');
    Route::put('/admin/product/update', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.product.update');
    Route::delete('/admin/product/delete', [App\Http\Controllers\Admin\ProductController::class, 'delete'])->name('admin.product.delete');

    // Admin Products
    Route::get('/admin/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.order.index');
    Route::get('/admin/order/{id}/detailOrder', [App\Http\Controllers\Admin\OrderController::class, 'detailOrder'])->name('admin.order.detailOrder');

    // Admin Roles
    Route::get('/admin/roles', [App\Http\Controllers\Admin\RoleController::class, 'index'])->name('admin.role.index');
    Route::get('/admin/role/create', [App\Http\Controllers\Admin\RoleController::class, 'create'])->name('admin.role.create');
    Route::get('/admin/role/{id}/edit', [App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('admin.role.edit');
    Route::post('/admin/role/store', [App\Http\Controllers\Admin\RoleController::class, 'store'])->name('admin.role.store');
    Route::put('/admin/role/update', [App\Http\Controllers\Admin\RoleController::class, 'update'])->name('admin.role.update');
    Route::delete('/admin/role/delete', [App\Http\Controllers\Admin\RoleController::class, 'delete'])->name('admin.role.delete');

    // Admin Users
    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.user.index');
    Route::get('/admin/user/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.user.create');
    Route::post('/admin/user/store', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.user.store');
    Route::delete('/admin/user/delete', [App\Http\Controllers\Admin\UserController::class, 'delete'])->name('admin.user.delete');
    Route::get('/admin/users/{user}/permissions', [App\Http\Controllers\Admin\UserController::class, 'permissions'])->name('admin.user.permissions');
    Route::post('/admin/users/{user}/permissions', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.user.permissions.update');

    // Admin Inventory
    Route::get('/admin/inventories', [App\Http\Controllers\Admin\InventoryMovementController::class, 'index'])->name('admin.inventory.index');
    Route::get('/admin/inventory/create', [App\Http\Controllers\Admin\InventoryMovementController::class, 'create'])->name('admin.inventory.create');
    Route::post('/admin/inventory/store', [App\Http\Controllers\Admin\InventoryMovementController::class, 'store'])->name('admin.inventory.store');
    Route::delete('/admin/inventory/delete', [App\Http\Controllers\Admin\InventoryMovementController::class, 'delete'])->name('admin.inventory.delete');
});

/*
|--------------------------------------------------------------------------
| Rutas para clientes (middleware role:cliente)
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth', 'role:cliente']], function () {
    Route::get('/admin/order/customerIndex', [App\Http\Controllers\Admin\OrderController::class, 'customerIndex'])->name('admin.order.customerIndex');
    Route::get('/admin/order/{order}', [App\Http\Controllers\Admin\OrderController::class, 'customerShow'])->name('admin.order.customerShow');
});
