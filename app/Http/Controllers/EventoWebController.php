<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventoWebController extends Controller
{
    
    public function index()
    {
        //$eventos = Evento::all();
        $eventos=Evento::paginate(10);
        
        return view('eventos.index', ["eventos" => $eventos]);
    }

    public function create()
    {
        
        return view('eventos.create');
    }
    
    public function store(Request $request)
    {        
        $evento = Evento::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'ubicacion' => $request->ubicacion,
        ]);

        if(!$evento) {
            return back()->with("mensaje", "Fallo al insertar en la BD");    
        }

        return redirect()->route('eventos')->with('mensaje', 'Evento Creado Correctamente');
    }

    public function edit($id)
    {
        $evento = Evento::find($id);        
        return view('eventos.update', ['evento' => $evento]);
    }

        
    public function show(Evento $evento)
    {
        //
    }
    
    public function update(Request $request, $id)
    {        
        //dd($request);
        $evento = Evento::find($id);
        $evento->titulo = $request->titulo;
        $evento->descripcion = $request->descripcion;
        $evento->fecha_inicio = $request->fecha_inicio;
        $evento->fecha_fin = $request->fecha_fin;
        $evento->ubicacion = $request->ubicacion;
        $evento->save();
        
        return redirect()->route('eventos')->with('mensaje', 'Evento Modificado Correctamente');
    }

    
    public function destroy($id)
    {
        //
        $evento = Evento::find($id);

        $evento->delete();

        return redirect()->route('eventos')->with('mensaje', 'Evento Eliminado Correctamente');
    }
}
