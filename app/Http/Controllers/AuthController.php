<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.iniciar_sesion');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ], [
            'correo.required' => 'Por favor ingresa tu correo electrónico.',
            'correo.email' => 'Ingresa un formato de correo electrónico válido.',
            'password.required' => 'Por favor ingresa tu contraseña.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('correo')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $segundos = RateLimiter::availableIn($throttleKey);
            $minutos = max(1, (int) ceil($segundos / 60));

            return back()
                ->withInput($request->only('correo'))
                ->with('error', "Cuenta bloqueada temporalmente por superar 3 intentos fallidos. Intenta nuevamente en {$minutos} minuto(s).");
        }

        $usuario = User::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            RateLimiter::hit($throttleKey, 180);
            $restantes = max(0, 3 - RateLimiter::attempts($throttleKey));

            $mensaje = $restantes > 0
                ? "Correo electrónico o contraseña incorrectos. Te quedan {$restantes} intento(s) antes del bloqueo temporal."
                : "Has superado los 3 intentos fallidos. Tu acceso ha sido bloqueado temporalmente por 3 minutos.";

            return back()
                ->withInput($request->only('correo'))
                ->with('error', $mensaje);
        }

        if ($usuario->estado_cuenta === 'pendiente_aprobacion') {
            return back()->with('error', 'Tu cuenta está en proceso de revisión por el Administrador.');
        }

        if ($usuario->estado_cuenta === 'rechazado') {
            return back()->with('error', 'Tu solicitud de acceso ha sido rechazada.');
        }

        RateLimiter::clear($throttleKey);
        Auth::login($usuario);
        $request->session()->regenerate();

        return $this->redirigirSegunRol($usuario->rol);
    }

    public function showRegister()
    {
        return view('auth.registrarse');
    }

    public function register(Request $request)
    {
        $fechaMaximaMayorEdad = now()->subYears(18)->format('Y-m-d');
        $fechaMinimaRazonable = now()->subYears(105)->format('Y-m-d');

        $reglaDocumento = $request->tipo_documento === 'Pasaporte'
            ? ['required', 'regex:/^[A-Za-z0-9]{6,15}$/', 'unique:usuarios,numero_documento']
            : ['required', 'regex:/^[0-9]{8,10}$/', 'unique:usuarios,numero_documento'];

        $request->validate([
            'nombre' => [
                'required',
                'string',
                'min:6',
                'max:100',
                'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}(\s+[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,})+$/u',
            ],
            'tipo_documento' => 'required|in:CC,CE,Pasaporte',
            'numero_documento' => $reglaDocumento,
            'telefono' => [
                'required',
                'regex:/^3[0-9]{9}$/',
                'unique:usuarios,telefono',
            ],
            'fecha_nacimiento' => [
                'required',
                'date',
                'after_or_equal:' . $fechaMinimaRazonable,
                'before_or_equal:' . $fechaMaximaMayorEdad,
            ],
            'correo' => [
                'required',
                'string',
                'max:120',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'unique:usuarios,correo',
            ],
            'password' => [
                'required',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'rol' => 'required|in:cliente,veterinario,auxiliar',
            'soporte_doc' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'acepto_politicas' => 'accepted',
        ], [
            'nombre.required' => 'Por favor ingresa tu nombre completo.',
            'nombre.min' => 'El nombre completo debe tener al menos 6 caracteres.',
            'nombre.regex' => 'Ingresa tu nombre y apellido reales (solo letras y espacios, mínimo dos palabras, sin números ni símbolos).',
            'tipo_documento.required' => 'Selecciona el tipo de documento.',
            'numero_documento.required' => 'Ingresa tu número de documento.',
            'numero_documento.regex' => $request->tipo_documento === 'Pasaporte'
                ? 'El pasaporte debe tener entre 6 y 15 caracteres alfanuméricos.'
                : 'La cédula en Colombia debe contener únicamente números (mínimo 8 y máximo 10 dígitos).',
            'numero_documento.unique' => 'Este número de documento ya está registrado.',
            'telefono.required' => 'Ingresa tu número de celular.',
            'telefono.regex' => 'Ingresa un número celular válido de Colombia (10 dígitos iniciando en 3, ej: 3001234567).',
            'telefono.unique' => 'Este número celular ya está asociado a otra cuenta registrada.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.after_or_equal' => 'Ingresa una fecha de nacimiento válida.',
            'fecha_nacimiento.before_or_equal' => 'Debes ser mayor de 18 años para registrarte en Animapp.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.regex' => 'Ingresa un correo electrónico válido con dominio completo (ej: usuario@gmail.com).',
            'correo.unique' => 'Este correo electrónico ya está registrado. Intenta iniciar sesión.',
            'password.required' => 'Debes crear una contraseña.',
            'password.min' => 'La contraseña es muy corta: debe tener mínimo 8 caracteres.',
            'password.mixed' => 'La contraseña debe combinar letras mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe incluir al menos un número.',
            'password.symbols' => 'La contraseña debe incluir al menos un símbolo especial (ej. @, #, $, *, !).',
            'soporte_doc.mimes' => 'El soporte profesional debe ser un archivo PDF o imagen (JPG, PNG).',
            'soporte_doc.max' => 'El archivo de soporte no puede pesar más de 5 MB.',
            'acepto_politicas.accepted' => 'Debes aceptar la Política de privacidad y tratamiento de datos personales.',
        ]);

        $nombreNormalizado = mb_strtolower(trim(preg_replace('/\s+/', ' ', $request->nombre)));
        $nombreDuplicado = User::whereRaw('LOWER(TRIM(nombre)) = ?', [$nombreNormalizado])->exists();

        if ($nombreDuplicado) {
            return back()
                ->withInput()
                ->with('error', 'Ya existe un usuario registrado con ese mismo nombre completo. Verifica si ya tienes una cuenta creada.');
        }

        $estadoCuenta = 'activo';
        $rutaSoporte = null;

        if (in_array($request->rol, ['veterinario', 'auxiliar'])) {
            $estadoCuenta = 'pendiente_aprobacion';

            if (!$request->hasFile('soporte_doc')) {
                return back()->withInput()->with('error', 'Debes adjuntar tu credencial o soporte profesional en PDF o Imagen.');
            }

            $rutaSoporte = $request->file('soporte_doc')->store('soportes', 'public');
        }

        User::create([
            'nombre' => trim(preg_replace('/\s+/', ' ', $request->nombre)),
            'tipo_documento' => $request->tipo_documento,
            'numero_documento' => strtoupper(trim($request->numero_documento)),
            'telefono' => trim($request->telefono),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'correo' => strtolower(trim($request->correo)),
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'archivo_soporte' => $rutaSoporte,
            'estado_cuenta' => $estadoCuenta,
        ]);

        if ($estadoCuenta === 'pendiente_aprobacion') {
            return redirect()->route('login')->with('info', 'Registro completado. Tu cuenta requiere aprobación del Administrador antes de ingresar.');
        }

        return redirect()->route('login')->with('success', '¡Registro exitoso! Tu cuenta ha sido creada. Ya puedes iniciar sesión.');
    }

    public function miPerfil()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return $this->redirigirSegunRol(Auth::user()->rol);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente.');
    }

    private function redirigirSegunRol(string $rol)
    {
        return match ($rol) {
            'admin' => redirect()->route('dashboard.admin'),
            'veterinario' => redirect()->route('dashboard.veterinario'),
            'auxiliar' => redirect()->route('dashboard.auxiliar'),
            'cliente' => redirect()->route('dashboard.cliente'),
            default => redirect()->route('inicio'),
        };
    }
}