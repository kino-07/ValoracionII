@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Servicios registrados</h2>
        <a href="{{ route('servicios.create') }}" class="btn btn-primary">+ Nuevo servicio</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>Servicio</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Registrado por</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($servicios as $servicio)
                <tr>
                    <td>{{ $servicio->nombre }}</td>
                    <td>Bs. {{ number_format($servicio->precio, 2) }}</td>
                    <td>{{ $servicio->estado }}</td>
                    <td>{{ $servicio->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aún no hay servicios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
