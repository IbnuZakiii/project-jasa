<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('home'); // pastikan nama file: home.blade.php (huruf kecil)
    }

    public function product()
    {
        return view('product');
    }

    public function about()
    {
        return view('about');
    }
    public function portofolio()
    {
        return view('portofolio');
    }

}