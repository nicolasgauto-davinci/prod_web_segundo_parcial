@php
    $esEdicion = isset($usuario);
    $perfilSeleccionado = old('perfil_id', $usuario->perfil_id ?? '');
@endphp

<div>
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $usuario->nombre ?? '') }}" maxlength="100" required>
</div>

<div>
    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email', $usuario->email ?? '') }}" maxlength="150" required>
</div>

<div>
    <label for="password">
        Contraseña
        @if ($esEdicion)
            <small>(dejar vacío para mantener la actual)</small>
        @endif
    </label>
    <input type="password" name="password" id="password" minlength="8" @required(! $esEdicion)>
</div>

<div>
    <label for="perfil_id">Perfil</label>
    <select name="perfil_id" id="perfil_id">
        <option value="">Sin perfil asignado</option>
        @foreach ($perfiles as $perfil)
            <option value="{{ $perfil->id }}" @selected($perfilSeleccionado == $perfil->id)>
                {{ $perfil->nombre }}{{ $perfil->activo ? '' : ' (Inactivo)' }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <button type="submit" class="procesar">{{ $textoBoton }}</button>
    <a href="{{ route('admin.usuarios.index') }}">Cancelar</a>
</div>