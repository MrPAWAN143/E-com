<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\HomePageUserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\CategoryController;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

Route::get('/', [HomePageUserController::class, 'getUserDetails'])->name('home');

Route::get('/product', function () {
    return view('product');
})->name('product');

// Route::get('/cart', function () {
//     return view('cart');
// })->name('cart');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/product-detail/{id}', function ($id) {

    // We will fetch the selected product here.

    return view('product-detail', compact('id'));

})->name('product-detail');
//cart routes
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');  

Route::post('/cart/update/{id}', [CartController::class, 'updateQuantity'])
    ->name('cart.update');

Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])
    ->name('cart.coupon');

Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])
    ->name('cart.coupon.remove');

Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::post('/cart/clear', [CartController::class, 'clear'])
    ->name('cart.clear'); 
    
// Checkout page
Route::get('/checkout', function () {

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index')
            ->with('error', 'Your cart is empty.');
    }

    $subtotal = collect($cart)->sum(function ($item) {
        return $item['price'] * $item['quantity'];
    });

    $couponCode = session()->get('coupon_code');
    $discount = 0;

    if ($couponCode === 'SAVE10') {
        $discount = $subtotal * 0.10;
    } elseif ($couponCode === 'WELCOME100') {
        $discount = min(100, $subtotal);
    }

    $total = $subtotal - $discount;

    return view('checkout', compact(
        'cart',
        'subtotal',
        'discount',
        'total',
        'couponCode'
    ));

})->name('checkout.index');


// Place order
Route::post('/checkout/place-order', function (Request $request) {

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index')
            ->with('error', 'Your cart is empty.');
    }

    $validated = $request->validate([
        'name'           => 'required|string|max:100',
        'email'          => 'required|email|max:150',
        'phone'          => 'required|string|max:20',
        'address'        => 'required|string|max:500',
        'city'           => 'required|string|max:100',
        'postal_code'    => 'required|string|max:20',
        'payment_method' => 'required|in:cod,bank_transfer',
        'order_notes'    => 'nullable|string|max:1000',
    ]);

    $subtotal = collect($cart)->sum(function ($item) {
        return $item['price'] * $item['quantity'];
    });

    $couponCode = session()->get('coupon_code');
    $discount = 0;

    if ($couponCode === 'SAVE10') {
        $discount = $subtotal * 0.10;
    } elseif ($couponCode === 'WELCOME100') {
        $discount = min(100, $subtotal);
    }

    $order = [
        'order_number' => 'ZIL-' . Str::upper(Str::random(8)),
        'customer'     => $validated,
        'items'        => $cart,
        'subtotal'     => $subtotal,
        'discount'     => $discount,
        'total'        => $subtotal - $discount,
        'coupon'       => $couponCode,
        'status'       => 'Pending',
        'created_at'   => now()->toDateTimeString(),
    ];

    session()->put('last_order', $order);
    session()->forget(['cart', 'coupon_code']);

    return redirect()->route('checkout.success');

})->name('checkout.place');


// Order confirmation
Route::get('/order-success', function () {

    $order = session()->get('last_order');

    if (!$order) {
        return redirect()->route('home');
    }

    return view('order-success', compact('order'));

})->name('checkout.success');    
// Route::get('/dashboard', function () {
//     return view('admin/dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('dashboard', [DashboardController::class, 'getUserDetails'])->name('dashboard');
//     Route::get('super_admin/add-category', [CategoryController::class, 'addCategory'])->name('add-category');
//     Route::post('super_admin/add-category', [CategoryController::class, 'storeCategory'])->name('add-category');
//     Route::get('super_admin/categories', [CategoryController::class, 'index'])->name('category-list');
//     Route::get('admin/categories', [CategoryController::class, 'index'])->name('category-list');
//     Route::get('super_admin/category/edit/{slug}', [CategoryController::class, 'edit'])->name('edit-category');
//     Route::post('super_admin/category/update/{id}', [CategoryController::class, 'update'])->name('update-category');
//     Route::get('super-admin/add-subcategory', [SubCategoryController::class, 'addSubCategory'])->name('super.add_SubCategory');
//     Route::get('admin/add-subcategory', [SubCategoryController::class, 'addSubCategory'])->name('add_SubCategory');
//     Route::post('super-admin/add-subcategory', [SubCategoryController::class, 'storeSubCategory'])->name('add_SubCategory');
//     Route::post('admin/add-subcategory', [SubCategoryController::class, 'storeSubCategory'])->name('add_SubCategory');
//     Route::get('/get-subcategories/{category_id}', [SubCategoryController::class, 'getSubcategories'])->name('get.subcategories');

