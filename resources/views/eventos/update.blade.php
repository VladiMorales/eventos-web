@extends('layouts.app')
    
@section('titulo')
    Crear Eventos
@endsection

@section('contenido')    
    <div class="container mt-4">        
        <!-- SECCIÓN: EVENTOS -->
        <div id="section-events" class="page-section active">
            
            <div class="card p-3">
                <form method="POST" action="{{ route('eventos-update', $evento->id) }}">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" class="form-control" name="titulo" value="{{ $evento->titulo }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="2" required>{{ $evento->descripcion }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio" value="{{ $evento->fecha_inicio }}" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" class="form-control" name="fecha_fin" value="{{ $evento->fecha_fin }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubicación</label>
                        <input type="text" class="form-control" name="ubicacion" value="{{ $evento->ubicacion }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar Evento</button>
                </form>
            </div>
        </div>
    </div>
@endsection
    
