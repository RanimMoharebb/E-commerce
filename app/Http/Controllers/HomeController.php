<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function ShowMainPage(){
        $showproduct=Product::aloaginatel(3)->get();
       // return view('frontend.index'), compact('showProducts');
    }
}
