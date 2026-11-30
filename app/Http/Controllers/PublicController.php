<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\MascotaCliente;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index()
    {
        return view('public.index');
    }

    public function nosotros()
    {
        return view('public.nosotros');
    }

    public function salud()
    {
        return view('public.salud');
    }

    public function estetica()
    {
        return view('public.estetica');
    }

    public function guarderia()
    {
        return view('public.guarderia');
    }

    public function vacunacion()
    {
        return view('public.vacunacion');
    }

    public function citas()
    {
        $misMascotas = Auth::check()
            ? MascotaCliente::where('cliente_id', Auth::id())->orderBy('nombre_mascota')->get()
            : collect();

        return view('public.citas', compact('misMascotas'));
    }

    public function adopcion()
    {
        $mascotas = Mascota::where('estado_adopcion', 'Disponible')
            ->orderBy('id', 'desc')
            ->get();

        return view('public.adopcion', compact('mascotas'));
    }

    public function tienda(Request $request)
    {
        $query = Producto::where('stock_actual', '>', 0);

        if ($request->filled('categorias')) {
            $query->whereIn('categoria', (array)$request->categorias);
        }

        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', (float)$request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', (float)$request->precio_max);
        }

        switch ($request->input('orden')) {
            case 'precio_asc':
                $query->orderBy('precio', 'asc');
                break;
            case 'precio_desc':
                $query->orderBy('precio', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $productos =$query->get();

        return view('public.tienda', compact('productos'));
    }

    public function carrito()
    {
        return view('public.carrito');
    }
}