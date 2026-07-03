<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\View\View;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();

        return view('product.index', compact('products'));
    }

    public function create()
    {
        $users = User::all();
        $category = Category::all();

        return view('product.create', compact('users', 'category'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric',
            'cantidad' => 'nullable|integer',
            'peso' => 'nullable|numeric',
            'tamano' => 'nullable|numeric',
            'user_id' => 'nullable|exists:users,id',
        ]);

        Product::create($data);

        return redirect()->route('product.index')->with('success', 'Producto creado correctamente.');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product.show', compact('product'));
    }
}
