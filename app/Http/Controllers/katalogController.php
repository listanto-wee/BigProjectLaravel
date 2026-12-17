<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class katalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $katalog = product::query()
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        })
        ->get();
        return view('home.index', compact('katalog'));
    }

    public function detail($id)
    {
        $katalog = product::findOrFail($id);
        $rekomendasi = product::where('id', '!=', $id)->orderBy('id')->get();
        return view('home.detail', compact('katalog', 'rekomendasi'));
    }
}
