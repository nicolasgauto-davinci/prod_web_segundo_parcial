@php
    $seccionesSeleccionadas = old(
        'secciones',
        isset($perfil) ? $perfil->secciones->pluck('id')->all() : []
    );
@endphp

<div>
    <label for="nombre">Nombre del perfil</label>
    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $perfil->nombre ?? '') }}" maxlength="100" required>
</div>

<div>
    <label>Secciones habilitadas</label>
    <div>
        @foreach ($secciones as $seccion)
            <label>
                <input type="checkbox" name="secciones[]" value="{{ $seccion->id }}" @checked(in_array($seccion->id, $seccionesSeleccionadas))>
                {{ $seccion->nombre }}
            </label>
        @endforeach
    </div>
</div>
<div>
    <button type="submit" class="procesar">{{ $textoBoton }}</button>
    <a href="{{ route('admin.perfiles.index') }}">Cancelar</a>
</div>