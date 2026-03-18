<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'stock' => ['required', 'numeric', 'min:0'],
            'tipo_unidad' => ['required', 'in:metros,unidades,rollos'],
            'precio' => ['required', 'numeric', 'min:0'],
        ]);

        Product::create($data);

        return Redirect::route('products.index');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'stock' => ['required', 'numeric', 'min:0'],
            'tipo_unidad' => ['required', 'in:metros,unidades,rollos'],
            'precio' => ['required', 'numeric', 'min:0'],
        ]);

        $product->update($data);

        return Redirect::route('products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return Redirect::route('products.index');
    }
}

