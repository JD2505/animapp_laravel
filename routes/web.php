<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdopcionController;
use App\Http\Controllers\GestionController;
use App\Http\Controllers\CitaController;
use App\Models\Vacunacion;
use App\Models\SolicitudAdopcion;
use App\Models\Reporte;
use App\Models\MascotaCliente;
use App\Models\Cita;
use App\Http\Controllers\VentaController;

// --- RUTAS PÚBLICAS ---
Route::get('/', [PublicController::class, 'index'])->name('inicio');
Route::get('/nosotros', [PublicController::class, 'nosotros'])->name('nosotros');
Route::get('/salud', [PublicController::class, 'salud'])->name('salud');
Route::get('/estetica', [PublicController::class, 'estetica'])->name('estetica');
Route::get('/guarderia', [PublicController::class, 'guarderia'])->name('guarderia');
Route::get('/vacunacion', [PublicController::class, 'vacunacion'])->name('vacunacion');
Route::get('/citas', [PublicController::class, 'citas'])->name('citas');
Route::post('/citas/agendar', [CitaController::class, 'agendar'])->name('citas.agendar');
Route::get('/adopcion', [PublicController::class, 'adopcion'])->name('adopcion');
Route::post('/adopcion/solicitar', [AdopcionController::class, 'solicitar'])->name('adopcion.solicitar');
Route::get('/tienda', [PublicController::class, 'tienda'])->name('tienda');
Route::get('/carrito', [PublicController::class, 'carrito'])->name('carrito');
Route::post('/carrito/pagar', [VentaController::class, 'procesarPago'])->name('carrito.pagar');

// --- AUTENTICACIÓN ---
Route::get('/iniciar-sesion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/iniciar-sesion', [AuthController::class, 'login'])->name('login.post');
Route::get('/registrarse', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registrarse', [AuthController::class, 'register'])->name('register.post');
Route::post('/cerrar-sesion', [AuthController::class, 'logout'])->name('logout');
Route::get('/mi-perfil', [AuthController::class, 'miPerfil'])->name('mi.perfil');

// --- OPERACIONES COMPARTIDAS (ADMIN, VETERINARIO Y AUXILIAR) ---
Route::middleware(['rol:admin,veterinario,auxiliar'])->prefix('gestion')->group(function () {
    // Vacunación y Desparasitación
    Route::post('/vacunacion', [GestionController::class, 'guardarVacunacion'])->name('gestion.vacunacion.store');
    Route::put('/vacunacion/{id}', [GestionController::class, 'editarVacunacion'])->name('gestion.vacunacion.update');
    Route::delete('/vacunacion/{id}', [GestionController::class, 'eliminarVacunacion'])->name('gestion.vacunacion.destroy');

    // Reportes
    Route::post('/reportes', [GestionController::class, 'guardarReporte'])->name('gestion.reportes.store');
    Route::put('/reportes/{id}', [GestionController::class, 'editarReporte'])->name('gestion.reportes.update');
    Route::delete('/reportes/{id}', [GestionController::class, 'eliminarReporte'])->name('gestion.reportes.destroy');

    // Mascotas en Adopción
    Route::post('/mascotas', [GestionController::class, 'guardarMascota'])->name('gestion.mascotas.store');
    Route::put('/mascotas/{id}', [GestionController::class, 'editarMascota'])->name('gestion.mascotas.update');
    Route::delete('/mascotas/{id}', [GestionController::class, 'eliminarMascota'])->name('gestion.mascotas.destroy');

    // Productos de Tienda
    Route::post('/productos', [GestionController::class, 'guardarProducto'])->name('gestion.productos.store');
    Route::put('/productos/{id}', [GestionController::class, 'editarProducto'])->name('gestion.productos.update');
    Route::delete('/productos/{id}', [GestionController::class, 'eliminarProducto'])->name('gestion.productos.destroy');
});

// --- DASHBOARD ADMINISTRADOR ---
Route::middleware(['rol:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard.admin');
    Route::post('/usuarios/{id}/estado', [AdminController::class, 'cambiarEstado'])->name('admin.usuario.estado');
    Route::post('/adopciones/{id}/resolver', [AdopcionController::class, 'resolverSolicitud'])->name('admin.adopcion.resolver');
});

// --- DASHBOARD VETERINARIO ---
Route::middleware(['rol:veterinario'])->prefix('veterinario')->group(function () {
    Route::get('/dashboard', [GestionController::class, 'dashboardVeterinario'])->name('dashboard.veterinario');
});

// --- DASHBOARD AUXILIAR ---
Route::middleware(['rol:auxiliar'])->prefix('auxiliar')->group(function () {
    Route::get('/dashboard', [GestionController::class, 'dashboardAuxiliar'])->name('dashboard.auxiliar');
});

// --- DASHBOARD CLIENTE ---
Route::middleware(['rol:cliente'])->prefix('cliente')->group(function () {
    Route::get('/dashboard', function () {
        $misMascotas = MascotaCliente::where('cliente_id', Auth::id())
            ->orderByRaw("FIELD(estado, 'Activa', 'Inactiva')")
            ->orderBy('id', 'desc')
            ->get();
        $citas = Cita::with('mascotaCliente')->where('cliente_id', Auth::id())->orderBy('fecha_cita', 'desc')->get();
        $vacunas = Vacunacion::where('cliente_id', Auth::id())->orderBy('proxima_vacuna', 'asc')->get();
        $solicitudes = SolicitudAdopcion::with('mascota')->where('cliente_id', Auth::id())->orderBy('id', 'desc')->get();
        $reportes = Reporte::where('cliente_id', Auth::id())->orderBy('id', 'desc')->get();

        return view('dashboards.cliente.cliente', compact('misMascotas', 'citas', 'vacunas', 'solicitudes', 'reportes'));
    })->name('dashboard.cliente');

    Route::post('/mis-mascotas', [GestionController::class, 'guardarMascotaCliente'])->name('cliente.mascotas.store');
    Route::put('/mis-mascotas/{id}', [GestionController::class, 'editarMascotaCliente'])->name('cliente.mascotas.update');

    Route::post('/mis-mascotas/{id}/desactivar', function (Request $request, int $id) {
        $request->validate(['motivo_inactivacion' => 'required|string|max:180']);
        $mascota = MascotaCliente::where('cliente_id', Auth::id())->findOrFail($id);
        $mascota->update([
            'estado' => 'Inactiva',
            'motivo_inactivacion' => $request->motivo_inactivacion,
        ]);

        return back()->with('success', "La mascota {$mascota->nombre_mascota} fue marcada como inactiva conservando su historial clínico.");
    })->name('cliente.mascotas.desactivar');

    Route::delete('/mis-mascotas/{id}', [GestionController::class, 'eliminarMascotaCliente'])->name('cliente.mascotas.destroy');

    Route::put('/citas/{id}/reprogramar', [CitaController::class, 'reprogramarCliente'])->name('cliente.citas.reprogramar');
    Route::post('/citas/{id}/cancelar', [CitaController::class, 'cancelarCliente'])->name('cliente.citas.cancelar');
});