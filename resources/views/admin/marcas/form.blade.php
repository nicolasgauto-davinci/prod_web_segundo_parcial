<label for="nombre">Nombre de la marca:</label><br>
<input type="text" name="nombre" id="nombre" value="{{ old('nombre', $marca->nombre ?? '')}}" maxlength="100" required><br>
<button type="submit" class="procesar">{{ $textoBoton }}</button><br>
<a href="{{ route('admin.marcas.index')}}">Cancelar</a>