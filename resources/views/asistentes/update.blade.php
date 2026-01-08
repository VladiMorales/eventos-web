@extends('layouts.app')
    
@section('titulo')
    Asistentes
@endsection

@section('contenido')
    <div class="container mt-4">        
        <div id="section-events" class="page-section active">            

            <div class="card p-3">
                <form method="POST" action="{{route('asistentes-update', ['id' => $asistente->id])}}">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" value="{{$asistente->nombre}}" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{$asistente->email}}" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" value="{{$asistente->telefono}}" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asignar a Evento</label>
                        <select class="form-select" name="evento_id" required>
                            <option value="{{$asistente->evento->id}}" selected>{{$asistente->evento->titulo}}.</option>
                            @foreach ($eventos as $evento)
                                <option value="{{$evento->id}}">{{$evento->titulo}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Guardar Asistente</button>
                </form>
            </div>
        </div>
    </div>
@endsection
    
