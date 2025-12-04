@extends('layouts.app')

@section('title', $superstar->ring_name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-badge"></i> Perfil de Superstar</h4>
                <span class="brand-badge" style="background-color: {{ $superstar->brand->color }}">
                    {{ $superstar->brand->name }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <h2 class="display-4 mb-2">{{ $superstar->ring_name }}</h2>
                        @if($superstar->real_name)
                            <p class="text-muted fs-5">{{ $superstar->real_name }}</p>
                        @endif
                        <div class="mt-3">
                            @if($superstar->status == 'active')
                                <span class="status-badge bg-success fs-6">ACTIVO</span>
                            @elseif($superstar->status == 'injured')
                                <span class="status-badge bg-warning text-dark fs-6">LESIONADO</span>
                            @else
                                <span class="status-badge bg-danger fs-6">SUSPENDIDO</span>
                            @endif
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h5><i class="bi bi-arrow-up-right"></i> Altura</h5>
                        <p class="fs-5">
                            @if($superstar->height)
                                {{ $superstar->height }} cm ({{ $superstar->height_in_feet }})
                            @else
                                <span class="text-muted">No especificada</span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h5><i class="bi bi-speedometer2"></i> Peso</h5>
                        <p class="fs-5">
                            @if($superstar->weight)
                                {{ $superstar->weight }} kg ({{ $superstar->weight_in_pounds }} lbs)
                            @else
                                <span class="text-muted">No especificado</span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-12 mb-3">
                        <h5><i class="bi bi-lightning-charge-fill"></i> Finisher</h5>
                        <p class="fs-5">
                            @if($superstar->finisher)
                                <strong>{{ $superstar->finisher }}</strong>
                            @else
                                <span class="text-muted">No especificado</span>
                            @endif
                        </p>
                    </div>

                    @if($superstar->biography)
                        <div class="col-md-12 mb-3">
                            <h5><i class="bi bi-file-text"></i> Biografía</h5>
                            <p class="fs-6">{{ $superstar->biography }}</p>
                        </div>
                    @endif
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('superstars.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al Roster
                    </a>
                    <div>
                        <a href="{{ route('superstars.edit', $superstar) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('superstars.destroy', $superstar) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('¿Estás seguro de eliminar esta superstar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body text-center text-muted">
                <small>
                    <i class="bi bi-clock"></i> Creado: {{ $superstar->created_at->format('d/m/Y H:i') }} |
                    Actualizado: {{ $superstar->updated_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection