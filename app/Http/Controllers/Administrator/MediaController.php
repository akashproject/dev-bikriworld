<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Media Library Placeholder']);
    }

    public function view($id)
    {
        return response()->json(['id' => $id]);
    }

    public function save(Request $request)
    {
        return response()->json(['message' => 'File save placeholder']);
    }

    public function updateFile(Request $request)
    {
        return response()->json(['message' => 'File update placeholder']);
    }

    public function delete($id)
    {
        return response()->json(['message' => 'File delete placeholder']);
    }

    public function search(Request $request)
    {
        return response()->json([]);
    }
}
