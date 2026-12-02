<x-layouts.public title="Catálogo de Productos">
    <div class="layout-productos">
        <!-- Panel izquierdo: Categorías, Orden y Marcas -->
        <aside class="menu-filtros">
            <h3>Categorías</h3>
            <ul>
                @if (request()->filled('categoria'))
                    <li>
                        <a href="{{ route('productos.index', request()->except('categoria')) }}">Ver todas</a>
                    </li>
                @endif

                @foreach ($categoriasMenu as $padre)
                    <li>
                        <a href="{{ route('productos.index', array_merge(request()->query(), ['categoria' => $padre->id])) }}">
                            <strong>{{ $padre->nombre }}</strong>
                        </a>
                        @if ($padre->subcategorias->isNotEmpty())
                            <ul>
                                @foreach ($padre->subcategorias as $sub)
                                    <li>
                                        <a href="{{ route('productos.index', array_merge(request()->query(), ['categoria' => $sub->id])) }}">
                                            {{ $sub->nombre }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>

            <h3>Ordenar por</h3>
            <form action="{{ route('productos.index') }}" method="GET">
                @if (request()->filled('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                @if (request()->filled('marca'))
                    <input type="hidden" name="marca" value="{{ request('marca') }}">
                @endif

                <select name="orden" id="orden" onchange="this.form.submit()">
                    <option value="destacados" @selected(request('orden') === 'destacados' || !request()->filled('orden'))>Destacados</option>
                    <option value="ranking_desc" @selected(request('orden') === 'ranking_desc')>Ranqueados (mayor a menor)</option>
                    <option value="alfabetico_asc" @selected(request('orden') === 'alfabetico_asc')>A - Z</option>
                    <option value="alfabetico_desc" @selected(request('orden') === 'alfabetico_desc')>Z - A</option>
                </select>
            </form>

            <h3>Marcas</h3>
            <ul>
                @if(request()->filled('marca'))
                    <li>
                        <a href="{{ route('productos.index', request()->except('marca')) }}">Ver todas</a>
                    </li>
                @endif
                
                @foreach ($marcasMenu as $marca)
                    <li>
                        <a href="{{ route('productos.index', array_merge(request()->query(), ['marca' => $marca->id])) }}">
                            {{ $marca->nombre }}
                        </a>
                    </li>
                @endforeach
            </ul>

            @if (request()->hasAny(['categoria', 'marca', 'orden']))
                <p>
                    <a href="{{ route('productos.index') }}">Limpiar filtros</a>
                </p>
            @endif
        </aside>

        <!-- Panel derecho: Grilla de productos -->
        <section class="contenedor-productos">
            <h2>Catálogo de productos</h2>

            <div class="grilla-productos">
                @forelse ($productos as $producto)
                    <x-product-card :producto="$producto" />
                @empty
                    <p>No hay productos para mostrar.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.public>