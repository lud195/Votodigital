<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voto;
use Illuminate\Support\Facades\Auth;

class VotoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Pasamos el estado de votación a la vista
        $yaVoto = $user->ha_votado ? true : false;

        return view('votar', compact('yaVoto'));
    }

    public function guardar(Request $request)
    {
        $user = Auth::user();
    
        if ($user->ha_votado) {
            return redirect()->route('inicio')->with('error', 'Ya has emitido tu voto.');
        }
    
        $request->validate([
            'candidato' => 'required|string'
        ]);
    
        Voto::create([
            'user_id' => $user->id,
            'nombre_candidato' => $request->candidato,
            'partido_candidato' => $request->candidato,
        ]);
    
        $user->ha_votado = true;
        $user->save();
    
        // 🔹 Redirige primero
        return redirect()->route('inicio')->with('success', 'Tu voto fue registrado correctamente. Gracias por participar.');
    
        // 🔹 Opcional: cerrar sesión desde otra acción
        // Auth::logout();
    }
    
    
}
