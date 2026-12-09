<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\SearchController;
use Darryldecode\Cart\Facades\CartFacade as Cart;

Route::get('/clear-cart', function () {
    $sessionKey = Auth::id() ?? session()->getId();
    Cart::session($sessionKey)->clear();

    session()->flush();        // remove all session data
    session()->invalidate();   // destroy session
    session()->regenerate();   // new session

    return 'Cart + Session Reset Done';
});

Route::post('/currency', function (Request $request) {
    $currency = $request->validate([
        'currency' => ['required', 'string', 'in:BDT,USD,EUR'],
    ])['currency'];
    session(['currency' => $currency]);
    return response()->json(['currency' => $currency]);
})->name('currency.update');

$controller = config("theme.getTheme.controller");
Route::controller($controller)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/shop', 'shop')->name('shop');
    Route::get('/product/{slug}', 'productShow')->name('product.show');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/skip-orders', 'skipOrders')->name('skip.orders');

    Route::post('/place-order', 'placeOrder')->name('place.order');
    Route::get('/order-confirm', 'orderConfirm')->name('order.confirm');
    Route::get('/cart', 'cart')->name('cart');
    Route::get('/wishlist', 'wishlist')->name('wishlist');
    Route::post('/wishlist/add', 'addWishlist')->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', 'removeWishlist')->name('wishlist.remove');
    Route::get('/compare', 'compare')->name('compare');
    Route::post('/compare/add', 'addCompare')->name('compare.add');
    Route::delete('/compare/remove/{id}', 'removeCompare')->name('compare.remove');
    Route::post('/compare/clear', 'clearCompare')->name('compare.clear');

    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{slug}', 'blogShow')->name('blog.show');
    Route::post('/subscribe', 'subscribe')->name('subscribe');
    Route::post('/review-store/{product}', 'storeReview')->name('review.store');

    Route::get('/catalog', 'catalog')->name('catalog');
    Route::get('/catalog/{slug}', 'catalogShow')->name('catalog.show');
    Route::get('/about-us', 'aboutUs')->name('about.us');
    Route::get('/contacts', 'contacts')->name('contacts');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/track-order', 'trackOrder')->name('track.order');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy.policy');
    Route::get('/return-policy', 'returnPolicy')->name('return.policy');
    Route::get('/terms-conditions', 'termsConditions')->name('terms.conditions');
    Route::get('/my-account', 'myAccount')->name('my.account');
    Route::get('/order-list', 'orderList')->name('order.list');
    Route::get('/account-edit', 'accountEdit')->name('account.edit');

});

Route::get('/search-suggestions', [SearchController::class, 'suggestions'])->name('search.suggest');
Route::post('/cart/add', [CartController::class, 'addCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateQty'])->name('cart.update.qty');
Route::post('/cart/update-item', [CartController::class, 'updateCartItem'])->name('cart.update-item');
Route::get('/cart/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');
Route::get('/cart/minus', [CartController::class, 'cartItemMinus'])->name('cart.minus');
Route::get('/cart/plus', [CartController::class, 'cartItemPlus'])->name('cart.plus');
Route::delete('/cart/remove/{id}', [CartController::class, 'cartItemRemove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'cartClear'])->name('cart.clear');
Route::get('/cart/product-variants', [CartController::class, 'getProductVariants'])->name('cart.product-variants');
