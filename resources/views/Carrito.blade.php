@extends('layouts.landing')

@section('title', 'Carrito')

@section('content')
<div class="product-hero" style="flex-direction: column;">

    <h1 class="product-title" style="margin-bottom: 24px;">Tu carrito</h1>

    @if(count($carrito) == 0)
        <p class="product-description">No tienes productos en el carrito.</p>
    @else
        @foreach($carrito as $index => $producto)
        <div style="display:flex; align-items:center; gap:20px; border-bottom: 1px solid #ffffff; padding: 16px 0;">
            
            <img src="{{ $producto['imagen'] }}" alt="{{ $producto['nombre'] }}"
                 style="width:100px; height:100px; object-fit:contain;">

            <div style="flex:1;">
                <p class="product-subtitle">{{ $producto['nombre'] }}</p>
                <span class="price-tag">${{ number_format($producto['precio'], 0, '.', ',') }}</span>
            </div>

            {{-- Botón eliminar --}}
            <form action="/carrito/eliminar" method="POST">
                @csrf
                <input type="hidden" name="index" value="{{ $index }}">
                <button type="submit" class="btn-agregar" style="background-color:#999;">
                    Eliminar
                </button>
            </form>

        </div>
        @endforeach

        {{-- Total --}}
        <div style="margin-top: 24px; text-align: right;">
            <p class="product-subtitle">Total:</p>
            <span class="price-tag">${{ number_format($total, 0, '.', ',') }}</span>
        </div>
    @endif

</div>
@endsection