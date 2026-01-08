<?php

namespace App\Http\Controllers;

use App\Models\Ponente;
use Illuminate\Http\Request;

class PonenteWebController extends Controller
{
    
    public function index()
    {
        $ponentes = Ponente::paginate(5);
        return view('ponentes.index', ['ponentes' => $ponentes]);
    }

    public function create()
    {
        return view('ponentes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ponente = Ponente::create([
            'nombre' => $request->nombre,
            'especialidad' => $request->especialidad,
            'biografia' => $request->biografia
        ]);

        if(!$ponente) {
            return back()->with("mensaje", "Fallo al insertar en la BD");    
        }

        return redirect()->route('ponentes')->with('mensaje', 'Ponente Creado Correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evento $evento)
    {
        //
    }

    
    public function edit($id)
    {
        $ponente = Ponente::find($id);        
        return view('ponentes.update', ['ponente' => $ponente]);
    }

    public function update(Request $request, $id)
    {
        //
        $ponente = Ponente::find($id);

        $ponente->nombre = $request->nombre;
        $ponente->biografia = $request->biografia;
        $ponente->especialidad = $request->especialidad;
        $ponente->save();

        return redirect()->route('ponentes')->with('mensaje', 'Ponente Modificado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $ponente = Ponente::find($id);

        $ponente->delete();

        return redirect()->route('ponentes')->with('mensaje', 'Ponente Eliminado Correctamente');
    }
}

