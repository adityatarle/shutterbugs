<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Categorypagecontroller extends Controller
{
      public function restaurant()
    {
        return view('category.restaurant');
    }

    public function food()
    {
        return view('category.food');
    }

    public function accessories()
    {
        return view('category.accessories');
    }

    public function juice()
    {
        return view('category.juice');
    }

    public function interior()
    {
        return view('category.interior');
    }

    public function other()
    {
        return view('category.other');
    }

}
