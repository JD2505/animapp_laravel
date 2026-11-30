<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\MascotaCliente;
use App\Models\SolicitudAdopcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdopcionController extends Controller
{
    public function solicitar(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para solicitar una adopción.');
        }

        $request->validate([
            'mascota_id' => 'nullable|integer',
            'nombre_mascota' => 'required|string|max:100',
            'documento_identidad' => ['required', 'regex:/^[0-9]{8,10}$/'],
            'telefono_contacto' => ['required', 'regex:/^3[0-9]{9}$/'],
            'req_documento' => 'required|in:Si,No',
            'req_domicilio' => 'required|in:Si,No',
            'req_visita' => 'required|in:Si,No',
            'req_contrato' => 'required|in:Si,No',
            'c1_entorno' => 'required|integer|min:1|max:5',
            'c2_familia' => 'required|integer|min:1|max:5',
            'c3_tiempo' => 'required|integer|min:1|max:5',
            'c4_economica' => 'required|integer|min:1|max:5',
            'c5_experiencia' => 'required|integer|min:1|max:5',
            'c6_otras_mascotas' => 'required|integer|min:1|max:5',
            'detalle_vivienda' => 'nullable|string|max:200',
            'detalle_familia' => 'nullable|string|max:200',
            'detalle_tiempo' => 'nullable|string|max:200',
            'detalle_primerizo' => 'nullable|string|max:200',
            'detalle_otras_mascotas' => 'nullable|string|max:200',
        ], [
            'documento_identidad.regex' => 'El documento debe tener entre 8 y 10 dígitos numéricos.',
            'telefono_contacto.regex' => 'El teléfono debe ser un celular colombiano válido de 10 dígitos iniciando en 3.',
        ]);

        $mascotaId = $request->mascota_id;
        if (empty($mascotaId)) {
            $nombreLimpio = trim($request->nombre_mascota);
            $mascota = Mascota::whereRaw('LOWER(TRIM(nombre_mascota)) = ?', [mb_strtolower($nombreLimpio)])->first();

            if (!$mascota) {
                $mascota = Mascota::create([
                    'nombre_mascota' => $nombreLimpio,
                    'especie' => 'Mascota',
                    'raza' => 'Mestizo',
                    'edad_aproximada' => 'No especificada',
                    'estado_adopcion' => 'Disponible',
                ]);
            }
            $mascotaId = $mascota->id;
        } else {
            $mascota = Mascota::findOrFail($mascotaId);
        }

        // Bloquear si la mascota ya fue adoptada
        if ($mascota->estado_adopcion === 'Adoptado') {
            return back()->with('error', "Lo sentimos, {$mascota->nombre_mascota} ya fue adoptada y no admite nuevas solicitudes.");
        }

        // Evitar duplicado por cliente o por número de documento para la misma mascota
        $existePorCliente = SolicitudAdopcion::where('cliente_id', Auth::id())
            ->where('mascota_id', $mascotaId)
            ->whereIn('estado_adopcion', ['Pendiente', 'Aprobada'])
            ->exists();

        $existePorDocumento = SolicitudAdopcion::where('mascota_id', $mascotaId)
            ->whereIn('estado_adopcion', ['Pendiente', 'Aprobada'])
            ->where('respuestas_detalle', 'like', 'Doc: ' . trim($request->documento_identidad) . ' %')
            ->exists();

        if ($existePorCliente || $existePorDocumento) {
            return back()->with('info', 'Ya existe una solicitud activa registrada con tus datos para ' . $mascota->nombre_mascota . '.');
        }

        $cumpleBasicos = ($request->req_documento === 'Si')
            && ($request->req_domicilio === 'Si')
            && ($request->req_visita === 'Si')
            && ($request->req_contrato === 'Si');

        $puntaje = (int) $request->c1_entorno
                 + (int) $request->c2_familia
                 + (int) $request->c3_tiempo
                 + (int) $request->c4_economica
                 + (int) $request->c5_experiencia
                 + (int) $request->c6_otras_mascotas;

        if (!$cumpleBasicos || $puntaje < 18) {
            $resultado = 'NO APROBADO';
        } elseif ($puntaje >= 25) {
            $resultado = 'APROBADO';
        } else {
            $resultado = 'APROBADO CON CONDICIONES';
        }

        $notasExtra = [];
        if ($request->filled('detalle_vivienda')) {
            $notasExtra[] = "Vivienda: {$request->detalle_vivienda}";
        }
        if ($request->filled('detalle_familia')) {
            $notasExtra[] = "Familia: {$request->detalle_familia}";
        }
        if ($request->filled('detalle_tiempo')) {
            $notasExtra[] = "Cuidado/Tiempo: {$request->detalle_tiempo}";
        }
        if ($request->filled('detalle_primerizo')) {
            $notasExtra[] = "Primerizo: {$request->detalle_primerizo}";
        }
        if ($request->filled('detalle_otras_mascotas')) {
            $notasExtra[] = "Otras mascotas: {$request->detalle_otras_mascotas}";
        }

        $detalle = "Doc: {$request->documento_identidad} | Tel: {$request->telefono_contacto} | "
                 . "Requisitos: " . ($cumpleBasicos ? 'Cumple 4/4' : 'Incumple requisito') . " || "
                 . "1.Entorno:{$request->c1_entorno}/5, 2.Familia:{$request->c2_familia}/5, "
                 . "3.Tiempo:{$request->c3_tiempo}/5, 4.Económica:{$request->c4_economica}/5, "
                 . "5.Experiencia:{$request->c5_experiencia}/5, 6.OtrasMascotas:{$request->c6_otras_mascotas}/5";

        if (!empty($notasExtra)) {
            $detalle .= " || Detalles adicionales: " . implode(' | ', $notasExtra);
        }

        SolicitudAdopcion::create([
            'cliente_id' => Auth::id(),
            'mascota_id' => $mascotaId,
            'puntaje' => $puntaje,
            'resultado_evaluacion' => $resultado,
            'respuestas_detalle' => $detalle,
            'estado_adopcion' => 'Pendiente',
        ]);

        Mascota::where('id', $mascotaId)->update(['estado_adopcion' => 'En Proceso']);

        return back()->with('success', "¡Tu solicitud de adopción para {$mascota->nombre_mascota} fue enviada con éxito! Nuestro equipo revisará tu perfil y programará la entrevista y visita de verificación.");
    }

    public function resolverSolicitud(Request $request, int $id)
    {
        $request->validate([
            'decision' => 'required|in:Aprobada,Rechazada',
            'fecha_visita' => 'nullable|date',
            'observaciones_visita' => 'nullable|string|max:255',
        ]);

        $solicitud = SolicitudAdopcion::findOrFail($id);
        $solicitud->estado_adopcion = $request->decision;
        $solicitud->fecha_visita = $request->fecha_visita;
        $solicitud->observaciones_visita = $request->observaciones_visita;
        $solicitud->encargado_visita_id = Auth::id();
        $solicitud->save();

        if ($request->decision === 'Aprobada') {
            $mascotaRefugio = Mascota::find($solicitud->mascota_id);
            if ($mascotaRefugio) {
                $mascotaRefugio->update([
                    'estado_adopcion' => 'Adoptado',
                    'cliente_id' => $solicitud->cliente_id,
                ]);

                MascotaCliente::firstOrCreate(
                    [
                        'cliente_id' => $solicitud->cliente_id,
                        'nombre_mascota' => $mascotaRefugio->nombre_mascota,
                    ],
                    [
                        'especie' => $mascotaRefugio->especie,
                        'raza' => $mascotaRefugio->raza,
                        'edad_aproximada' => $mascotaRefugio->edad_aproximada,
                        'origen' => 'Adoptada en Alfort',
                        'imagen' => $mascotaRefugio->imagen,
                        'observaciones' => $mascotaRefugio->descripcion,
                    ]
                );
            }
        } else {
            Mascota::where('id', $solicitud->mascota_id)->update([
                'estado_adopcion' => 'Disponible',
            ]);
        }

        return back()->with('success', "La solicitud de adopción fue marcada como {$request->decision}.");
    }
}