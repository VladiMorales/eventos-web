@extends('layouts.app')
    
@section('titulo')
    Ponentes
@endsection

@section('contenido')
    
    <div class="container mt-4">                
        <div id="section-events" class="page-section active">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-microphone-alt text-success me-2"></i>Gestión de Ponentes</h2>
                <a href="{{route('ponentes-create')}}">
                    <button class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Nuevo Ponente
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
                                <th>Especialidad</th>
                                <th>Biografía</th>
                                <th>Acciones</th>                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ponentes as $ponente)                        
                                <tr>
                                    <td><b>{{$ponente->id}}</b></td>
                                    <td>{{$ponente->nombre}}</td>
                                    <td><span class="badge bg-info text-dark">{{$ponente->especialidad}}</span></td>
                                    <td><small>{{$ponente->biografia}}</small></td>
                                    <td class="d-flex">
                                        <form method="POST" action="{{route('ponentes-delete', ['id' => $ponente->id])}}">                                            
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="me-1 btn btn-sm btn-outline-danger"> <i class="fas fa-trash"></i></button></a>
                                        </form>
                                            <a href="{{route('ponentes-edit', ['id' => $ponente->id])}}"><button type="submit" class=" me-1 btn btn-sm btn-outline-danger"> <i class="fa-solid fa-pen-to-square"></i></button></a>                                            
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div>
                        {{ $ponentes->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
    
