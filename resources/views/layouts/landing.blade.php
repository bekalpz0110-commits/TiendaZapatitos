<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Tienda</title>
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>

<nav>
    <ul>
        <li><a href="/">Inicio</a></li>
        <li><a href="/hombres">Hombres</a></li>
        <li><a href="/mujeres">Mujeres</a></li>
        <li><a href="/ninos">Niños</a></li>
    </ul>

    <div class="nav-actions">
        <div class="search-bar">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input type="text" placeholder="Buscar...">
        </div>

        <button class="btn-cart" onclick="abrirCarrito()">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" class="cart-icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-8 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
            </svg>
        </button>
    </div>
</nav>

{{-- Overlay --}}
<div class="carrito-overlay" id="overlay" onclick="cerrarCarrito()"></div>

{{-- Drawer --}}
<div class="carrito-drawer" id="carritoDrawer">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Tu carrito</h2>
        <button onclick="cerrarCarrito()" style="background:none; border:none; font-size:22px; cursor:pointer;">✕</button>
    </div>

    @php
        $carrito = session()->get('carrito', []);
    @endphp

    @if(count($carrito) == 0)

        <p class="product-description">
            No tienes productos en el carrito.
        </p>

    @else

        @php $total = 0; @endphp

        @foreach($carrito as $index => $producto)

            @php $total += $producto['precio']; @endphp

            <div class="carrito-item">

                <img src="{{ $producto['imagen'] }}"
                     alt="{{ $producto['nombre'] }}"
                     style="width:70px; height:70px; object-fit:contain; border:1px solid #eee; border-radius:6px;">

                <div style="flex:1;">
                    <p style="font-weight:700; font-family:var(--font);">
                        {{ $producto['nombre'] }}
                    </p>

                    @if(!empty($producto['talla']))
                        <p style="font-size:13px; color:#888; margin-bottom:4px;">
                            Talla: {{ $producto['talla'] }}
                        </p>
                    @endif

                    <span class="price-tag" style="font-size:14px; padding: 4px 16px;">
                        ${{ number_format($producto['precio'], 0, '.', ',') }}
                    </span>
                </div>

                <form action="/carrito/eliminar" method="POST">
                    @csrf
                    <input type="hidden" name="index" value="{{ $index }}">
                    <button type="submit"
                            style="background:none; border:none; cursor:pointer; color:#999; font-size:18px;">
                        ✕
                    </button>
                </form>

            </div>

        @endforeach

        {{-- Total --}}
        <div class="carrito-total">
            <p style="font-family:var(--font); margin-bottom:8px;">
                Total:
            </p>
            <span class="price-tag">
                ${{ number_format($total, 0, '.', ',') }}
            </span>
        </div>

    @endif

</div>

@yield('content')

<script>
function abrirCarrito() {
    document.getElementById('carritoDrawer').classList.add('open');
    document.getElementById('overlay').classList.add('active');
}

function cerrarCarrito() {
    document.getElementById('carritoDrawer').classList.remove('open');
    document.getElementById('overlay').classList.remove('active');
}
</script>

</body>
</html>