<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $diamonds = Product::where('category', 'Topup Diamond')->where('status', 'active')->get();
        $jokiServices = Product::where('category', 'Jasa Joki')->where('status', 'active')->get();
        return view('welcome', compact('diamonds', 'jokiServices'));
    }
}
