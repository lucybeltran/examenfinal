<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // LISTAR PRODUCTOS
    public function index()
{
    // Traer solo productos con stock mayor a 5
    $productos = Producto::where('stock', '>', 5)->get();
    return view('productos.index', compact('productos'));
}


    // FORMULARIO (NO ES OBLIGATORIO PERO SE PIDE)
    public function create()
    {
        return view('productos.create');
    }

    // CREAR 4 PRODUCTOS FIJOS
    public function store(Request $request)
    {
        Producto::create([
            'nombre' => 'Laptop',
            'precio' => 3500,
            'stock' => 10,
            'categoria' => 'Tecnología'
        ]);

        Producto::create([
            'nombre' => 'Mouse',
            'precio' => 50,
            'stock' => 20,
            'categoria' => 'Accesorios'
        ]);

        Producto::create([
            'nombre' => 'Teclado',
            'precio' => 100,
            'stock' => 8,
            'categoria' => 'Accesorios'
        ]);

        Producto::create([
            'nombre' => 'Monitor',
            'precio' => 1500,
            'stock' => 6,
            'categoria' => 'Tecnología'
        ]);

        return redirect('/productos');
    }
}
