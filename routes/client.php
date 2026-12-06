<?php

use App\Http\Controllers\Client\{
  AddressController,
  CartController,
  CategoryController,
  HomeController,
  OrderController,
  ProductController,
  ProfileController,
  WishlistController
};
use App\Models\Cart;
use Illuminate\Support\Facades\Route;

// Public storefront: guests, customers, and admins
Route::middleware(['client', 'nocache'])->group(function () {
  Route::get('/', [HomeController::class, 'index'])->name('client.home');

  Route::prefix('client')->group(function () {
    Route::controller(ProductController::class)
      ->prefix('product')
      ->name('product.')
      ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('trending', 'trending')->name('trending');
        Route::get('{product}', 'show')->name('show');
      });

    Route::get('category', [CategoryController::class, 'index'])->name('category.index');
  });
});

// Customer-only: must be logged in and not an admin
Route::middleware(['auth', 'client'])
  ->prefix('client')
  ->group(function () {
    Route::controller(CartController::class)
      ->prefix('cart')
      ->name('cart.')
      ->group(function () {
        Route::get('/', 'index')
          ->name('index');
        Route::post('/{product}', 'store')
          ->name('store');
        Route::delete('/{item}', 'destroy')
          ->name('destroy');
        Route::patch('/{item}', 'update')
          ->name('update');
      });
    Route::prefix('profile')
      ->name('profile.')
      ->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('wishlist', [ProfileController::class, 'wishlist'])->name('wishlist');

        Route::get('order', [OrderController::class, 'index'])->name('order');
        Route::get('order/{order}', [OrderController::class, 'show'])->name('order.show');

        Route::controller(AddressController::class)->group(function () {
          Route::get('address', 'index')->name('address');
          Route::get('address/create', 'create')->name('address.create');
          Route::post('address', 'store')->name('address.store');
          Route::get('address/{address}', 'edit')
            ->name('address.edit');
          Route::patch('address/{address}', 'update')
            ->name('address.update');
          Route::delete('address/{address}', 'destroy')
            ->name('address.destroy');
        });
        Route::controller(WishlistController::class)
          ->group(function () {
            Route::get('wishlist', 'index')
              ->name('wishlist');
            Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])
              ->name('wishlist.toggle');
          });
      });
    Route::get('checkout', [CartController::class])
      ->name('checkout');
  });
