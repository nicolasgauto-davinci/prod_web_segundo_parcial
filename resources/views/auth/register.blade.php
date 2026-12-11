<x-layouts.public title="Registro">
    <h1>Crear cuenta</h1>
    <p>Luego de registrarte, un administrador deberá asignarte un perfil para habilitar tu acceso al panel.</p>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="100" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150" required>
        </div>
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" minlength="8" required>
        </div>
        <div>
            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required>
        </div>

        <button type="submit" class="procesar">Registrarse</button>
    </form>

    <p>¿Ya tenés cuenta? <a href="{{ route('login') }}">Iniciá sesión</a></p>
</x-layouts.public>