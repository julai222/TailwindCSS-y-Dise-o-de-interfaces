@extends('layouts.app')

@section('contenido')
    <h1>Catálogo</h1>

    @forelse($insumos as $insumo)
        <p>
            {{ $loop->iteration }} - {{ $insumo['nombre'] }} - ${{ $insumo['precio'] }}
        </p>
    @empty
        <p>No hay insumos cargados en el sistema</p>
    @endforelse
@endsection