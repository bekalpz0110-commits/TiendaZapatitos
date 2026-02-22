@extends('layouts.landing')

@section('title', 'Hombres')

@section('content')
<div class="product-hero">

    <div class="product-hero-text">
        <p class="product-subtitle">New Balance x Eladio Carrión M1000 EGY</p>
        <h1 class="product-title">"Dark Ice Wine"</h1>
        <p class="product-description">
            La New Balance M1000 regresa con una colaboración única junto a Eladio Carrión,
            recuperando el espíritu innovador de un modelo que debutó en 1999. Concebida en
            pleno cambio de milenio, esta silueta refleja el estilo futurista y atrevido de
            la época, ahora reinterpretado en tonos oscuros con detalles en color vino, que
            aportan un toque sofisticado y contemporáneo.
        </p>
        <span class="price-tag">$3,866</span>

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
                    <input type="hidden" name="nombre" value="New Balance M1000 EGY">
                    <input type="hidden" name="precio" value="3866">
                    <input type="hidden" name="imagen" value="{{ asset('images/Tenis de eladio.png') }}">

                    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                        @foreach(['24', '25', '26', '27', '28', '29', '30'] as $talla)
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

    {{-- Imagen --}}
    <div class="product-hero-image">
        <img src="{{ asset('images/Teniseladio.png') }}" alt="New Balance M1000 EGY">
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
    