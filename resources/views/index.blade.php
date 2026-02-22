@extends('layouts.landing')

@section('title', 'Inicio')

@section('content')
<div class="product-hero">

    <div class="product-hero-text">
        <p class="product-subtitle">Jordan 4</p>
        <h1 class="product-title">Black Cat</h1>
        <p class="product-description">
            Los AJ4, un ícono venerado en la historia del básquetbol.
            Una de las más memorables, "Black Cat", está inspirada en
            uno de los apodos más emblemáticos de MJ. Y ahora está de vuelta.
            Combina un estilo monocromático de cuero nobuk color negro con
            acabados grafito mate y detalles característicos del modelo original,
            como los ojales moldeados y la red transpirable. Incorpora el logotipo
            Jumpman en la lengüeta y el logotipo Nike Air negro brillante en el talón.
            Eleva tu juego por encima del aro sin que nadie te vea venir:
            sigilo absoluto, estilo total.
        </p>
        <span class="price-tag">$4,699</span>

        {{-- Botón que abre el modal --}}
        <button type="button" class="btn-agregar" onclick="abrirTallas()">
            Agregar al carrito
        </button>

        {{-- Modal de tallas --}}
        <div id="modalTallas" style="display:none; position:fixed; top:0; left:0;
             width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:1000;
             justify-content:center; align-items:center;">

            <div style="background:white; padding:32px; border-radius:12px; width:340px;">
                <h2 style="font-family:var(--font); margin-bottom:20px;">Selecciona tu talla</h2>

                <form action="/carrito/agregar" method="POST">
                    @csrf
                    <input type="hidden" name="nombre" value="Jordan 4 Black Cat">
                    <input type="hidden" name="precio" value="4699">
                    <input type="hidden" name="imagen" value="{{ asset('images/Jordan 4 black cat.png') }}">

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

    <div class="product-hero-image">
        <img src="{{ asset('images/Jordan4.png') }}" alt="Jordan 4 Black Cat">
    </div>

</div>

{{-- FOOTER --}}
<footer style="background-color:#111; color:#aaa; font-family:var(--font);
               padding:40px 36px; margin-top:auto;">
    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:24px; margin-bottom:30px;">

        <div>
            <h3 style="color:white; font-size:16px; margin-bottom:12px;">Tienda</h3>
            <ul style="list-style:none; line-height:2;">
                <li><a href="/" style="color:#aaa; text-decoration:none;">Inicio</a></li>
                <li><a href="/hombres" style="color:#aaa; text-decoration:none;">Hombres</a></li>
                <li><a href="/mujeres" style="color:#aaa; text-decoration:none;">Mujeres</a></li>
                <li><a href="/ninos" style="color:#aaa; text-decoration:none;">Niños</a></li>
            </ul>
        </div>

        <div>
            <h3 style="color:white; font-size:16px; margin-bottom:12px;">Ayuda</h3>
            <ul style="list-style:none; line-height:2;">
                <li><a href="#" style="color:#aaa; text-decoration:none;">Preguntas frecuentes</a></li>
                <li><a href="#" style="color:#aaa; text-decoration:none;">Envíos y devoluciones</a></li>
                <li><a href="#" style="color:#aaa; text-decoration:none;">Contacto</a></li>
            </ul>
        </div>

        <div>
            <h3 style="color:white; font-size:16px; margin-bottom:12px;">Síguenos</h3>
            <ul style="list-style:none; line-height:2;">
                <li><a href="#" style="color:#aaa; text-decoration:none;">Instagram</a></li>
                <li><a href="#" style="color:#aaa; text-decoration:none;">Facebook</a></li>
                <li><a href="#" style="color:#aaa; text-decoration:none;">TikTok</a></li>
            </ul>
        </div>

    </div>

    <div style="border-top:1px solid #333; padding-top:20px; text-align:center; font-size:13px;">
        © {{ date('Y') }} TiendaZapatitos. Todos los derechos reservados.
    </div>
</footer>

<script>
    function abrirTallas() {
        document.getElementById('modalTallas').style.display = 'flex';
    }
    function cerrarTallas() {
        document.getElementById('modalTallas').style.display = 'none';
    }
</script>

@endsection