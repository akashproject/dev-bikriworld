<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function view($slug)
    {
        return response()->json(['message' => 'Category view placeholder', 'slug' => $slug]);
    }

    public function sell()
    {
        return response()->json(['message' => 'Category sell placeholder']);
    }

    public function buy()
    {
        return response()->json(['message' => 'Category buy placeholder']);
    }
}
