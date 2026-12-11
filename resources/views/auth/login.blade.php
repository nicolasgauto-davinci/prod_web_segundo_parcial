<x-layouts.public title="Iniciar sesión">
    <h1>Iniciar sesión</h1>
    <p>Ingresá con tu cuenta para acceder al panel de administración</p>

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="procesar">Ingresar</button>
    </form>

    <p>¿No tenés cuenta? <a href="{{ route('register') }}">Registrate acá</a></p>
</x-layouts.public>