<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\MascotaCliente;
use App\Models\Producto;
use App\Models\Reporte;
use App\Models\User;
use App\Models\Vacunacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GestionController extends Controller
{
    public function dashboardVeterinario()
    {
        $clientes = User::with('mascotas')->where('rol', 'cliente')->get();
        $mascotasClientes = MascotaCliente::with('cliente')->orderBy('id', 'desc')->get();
        $citas = Cita::with(['cliente', 'mascotaCliente'])->orderBy('fecha_cita', 'desc')->get();
        $vacunaciones = Vacunacion::with('cliente')->orderBy('id', 'desc')->get();
        $reportes = Reporte::with(['cliente', 'autor'])->orderBy('id', 'desc')->get();
        $mascotas = Mascota::orderBy('id', 'desc')->get();
        $productos = Producto::orderBy('id', 'desc')->get();

        return view('dashboards.veterinario.veterinario', compact(
            'clientes', 'mascotasClientes', 'citas', 'vacunaciones', 'reportes', 'mascotas', 'productos'
        ));
    }

    public function dashboardAuxiliar()
    {
        $clientes = User::with('mascotas')->where('rol', 'cliente')->get();
        $mascotasClientes = MascotaCliente::with('cliente')->orderBy('id', 'desc')->get();
        $citas = Cita::with(['cliente', 'mascotaCliente'])->orderBy('fecha_cita', 'desc')->get();
        $vacunaciones = Vacunacion::with('cliente')->orderBy('id', 'desc')->get();
        $reportes = Reporte::with(['cliente', 'autor'])->orderBy('id', 'desc')->get();
        $mascotas = Mascota::orderBy('id', 'desc')->get();
        $productos = Producto::orderBy('id', 'desc')->get();

        return view('dashboards.auxiliar.auxiliar', compact(
            'clientes', 'mascotasClientes', 'citas', 'vacunaciones', 'reportes', 'mascotas', 'productos'
        ));
    }

    // --- MASCOTAS PROPIAS DEL CLIENTE ---
    public function guardarMascotaCliente(Request $request)
    {
        $request->validate([
            'nombre_mascota' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza' => 'nullable|string|max:80',
            'edad_aproximada' => 'nullable|string|max:60',
            'sexo' => 'nullable|string|max:20',
            'peso_kg' => 'nullable|numeric|min:0|max:200',
            'observaciones' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $nombreLimpio = trim($request->nombre_mascota);
        $yaExiste = MascotaCliente::where('cliente_id', Auth::id())
            ->where('estado', '!=', 'Inactiva')
            ->whereRaw('LOWER(TRIM(nombre_mascota)) = ?', [mb_strtolower($nombreLimpio)])
            ->whereRaw('LOWER(TRIM(especie)) = ?', [mb_strtolower(trim($request->especie))])
            ->exists();

        if ($yaExiste) {
            return back()->withInput()->with('error', "Ya tienes una mascota activa llamada '{$nombreLimpio}' ({$request->especie}) registrada en tu perfil.");
        }

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            if (!File::exists(public_path('img/mascotas_clientes'))) {
                File::makeDirectory(public_path('img/mascotas_clientes'), 0755, true);
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/mascotas_clientes'), $nombreArchivo);
            $rutaImagen = 'img/mascotas_clientes/' . $nombreArchivo;
        }

        MascotaCliente::create([
            'cliente_id' => Auth::id(),
            'nombre_mascota' => $nombreLimpio,
            'especie' => $request->especie,
            'raza' => $request->raza ?: 'Mestizo',
            'edad_aproximada' => $request->edad_aproximada,
            'sexo' => $request->sexo,
            'peso_kg' => $request->peso_kg,
            'origen' => 'Propia',
            'estado' => 'Activa',
            'imagen' => $rutaImagen,
            'observaciones' => $request->observaciones,
        ]);

        return back()->with('success', '¡Tu mascota fue registrada en tu perfil!');
    }

    public function editarMascotaCliente(Request $request, int $id)
    {
        $mascota = MascotaCliente::where('cliente_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nombre_mascota' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza' => 'nullable|string|max:80',
            'edad_aproximada' => 'nullable|string|max:60',
            'sexo' => 'nullable|string|max:20',
            'peso_kg' => 'nullable|numeric|min:0|max:200',
            'observaciones' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $nombreLimpio = trim($request->nombre_mascota);
        $duplicada = MascotaCliente::where('cliente_id', Auth::id())
            ->where('id', '!=', $id)
            ->where('estado', '!=', 'Inactiva')
            ->whereRaw('LOWER(TRIM(nombre_mascota)) = ?', [mb_strtolower($nombreLimpio)])
            ->whereRaw('LOWER(TRIM(especie)) = ?', [mb_strtolower(trim($request->especie))])
            ->exists();

        if ($duplicada) {
            return back()->with('error', "Ya existe otra mascota activa llamada '{$nombreLimpio}' ({$request->especie}) en tu lista.");
        }

        $datos = $request->only(['nombre_mascota', 'especie', 'raza', 'edad_aproximada', 'sexo', 'peso_kg', 'observaciones']);
        $datos['nombre_mascota'] = $nombreLimpio;

        if ($request->hasFile('imagen')) {
            if ($mascota->imagen && File::exists(public_path($mascota->imagen))) {
                File::delete(public_path($mascota->imagen));
            }
            if (!File::exists(public_path('img/mascotas_clientes'))) {
                File::makeDirectory(public_path('img/mascotas_clientes'), 0755, true);
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/mascotas_clientes'), $nombreArchivo);
            $datos['imagen'] = 'img/mascotas_clientes/' . $nombreArchivo;
        }

        $mascota->update($datos);
        return back()->with('success', 'Datos de tu mascota actualizados.');
    }

    public function eliminarMascotaCliente(int $id)
    {
        $mascota = MascotaCliente::where('cliente_id', Auth::id())->findOrFail($id);
        if ($mascota->imagen && File::exists(public_path($mascota->imagen))) {
            File::delete(public_path($mascota->imagen));
        }
        $mascota->delete();
        return back()->with('success', 'Mascota eliminada de tu lista.');
    }

    // --- VACUNACIÓN Y DESPARASITACIÓN ---
    public function guardarVacunacion(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:usuarios,id',
            'nombre_mascota' => 'required|string|max:100',
            'vacuna_aplicada' => 'required|string|max:150',
            'fecha_aplicacion' => 'required|date',
            'proxima_vacuna' => 'nullable|date|after_or_equal:fecha_aplicacion',
            'observaciones' => 'nullable|string',
        ]);

        $duplicada = Vacunacion::where('cliente_id', $request->cliente_id)
            ->whereRaw('LOWER(TRIM(nombre_mascota)) = ?', [mb_strtolower(trim($request->nombre_mascota))])
            ->whereRaw('LOWER(TRIM(vacuna_aplicada)) = ?', [mb_strtolower(trim($request->vacuna_aplicada))])
            ->whereDate('fecha_aplicacion', $request->fecha_aplicacion)
            ->exists();

        if ($duplicada) {
            return back()->with('error', 'Ya existe un registro idéntico de esa vacuna/desparasitación en la misma fecha para esa mascota.');
        }

        Vacunacion::create([
            'cliente_id' => $request->cliente_id,
            'nombre_mascota' => trim($request->nombre_mascota),
            'vacuna_aplicada' => trim($request->vacuna_aplicada),
            'fecha_aplicacion' => $request->fecha_aplicacion,
            'proxima_vacuna' => $request->proxima_vacuna,
            'observaciones' => $request->observaciones,
            'registrado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Registro de vacunación / desparasitación guardado correctamente.');
    }

    public function editarVacunacion(Request $request, int $id)
    {
        $request->validate([
            'vacuna_aplicada' => 'required|string|max:150',
            'fecha_aplicacion' => 'required|date',
            'proxima_vacuna' => 'nullable|date',
            'observaciones' => 'nullable|string',
        ]);

        $vacuna = Vacunacion::findOrFail($id);
        $vacuna->update($request->only([
            'vacuna_aplicada', 'fecha_aplicacion', 'proxima_vacuna', 'observaciones'
        ]));

        return back()->with('success', 'Registro actualizado correctamente.');
    }

    public function eliminarVacunacion(int $id)
    {
        Vacunacion::findOrFail($id)->delete();
        return back()->with('success', 'Registro eliminado.');
    }

    // --- REPORTES ---
    public function guardarReporte(Request $request)
    {
        $request->validate([
            'cliente_id' => 'nullable|exists:usuarios,id',
            'titulo' => 'required|string|max:150',
            'tipo_reporte' => 'required|string|max:80',
            'descripcion' => 'required|string',
        ]);

        Reporte::create([
            'cliente_id' => $request->cliente_id,
            'titulo' => trim($request->titulo),
            'tipo_reporte' => $request->tipo_reporte,
            'descripcion' => trim($request->descripcion),
            'autor_id' => Auth::id(),
        ]);

        return back()->with('success', 'Reporte creado y guardado.');
    }

    public function editarReporte(Request $request, int $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:150',
            'tipo_reporte' => 'required|string|max:80',
            'descripcion' => 'required|string',
        ]);

        Reporte::findOrFail($id)->update($request->only(['titulo', 'tipo_reporte', 'descripcion']));
        return back()->with('success', 'Reporte actualizado.');
    }

    public function eliminarReporte(int $id)
    {
        Reporte::findOrFail($id)->delete();
        return back()->with('success', 'Reporte eliminado.');
    }

    // --- MASCOTAS EN ADOPCIÓN ---
    public function guardarMascota(Request $request)
    {
        $request->validate([
            'nombre_mascota' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza' => 'required|string|max:80',
            'edad_aproximada' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $nombreLimpio = trim($request->nombre_mascota);
        $yaExiste = Mascota::whereIn('estado_adopcion', ['Disponible', 'En Proceso'])
            ->whereRaw('LOWER(TRIM(nombre_mascota)) = ?', [mb_strtolower($nombreLimpio)])
            ->whereRaw('LOWER(TRIM(especie)) = ?', [mb_strtolower(trim($request->especie))])
            ->whereRaw('LOWER(TRIM(raza)) = ?', [mb_strtolower(trim($request->raza))])
            ->exists();

        if ($yaExiste) {
            return back()->with('error', "Ya existe una mascota disponible con el mismo nombre ('{$nombreLimpio}'), especie y raza en el catálogo.");
        }

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            if (!File::exists(public_path('img/mascotas'))) {
                File::makeDirectory(public_path('img/mascotas'), 0755, true);
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/mascotas'), $nombreArchivo);
            $rutaImagen = 'img/mascotas/' . $nombreArchivo;
        }

        Mascota::create([
            'cliente_id' => Auth::id(),
            'nombre_mascota' => $nombreLimpio,
            'especie' => $request->especie,
            'raza' => trim($request->raza),
            'edad_aproximada' => trim($request->edad_aproximada),
            'imagen' => $rutaImagen,
            'descripcion' => $request->descripcion,
            'estado_adopcion' => 'Disponible',
        ]);

        return back()->with('success', 'Mascota agregada al catálogo de adopción.');
    }

    public function editarMascota(Request $request, int $id)
    {
        $request->validate([
            'nombre_mascota' => 'required|string|max:100',
            'especie' => 'required|string|max:50',
            'raza' => 'required|string|max:80',
            'edad_aproximada' => 'required|string|max:50',
            'estado_adopcion' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $mascota = Mascota::findOrFail($id);
        $datos = $request->only(['nombre_mascota', 'especie', 'raza', 'edad_aproximada', 'estado_adopcion', 'descripcion']);

        if ($request->hasFile('imagen')) {
            if ($mascota->imagen && File::exists(public_path($mascota->imagen))) {
                File::delete(public_path($mascota->imagen));
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/mascotas'), $nombreArchivo);
            $datos['imagen'] = 'img/mascotas/' . $nombreArchivo;
        }

        $mascota->update($datos);
        return back()->with('success', 'Mascota actualizada correctamente.');
    }

    public function eliminarMascota(int $id)
    {
        $mascota = Mascota::findOrFail($id);
        if ($mascota->imagen && File::exists(public_path($mascota->imagen))) {
            File::delete(public_path($mascota->imagen));
        }
        $mascota->delete();
        return back()->with('success', 'Mascota eliminada del catálogo.');
    }

    // --- PRODUCTOS DE TIENDA ---
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria' => 'required|string|max:80',
            'precio' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $nombreLimpio = trim($request->nombre);
        $yaExiste = Producto::whereRaw('LOWER(TRIM(nombre)) = ?', [mb_strtolower($nombreLimpio)])->exists();

        if ($yaExiste) {
            return back()->with('error', "El producto '{$nombreLimpio}' ya existe en el inventario. Edítalo en la tabla inferior para actualizar su stock o precio.");
        }

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            if (!File::exists(public_path('img/productos'))) {
                File::makeDirectory(public_path('img/productos'), 0755, true);
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/productos'), $nombreArchivo);
            $rutaImagen = 'img/productos/' . $nombreArchivo;
        }

        Producto::create([
            'nombre' => $nombreLimpio,
            'categoria' => $request->categoria,
            'imagen' => $rutaImagen,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock_actual' => $request->stock_actual,
            'stock_minimo' => $request->stock_minimo,
        ]);

        return back()->with('success', 'Producto guardado en el inventario de la tienda.');
    }

    public function editarProducto(Request $request, int $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria' => 'required|string|max:80',
            'precio' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $nombreLimpio = trim($request->nombre);
        $duplicado = Producto::where('id', '!=', $id)
            ->whereRaw('LOWER(TRIM(nombre)) = ?', [mb_strtolower($nombreLimpio)])
            ->exists();

        if ($duplicado) {
            return back()->with('error', "Ya existe otro producto con el nombre '{$nombreLimpio}' en el inventario.");
        }

        $producto = Producto::findOrFail($id);
        $datos = $request->only(['nombre', 'categoria', 'precio', 'stock_actual', 'stock_minimo', 'descripcion']);
        $datos['nombre'] = $nombreLimpio;

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && File::exists(public_path($producto->imagen))) {
                File::delete(public_path($producto->imagen));
            }
            $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $request->file('imagen')->getClientOriginalName());
            $request->file('imagen')->move(public_path('img/productos'), $nombreArchivo);
            $datos['imagen'] = 'img/productos/' . $nombreArchivo;
        }

        $producto->update($datos);
        return back()->with('success', 'Producto actualizado correctamente.');
    }

    public function eliminarProducto(int $id)
    {
        $producto = Producto::findOrFail($id);
        if ($producto->imagen && File::exists(public_path($producto->imagen))) {
            File::delete(public_path($producto->imagen));
        }
        $producto->delete();
        return back()->with('success', 'Producto eliminado del inventario.');
    }
}