<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::orderBy('id', 'DESC')->get();
        return view('admin.categories.index', compact('data'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('categories.index');
    }

    public function edit($id)
    {
        $cat = Category::findOrFail($id);
        return view('admin.categories.edit', compact('cat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required']);

        $cat = Category::findOrFail($id);
        $cat->update(['name' => $request->name]);

        return redirect()->route('categories.index');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->route('categories.index');
    }
}
