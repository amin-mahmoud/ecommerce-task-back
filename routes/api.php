<?php



use App\Actions\Auth\LoginUser;
use App\Actions\Auth\LogoutUser;
use App\Actions\Auth\RegisterUser;
use App\Actions\Cart\AddToCart;
use App\Actions\Cart\CheckoutCart;
use App\Actions\Cart\RemoveCartItem;
use App\Actions\Cart\ShowCart;
use App\Actions\Cart\UpdateCartItem;
use App\Actions\Category\CreateCategory;
use App\Actions\Category\DeleteCategory;
use App\Actions\Category\ListCategories;
use App\Actions\Category\ListCategoriesForAdmin;
use App\Actions\Category\UpdateCategory;
use App\Actions\Order\CancelOrder;
use App\Actions\Order\ListUserOrders;
use App\Actions\Order\ShowOrder;
use App\Actions\Product\CreateProduct;
use App\Actions\Product\DeleteProduct;
use App\Actions\Product\ListProducts;
use App\Actions\Product\ListProductsForAdmin;
use App\Actions\Product\ShowProduct;
use App\Actions\Product\UpdateProduct;
use App\Actions\Wishlist\AddToWishlist;
use App\Actions\Wishlist\RemoveFromWishlist;
use App\Actions\Wishlist\ShowWishlist;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', RegisterUser::class);
Route::post('/login', LoginUser::class);
Route::get('/products', ListProducts::class);
Route::get('/products/{product}', ShowProduct::class);
Route::get('/categories', ListCategories::class);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutUser::class);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Cart routes
    Route::get('/cart', ShowCart::class);
    Route::post('/cart', AddToCart::class);
    Route::patch('/cart/{orderItem}', UpdateCartItem::class);
    Route::delete('/cart/{orderItem}', RemoveCartItem::class);
    Route::post('/checkout', CheckoutCart::class);

    // Wishlist routes
    Route::get('/wishlist', ShowWishlist::class);
    Route::post('/wishlist', AddToWishlist::class);
    Route::delete('/wishlist/{product}', RemoveFromWishlist::class);

    // Order routes
    Route::get('/orders', ListUserOrders::class);
    Route::get('/orders/{order}', ShowOrder::class);
    Route::patch('/orders/{order}/cancel', CancelOrder::class);

    // Admin routes
    Route::middleware('admin')->prefix('admin')->group(function () {

        Route::post('/upload-image', [AdminController::class, 'uploadImage']);

        // Product management
        Route::get('/products', ListProductsForAdmin::class);
        Route::post('/products', CreateProduct::class);
        Route::patch('/products/{product}', UpdateProduct::class);
        Route::delete('/products/{product}', DeleteProduct::class);

        // Category management
        Route::get('/categories', ListCategoriesForAdmin::class);
        Route::post('/categories', CreateCategory::class);
        Route::patch('/categories/{category}', UpdateCategory::class);
        Route::delete('/categories/{category}', DeleteCategory::class);
    });
});
