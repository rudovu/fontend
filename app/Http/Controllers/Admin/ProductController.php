<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'category_id'=>'required|exists:categories,id',
            'brand'=>'required|string|max:255',
            'price'=>'required|integer|min:0',
            'description'=>'nullable|string',
            'image'=>'nullable|image|max:2048'
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('products','public');
            $data['image'] = $path;
        } else {
            $data['image'] = 'products/default.jpg'; // ensure exists or set null
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success','Thêm sản phẩm thành công');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'category_id'=>'required|exists:categories,id',
            'brand'=>'required|string|max:255',
            'price'=>'required|integer|min:0',
            'description'=>'nullable|string',
            'image'=>'nullable|image|max:2048'
        ]);

        if($request->hasFile('image')){
            // xóa file cũ nếu có và khác default
            if($product->image && Storage::disk('public')->exists($product->image)){
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products','public');
            $data['image'] = $path;
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success','Cập nhật sản phẩm thành công');
    }

    public function destroy(Product $product)
    {
        if($product->image && Storage::disk('public')->exists($product->image)){
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Xóa sản phẩm thành công');
    }
}
