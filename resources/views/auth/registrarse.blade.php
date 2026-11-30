<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Animapp</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <span class="logo-text">Animapp</span>
            <h2>Crea tu cuenta</h2>
            <p>Únete para cuidar de tu mascota de forma rápida y fácil.</p>
        </div>

        @if($errors->any())
            <div style="background: #f8d7da; color: #842029; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 0.9rem;">
                <ul style="margin: 0 0 0 16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formRegistro" class="auth-form" action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="nombre">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                    placeholder="Ej: Laura Camila Gómez"
                    minlength="6" maxlength="100"
                    pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}(\s+[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,})+$"
                    title="Ingresa nombre y apellido reales (solo letras y espacios, mínimo dos palabras)"
                    required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 10px;">
                <div class="form-group">
                    <label for="tipo_documento">Tipo Doc. *</label>
                    <select id="tipo_documento" name="tipo_documento" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;" required>
                        <option value="CC" {{ old('tipo_documento') == 'CC' ? 'selected' : '' }}>Cédula (CC)</option>
                        <option value="CE" {{ old('tipo_documento') == 'CE' ? 'selected' : '' }}>Cédula Ext. (CE)</option>
                        <option value="Pasaporte" {{ old('tipo_documento') == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="numero_documento">Número de documento *</label>
                    <input type="text" id="numero_documento" name="numero_documento" value="{{ old('numero_documento') }}"
                        inputmode="numeric"
                        minlength="8" maxlength="10"
                        pattern="[0-9]{8,10}"
                        placeholder="8 a 10 dígitos (sin puntos)"
                        title="Debe contener entre 8 y 10 números"
                        required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="form-group">
                    <label for="telefono">Celular (Colombia) *</label>
                    <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                        inputmode="numeric"
                        minlength="10" maxlength="10"
                        pattern="3[0-9]{9}"
                        placeholder="Ej: 3001234567"
                        title="Número celular de Colombia: 10 dígitos iniciando en 3"
                        required>
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento">Fecha de nacimiento (+18) *</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}"
                        min="{{ now()->subYears(105)->format('Y-m-d') }}"
                        max="{{ now()->subYears(18)->format('Y-m-d') }}"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico *</label>
                <input type="email" id="email" name="correo" value="{{ old('correo') }}"
                    pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
                    placeholder="ejemplo@correo.com"
                    title="Ingresa un correo válido con dominio completo (ej: usuario@gmail.com)"
                    required>
            </div>

            <div class="form-group">
                <label for="rol">Selecciona tu Perfil / Rol *</label>
                <select id="rol" name="rol" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc;" required>
                    <option value="cliente" {{ old('rol') == 'cliente' ? 'selected' : '' }}>Cliente / Propietario de Mascota</option>
                    <option value="veterinario" {{ old('rol') == 'veterinario' ? 'selected' : '' }}>Veterinario</option>
                    <option value="auxiliar" {{ old('rol') == 'auxiliar' ? 'selected' : '' }}>Auxiliar / Recepción</option>
                </select>
            </div>

            <div class="form-group" id="grupoSoporte" style="display: none;">
                <label for="soporte_doc">Soporte Profesional / Credencial (PDF o Imagen) *</label>
                <input type="file" id="soporte_doc" name="soporte_doc" accept=".pdf,.jpg,.jpeg,.png">
                <small style="color: #666; font-size: 0.85em; display: block; margin-top: 4px;">
                    Obligatorio para personal médico o asistencial. Tu cuenta quedará pendiente de aprobación por el Administrador.
                </small>
            </div>

            <div class="form-group input-password-wrapper">
                <label for="password">Contraseña *</label>
                <small style="color: #555; font-size: 0.82em; display: block; margin-bottom: 6px;">
                    <strong>Requisitos:</strong> Mínimo 8 caracteres, 1 mayúscula, 1 minúscula, 1 número y 1 símbolo (ej. <code>@ # $ * !</code>).
                </small>
                <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                <button type="button" class="btn-toggle-password" id="btnTogglePassword" aria-label="Mostrar contraseña">
                    <i class="fa-solid fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <div class="form-group-checkbox">
                <input type="checkbox" id="aceptoPoliticas" name="acepto_politicas" value="1" required>
                <label for="aceptoPoliticas">
                    Acepto la <a href="#" target="_blank">Política de privacidad y tratamiento de datos personales</a>.
                </label>
            </div>

            <button type="submit" class="btn-submit">Crear Cuenta</button>
        </form>

        <div class="auth-footer">
            <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
            <a href="{{ route('inicio') }}" class="back-home"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
        </div>
    </div>

    <script>
        const selectRol = document.getElementById('rol');
        const grupoSoporte = document.getElementById('grupoSoporte');
        const inputSoporte = document.getElementById('soporte_doc');

        function actualizarVisibilidadSoporte() {
            const requiereSoporte = ['veterinario', 'auxiliar'].includes(selectRol.value);
            grupoSoporte.style.display = requiereSoporte ? 'block' : 'none';
            inputSoporte.required = requiereSoporte;
        }
        selectRol.addEventListener('change', actualizarVisibilidadSoporte);
        actualizarVisibilidadSoporte();

        // Bloqueo en tiempo real según reglas de Colombia
        const inputNombre = document.getElementById('nombre');
        const selectTipoDoc = document.getElementById('tipo_documento');
        const inputNumDoc = document.getElementById('numero_documento');
        const inputTelefono = document.getElementById('telefono');

        inputNombre.addEventListener('input', () => {
            inputNombre.value = inputNombre.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
        });

        function actualizarReglasDocumento() {
            if (selectTipoDoc.value === 'Pasaporte') {
                inputNumDoc.setAttribute('inputmode', 'text');
                inputNumDoc.minLength = 6;
                inputNumDoc.maxLength = 15;
                inputNumDoc.pattern = '[A-Za-z0-9]{6,15}';
                inputNumDoc.placeholder = '6 a 15 caracteres';
                inputNumDoc.value = inputNumDoc.value.replace(/[^A-Za-z0-9]/g, '').slice(0, 15);
            } else {
                inputNumDoc.setAttribute('inputmode', 'numeric');
                inputNumDoc.minLength = 8;
                inputNumDoc.maxLength = 10;
                inputNumDoc.pattern = '[0-9]{8,10}';
                inputNumDoc.placeholder = '8 a 10 dígitos (sin puntos)';
                inputNumDoc.value = inputNumDoc.value.replace(/[^0-9]/g, '').slice(0, 10);
            }
        }

        selectTipoDoc.addEventListener('change', actualizarReglasDocumento);
        inputNumDoc.addEventListener('input', actualizarReglasDocumento);
        actualizarReglasDocumento();

        inputTelefono.addEventListener('input', () => {
            inputTelefono.value = inputTelefono.value.replace(/[^0-9]/g, '').slice(0, 10);
        });

        const btnToggle = document.getElementById('btnTogglePassword');
        const inputPass = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (btnToggle) {
            btnToggle.addEventListener('click', () => {
                const esPass = inputPass.type === 'password';
                inputPass.type = esPass ? 'text' : 'password';
                eyeIcon.classList.toggle('fa-eye', !esPass);
                eyeIcon.classList.toggle('fa-eye-slash', esPass);
            });
        }
    </script>

    @if(session('error'))
        <script>Swal.fire({ icon: 'error', title: 'Revisa los datos', text: "{{ session('error') }}" });</script>
    @endif
</body>
</html>