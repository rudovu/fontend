<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // <-- bắt buộc, kế thừa Controller
use Illuminate\Http\Request;
use App\Models\Product;             // <-- import model Product
use App\Http\Requests\StoreProductRequest;

class AdminProductController extends Controller
{
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công');
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Cập nhật sản phẩm thành công');
    }
}
