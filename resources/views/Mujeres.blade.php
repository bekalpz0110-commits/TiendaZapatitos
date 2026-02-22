@extends('layouts.landing')

@section('title', 'Mujeres')

@section('content')
<div class="product-hero">

    <div class="product-hero-text">
        <p class="product-subtitle">Nike Blazer</p>
        <h1 class="product-title">Mid '77</h1>
        <p class="product-description">
            Los Nike Blazer Mid '77 ofrecen un diseño atemporal fácil de usar. La parte
            superior de cuero increíblemente impecable se amolda a la perfección y combina
            con la marca retro llamativa y con los toques exquisitos de gamuza para
            proporcionar una sensación premium.
        </p>
        <span class="price-tag">$2,599</span>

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
                    <input type="hidden" name="nombre" value="Nike Blazer Mid '77">
                    <input type="hidden" name="precio" value="2599">
                    <input type="hidden" name="imagen" value="{{ asset('images/Nike blazer mid 77.png') }}">

                    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                        @foreach(['22', '23', '24', '25', '26', '27'] as $talla)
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

    {{--Imagen --}}
    <div class="product-hero-image">
        <img src="{{ asset('images/Nikeblazermid77.png') }}" alt="Nike Blazer Mid '77">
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