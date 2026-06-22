<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::all();

        return view('equipos.index', compact('equipos'));
    }

    public function store(Request $request)
    {
        $ruta = null;

        if ($request->hasFile('imagen')) {

            $archivo = $request->file('imagen');

            $rutaGuardada = $archivo->store('public/hardware');

            $ruta = str_replace(
                'public/',
                'storage/',
                $rutaGuardada
            );
        }

        $equipo = new Equipo();

        $equipo->nombre = $request->input('nombre');
        $equipo->numero_serie = $request->input('numero_serie');
        $equipo->descripcion = $request->input('descripcion');
        $equipo->imagen_ruta = $ruta;

        $equipo->save();

        return redirect()->route('equipos.index');
    }
}