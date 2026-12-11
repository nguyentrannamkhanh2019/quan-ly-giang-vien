<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //Hien thi trang gioi thieu he thong
    public function about(){
        return view('about');
    }
}
