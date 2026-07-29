<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicioController extends Controller
{
    /**
     * Muestra el listado de servicios registrados en la base de datos.
     */
    public function index(): View
    {
        $servicios = Servicio::with('user')->latest()->get();

        return view('servicios.index', compact('servicios'));
    }

    /**
     * Muestra el formulario para crear un nuevo servicio.
     */
    public function create(): View
    {
        return view('servicios.create');
    }

    /**
     * Valida y registra un nuevo servicio, asignando automáticamente
     * el usuario autenticado como propietario.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'duracion_estimada' => ['required', 'integer', 'min:1'],
            'estado' => ['required', 'string', 'max:30'],
        ]);

        $datos['user_id'] = auth()->id();

        Servicio::create($datos);

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio registrado correctamente.');
    }
}
