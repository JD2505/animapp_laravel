@extends('layouts.app')

@section('title', 'Tienda Veterinaria - Animapp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
@endpush

@section('content')
    <main class="tienda-layout container">
        
        <!-- LATERAL IZQUIERDO: FILTROS REALES -->
        <aside class="filtros-sidebar">
            <form method="GET" action="{{ route('tienda') }}" id="form-filtros-tienda">
                <div class="filtros-header">
                    <h3><i class="fa-solid fa-filter"></i> Filtrar Productos</h3>
                    <a href="{{ route('tienda') }}" class="btn-limpiar-filtros" style="text-decoration: none;">Limpiar</a>
                </div>

                <!-- Filtro por Categoría -->
                <div class="filtro-grupo">
                    <h4>Categorías</h4>
                    @foreach(['Alimentos', 'Medicamentos', 'Juguetes', 'Higiene', 'Accesorios'] as $cat)
                        <label class="checkbox-container">
                            <input type="checkbox" name="categorias[]" value="{{ $cat }}"
                                {{ in_array($cat, (array) request('categorias', [])) ? 'checked' : '' }}>
                            {{ $cat }}
                        </label>
                    @endforeach
                </div>

                <!-- Filtro por Rango de Precio -->
                <div class="filtro-grupo">
                    <h4>Rango de Precio</h4>
                    <div class="precio-inputs">
                        <input type="number" name="precio_min" value="{{ request('precio_min') }}" placeholder="Mín $">
                        <span>-</span>
                        <input type="number" name="precio_max" value="{{ request('precio_max') }}" placeholder="Máx $">
                    </div>
                </div>

                <button type="submit" class="btn-aplicar-filtros">Aplicar Filtros</button>
            </form>
        </aside>

        <!-- SECCIÓN DERECHA: CATÁLOGO DE PRODUCTOS DESDE MYSQL -->
        <section class="productos-seccion">
            
            <div class="productos-header-bar">
                <p>Mostrando <strong>{{ $productos->count() }}</strong> productos disponibles en inventario</p>
                <div class="ordenar-box">
                    <label for="ordenar">Ordenar por:</label>
                    <select id="ordenar" onchange="window.location.href=this.value">
                        <option value="{{ request()->fullUrlWithQuery(['orden' => 'recientes']) }}" {{ request('orden') == 'recientes' ? 'selected' : '' }}>Más recientes</option>
                        <option value="{{ request()->fullUrlWithQuery(['orden' => 'precio_asc']) }}" {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
                        <option value="{{ request()->fullUrlWithQuery(['orden' => 'precio_desc']) }}" {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
                    </select>
                </div>
            </div>

            <!-- GRILLA DE TARJETAS DE PRODUCTO -->
            <div class="grid-productos">
                @forelse($productos as $producto)
                    <div class="producto-card">
                        <span class="badge-categoria">{{ $producto->categoria ?? 'General' }}</span>
                        <div class="img-box">
                            <img src="{{ $producto->imagen ? asset($producto->imagen) : asset('img/logo.jpeg?v=2') }}" alt="{{ $producto->nombre }}">
                        </div>
                        <div class="producto-info">
                            <span class="especie-tag">
                                <i class="fa-solid fa-box"></i> Stock disponible: <strong>{{ $producto->stock_actual }}</strong> unid.
                            </span>
                            <h3 class="producto-titulo">{{ $producto->nombre }}</h3>
                            @if($producto->descripcion)
                                <p style="font-size: 0.85rem; color: #555; margin: 6px 0;">{{ \Illuminate\Support\Str::limit($producto->descripcion, 75) }}</p>
                            @endif
                            <div class="precio-box">
                                <span class="precio-actual">$ {{ number_format($producto->precio, 0, ',', '.') }}</span>
                            </div>

                            <!-- Selector de Cantidad + Botón -->
                            <div class="compras-acciones">
                                <div class="contador-cantidad">
                                    <button type="button" class="btn-cant">-</button>
                                    <input type="number" value="1" min="1" max="{{ $producto->stock_actual }}" readonly>
                                    <button type="button" class="btn-cant">+</button>
                                </div>
                                <button type="button" class="btn-agregar-carrito"
                                    data-id="{{ $producto->id }}"
                                    data-nombre="{{ $producto->nombre }}"
                                    data-precio="{{ $producto->precio }}"
                                    data-stock="{{ $producto->stock_actual }}"
                                    data-imagen="{{ $producto->imagen ? asset($producto->imagen) : asset('img/logo.jpeg?v=2') }}">
                                    <i class="fa-solid fa-cart-plus"></i> Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; background: #fff; border-radius: 10px;">
                        <i class="fa-solid fa-box-open" style="font-size: 2.5rem; color: #005f73; margin-bottom: 10px;"></i>
                        <h3>No hay productos disponibles con esos filtros</h3>
                        <p style="color: #666;">Prueba limpiando los filtros o agrega productos con stock desde el Panel de Administración.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>
@endsection

@push('scripts')
    <script src="{{ asset('js/tienda.js') }}"></script>
@endpush