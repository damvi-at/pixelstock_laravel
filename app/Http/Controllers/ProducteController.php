<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Str;

class ProducteController extends Controller {
    public function index() {
        $products = Producte::with("categoria")->orderBy("nom")->get();
        $platforms = Plataforma::cases();

        return view("productes.index", compact("products", "platforms"));
    }

    public function perPlataforma(Plataforma $platform) {
        $products = Producte::with("categoria")->where("plataforma", $platform->value)->orderBy("nom")->get();
        $platforms = Plataforma::cases();

        return view("productes.index", compact("products", "platforms", "platform"));
    }

    // create = view that shows the form to create a new product
    public function create() {
        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request) {
        $request->merge(['sku' => Str::upper($request->sku)]);

        $validated = $request->validate([
            'sku' => [
                'required',
                'unique:productes',
                'max:12',
                'regex:/^[A-Z]+-\d{4}$/' // match LETTERS-4DIGITS
            ],
            'nom' => 'required',
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        Producte::create($validated);

        return redirect()->route('productes.index')->with('success', 'Product created successfully.');
    }
}
