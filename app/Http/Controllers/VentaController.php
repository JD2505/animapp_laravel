<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\VentaTienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VentaController extends Controller
{
    public function procesarPago(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Debes iniciar sesión para completar la compra.',
            ], 401);
        }

        $request->validate([
            'metodo_pago' => 'required|in:Tarjeta de Crédito / Débito,Transferencia Bancaria / Nequi / Daviplata',
            'referencia_pago' => 'nullable|string|max:80',
            'items' => 'required|array|min:1',
            'items.*.titulo' => 'required|string',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio_num' => 'required|numeric|min:0',
        ]);

        try {
            $venta = DB::transaction(function () use ($request) {
                $total = 0;
                $detalleFinal = [];

                foreach ($request->items as $item) {
                    $cantidad = (int) $item['cantidad'];
                    $producto = null;

                    if (!empty($item['id'])) {
                        $producto = Producto::lockForUpdate()->find($item['id']);
                    }
                    if (!$producto) {
                        $producto = Producto::lockForUpdate()->where('nombre', $item['titulo'])->first();
                    }

                    if ($producto) {
                        if ($producto->stock_actual < $cantidad) {
                            throw new \RuntimeException("Stock insuficiente para '{$producto->nombre}'. Disponibles: {$producto->stock_actual} unid.");
                        }
                        $precioUnitario = (float) $producto->precio;
                        $producto->stock_actual -= $cantidad;
                        $producto->save();
                    } else {
                        $precioUnitario = (float) $item['precio_num'];
                    }

                    $lineaSubtotal = $precioUnitario * $cantidad;
                    $total += $lineaSubtotal;

                    $detalleFinal[] = [
                        'nombre' => $producto ? $producto->nombre : $item['titulo'],
                        'cantidad' => $cantidad,
                        'precio_unitario' => $precioUnitario,
                        'subtotal' => $lineaSubtotal,
                    ];
                }

                $subtotalBase = round($total / 1.19, 2);
                $impuestos = round($total - $subtotalBase, 2);
                $codigoFactura = 'FAC-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                return VentaTienda::create([
                    'codigo_factura' => $codigoFactura,
                    'cliente_id' => Auth::id(),
                    'metodo_pago' => $request->metodo_pago,
                    'referencia_pago' => $request->referencia_pago ?: ('APR-' . rand(100000, 999999)),
                    'subtotal' => $subtotalBase,
                    'impuestos' => $impuestos,
                    'total' => $total,
                    'items_detalle' => $detalleFinal,
                    'estado_entrega' => 'Listo para recoger en tienda',
                ]);
            });

            return response()->json([
                'ok' => true,
                'mensaje' => '¡Pago exitoso! Puedes pasar a recoger tus productos en nuestra sede Animapp Engativá, Bogotá D.C.',
                'factura' => [
                    'codigo' => $venta->codigo_factura,
                    'fecha' => $venta->created_at->format('d/m/Y h:i A'),
                    'cliente' => Auth::user()->nombre,
                    'correo' => Auth::user()->email,
                    'metodo_pago' => $venta->metodo_pago,
                    'referencia' => $venta->referencia_pago,
                    'subtotal' => $venta->subtotal,
                    'impuestos' => $venta->impuestos,
                    'total' => $venta->total,
                    'items' => $venta->items_detalle,
                    'estado_entrega' => $venta->estado_entrega,
                ],
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'ok' => false,
                'mensaje' => $e->getMessage(),
            ], 422);
        }
    }
}