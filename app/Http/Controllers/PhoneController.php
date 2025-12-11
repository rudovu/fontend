<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Models\Category;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    public function index()
    {
        $data = Phone::with('category')->orderBy('id', 'DESC')->get();
        return view('admin.phones.index', compact('data'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.phones.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'category_id' => 'required'
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('phones', 'public');
        }

        Phone::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image' => $image
        ]);

        return redirect()->route('phones.index');
    }

    public function edit($id)
    {
        $phone = Phone::findOrFail($id);
        $categories = Category::all();

        return view('admin.phones.edit', compact('phone', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
        ]);

        $phone = Phone::findOrFail($id);

        $image = $phone->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('phones', 'public');
        }

        $phone->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image' => $image
        ]);

        return redirect()->route('phones.index');
    }

    public function destroy($id)
    {
        Phone::findOrFail($id)->delete();
        return redirect()->route('phones.index');
    }
}
