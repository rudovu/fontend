<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phone; // nhớ import model Phone

class HomeController extends Controller
{
    // Trang home, liệt kê tất cả phones theo id giảm dần
    public function index()
    {
        $phones = Phone::orderBy('id', 'DESC')->get();
        return view('client.home', compact('phones'));
    }

    // Trang chi tiết phone
    public function detail($id)
    {
        $phone = Phone::findOrFail($id);
        return view('client.detail', compact('phone'));
    }
}
