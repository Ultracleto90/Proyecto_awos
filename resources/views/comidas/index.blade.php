@extends('layout')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Listado de Platillos</h2>
        <a href="{{ route('comidas.create') }}" class="btn btn-primary">Agregar Nuevo Platillo</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Costo</th>
                        <th>Detalle</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comidas as $comida)
                        <tr>
                            <td>{{ $comida->id_comida }}</td>
                            <td>{{ $comida->nombre_comida }}</td>
                            <td><span class="badge bg-secondary">{{ $comida->tipo->nombre_categoria }}</span></td>
                            <td>${{ number_format($comida->costo, 2) }}</td>
                            <td>{{ $comida->detalle_comida }}</td>
                            <td>
                                <a href="{{ route('comidas.edit', $comida->id_comida) }}" class="btn btn-sm btn-warning">Editar</a>
                                
                                <form action="{{ route('comidas.destroy', $comida->id_comida) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este platillo del menú?')">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($comidas->isEmpty())
                <p class="text-center mt-3 text-muted">Aún no hay platillos registrados en el menú de la cafetería.</p>
            @endif
        </div>
    </div>
@endsection