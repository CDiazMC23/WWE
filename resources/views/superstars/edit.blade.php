@extends('layouts.app')

@section('title', 'Editar Superstar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Superstar: {{ $superstar->ring_name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('superstars.update', $superstar) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ring_name" class="form-label">Nombre en el Ring *</label>
                            <input type="text" class="form-control @error('ring_name') is-invalid @enderror" 
                                   id="ring_name" name="ring_name" value="{{ old('ring_name', $superstar->ring_name) }}" required>
                            @error('ring_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="real_name" class="form-label">Nombre Real</label>
                            <input type="text" class="form-control @error('real_name') is-invalid @enderror" 
                                   id="real_name" name="real_name" value="{{ old('real_name', $superstar->real_name) }}">
                            @error('real_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="brand_id" class="form-label">Marca *</label>
                            <select class="form-select @error('brand_id') is-invalid @enderror" 
                                    id="brand_id" name="brand_id" required>
                                <option value="">Selecciona una marca</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" 
                                            {{ old('brand_id', $superstar->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Estado *</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="active" {{ old('status', $superstar->status) == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="injured" {{ old('status', $superstar->status) == 'injured' ? 'selected' : '' }}>Lesionado</option>
                                <option value="suspended" {{ old('status', $superstar->status) == 'suspended' ? 'selected' : '' }}>Suspendido</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="height" class="form-label">Altura (cm)</label>
                            <input type="number" class="form-control @error('height') is-invalid @enderror" 
                                   id="height" name="height" value="{{ old('height', $superstar->height) }}" min="0">
                            @error('height')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="weight" class="form-label">Peso (kg)</label>
                            <input type="number" class="form-control @error('weight') is-invalid @enderror" 
                                   id="weight" name="weight" value="{{ old('weight', $superstar->weight) }}" min="0">
                            @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="finisher" class="form-label">Finisher</label>
                            <input type="text" class="form-control @error('finisher') is-invalid @enderror" 
                                   id="finisher" name="finisher" value="{{ old('finisher', $superstar->finisher) }}">
                            @error('finisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="biography" class="form-label">Biografía</label>
                        <textarea class="form-control @error('biography') is-invalid @enderror" 
                                  id="biography" name="biography" rows="4">{{ old('biography', $superstar->biography) }}</textarea>
                        @error('biography')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('superstars.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-wwe">
                            <i class="bi bi-save"></i> Actualizar Superstar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection