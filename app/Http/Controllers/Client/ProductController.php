<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::whereHas('products')->orderBy('name')->get();

        $products = Product::with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereIn('categories_id', $request->category);
            })
            ->when($request->filled('price'), function ($query) use ($request) {
                $query->where('price', '<=', $request->max_price);
            })
            ->when($request->filled('rating'), function ($query) use ($request) {
                $query->where('rating', '>=', $request->rating);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', "%{$search}%")
                        ->orWhereHas('category', function ($q) use ($search) {
                            $q->whereLike('name', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('sort'), function ($query) use ($request) {
                $order = $request->input('order') === 'asc' ? 'asc' : 'desc';
                $column = match ($request->sort) {
                    'category' => 'categories_id',
                    'price' => 'price',
                    default => 'created_at'
                };
                $query->orderBy($column, $order);
            })
            ->simplePaginate(9)
            ->withQueryString();
        return view('client.product.index.index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
    /**
     * Summary of trending
     * @return \Illuminate\Contracts\View\View
     */
    public function trending()
    {
        $products = Product::latest('product_id')
            ->take(8)
            ->paginate(8);
        $categories = Category::with('products')->get();

        return view('client.product.trending.trending', ['products' => $products, 'categories' => $categories]);
    }
    /**
     * Display the specified resource.
     * public function index(Request $request)
     */
    public function show(Product $product)
    {
        $displayProduct = Product::findOrFail($product->product_id);
        $relatedProduct = Product::where('categories_id', $product->categories_id)
            ->where('product_id', '!=', $product->product_id)->get();
        return view('client.product.show.show', ['product' => $displayProduct, 'relatedProduct' => $relatedProduct]);
    }
}
