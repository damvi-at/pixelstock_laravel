<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;
use Illuminate\Http\Request;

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
}
