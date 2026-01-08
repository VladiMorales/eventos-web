@extends('layouts.app')
    
@section('titulo')
    Crear Eventos
@endsection

@section('contenido')
    <div class="container mt-4">        
        <!-- SECCIÓN: EVENTOS -->
        <div id="section-events" class="page-section active">
            
            <div class="card p-3">
                <form method="POST" action="{{route('ponentes-update', ['id' => $ponente->id])}}">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" name="nombre" value="{{ $ponente->nombre }}"  required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Especialidad</label>
                        <input type="text" class="form-control" name="especialidad" placeholder="Ej. Inteligencia Artificial" value="{{$ponente->especialidad}}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biografía Corta</label>
                        <textarea class="form-control" name="biografia" rows="3">{{$ponente->biografia}}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Guardar Ponente</button>
                </form>
            </div>
        </div>
    </div>
@endsection
    
