@extends('layouts.app')
    
@section('titulo')
    Eventos
@endsection

@section('contenido')
    <div class="container mt-4">        
        <!-- SECCIÓN: EVENTOS -->
        <div id="section-events" class="page-section active">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-calendar-alt text-primary me-2"></i>Gestión de Eventos</h2>
                <a href="{{route('eventos-create')}}">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Nuevo Evento
                    </button>
                </a>
            </div>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="eventsTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Ubicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>                         
                            @foreach ($eventos as $evento)
                                <tr>                            
                                    <td><b>{{$evento->id}}</b></td>
                                    <td>{{$evento->titulo}}</td>
                                    <td><small>{{$evento->descripcion}}</small></td>
                                    <td>{{$evento->fecha_inicio}}</td>
                                    <td>{{$evento->fecha_fin}}</td>
                                    <td>{{$evento->ubicacion}}</td>
                                    <td class="d-flex">
                                        <form method="POST" action="{{ route('eventos-delete', ['id' => $evento->id]) }}">                                            
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="me-1 btn btn-sm btn-outline-danger"> <i class="fas fa-trash"></i></button></a>
                                        </form>
                                            <a href="{{ route('eventos-edit', ['id' => $evento->id]) }}"><button type="submit" class=" me-1 btn btn-sm btn-outline-danger"> <i class="fa-solid fa-pen-to-square"></i></button></a>                                            
                                    </td>
                                </tr>
                            @endforeach                                                    
                        </tbody>
                    </table>
                    <div>
                        {{ $eventos->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
    
