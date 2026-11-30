<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\MascotaCliente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function agendar(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Inicia sesión o regístrate para confirmar tu cita en Animapp.');
        }

        $request->validate([
            'servicio' => 'required|string|max:100',
            'tipo_consulta' => 'nullable|string|max:100',
            'descripcion_consulta' => 'nullable|string|max:250',
            'mascota_cliente_id' => 'required|integer',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:18:00'],
        ], [
            'servicio.required' => 'Selecciona un servicio para la cita.',
            'mascota_cliente_id.required' => 'Selecciona una de tus mascotas registradas en tu panel.',
            'fecha.required' => 'Selecciona la fecha deseada.',
            'fecha.after_or_equal' => 'La fecha de la cita no puede ser anterior a hoy.',
            'hora.required' => 'Selecciona la hora preferida.',
            'hora.after_or_equal' => 'El horario de atención inicia a las 08:00 a.m.',
            'hora.before_or_equal' => 'El horario de atención finaliza a las 06:00 p.m.',
        ]);

        $mascotaCliente = MascotaCliente::where('cliente_id', Auth::id())
            ->where('estado', '!=', 'Inactiva')
            ->findOrFail($request->mascota_cliente_id);

        $fechaHoraCompleta = $request->fecha . ' ' . $request->hora . ':00';

        // Evitar que el cliente agende dos citas en exactamente la misma fecha y hora
        $citaDuplicadaCliente = Cita::where('cliente_id', Auth::id())
            ->where('fecha_cita', $fechaHoraCompleta)
            ->whereNotIn('estado', ['Cancelada'])
            ->exists();

        if ($citaDuplicadaCliente) {
            return back()->withInput()->with('error', 'Ya tienes una cita agendada para esa misma fecha y hora.');
        }

        // Evitar duplicar exactamente la misma mascota y servicio en la misma fecha
        $citaDuplicadaMascota = Cita::where('mascota_cliente_id', $mascotaCliente->id)
            ->whereDate('fecha_cita', $request->fecha)
            ->where('tipo_servicio', 'like', $request->servicio . '%')
            ->whereNotIn('estado', ['Cancelada'])
            ->exists();

        if ($citaDuplicadaMascota) {
            return back()->withInput()->with('error', "{$mascotaCliente->nombre_mascota} ya tiene una cita de {$request->servicio} programada para ese día.");
        }

        $servicioCompleto = $request->servicio;
        if ($request->servicio === 'Consulta Médica') {
            $detalleConsulta = $request->tipo_consulta ?: 'Valoración Médica General';
            $servicioCompleto .= ' - ' . $detalleConsulta;
            if ($request->filled('descripcion_consulta')) {
                $servicioCompleto .= ' (' . trim($request->descripcion_consulta) . ')';
            }
        }

        Cita::create([
            'cliente_id' => Auth::id(),
            'mascota_cliente_id' => $mascotaCliente->id,
            'fecha_cita' => $fechaHoraCompleta,
            'tipo_servicio' => $servicioCompleto,
            'estado' => 'Pendiente',
        ]);

        return back()->with('success', '¡Cita agendada con éxito para ' . $mascotaCliente->nombre_mascota . ' (' . $servicioCompleto . ') el ' . $request->fecha . ' a las ' . $request->hora . '!');
    }

    public function reprogramarCliente(Request $request, int $id)
    {
        $cita = Cita::where('cliente_id', Auth::id())->findOrFail($id);

        if (in_array($cita->estado, ['Cancelada', 'Completada', 'Finalizada'])) {
            return back()->with('error', 'Esta cita ya no puede ser reprogramada.');
        }

        $fechaActualCita = Carbon::parse($cita->fecha_cita);
        if (now()->diffInHours($fechaActualCita, false) < 12) {
            return back()->with('error', 'Operación no disponible: las reprogramaciones deben realizarse con al menos 12 horas de anticipación según las políticas de la clínica.');
        }

        $request->validate([
            'nueva_fecha' => 'required|date|after_or_equal:today',
            'nueva_hora' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:18:00'],
        ], [
            'nueva_fecha.after_or_equal' => 'La nueva fecha no puede ser anterior a hoy.',
            'nueva_hora.after_or_equal' => 'El horario de atención inicia a las 08:00 a.m.',
            'nueva_hora.before_or_equal' => 'El horario de atención finaliza a las 06:00 p.m.',
        ]);

        $nuevaFechaHora = $request->nueva_fecha . ' ' . $request->nueva_hora . ':00';

        $citaDuplicada = Cita::where('cliente_id', Auth::id())
            ->where('id', '!=', $cita->id)
            ->where('fecha_cita', $nuevaFechaHora)
            ->whereNotIn('estado', ['Cancelada'])
            ->exists();

        if ($citaDuplicada) {
            return back()->with('error', 'Ya tienes otra cita agendada en esa misma fecha y hora.');
        }

        $cita->fecha_cita = $nuevaFechaHora;
        $cita->estado = 'Pendiente';
        $cita->save();

        return back()->with('success', 'Tu cita fue reprogramada para el ' . $request->nueva_fecha . ' a las ' . $request->nueva_hora . '.');
    }

    public function cancelarCliente(Request $request, int $id)
    {
        $cita = Cita::where('cliente_id', Auth::id())->findOrFail($id);

        if (in_array($cita->estado, ['Cancelada', 'Completada', 'Finalizada'])) {
            return back()->with('error', 'Esta cita ya no puede ser cancelada.');
        }

        $fechaActualCita = Carbon::parse($cita->fecha_cita);
        if (now()->diffInHours($fechaActualCita, false) < 12) {
            return back()->with('error', 'Operación no disponible: las cancelaciones deben realizarse con al menos 12 horas de anticipación. Comunícate directamente con recepción si tienes una urgencia.');
        }

        $request->validate([
            'motivo_cancelacion' => 'nullable|string|max:200',
        ]);

        $cita->estado = 'Cancelada';
        $cita->motivo_cancelacion = $request->motivo_cancelacion ?: 'Cancelada por el cliente con más de 12h de anticipación';
        $cita->save();

        return back()->with('success', 'La cita fue cancelada correctamente.');
    }
}