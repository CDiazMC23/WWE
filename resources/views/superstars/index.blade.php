@extends('layouts.app')

@section('title', 'Roster')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1><i class="bi bi-people-fill"></i> WWE Roster</h1>
            <a href="{{ route('superstars.create') }}" class="btn btn-wwe">
                <i class="bi bi-plus-circle"></i> Agregar Superstar
            </a>
        </div>

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('superstars.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="brand" class="form-select">
                                <option value="">Todas las marcas</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="injured" {{ request('status') == 'injured' ? 'selected' : '' }}>Lesionado</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendido</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-wwe w-100">
                                <i class="bi bi-search"></i> Filtrar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de Superstars -->
        <div class="card">
            <div class="card-body">
                @if($superstars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Nombre Real</th>
                                    <th>Marca</th>
                                    <th>Finisher</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($superstars as $superstar)
                                    <tr>
                                        <td><strong>{{ $superstar->ring_name }}</strong></td>
                                        <td>{{ $superstar->real_name ?? '-' }}</td>
                                        <td>
                                            <span class="brand-badge" style="background-color: {{ $superstar->brand->color }}">
                                                {{ $superstar->brand->name }}
                                            </span>
                                        </td>
                                        <td>{{ $superstar->finisher ?? '-' }}</td>
                                        <td>
                                            @if($superstar->status == 'active')
                                                <span class="status-badge bg-success">Activo</span>
                                            @elseif($superstar->status == 'injured')
                                                <span class="status-badge bg-warning text-dark">Lesionado</span>
                                            @else
                                                <span class="status-badge bg-danger">Suspendido</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('superstars.show', $superstar) }}" class="btn btn-sm btn-info" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('superstars.edit', $superstar) }}" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('superstars.destroy', $superstar) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta superstar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $superstars->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.5;"></i>
                        <p class="mt-3">No se encontraron superstars</p>
                        <a href="{{ route('superstars.create') }}" class="btn btn-wwe">
                            <i class="bi bi-plus-circle"></i> Agregar Primera Superstar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection