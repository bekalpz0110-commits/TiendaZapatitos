@extends('layouts.landing')

@section('title', 'Niños')

@section('content')
<div class="product-hero">

    <div class="product-hero-text">
        <p class="product-subtitle">Nike</p>
        <h1 class="product-title">Air Force 1 '07</h1>
        <p class="product-description">
            Cómodos, duraderos y atemporales: por una razón son los número 1. La confección
            clásica de los años 80 se combina con detalles audaces de cuero suave para tener
            un estilo que deja huella en la cancha y en la calle.
        </p>
        <span class="price-tag">$3,200</span>

        <button type="button" class="btn-agregar" onclick="abrirTallas()">
            Agregar al carrito
        </button>

        <div id="modalTallas" style="display:none; position:fixed; top:0; left:0;
             width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:1000;
             justify-content:center; align-items:center;">

            <div style="background:white; padding:32px; border-radius:12px; width:340px;">
                <h2 style="font-family:var(--font); margin-bottom:20px;">Selecciona tu talla</h2>

                <form action="/carrito/agregar" method="POST">
                    @csrf
                    <input type="hidden" name="nombre" value="Nike Air Force 1 '07">
                    <input type="hidden" name="precio" value="3200">
                    <input type="hidden" name="imagen" value="{{ asset('images/Nike air force 1.png') }}">

                    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                        @foreach(['18', '19', '20', '21', '22', '23'] as $talla)
                        <label style="cursor:pointer;">
                            <input type="radio" name="talla" value="{{ $talla }}" style="display:none;" required>
                            <span class="talla-chip">{{ $talla }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn-agregar">Confirmar</button>
                        <button type="button" class="btn-agregar"
                                onclick="cerrarTallas()"
                                style="background-color:#999;">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- Imagen  --}}
    <div class="product-hero-image">
        <img src="{{ asset('images/Nikeairforce1.png') }}" alt="Air Force 1 '07">
    </div>

</div>

<script>
    function abrirTallas() {
        document.getElementById('modalTallas').style.display = 'flex';
    }
    function cerrarTallas() {
        document.getElementById('modalTallas').style.display = 'none';
    }
</script>

@endsection