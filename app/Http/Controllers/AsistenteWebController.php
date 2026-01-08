<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Http\Request;

class AsistenteWebController extends Controller
{
    public function index()
    {
        $asistentes = Asistente::paginate(5);

        return view('asistentes.index', ['asistentes' => $asistentes]);
    }

    public function store(Request $request)
    {
        $asistente = Asistente::create([
            'nombre'   => $request->nombre,
            'email'     => $request->email,
            'telefono' => $request->telefono,
            'evento_id'=> $request->evento_id
        ]);

        if(!$asistente){
            return back()->with("mensaje", "Fallo al insertar en la BD");
        }

        return redirect()->route('asistentes')->with('mensaje', 'Asistente Creado Correctamente');
    }

    public function create()
    {
        $eventos = Evento::select('id', 'titulo')->get();        
        return view('asistentes.create', ['eventos' => $eventos]);
    }

    public function edit($id)
    {
        $eventos = Evento::select('id', 'titulo')->get();   
        $asistente = Asistente::find($id);          
        return view('asistentes.update', ['asistente' => $asistente, 'eventos' => $eventos]);
    }

    public function update(Request $request, $id)
    {
        $asistente = Asistente::find($id);
        $asistente->nombre = $request->nombre;
        $asistente->email = $request->email;
        $asistente->telefono = $request->telefono;
        $asistente->evento_id = $request->evento_id;
        $asistente->save();

        return redirect()->route('asistentes')->with('mensaje', 'Asistente Modificado Correctamente');
    }

    public function destroy($id)
    {
        $asistente = Asistente::find($id);

        $asistente->delete();

        return redirect()->route('eventos')->with('mensaje', 'Asistente Eliminado Correctamente');

    }
}