// });


// Route::middleware('auth')->group(function () {
//       Route::get('admin/add-product', [ProductController::class, 'showAddProductForm'])->name('add-product');
//    Route::post('admin/add-product', [ProductController::class, 'addProduct'])->name('admin.addProduct');
//     Route::get('admin/product-list', [ProductController::class, 'productList'])->name('product-list');
//     Route::get('admin/product/edit/{slug}', [ProductController::class, 'editProduct'])->name('edit-product');
//     Route::post('admin/product/update/{id}', [ProductController::class, 'updateProduct'])->name('update-product');
//     Route::post('admin/product-list', [ProductController::class, 'productList'])->name('dataCount');
//     Route::post('admin/toggle-product-status', [ProductController::class, 'toggleProductStatus'])->name('toggle-product-status');

// });

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//     Route::get('user-dashboard', [UserDashboardController::class, 'showUserDashboard'])->name('user.dashboard');
// });


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'getUserDetails'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Category Routes
    |--------------------------------------------------------------------------
    */

    // Super Admin
    Route::prefix('super_admin')->name('super_admin.')->group(function () {

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/add-category', 'addCategory')->name('category.create');
            Route::post('/add-category', 'storeCategory')->name('category.store');
            Route::get('/categories', 'index')->name('categories.index');
            Route::get('/category/edit/{slug}', 'edit')->name('category.edit');
            Route::post('/category/update/{id}', 'update')->name('category.update');
        });

        Route::controller(SubCategoryController::class)->prefix('subcategories')->name('subcategories.')->group(function () {
            Route::get('/add', 'addSubCategory')->name('create');
            Route::post('/add', 'storeSubCategory')->name('store');
        });
    });


    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/categories', 'index')->name('categories.index');
        });

        Route::controller(SubCategoryController::class)->prefix('subcategories')->name('subcategories.')->group(function () {
            Route::get('/add', 'addSubCategory')->name('create');
            Route::post('/add', 'storeSubCategory')->name('store');
        });


        /*
        |--------------------------------------------------------------------------
        | Product Routes
        |--------------------------------------------------------------------------
        */

        Route::controller(ProductController::class)->prefix('products')->name('products.')->group(function () {
            Route::get('/add', 'showAddProductForm')->name('create');
            Route::post('/add', 'addProduct')->name('store');
            Route::get('/', 'productList')->name('index');
            Route::get('/edit/{slug}', 'editProduct')->name('edit');
            Route::post('/update/{id}', 'updateProduct')->name('update');
            Route::post('/data-count', 'productList')->name('data-count');
            Route::post('/toggle-status', 'toggleProductStatus')->name('toggle-status');
        });
    });


    /*
    |--------------------------------------------------------------------------
    | Subcategory AJAX Route
    |--------------------------------------------------------------------------
    */

    Route::get('/get-subcategories/{category_id}', [SubCategoryController::class, 'getSubcategories'])
        ->name('get.subcategories');


    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Customer Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/user-dashboard', [UserDashboardController::class, 'showUserDashboard'])->name('user.dashboard');
});




Route::post('/check-username', [CheckUserController::class, 'checkUsername'])->name('check.username');








require __DIR__ . '/auth.php';
