<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $cat = $request->query('category');

        $query = Product::with('category');

        if($q) $query->where('name', 'like', "%{$q}%");
        if($cat) $query->where('category_id', $cat);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('frontend.products.index', compact('products','categories','q','cat'));
    }

    public function show(Product $product)
    {
        return view('frontend.products.show', compact('product'));
    }

    public function category(Category $category)
    {
        $products = $category->products()->paginate(12);
        $categories = Category::all();
        return view('frontend.products.index', [
            'products' => $products,
            'categories' => $categories,
            'cat' => $category->id
        ]);
    }
}
