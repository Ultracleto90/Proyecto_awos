@extends('layout')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Agregar Nuevo Platillo</h4>
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-warning">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('comidas.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre_comida" class="form-label">Nombre del Platillo</label>
                            <input type="text" class="form-control" name="nombre_comida" value="{{ old('nombre_comida') }}" maxlength="100" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_tipo_comida" class="form-label">Categoría</label>
                                <select class="form-select" name="id_tipo_comida" required>
                                    <option value="">Selecciona una categoría...</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id_tipo_comida }}">{{ $tipo->nombre_categoria }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="costo" class="form-label">Costo ($)</label>
                                <input type="number" step="0.01" class="form-control" name="costo" value="{{ old('costo') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="detalle_comida" class="form-label">Detalle / Descripción</label>
                            <textarea class="form-control" name="detalle_comida" rows="3">{{ old('detalle_comida') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('comidas.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-danger">Guardar Platillo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection