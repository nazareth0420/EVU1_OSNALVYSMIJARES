@extends('layouts.app')

@section('content')
    <h1>Listado de Proyectos</h1>

    @if($proyectos->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Fecha Inicio</th>
                    <th>Estado</th>
                    <th>Responsable</th>
                    <th>Monto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proyectos as $proyecto)
                    <tr>
                        <td>{{ $proyecto->id }}</td>
                        <td>{{ $proyecto->nombre }}</td>
                        <td>{{ $proyecto->fecha_inicio }}</td>
                        <td>{{ $proyecto->estado }}</td>
                        <td>{{ $proyecto->responsable }}</td>
                        <td>${{ number_format($proyecto->monto, 0, ',', '.') }}</td>
                        <td>
                            <a class="btn" href="{{ route('proyectos.show', $proyecto->id) }}">Ver</a>
                            <a class="btn btn-warning" href="{{ route('proyectos.edit', $proyecto->id) }}">Editar</a>
                            <a class="btn btn-danger" href="{{ route('proyectos.delete', $proyecto->id) }}">Eliminar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay proyectos registrados.</p>
    @endif
@endsection
