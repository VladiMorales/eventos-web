@extends('layouts.app')
    
@section('titulo')
    Asistentes
@endsection

@section('contenido')
    <div class="container mt-4">        
        <div id="section-events" class="page-section active">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-users text-warning me-2"></i>Gestión de Asistentes</h2>
                <a href="{{route('asistentes-create')}}">
                    <button class="btn btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalAsistente" onclick="prepareAttendeeModal()">
                        <i class="fas fa-user-plus me-1"></i> Nuevo Asistente
                    </button>
                </a>
            </div>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="eventsTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Evento Inscrito</th>
                                <th>Acciones</th>                                
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Contenido dinámico -->
                            @foreach ($asistentes as $asistente)
                                <tr>
                                    <td><b>{{$asistente->id}}</b></td>
                                    <td>{{$asistente->nombre}}</td>
                                    <td>{{$asistente->email}}</td>
                                    <td>{{$asistente->telefono}}</td>
                                    <td>{{$asistente->evento->titulo}}</td>
                                    <td class="d-flex">
                                        <form method="POST" action="{{route('asistentes-delete', ['id' => $asistente->id])}}">                                            
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="me-1 btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></a>
                                        </form>
                                            <a href="{{route('asistentes-edit', ['id' => $asistente->id])}}"><button class=" me-1 btn btn-sm btn-outline-danger"><i class="fa-solid fa-pen-to-square"></i></button></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div>
                        {{ $asistentes->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
    
