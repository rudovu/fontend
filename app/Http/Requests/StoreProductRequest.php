<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    // Quyết định ai được phép submit request này
    public function authorize(): bool
    {
        return true; // Nếu muốn kiểm tra admin, có thể thêm logic auth
    }

    // Quy tắc validation
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048', // max 2MB
        ];
    }

    // Tùy chọn messages riêng nếu muốn
    public function messages(): array
    {
        return [
            'name.required' => 'Tên sản phẩm bắt buộc nhập',
            'category_id.required' => 'Danh mục bắt buộc chọn',
            'category_id.exists' => 'Danh mục không tồn tại',
            'price.numeric' => 'Giá phải là số',
            'image.image' => 'File phải là ảnh',
        ];
    }
}
